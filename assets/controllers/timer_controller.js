import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['display'];
    static values = {
        autoStart: { type: Boolean, default: false },
    };

    connect() {
        this.elapsed = 0;
        this.running = false;
        this.intervalId = null;
        this._updateDisplay();

        if (this.autoStartValue) {
            this.start();
        }
    }

    disconnect() {
        this.stop();
    }

    start() {
        if (this.running) return;
        this.running = true;
        this.startTime = Date.now() - this.elapsed;
        this.intervalId = setInterval(() => {
            this.elapsed = Date.now() - this.startTime;
            this._updateDisplay();
        }, 100);
    }

    stop() {
        if (!this.running) return;
        this.running = false;
        if (this.intervalId) {
            clearInterval(this.intervalId);
            this.intervalId = null;
        }
        this.elapsed = Date.now() - this.startTime;
        this._updateDisplay();
    }

    reset() {
        this.stop();
        this.elapsed = 0;
        this._updateDisplay();
    }

    getElapsed() {
        return this.elapsed;
    }

    getFormattedTime() {
        return this._format(this.elapsed);
    }

    _updateDisplay() {
        if (this.hasDisplayTarget) {
            this.displayTarget.textContent = this._format(this.elapsed);
        }
    }

    _format(ms) {
        const totalSeconds = Math.floor(ms / 1000);
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        const tenths = Math.floor((ms % 1000) / 100);
        const mm = String(minutes).padStart(2, '0');
        const ss = String(seconds).padStart(2, '0');
        return `${mm}:${ss}.${tenths}`;
    }
}
