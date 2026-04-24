import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'questionText',
        'questionImage',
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
        type: { type: String, default: 'capitals' },
        apiUrl: String,
    };

    connect() {
        this.currentIndex = 0;
        this.score = 0;
        this.answered = false;
        this.timerElapsed = 0;
        this.timerRunning = false;
        this.timerStartTime = 0;
        this.timerIntervalId = null;

        if (this.questionsValue.length > 0) {
            this._startTimer();
            this._showQuestion();
        }
    }

    disconnect() {
        this._stopTimer();
    }

    selectAnswer(event) {
        if (this.answered) return;
        this.answered = true;

        const selected = event.currentTarget.dataset.answer;
        const correct = this.questionsValue[this.currentIndex].answer;
        const buttons = this.optionsContainerTarget.querySelectorAll('.quiz-option');

        buttons.forEach(btn => {
            btn.disabled = true;
            if (btn.dataset.answer === correct) {
                btn.classList.add('correct');
            } else if (btn.dataset.answer === selected && selected !== correct) {
                btn.classList.add('wrong');
            }
        });

        if (selected === correct) {
            this.score++;
            this._showFeedback('Correct !', 'success');
        } else {
            this._showFeedback(`Incorrect. La reponse etait : ${correct}`, 'danger');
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
            // Shuffle existing questions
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

        // Handle image (for flags)
        if (this.hasQuestionImageTarget) {
            if (q.flagUrl) {
                this.questionImageTarget.src = q.flagUrl;
                this.questionImageTarget.classList.remove('d-none');
            } else {
                this.questionImageTarget.classList.add('d-none');
            }
        }

        // Clear feedback
        this.feedbackTarget.innerHTML = '';
        this.feedbackTarget.className = '';

        // Generate options
        this.optionsContainerTarget.innerHTML = '';
        q.options.forEach(option => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'quiz-option mb-2';
            btn.dataset.answer = option;
            btn.dataset.action = 'click->quiz#selectAnswer';
            btn.textContent = option;
            this.optionsContainerTarget.appendChild(btn);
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

        const total = this.questionsValue.length;
        const pct = Math.round((this.score / total) * 100);

        this.resultScoreTarget.textContent = `${this.score} / ${total}`;
        this.resultTimeTarget.textContent = this._formatTime(this.timerElapsed);

        let message = '';
        if (pct === 100) {
            message = 'Parfait ! Score impeccable !';
        } else if (pct >= 80) {
            message = 'Excellent ! Tres bonne performance !';
        } else if (pct >= 60) {
            message = 'Bien joue ! Continuez comme ca !';
        } else if (pct >= 40) {
            message = 'Pas mal, mais vous pouvez faire mieux !';
        } else {
            message = 'Continuez a vous entrainer !';
        }
        this.resultMessageTarget.textContent = message;
    }

    // Timer methods (inline to avoid cross-controller complexity)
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
