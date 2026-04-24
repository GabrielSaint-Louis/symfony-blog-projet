import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["grid", "status", "level"];

    connect() {
        this.reset();
    }

    reset() {
        this.board = Array(9).fill(null);
        this.xIsNext = true;
        this.winner = null;
        this.renderBoard();
        this.updateStatus();
    }

    renderBoard() {
        this.gridTarget.innerHTML = '';
        this.board.forEach((cell, index) => {
            const cellDiv = document.createElement('div');
            cellDiv.className = `tictactoe-cell ${cell ? 'disabled' : ''}`;
            cellDiv.innerText = cell || '';
            cellDiv.dataset.index = index;
            cellDiv.addEventListener('click', () => this.handleClick(index));
            this.gridTarget.appendChild(cellDiv);
        });
    }

    handleClick(index) {
        if (this.board[index] || this.winner || !this.xIsNext) return;

        this.makeMove(index, 'X');

        if (!this.winner && !this.isDraw()) {
            this.xIsNext = false;
            this.updateStatus();
            setTimeout(() => this.makeAiMove(), 500);
        }
    }

    makeMove(index, player) {
        this.board[index] = player;
        this.renderBoard();
        this.checkWinner();
        this.updateStatus();
    }

    makeAiMove() {
        if (this.winner || this.isDraw()) return;

        const level = this.levelTarget.value;
        let move;

        if (level === 'easy') {
            move = this.getRandomMove();
        } else if (level === 'medium') {
            // 50% chance of random, 50% best
            move = Math.random() < 0.5 ? this.getRandomMove() : this.getBestMove();
        } else {
            move = this.getBestMove();
        }

        if (move !== -1) {
            this.makeMove(move, 'O');
            this.xIsNext = true;
            this.updateStatus();
        }
    }

    getRandomMove() {
        const available = this.board.map((v, i) => v === null ? i : null).filter(v => v !== null);
        if (available.length === 0) return -1;
        return available[Math.floor(Math.random() * available.length)];
    }

    getBestMove() {
        // Simple Minimax
        return this.minimax(this.board, 'O').index;
    }

    minimax(newBoard, player) {
        const availSpots = newBoard.map((v, i) => v === null ? i : null).filter(v => v !== null);

        if (this.checkWin(newBoard, 'X')) return { score: -10 };
        if (this.checkWin(newBoard, 'O')) return { score: 10 };
        if (availSpots.length === 0) return { score: 0 };

        const moves = [];

        for (let i = 0; i < availSpots.length; i++) {
            const move = {};
            move.index = availSpots[i];
            newBoard[availSpots[i]] = player;

            if (player === 'O') {
                const result = this.minimax(newBoard, 'X');
                move.score = result.score;
            } else {
                const result = this.minimax(newBoard, 'O');
                move.score = result.score;
            }

            newBoard[availSpots[i]] = null;
            moves.push(move);
        }

        let bestMove;
        if (player === 'O') {
            let bestScore = -10000;
            for (let i = 0; i < moves.length; i++) {
                if (moves[i].score > bestScore) {
                    bestScore = moves[i].score;
                    bestMove = i;
                }
            }
        } else {
            let bestScore = 10000;
            for (let i = 0; i < moves.length; i++) {
                if (moves[i].score < bestScore) {
                    bestScore = moves[i].score;
                    bestMove = i;
                }
            }
        }

        return moves[bestMove];
    }

    checkWin(board, player) {
        const winningCombos = [
            [0, 1, 2], [3, 4, 5], [6, 7, 8],
            [0, 3, 6], [1, 4, 7], [2, 5, 8],
            [0, 4, 8], [2, 4, 6]
        ];
        return winningCombos.some(combination => {
            return combination.every(index => board[index] === player);
        });
    }

    checkWinner() {
        if (this.checkWin(this.board, 'X')) this.winner = 'X';
        else if (this.checkWin(this.board, 'O')) this.winner = 'O';
        else if (this.isDraw()) this.winner = 'draw';
    }

    isDraw() {
        return !this.board.includes(null) && !this.winner;
    }

    updateStatus() {
        if (this.winner) {
            if (this.winner === 'draw') {
                this.statusTarget.innerText = "It's a draw!";
                this.statusTarget.className = "game-info text-yellow-300";
            } else {
                this.statusTarget.innerText = `Winner: ${this.winner}`;
                this.statusTarget.className = this.winner === 'X' ? "game-info text-green-400" : "game-info text-red-400";
            }
        } else {
            this.statusTarget.innerText = `Turn: ${this.xIsNext ? 'Player (X)' : 'AI (O)'}`;
            this.statusTarget.className = "game-info text-blue-400";
        }
    }
}
