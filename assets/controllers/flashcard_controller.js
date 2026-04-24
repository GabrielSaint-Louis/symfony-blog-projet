import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'card',
        'front',
        'back',
        'progress',
        'progressText',
        'setSelector',
        'modeSelector',
    ];

    static values = {
        hiragana: Object,
        katakana: Object,
        mode: { type: String, default: 'hiragana' },
        set: { type: String, default: 'basic' },
    };

    connect() {
        this.currentIndex = 0;
        this.flipped = false;
        this._buildDeck();
        this._showCard();
        this._bindKeyboard();
    }

    disconnect() {
        if (this._keyHandler) {
            document.removeEventListener('keydown', this._keyHandler);
        }
    }

    _bindKeyboard() {
        this._keyHandler = (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            switch (e.key) {
                case ' ':
                    e.preventDefault();
                    this.flip();
                    break;
                case 'ArrowRight':
                    e.preventDefault();
                    this.next();
                    break;
                case 'ArrowLeft':
                    e.preventDefault();
                    this.previous();
                    break;
            }
        };
        document.addEventListener('keydown', this._keyHandler);
    }

    _buildDeck() {
        const data = this.modeValue === 'hiragana' ? this.hiraganaValue : this.katakanaValue;
        if (this.setValue === 'all') {
            this.deck = [];
            for (const key of Object.keys(data)) {
                this.deck.push(...data[key]);
            }
        } else {
            this.deck = data[this.setValue] || [];
        }
        this.currentIndex = 0;
        this.flipped = false;
    }

    flip() {
        this.flipped = !this.flipped;
        if (this.hasCardTarget) {
            this.cardTarget.classList.toggle('flipped', this.flipped);
        }
    }

    next() {
        if (this.deck.length === 0) return;
        this.currentIndex = (this.currentIndex + 1) % this.deck.length;
        this.flipped = false;
        this._showCard();
    }

    previous() {
        if (this.deck.length === 0) return;
        this.currentIndex = (this.currentIndex - 1 + this.deck.length) % this.deck.length;
        this.flipped = false;
        this._showCard();
    }

    shuffle() {
        for (let i = this.deck.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [this.deck[i], this.deck[j]] = [this.deck[j], this.deck[i]];
        }
        this.currentIndex = 0;
        this.flipped = false;
        this._showCard();
    }

    changeMode(event) {
        this.modeValue = event.currentTarget.value;
        // Update button active states
        this.modeSelectorTargets.forEach(btn => {
            btn.classList.toggle('active', btn.value === this.modeValue);
        });
        this._buildDeck();
        this._showCard();
    }

    changeSet(event) {
        this.setValue = event.currentTarget.value;
        // Update button active states
        this.setSelectorTargets.forEach(btn => {
            btn.classList.toggle('active', btn.value === this.setValue);
        });
        this._buildDeck();
        this._showCard();
    }

    _showCard() {
        if (this.deck.length === 0) {
            this.frontTarget.textContent = '?';
            this.backTarget.textContent = '-';
            this._updateProgress();
            return;
        }

        const kana = this.deck[this.currentIndex];
        this.frontTarget.textContent = kana.kana;
        this.backTarget.textContent = kana.romaji;

        if (this.hasCardTarget) {
            this.cardTarget.classList.remove('flipped');
        }

        this._updateProgress();
    }

    _updateProgress() {
        if (this.hasProgressTarget) {
            const pct = this.deck.length > 0 ? ((this.currentIndex + 1) / this.deck.length) * 100 : 0;
            this.progressTarget.style.width = `${pct}%`;
        }
        if (this.hasProgressTextTarget) {
            this.progressTextTarget.textContent = this.deck.length > 0
                ? `${this.currentIndex + 1} / ${this.deck.length}`
                : '0 / 0';
        }
    }
}
