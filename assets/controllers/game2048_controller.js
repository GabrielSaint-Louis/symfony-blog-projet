import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["grid", "score"];

    connect() {
        this.size = 4;
        this.reset();
        this.handleKeydown = this.handleKeydown.bind(this);
        window.addEventListener('keydown', this.handleKeydown);
    }

    disconnect() {
        window.removeEventListener('keydown', this.handleKeydown);
    }

    reset() {
        this.grid = Array(this.size).fill(null).map(() => Array(this.size).fill(0));
        this.score = 0;
        this.gameOver = false;
        this.won = false;
        this.addRandomTile();
        this.addRandomTile();
        this.render();
    }

    handleKeydown(event) {
        if (this.element.closest('.d-none')) return; // Don't handle if hidden
        if (this.gameOver) return;

        let moved = false;
        switch (event.key) {
            case 'ArrowUp': moved = this.moveUp(); break;
            case 'ArrowDown': moved = this.moveDown(); break;
            case 'ArrowLeft': moved = this.moveLeft(); break;
            case 'ArrowRight': moved = this.moveRight(); break;
        }

        if (moved) {
            this.addRandomTile();
            this.render();
            if (this.checkGameOver()) {
                this.gameOver = true;
                alert("Game Over!");
            }
        }
    }

    addRandomTile() {
        const available = [];
        for (let r = 0; r < this.size; r++) {
            for (let c = 0; c < this.size; c++) {
                if (this.grid[r][c] === 0) available.push({ r, c });
            }
        }
        if (available.length > 0) {
            const { r, c } = available[Math.floor(Math.random() * available.length)];
            this.grid[r][c] = Math.random() < 0.9 ? 2 : 4;
        }
    }

    render() {
        this.gridTarget.innerHTML = '';
        this.scoreTarget.innerText = this.score;

        for (let r = 0; r < this.size; r++) {
            for (let c = 0; c < this.size; c++) {
                const val = this.grid[r][c];
                const cell = document.createElement('div');
                cell.className = 'cell-2048';
                cell.innerText = val > 0 ? val : '';
                if (val > 0) {
                    // Simple colors based on value
                    const intensity = Math.min(255, 100 + (Math.log2(val) * 20));
                    cell.style.backgroundColor = `rgb(${intensity}, ${200}, 100)`;
                    cell.style.color = val > 4 ? 'white' : '#776e65';
                }
                this.gridTarget.appendChild(cell);
            }
        }
    }

    moveLeft() {
        let moved = false;
        for (let r = 0; r < this.size; r++) {
            const row = this.grid[r].filter(val => val);
            const newRow = [];
            while (row.length > 0) {
                if (row.length > 1 && row[0] === row[1]) {
                    newRow.push(row[0] * 2);
                    this.score += row[0] * 2;
                    row.shift();
                    row.shift();
                } else {
                    newRow.push(row[0]);
                    row.shift();
                }
            }
            while (newRow.length < this.size) newRow.push(0);
            if (newRow.join(',') !== this.grid[r].join(',')) moved = true;
            this.grid[r] = newRow;
        }
        return moved;
    }

    moveRight() {
        let moved = false;
        for (let r = 0; r < this.size; r++) {
            const row = this.grid[r].filter(val => val);
            const newRow = [];
            while (row.length > 0) {
                if (row.length > 1 && row[row.length - 1] === row[row.length - 2]) {
                    newRow.unshift(row[row.length - 1] * 2);
                    this.score += row[row.length - 1] * 2;
                    row.pop();
                    row.pop();
                } else {
                    newRow.unshift(row.pop());
                }
            }
            while (newRow.length < this.size) newRow.unshift(0);
            if (newRow.join(',') !== this.grid[r].join(',')) moved = true;
            this.grid[r] = newRow;
        }
        return moved;
    }

    moveUp() {
        let moved = false;
        for (let c = 0; c < this.size; c++) {
            const col = [];
            for (let r = 0; r < this.size; r++) col.push(this.grid[r][c]);
            const filtered = col.filter(val => val);
            const newCol = [];
            while (filtered.length > 0) {
                if (filtered.length > 1 && filtered[0] === filtered[1]) {
                    newCol.push(filtered[0] * 2);
                    this.score += filtered[0] * 2;
                    filtered.shift();
                    filtered.shift();
                } else {
                    newCol.push(filtered[0]);
                    filtered.shift();
                }
            }
            while (newCol.length < this.size) newCol.push(0);

            for (let r = 0; r < this.size; r++) {
                if (this.grid[r][c] !== newCol[r]) moved = true;
                this.grid[r][c] = newCol[r];
            }
        }
        return moved;
    }

    moveDown() {
        let moved = false;
        for (let c = 0; c < this.size; c++) {
            const col = [];
            for (let r = 0; r < this.size; r++) col.push(this.grid[r][c]);
            const filtered = col.filter(val => val);
            const newCol = [];
            while (filtered.length > 0) {
                if (filtered.length > 1 && filtered[filtered.length - 1] === filtered[filtered.length - 2]) {
                    newCol.unshift(filtered[filtered.length - 1] * 2);
                    this.score += filtered[filtered.length - 1] * 2;
                    filtered.pop();
                    filtered.pop();
                } else {
                    newCol.unshift(filtered.pop());
                }
            }
            while (newCol.length < this.size) newCol.unshift(0);

            for (let r = 0; r < this.size; r++) {
                if (this.grid[r][c] !== newCol[r]) moved = true;
                this.grid[r][c] = newCol[r];
            }
        }
        return moved;
    }

    checkGameOver() {
        for (let r = 0; r < this.size; r++) {
            for (let c = 0; c < this.size; c++) {
                if (this.grid[r][c] === 0) return false;
                if (r < this.size - 1 && this.grid[r][c] === this.grid[r + 1][c]) return false;
                if (c < this.size - 1 && this.grid[r][c] === this.grid[r][c + 1]) return false;
            }
        }
        return true;
    }
}
