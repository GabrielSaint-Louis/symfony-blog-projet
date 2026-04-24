import { Controller } from '@hotwired/stimulus';

const initialFS = {
    "about.txt": "Je m'appelle Gabriel Saint-Louis et je suis actuellement Apprenti Tech Lead chez Axone Conseils.",
    "exploitmedaddy": "Indice: exploitmedaddy [word]",
    "games": {
        "snake": "",
        "tictactoe": "",
        "2048": "",
    },
};

export default class extends Controller {
    static targets = ["input", "output", "prompt"];

    connect() {
        this.fs = initialFS;
        this.cwd = []; // Current working directory as array of strings
        this.commandHistory = [];
        this.historyIndex = null;
        this.focusInput();
    }

    focusInput() {
        this.inputTarget.focus();
    }

    handleGlobalKeydown(event) {
        // Focus input on any key press unless a special key
        if (!event.ctrlKey && !event.altKey && !event.metaKey && event.key.length === 1) {
            this.inputTarget.focus();
        }
    }

    handleInput(event) {
        // If a game overlay is open, do NOT capture arrow keys or Enter for the terminal
        if (document.querySelector('.game-overlay:not(.d-none)')) {
            return;
        }

        if (event.key === 'Enter') {
            const command = this.inputTarget.value.trim();
            this.processCommand(command);
            if (command !== '') {
                this.commandHistory.push(command);
            }
            this.historyIndex = null;
            this.inputTarget.value = '';
            this.scrollToBottom();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (this.commandHistory.length === 0) return;
            let idx = this.historyIndex === null ? this.commandHistory.length - 1 : this.historyIndex - 1;
            if (idx < 0) idx = 0;
            this.inputTarget.value = this.commandHistory[idx];
            this.historyIndex = idx;
        } else if (event.key === 'ArrowDown') {
            event.preventDefault();
            if (this.commandHistory.length === 0 || this.historyIndex === null) return;
            let idx = this.historyIndex + 1;
            if (idx >= this.commandHistory.length) {
                this.inputTarget.value = '';
                this.historyIndex = null;
            } else {
                this.inputTarget.value = this.commandHistory[idx];
                this.historyIndex = idx;
            }
        } else if (event.key === 'Tab') {
            event.preventDefault();
            this.handleAutocomplete();
        }
    }

    processCommand(cmd) {
        if (!cmd) return;

        // Add command line to output
        const path = this.cwd.length === 0 ? "~" : "~/" + this.cwd.join("/");
        const promptHtml = `<div class="entry">
            <span class="user">user@gabriel-saintlouis.com</span>:<span class="text-blue-400">${path}</span>$ ${cmd}
        </div>`;
        this.outputTarget.insertAdjacentHTML('beforeend', promptHtml);

        if (cmd === 'clear') {
            this.outputTarget.innerHTML = '';
            return;
        }

        const args = cmd.split(' ').filter(Boolean);
        const command = args[0];
        const currentDir = this.getDir(this.cwd);

        let response = '';

        switch (command) {
            case 'help':
                response = `
                    <div>Available commands:</div>
                    <div>ls : list files and directories</div>
                    <div>cd &lt;dir&gt; : change directory</div>
                    <div>cat &lt;file&gt; : read file</div>
                    <div>clear : clear terminal</div>
                    <div>home : go back to homepage</div>
                    <div>snake : play Snake</div>
                    <div>tictactoe : play Tic-Tac-Toe</div>
                    <div>2048 : play 2048</div>
                `;
                break;
            case 'ls':
                if (typeof currentDir !== 'object') {
                    response = `<span class="text-red-400">Error: invalid directory.</span>`;
                } else {
                    const files = Object.keys(currentDir);
                    response = files.map(f =>
                        typeof currentDir[f] === 'object'
                            ? `<span class="text-blue-400">${f}</span>`
                            : f
                    ).join('  ');
                }
                break;
            case 'cd':
                if (args.length < 2) {
                    response = `<span class="text-red-400">Usage: cd &lt;directory&gt;</span>`;
                } else if (args[1] === '..') {
                    if (this.cwd.length > 0) {
                        this.cwd.pop();
                        this.updatePrompt();
                    } else {
                        response = `<span class="text-red-400">Already at root.</span>`;
                    }
                } else {
                    if (currentDir[args[1]] && typeof currentDir[args[1]] === 'object') {
                        this.cwd.push(args[1]);
                        this.updatePrompt();
                    } else {
                        response = `<span class="text-red-400">Directory not found: ${args[1]}</span>`;
                    }
                }
                break;
            case 'cat':
                if (args.length < 2) {
                    response = `<span class="text-red-400">Usage: cat &lt;file&gt;</span>`;
                } else if (currentDir[args[1]] && typeof currentDir[args[1]] === 'string') {
                    if (args[1].includes('snake') || args[1].includes('tic') || args[1] === '2048') {
                        response = `<span class="text-yellow-300">It's a binary file (game). Type the name to run it.</span>`;
                    } else {
                        response = currentDir[args[1]];
                    }
                } else {
                    response = `<span class="text-red-400">File not found: ${args[1]}</span>`;
                }
                break;
            case 'snake':
                this.launchGame('snake-game');
                break;
            case 'tictactoe':
                this.launchGame('tictactoe-game');
                break;
            case '2048':
                this.launchGame('game2048');
                break;
            case 'exploitmedaddy':
                // Reconstruct the full argument string (everything after "exploitmedaddy")
                const fullArg = args.slice(1).join(' ');
                if (fullArg.length > 40) {
                    this.launchWheel();
                } else {
                    response = "T'es pas si loin...";
                }
                break;
            case 'home':
                window.location.href = '/';
                break;
            default:
                response = `<span class="text-red-400">Command not found: ${command}</span>`;
        }

        if (response) {
            this.outputTarget.insertAdjacentHTML('beforeend', `<div class="entry">${response}</div>`);
        }

    }

