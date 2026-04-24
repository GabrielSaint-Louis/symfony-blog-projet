import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'prompt',
        'input',
        'feedback',
        'scoreDisplay',
        'totalDisplay',
        'modeSelector',
        'progressFill',
        'progressText',
    ];

    static values = {
        numbers: Array,
        mode: { type: String, default: 'number_to_kanji' },
    };

    connect() {
        this.currentIndex = 0;
        this.score = 0;
        this.total = 0;
        this.shuffled = [...this.numbersValue];
        this._shuffle();
        this._showPrompt();
        this._bindKeyboard();
    }

    disconnect() {
        if (this._keyHandler) {
            document.removeEventListener('keydown', this._keyHandler);
        }
    }

    _bindKeyboard() {
        this._keyHandler = (e) => {
            if (e.key === 'Enter' && e.target === this.inputTarget) {
                e.preventDefault();
                this.checkAnswer();
            }
        };
        document.addEventListener('keydown', this._keyHandler);
    }

    _shuffle() {
        for (let i = this.shuffled.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [this.shuffled[i], this.shuffled[j]] = [this.shuffled[j], this.shuffled[i]];
        }
    }

    changeMode(event) {
        this.modeValue = event.currentTarget.value;
        this.modeSelectorTargets.forEach(btn => {
            btn.classList.toggle('active', btn.value === this.modeValue);
        });
        this.currentIndex = 0;
        this.score = 0;
        this.total = 0;
        this._updateScore();
        this._shuffle();
        this._showPrompt();
    }

    checkAnswer() {
        const userAnswer = this.inputTarget.value.trim();
        if (!userAnswer) return;

        const item = this.shuffled[this.currentIndex];
        let correct = '';
        let acceptedAnswers = [];

        switch (this.modeValue) {
            case 'number_to_kanji':
                correct = item.kanji;
                acceptedAnswers = [item.kanji];
                break;
            case 'kanji_to_reading':
                correct = item.reading;
                acceptedAnswers = [item.reading, item.romaji];
                break;
            case 'number_to_reading':
                correct = item.reading;
                acceptedAnswers = [item.reading, item.romaji];
                break;
        }

        this.total++;
        const isCorrect = acceptedAnswers.some(a => a.toLowerCase() === userAnswer.toLowerCase());

        if (isCorrect) {
            this.score++;
            this._showFeedback('Correct !', 'success');
        } else {
            this._showFeedback(`Incorrect. Reponse : ${correct}`, 'danger');
        }

        this._updateScore();
        this.inputTarget.value = '';

        setTimeout(() => {
            this.currentIndex = (this.currentIndex + 1) % this.shuffled.length;
            if (this.currentIndex === 0) {
                this._shuffle();
            }
            this._showPrompt();
            this._clearFeedback();
        }, 1500);
    }

    skip() {
        const item = this.shuffled[this.currentIndex];
        let correct = '';
        switch (this.modeValue) {
            case 'number_to_kanji': correct = item.kanji; break;
            case 'kanji_to_reading': correct = `${item.reading} (${item.romaji})`; break;
            case 'number_to_reading': correct = `${item.reading} (${item.romaji})`; break;
        }
        this._showFeedback(`Reponse : ${correct}`, 'info');
        this.inputTarget.value = '';

        setTimeout(() => {
            this.currentIndex = (this.currentIndex + 1) % this.shuffled.length;
            this._showPrompt();
            this._clearFeedback();
        }, 2000);
    }

    _showPrompt() {
        const item = this.shuffled[this.currentIndex];
        let prompt = '';

        switch (this.modeValue) {
            case 'number_to_kanji':
                prompt = String(item.number);
                break;
            case 'kanji_to_reading':
                prompt = item.kanji;
                break;
            case 'number_to_reading':
                prompt = String(item.number);
                break;
        }

        this.promptTarget.textContent = prompt;
        this.inputTarget.focus();

        // Update progress
        if (this.hasProgressFillTarget) {
            const pct = ((this.currentIndex + 1) / this.shuffled.length) * 100;
            this.progressFillTarget.style.width = `${pct}%`;
        }
        if (this.hasProgressTextTarget) {
            this.progressTextTarget.textContent = `${this.currentIndex + 1} / ${this.shuffled.length}`;
        }
    }

    _showFeedback(message, type) {
        this.feedbackTarget.textContent = message;
        this.feedbackTarget.className = `alert alert-${type} mt-3`;
    }

    _clearFeedback() {
        this.feedbackTarget.textContent = '';
        this.feedbackTarget.className = '';
    }

    _updateScore() {
        if (this.hasScoreDisplayTarget) {
            this.scoreDisplayTarget.textContent = this.score;
        }
        if (this.hasTotalDisplayTarget) {
            this.totalDisplayTarget.textContent = this.total;
        }
    }
}
