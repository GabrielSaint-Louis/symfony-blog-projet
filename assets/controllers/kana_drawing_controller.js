import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'canvas',
        'referenceChar',
        'referenceRomaji',
        'progressText',
        'modeSelector',
        'setSelector',
        'brushSize',
        'guideToggle',
    ];

    static values = {
        hiragana: Object,
        katakana: Object,
        mode: { type: String, default: 'hiragana' },
        set: { type: String, default: 'basic' },
        showGuide: { type: Boolean, default: false },
    };

    connect() {
        this.currentIndex = 0;
        this.isDrawing = false;
        this.strokes = [];
        this.currentStroke = [];
        this.brushColor = getComputedStyle(document.documentElement).getPropertyValue('--text-color').trim() || '#333';

        this._buildDeck();
        this._setupCanvas();
        this._showChar();
        this._bindKeyboard();
    }

    disconnect() {
        if (this._keyHandler) {
            document.removeEventListener('keydown', this._keyHandler);
        }
        if (this._resizeHandler) {
            window.removeEventListener('resize', this._resizeHandler);
        }
    }

    _bindKeyboard() {
        this._keyHandler = (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            switch (e.key) {
                case 'ArrowRight':
                    e.preventDefault();
                    this.nextChar();
                    break;
                case 'ArrowLeft':
                    e.preventDefault();
                    this.prevChar();
                    break;
                case 'z':
                    if (e.ctrlKey || e.metaKey) {
                        e.preventDefault();
                        this.undo();
                    }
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
    }

    _setupCanvas() {
        const canvas = this.canvasTarget;
        this.ctx = canvas.getContext('2d');

        this._resizeCanvas();
        this._resizeHandler = () => this._resizeCanvas();
        window.addEventListener('resize', this._resizeHandler);

        // Mouse events
        canvas.addEventListener('mousedown', (e) => this._startDraw(e));
        canvas.addEventListener('mousemove', (e) => this._draw(e));
        canvas.addEventListener('mouseup', () => this._endDraw());
        canvas.addEventListener('mouseleave', () => this._endDraw());

        // Touch events
        canvas.addEventListener('touchstart', (e) => {
            e.preventDefault();
            this._startDraw(this._touchToMouse(e));
        }, { passive: false });
        canvas.addEventListener('touchmove', (e) => {
            e.preventDefault();
            this._draw(this._touchToMouse(e));
        }, { passive: false });
        canvas.addEventListener('touchend', (e) => {
            e.preventDefault();
            this._endDraw();
        }, { passive: false });
    }

    _resizeCanvas() {
        const container = this.canvasTarget.parentElement;
        const size = Math.min(container.clientWidth, 400);
        this.canvasTarget.width = size;
        this.canvasTarget.height = size;
        this._redraw();
    }

    _touchToMouse(e) {
        const touch = e.touches[0];
        const rect = this.canvasTarget.getBoundingClientRect();
        return {
            clientX: touch.clientX,
            clientY: touch.clientY,
            offsetX: touch.clientX - rect.left,
            offsetY: touch.clientY - rect.top,
        };
    }

    _getPos(e) {
        const rect = this.canvasTarget.getBoundingClientRect();
        const scaleX = this.canvasTarget.width / rect.width;
        const scaleY = this.canvasTarget.height / rect.height;
        return {
            x: (e.clientX - rect.left) * scaleX,
            y: (e.clientY - rect.top) * scaleY,
        };
    }

    _startDraw(e) {
        this.isDrawing = true;
        this.currentStroke = [];
        const pos = this._getPos(e);
        this.currentStroke.push(pos);
        this.ctx.beginPath();
        this.ctx.moveTo(pos.x, pos.y);
    }

    _draw(e) {
        if (!this.isDrawing) return;
        const pos = this._getPos(e);
        this.currentStroke.push(pos);

        const size = this.hasBrushSizeTarget ? parseInt(this.brushSizeTarget.value) : 4;
        this.ctx.lineWidth = size;
        this.ctx.strokeStyle = this.brushColor;
        this.ctx.lineCap = 'round';
        this.ctx.lineJoin = 'round';
        this.ctx.lineTo(pos.x, pos.y);
        this.ctx.stroke();
    }

    _endDraw() {
        if (this.isDrawing && this.currentStroke.length > 0) {
            const size = this.hasBrushSizeTarget ? parseInt(this.brushSizeTarget.value) : 4;
            this.strokes.push({ points: [...this.currentStroke], size });
        }
        this.isDrawing = false;
    }

    clear() {
        this.strokes = [];
        this._redraw();
    }

    undo() {
        this.strokes.pop();
        this._redraw();
    }

    toggleGuide() {
        this.showGuideValue = !this.showGuideValue;
        if (this.hasGuideToggleTarget) {
            this.guideToggleTarget.classList.toggle('active', this.showGuideValue);
        }
        this._redraw();
    }

    nextChar() {
        if (this.deck.length === 0) return;
        this.currentIndex = (this.currentIndex + 1) % this.deck.length;
        this.strokes = [];
        this._showChar();
        this._redraw();
    }

    prevChar() {
        if (this.deck.length === 0) return;
        this.currentIndex = (this.currentIndex - 1 + this.deck.length) % this.deck.length;
        this.strokes = [];
        this._showChar();
        this._redraw();
    }

    changeMode(event) {
        this.modeValue = event.currentTarget.value;
        this.modeSelectorTargets.forEach(btn => {
            btn.classList.toggle('active', btn.value === this.modeValue);
        });
        this._buildDeck();
        this.strokes = [];
        this._showChar();
        this._redraw();
    }

    changeSet(event) {
        this.setValue = event.currentTarget.value;
        this.setSelectorTargets.forEach(btn => {
            btn.classList.toggle('active', btn.value === this.setValue);
        });
        this._buildDeck();
        this.strokes = [];
        this._showChar();
        this._redraw();
    }

    _showChar() {
        if (this.deck.length === 0) {
            this.referenceCharTarget.textContent = '?';
            this.referenceRomajiTarget.textContent = '';
            return;
        }

        const kana = this.deck[this.currentIndex];
        this.referenceCharTarget.textContent = kana.kana;
        this.referenceRomajiTarget.textContent = kana.romaji;

        if (this.hasProgressTextTarget) {
            this.progressTextTarget.textContent = `${this.currentIndex + 1} / ${this.deck.length}`;
        }
    }

    _redraw() {
        const w = this.canvasTarget.width;
        const h = this.canvasTarget.height;
        this.ctx.clearRect(0, 0, w, h);

        // Draw guide grid
        this.ctx.save();
        this.ctx.strokeStyle = '#e0e0e0';
        this.ctx.lineWidth = 1;
        this.ctx.setLineDash([5, 5]);
        // Horizontal center
        this.ctx.beginPath();
        this.ctx.moveTo(0, h / 2);
        this.ctx.lineTo(w, h / 2);
        this.ctx.stroke();
        // Vertical center
        this.ctx.beginPath();
        this.ctx.moveTo(w / 2, 0);
        this.ctx.lineTo(w / 2, h);
        this.ctx.stroke();
        this.ctx.setLineDash([]);
        this.ctx.restore();

        // Draw guide character
        if (this.showGuideValue && this.deck.length > 0) {
            const char = this.deck[this.currentIndex].kana;
            this.ctx.save();
            this.ctx.globalAlpha = 0.08;
            this.ctx.font = `${w * 0.7}px serif`;
            this.ctx.textAlign = 'center';
            this.ctx.textBaseline = 'middle';
            this.ctx.fillStyle = '#666';
            this.ctx.fillText(char, w / 2, h / 2);
            this.ctx.restore();
        }

        // Redraw strokes
        for (const stroke of this.strokes) {
            if (stroke.points.length === 0) continue;
            this.ctx.beginPath();
            this.ctx.moveTo(stroke.points[0].x, stroke.points[0].y);
            for (let i = 1; i < stroke.points.length; i++) {
                this.ctx.lineTo(stroke.points[i].x, stroke.points[i].y);
            }
            this.ctx.lineWidth = stroke.size;
            this.ctx.strokeStyle = this.brushColor;
            this.ctx.lineCap = 'round';
            this.ctx.lineJoin = 'round';
            this.ctx.stroke();
        }
    }
}