    getDir(pathArray) {
        let dir = this.fs;
        for (const p of pathArray) {
            dir = dir[p];
        }
        return dir;
    }

    updatePrompt() {
        const path = this.cwd.length === 0 ? "~" : "~/" + this.cwd.join("/");
        this.promptTarget.innerHTML = `<span class="user">user@gabriel-saintlouis.com</span>:<span class="text-blue-400">${path}</span>$`;
    }

    handleAutocomplete() {
        const val = this.inputTarget.value.trim();
        if (!val) return;
        const args = val.split(" ");

        // Autocomplete command
        if (args.length === 1) {
            const commands = ["ls", "cd", "cat", "clear", "help", "home", "snake", "tictactoe", "2048", "exploitmedaddy"];
            const matches = commands.filter(c => c.startsWith(args[0]));
            if (matches.length === 1) {
                this.inputTarget.value = matches[0] + " ";
            }
            return;
        }

        // Autocomplete path
        const currentDir = this.getDir(this.cwd);
        const files = Object.keys(currentDir);
        const partial = args[args.length - 1];
        const matches = files.filter(f => f.startsWith(partial));
        if (matches.length === 1) {
            args[args.length - 1] = matches[0];
            this.inputTarget.value = args.join(" ");
        }
    }

    scrollToBottom() {
        this.element.scrollTop = this.element.scrollHeight;
        window.scrollTo(0, document.body.scrollHeight);
    }

    launchGame(elementId) {
        const gameEl = document.getElementById(elementId);
        if (gameEl) {
            gameEl.classList.remove('d-none');
            // Dispatch start event if snake
            if (elementId === 'snake-game') {
                // Using Stimulus dispatching might be tricky across controllers without outlet
                // So we'll trust the user to click start, or we can trigger a click on start btn
                // gameEl.querySelector('[data-action="click->snake#start"]')?.click();
            }
        }
    }

    closeGame(event) {
        const overlay = event.target.closest('.game-overlay');
        if (overlay) {
            overlay.classList.add('d-none');
            // Reset Surprise Game
            if (overlay.id === 'wheel-game') {
                const textDiv = document.getElementById('surprise-text');
                if (textDiv) textDiv.innerText = '';
                // Stop confetti if running
                if (this.confettiInterval) clearInterval(this.confettiInterval);
                const cvs = document.getElementById('confetti-canvas');
                if (cvs) {
                    const ctx = cvs.getContext('2d');
                    ctx.clearRect(0, 0, cvs.width, cvs.height);
                }
            }
            // Focus back on input when game closes
            this.focusInput();
        }
    }

    launchWheel() {
        const gameEl = document.getElementById('wheel-game');
        if (gameEl) {
            gameEl.classList.remove('d-none');
            const spinBtn = document.getElementById('wheel-spin-btn');
            const textDiv = document.getElementById('surprise-text');
            const canvas = document.getElementById('confetti-canvas');

            // Resize canvas
            canvas.width = gameEl.clientWidth;
            canvas.height = gameEl.clientHeight;

            const texts = ["Un iPhone 16 ?", "Une PS5 ?", "10 000€ ?", "Un voyage ?", "La paix dans le monde ?", "Une Tesla ?"];

            // Remove old listener
            const newBtn = spinBtn.cloneNode(true);
            spinBtn.parentNode.replaceChild(newBtn, spinBtn);

            newBtn.addEventListener('click', async () => {
                newBtn.disabled = true;
                textDiv.innerText = "Recherche...";

                // Cycle through texts
                for (const text of texts) {
                    textDiv.style.opacity = 0;
                    await new Promise(r => setTimeout(r, 200));
                    textDiv.innerText = text;
                    textDiv.style.opacity = 1;
                    await new Promise(r => setTimeout(r, 800)); // Visible for 800ms
                }

                // Final Reveal
                textDiv.style.opacity = 0;
                await new Promise(r => setTimeout(r, 200));
                textDiv.innerText = "RIEN DU TOUT !";
                textDiv.className = "text-red-400 fw-bold mb-4"; // Change color to red
                textDiv.style.transform = "scale(1.5)";
                textDiv.style.opacity = 1;

                this.startConfetti(canvas);
                newBtn.disabled = false;
            });
        }
    }

    startConfetti(canvas) {
        const ctx = canvas.getContext('2d');
        const particles = [];
        const colors = ['#f00', '#0f0', '#00f', '#ff0', '#0ff', '#f0f'];

        for (let i = 0; i < 100; i++) {
            particles.push({
                x: canvas.width / 2,
                y: canvas.height / 2,
                vx: (Math.random() - 0.5) * 10,
                vy: (Math.random() - 0.5) * 10,
                color: colors[Math.floor(Math.random() * colors.length)],
                size: Math.random() * 5 + 2
            });
        }

        if (this.confettiInterval) clearInterval(this.confettiInterval);

        this.confettiInterval = setInterval(() => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach((p, index) => {
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.2; // Gravity

                ctx.fillStyle = p.color;
                ctx.fillRect(p.x, p.y, p.size, p.size);

                // Remove off-screen particles
                if (p.y > canvas.height) particles.splice(index, 1);
            });

            if (particles.length === 0) clearInterval(this.confettiInterval);
        }, 20);
    }
}
