import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'section',
        'flashcardInner', 'flashcardFront', 'flashcardBack', 'flashcardCounter',
        'drawingCanvas', 'drawingRef', 'drawingCounter',
        'quizArea', 'quizResult', 'quizProgress', 'quizCounter',
        'quizQuestion', 'quizOptions', 'quizScore', 'quizMessage', 'quizCompleteBtn',
    ];

    static values = {
        slug: String,
        characters: Array,
        completeUrl: String,
        isCompleted: String,
        type: String,
    };

    connect() {
        this.chars = [...this.charactersValue];
        this.flashcardIndex = 0;
        this.drawIndex = 0;
        this.isFlipped = false;
        this.drawing = false;

        // Quiz state
        this.quizQuestions = [];
        this.quizCurrent = 0;
        this.quizCorrect = 0;
        this.quizTotal = Math.min(10, Math.max(5, this.chars.length));

        if (this.chars.length > 0) {
            this.updateFlashcard();
            this.updateDrawRef();
            this.initCanvas();
            this.generateQuiz();
            this.showQuizQuestion();
        }
    }

    // ─── Section navigation ───

    showSection({ params: { section } }) {
        this.sectionTargets.forEach(el => {
            el.classList.toggle('d-none', el.dataset.section !== section);
        });

        // Update nav buttons
        this.element.querySelectorAll('.lesson-nav-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.lessonSectionParam === section);
        });
    }

    // ─── Flashcards ───

    flipCard() {
        this.isFlipped = !this.isFlipped;
        this.flashcardInnerTarget.classList.toggle('flipped', this.isFlipped);
    }

    nextCard() {
        this.flashcardIndex = (this.flashcardIndex + 1) % this.chars.length;
        this.isFlipped = false;
        this.updateFlashcard();
    }

    prevCard() {
        this.flashcardIndex = (this.flashcardIndex - 1 + this.chars.length) % this.chars.length;
        this.isFlipped = false;
        this.updateFlashcard();
    }

    shuffleCards() {
        for (let i = this.chars.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [this.chars[i], this.chars[j]] = [this.chars[j], this.chars[i]];
        }
        this.flashcardIndex = 0;
        this.isFlipped = false;
        this.updateFlashcard();
    }

    updateFlashcard() {
        const char = this.chars[this.flashcardIndex];
        this.flashcardInnerTarget.classList.remove('flipped');
        this.flashcardFrontTarget.textContent = char.kana;
        this.flashcardBackTarget.textContent = char.romaji;
        this.flashcardCounterTarget.textContent = `${this.flashcardIndex + 1}/${this.chars.length}`;
    }

    // ─── Drawing ───

    initCanvas() {
        if (!this.hasDrawingCanvasTarget) return;

        const canvas = this.drawingCanvasTarget;
        const ctx = canvas.getContext('2d');
        this.ctx = ctx;

        const getPos = (e) => {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: (clientX - rect.left) * (canvas.width / rect.width),
                y: (clientY - rect.top) * (canvas.height / rect.height),
            };
        };

        const startDraw = (e) => {
            e.preventDefault();
            this.drawing = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        };

        const draw = (e) => {
            if (!this.drawing) return;
            e.preventDefault();
            const pos = getPos(e);
            ctx.lineWidth = 4;
            ctx.lineCap = 'round';
            ctx.strokeStyle = getComputedStyle(document.documentElement).getPropertyValue('--text-color').trim() || '#212529';
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        };

        const stopDraw = () => {
            this.drawing = false;
        };

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDraw);
        canvas.addEventListener('mouseleave', stopDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', stopDraw);
    }

    clearCanvas() {
        if (!this.ctx) return;
        const canvas = this.drawingCanvasTarget;
        this.ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    nextDrawChar() {
        this.drawIndex = (this.drawIndex + 1) % this.chars.length;
        this.updateDrawRef();
        this.clearCanvas();
    }

    prevDrawChar() {
        this.drawIndex = (this.drawIndex - 1 + this.chars.length) % this.chars.length;
        this.updateDrawRef();
        this.clearCanvas();
    }

    updateDrawRef() {
        if (!this.hasDrawingRefTarget) return;
        this.drawingRefTarget.textContent = this.chars[this.drawIndex].kana;
        if (this.hasDrawingCounterTarget) {
            this.drawingCounterTarget.textContent = `${this.drawIndex + 1}/${this.chars.length}`;
        }
    }

    // ─── Quiz ───

    generateQuiz() {
        this.quizQuestions = [];
        const pool = [...this.chars];

        // Shuffle pool
        for (let i = pool.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [pool[i], pool[j]] = [pool[j], pool[i]];
        }

        const count = Math.min(this.quizTotal, pool.length);

        for (let i = 0; i < count; i++) {
            const correct = pool[i % pool.length];

            // Generate 3 wrong answers from the rest
            const wrongPool = pool.filter(c => c.romaji !== correct.romaji);
            for (let w = wrongPool.length - 1; w > 0; w--) {
                const j = Math.floor(Math.random() * (w + 1));
                [wrongPool[w], wrongPool[j]] = [wrongPool[j], wrongPool[w]];
            }

            const options = [correct.romaji];
            for (let w = 0; w < Math.min(3, wrongPool.length); w++) {
                options.push(wrongPool[w].romaji);
            }

            // If we still need more options, add some common romaji
            const fallbacks = ['a', 'i', 'u', 'e', 'o', 'ka', 'ki', 'ku', 'ke', 'ko', 'sa', 'shi', 'su', 'se', 'so'];
            while (options.length < 4) {
                const f = fallbacks[Math.floor(Math.random() * fallbacks.length)];
                if (!options.includes(f)) options.push(f);
            }

            // Shuffle options
            for (let w = options.length - 1; w > 0; w--) {
                const j = Math.floor(Math.random() * (w + 1));
                [options[w], options[j]] = [options[j], options[w]];
            }

            this.quizQuestions.push({
                kana: correct.kana,
                correct: correct.romaji,
                options: options,
            });
        }

        this.quizTotal = this.quizQuestions.length;
        this.quizCurrent = 0;
        this.quizCorrect = 0;
    }

    showQuizQuestion() {
        if (!this.hasQuizAreaTarget || this.quizQuestions.length === 0) return;

        if (this.quizCurrent >= this.quizTotal) {
            this.showQuizResult();
            return;
        }

        const q = this.quizQuestions[this.quizCurrent];

        this.quizQuestionTarget.textContent = q.kana;
        this.quizCounterTarget.textContent = `Question ${this.quizCurrent + 1}/${this.quizTotal}`;
        this.quizProgressTarget.style.width = `${((this.quizCurrent) / this.quizTotal) * 100}%`;

        this.quizOptionsTarget.innerHTML = '';
        q.options.forEach(opt => {
            const btn = document.createElement('button');
            btn.className = 'quiz-option mb-2';
            btn.textContent = opt;
            btn.addEventListener('click', () => this.answerQuiz(opt, q.correct, btn));
            this.quizOptionsTarget.appendChild(btn);
        });
    }

    answerQuiz(selected, correct, btn) {
        // Disable all buttons
        const buttons = this.quizOptionsTarget.querySelectorAll('.quiz-option');
        buttons.forEach(b => {
            b.disabled = true;
            if (b.textContent === correct) b.classList.add('correct');
        });

        if (selected === correct) {
            this.quizCorrect++;
            btn.classList.add('correct');
        } else {
            btn.classList.add('wrong');
        }

        // Auto advance after delay
        setTimeout(() => {
            this.quizCurrent++;
            this.showQuizQuestion();
        }, 1000);
    }

    showQuizResult() {
        const score = Math.round((this.quizCorrect / this.quizTotal) * 100);

        this.quizAreaTarget.classList.add('d-none');
        this.quizResultTarget.classList.remove('d-none');
        this.quizScoreTarget.textContent = `${score}%`;
        this.quizScoreTarget.style.color = score >= 80 ? '#198754' : score >= 50 ? '#ffc107' : '#dc3545';

        if (score >= 80) {
            this.quizMessageTarget.textContent = `Excellent ! ${this.quizCorrect}/${this.quizTotal} bonnes reponses. Vous pouvez valider cette lecon.`;
            if (this.hasQuizCompleteBtnTarget && this.isCompletedValue !== 'true') {
                this.quizCompleteBtnTarget.classList.remove('d-none');
                this.quizCompleteBtnTarget.dataset.score = score;
            }
        } else {
            this.quizMessageTarget.textContent = `${this.quizCorrect}/${this.quizTotal} bonnes reponses. Il faut au moins 80% pour valider. Reessayez !`;
        }
    }

    retryQuiz() {
        this.quizAreaTarget.classList.remove('d-none');
        this.quizResultTarget.classList.add('d-none');
        this.generateQuiz();
        this.showQuizQuestion();
    }

    async submitCompletion(e) {
        const btn = e.currentTarget;
        const score = parseInt(btn.dataset.score || '0', 10);

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Sauvegarde...';

        try {
            const response = await fetch(this.completeUrlValue, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ score }),
            });

            const data = await response.json();

            if (data.success) {
                btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Terminee !';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
                this.isCompletedValue = 'true';
            } else {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Marquer comme terminee';
                alert(data.error || 'Erreur lors de la sauvegarde.');
            }
        } catch {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Marquer comme terminee';
            alert('Erreur reseau. Reessayez.');
        }
    }

    async markComplete() {
        const btn = event.currentTarget;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Sauvegarde...';

        try {
            const response = await fetch(this.completeUrlValue, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ score: 100 }),
            });

            const data = await response.json();
            if (data.success) {
                btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Terminee !';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-success');
            }
        } catch {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Marquer comme terminee';
            alert('Erreur reseau. Reessayez.');
        }
    }
}
