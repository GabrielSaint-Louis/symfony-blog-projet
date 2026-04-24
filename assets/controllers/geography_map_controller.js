import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'mapContainer',
        'questionText',
        'optionsContainer',
        'scoreDisplay',
        'progressFill',
        'progressText',
        'feedback',
        'quizArea',
        'resultArea',
        'resultScore',
        'resultTime',
        'resultMessage',
        'timerDisplay',
    ];

    static values = {
        questions: Array,
        svgUrl: String,
        apiUrl: String,
    };

    connect() {
        this.currentIndex = 0;
        this.score = 0;
        this.answered = false;
        this.svgDoc = null;
        this.timerElapsed = 0;
        this.timerRunning = false;
        this.timerIntervalId = null;
        this.timerStartTime = 0;
        this.originalViewBox = null;

        this._loadSvg();
    }

    disconnect() {
        this._stopTimer();
    }

    async _loadSvg() {
        try {
            const response = await fetch(this.svgUrlValue);
            const svgText = await response.text();
            this.mapContainerTarget.innerHTML = svgText;
            this.svgDoc = this.mapContainerTarget.querySelector('svg');
            if (this.svgDoc) {
                this.originalViewBox = this.svgDoc.getAttribute('viewBox');
                this.svgDoc.style.width = '100%';
                this.svgDoc.style.height = 'auto';
                this._startTimer();
                this._showQuestion();
            }
        } catch (e) {
            this.mapContainerTarget.innerHTML = '<div class="alert alert-danger">Impossible de charger la carte.</div>';
        }
    }

    selectAnswer(event) {
        if (this.answered) return;
        this.answered = true;

        const selected = event.currentTarget.dataset.answer;
        const q = this.questionsValue[this.currentIndex];
        const correct = q.answer;
        const buttons = this.optionsContainerTarget.querySelectorAll('.quiz-option');

        buttons.forEach(btn => {
            btn.disabled = true;
            if (btn.dataset.answer === correct) {
                btn.classList.add('correct');
            } else if (btn.dataset.answer === selected && selected !== correct) {
                btn.classList.add('wrong');
            }
        });

        // Update SVG highlight color
        const path = this.svgDoc ? this.svgDoc.querySelector(`#${q.svgId}`) : null;
        if (path) {
            if (selected === correct) {
                path.classList.remove('country-highlighted');
                path.classList.add('country-correct');
            } else {
                path.classList.remove('country-highlighted');
                path.classList.add('country-wrong');
            }
        }

        if (selected === correct) {
            this.score++;
            this._showFeedback('Correct !', 'success');
        } else {
            this._showFeedback(`Incorrect. C'etait : ${correct}`, 'danger');
        }

        this._updateScore();

        setTimeout(() => {
            this.currentIndex++;
            if (this.currentIndex < this.questionsValue.length) {
                this.answered = false;
                this._showQuestion();
            } else {
                this._showResult();
            }
        }, 1500);
    }

    restart() {
        if (this.hasApiUrlValue && this.apiUrlValue) {
            fetch(this.apiUrlValue)
                .then(r => r.json())
                .then(data => {
                    this.questionsValue = data;
                    this._resetAndStart();
                });
        } else {
            const shuffled = [...this.questionsValue].sort(() => Math.random() - 0.5);
            this.questionsValue = shuffled;
            this._resetAndStart();
        }
    }

    _resetAndStart() {
        this.currentIndex = 0;
        this.score = 0;
        this.answered = false;
        this._updateScore();
        this.resultAreaTarget.classList.add('d-none');
        this.quizAreaTarget.classList.remove('d-none');
        this._resetAllPaths();
        if (this.svgDoc && this.originalViewBox) {
            this.svgDoc.setAttribute('viewBox', this.originalViewBox);
        }
        this._resetTimer();
        this._startTimer();
        this._showQuestion();
    }

    _showQuestion() {
        const q = this.questionsValue[this.currentIndex];
        const total = this.questionsValue.length;

        // Update progress
        this.progressFillTarget.style.width = `${((this.currentIndex) / total) * 100}%`;
        this.progressTextTarget.textContent = `Question ${this.currentIndex + 1} / ${total}`;

        // Update question text
        this.questionTextTarget.textContent = q.question;

        // Clear feedback
        this.feedbackTarget.innerHTML = '';
        this.feedbackTarget.className = '';

        // Reset SVG and highlight target country
        this._resetAllPaths();
        this._highlightCountry(q.svgId);

        // Generate options
        this.optionsContainerTarget.innerHTML = '';
        q.options.forEach(option => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'quiz-option mb-2';
            btn.dataset.answer = option;
            btn.dataset.action = 'click->geography-map#selectAnswer';
            btn.textContent = option;
            this.optionsContainerTarget.appendChild(btn);
        });
    }

    _highlightCountry(svgId) {
        if (!this.svgDoc) return;
        const path = this.svgDoc.querySelector(`#${svgId}`);
        if (path) {
            path.classList.add('country-highlighted');
            // Zoom to the country
            this._zoomToElement(path);
        }
    }

    _zoomToElement(element) {
        if (!this.svgDoc) return;
        try {
            const bbox = element.getBBox();
            const padding = 50;
            const x = bbox.x - padding;
            const y = bbox.y - padding;
            const w = bbox.width + padding * 2;
            const h = bbox.height + padding * 2;
            // Ensure minimum zoom level
            const minSize = 150;
            const vw = Math.max(w, minSize);
            const vh = Math.max(h, minSize);
            const cx = bbox.x + bbox.width / 2;
            const cy = bbox.y + bbox.height / 2;
            this.svgDoc.setAttribute('viewBox', `${cx - vw / 2} ${cy - vh / 2} ${vw} ${vh}`);
        } catch (e) {
            // Fallback: keep original viewBox
        }
    }

    _resetAllPaths() {
        if (!this.svgDoc) return;
        this.svgDoc.querySelectorAll('path').forEach(p => {
            p.classList.remove('country-highlighted', 'country-correct', 'country-wrong');
        });
    }

    _showFeedback(message, type) {
        this.feedbackTarget.textContent = message;
        this.feedbackTarget.className = `alert alert-${type} mt-3 mb-0`;
    }

    _updateScore() {
        if (this.hasScoreDisplayTarget) {
            this.scoreDisplayTarget.textContent = this.score;
        }
    }

    _showResult() {
        this._stopTimer();
        this.quizAreaTarget.classList.add('d-none');
        this.resultAreaTarget.classList.remove('d-none');

        // Reset map zoom
        if (this.svgDoc && this.originalViewBox) {
            this.svgDoc.setAttribute('viewBox', this.originalViewBox);
        }
        this._resetAllPaths();

        const total = this.questionsValue.length;
        const pct = Math.round((this.score / total) * 100);

        this.resultScoreTarget.textContent = `${this.score} / ${total}`;
        this.resultTimeTarget.textContent = this._formatTime(this.timerElapsed);

        let message = '';
        if (pct === 100) message = 'Parfait ! Vous connaissez la carte sur le bout des doigts !';
        else if (pct >= 80) message = 'Excellent ! Tres bonne connaissance geographique !';
        else if (pct >= 60) message = 'Bien joue ! Continuez a explorer la carte !';
        else if (pct >= 40) message = 'Pas mal ! Revisez la carte pour progresser.';
        else message = 'Continuez a vous entrainer avec la carte !';

        this.resultMessageTarget.textContent = message;
    }

    // Timer
    _startTimer() {
        this.timerRunning = true;
        this.timerStartTime = Date.now() - this.timerElapsed;
        this.timerIntervalId = setInterval(() => {
            this.timerElapsed = Date.now() - this.timerStartTime;
            if (this.hasTimerDisplayTarget) {
                this.timerDisplayTarget.textContent = this._formatTime(this.timerElapsed);
            }
        }, 100);
    }

    _stopTimer() {
        this.timerRunning = false;
        if (this.timerIntervalId) {
            clearInterval(this.timerIntervalId);
            this.timerIntervalId = null;
        }
    }

    _resetTimer() {
        this._stopTimer();
        this.timerElapsed = 0;
        if (this.hasTimerDisplayTarget) {
            this.timerDisplayTarget.textContent = '00:00.0';
        }
    }

    _formatTime(ms) {
        const totalSeconds = Math.floor(ms / 1000);
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        const tenths = Math.floor((ms % 1000) / 100);
        return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}.${tenths}`;
    }
}
