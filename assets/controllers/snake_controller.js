import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["canvas", "score"];

    connect() {
        this.canvas = this.canvasTarget;
        this.ctx = this.canvas.getContext('2d');
        this.gridSize = 20;
        this.tileCount = this.canvas.width / this.gridSize; // 320 / 20 = 16
        this.reset();

        // Key binding wrapper to handle 'this' context and removal
        this.handleKeydown = this.handleKeydown.bind(this);
    }

    start() {
        if (this.running) return;
        this.running = true;
        this.score = 0;
        this.scoreTarget.innerText = this.score;
        this.snake = [{ x: 10, y: 10 }];
        this.velocity = { x: 1, y: 0 };
        this.food = this.getRandomFood();

        window.addEventListener('keydown', this.handleKeydown);
        this.gameLoop = setInterval(() => this.update(), 1000 / 10); // 10 FPS
    }

    reset() {
        clearInterval(this.gameLoop);
        this.running = false;
        this.score = 0;
        this.scoreTarget.innerText = this.score;
        this.ctx.fillStyle = 'black';
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
        this.ctx.fillStyle = 'white';
        this.ctx.font = "20px monospace";
        this.ctx.fillText("Press Start", 100, 160);
        window.removeEventListener('keydown', this.handleKeydown);
    }

    handleKeydown(evt) {
        if (this.element.closest('.d-none')) return;
        switch (evt.keyCode) {
            case 37: // Left
                if (this.velocity.x !== 1) this.velocity = { x: -1, y: 0 };
                break;
            case 38: // Up
                if (this.velocity.y !== 1) this.velocity = { x: 0, y: -1 };
                break;
            case 39: // Right
                if (this.velocity.x !== -1) this.velocity = { x: 1, y: 0 };
                break;
            case 40: // Down
                if (this.velocity.y !== -1) this.velocity = { x: 0, y: 1 };
                break;
        }
    }

    update() {
        // Move
        const head = {
            x: this.snake[0].x + this.velocity.x,
            y: this.snake[0].y + this.velocity.y
        };

        // Wrap around logic or Game Over?
        // Let's do simple Game Over on wall hit
        if (head.x < 0 || head.x >= this.tileCount || head.y < 0 || head.y >= this.tileCount) {
            this.gameOver();
            return;
        }

        // Self collision
        for (let i = 0; i < this.snake.length; i++) {
            if (head.x === this.snake[i].x && head.y === this.snake[i].y) {
                this.gameOver();
                return;
            }
        }

        this.snake.unshift(head);

        // Eat Food
        if (head.x === this.food.x && head.y === this.food.y) {
            this.score++;
            this.scoreTarget.innerText = this.score;
            this.food = this.getRandomFood();
        } else {
            this.snake.pop();
        }

        this.draw();
    }

    draw() {
        // Clear
        this.ctx.fillStyle = 'black';
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);

        // Snake
        this.ctx.fillStyle = 'lime';
        for (let i = 0; i < this.snake.length; i++) {
            this.ctx.fillRect(this.snake[i].x * this.gridSize, this.snake[i].y * this.gridSize, this.gridSize - 2, this.gridSize - 2);
        }

        // Food
        this.ctx.fillStyle = 'red';
        this.ctx.fillRect(this.food.x * this.gridSize, this.food.y * this.gridSize, this.gridSize - 2, this.gridSize - 2);
    }

    getRandomFood() {
        return {
            x: Math.floor(Math.random() * this.tileCount),
            y: Math.floor(Math.random() * this.tileCount)
        };
    }

    gameOver() {
        clearInterval(this.gameLoop);
        this.running = false;
        this.ctx.fillStyle = 'white';
        this.ctx.font = "30px monospace";
        this.ctx.fillText("Game Over", 80, 160);
    }

    disconnect() {
        clearInterval(this.gameLoop);
        window.removeEventListener('keydown', this.handleKeydown);
    }
}
