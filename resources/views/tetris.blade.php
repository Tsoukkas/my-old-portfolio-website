@extends('layouts.app')

@section('title', 'Tetris Game')

@section('content')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden !important;
        }
        body {
            background: #121a22;
            font-family: 'Fira Mono', 'Consolas', monospace;
            color: #d0f9c1;
            min-height: 100vh;
        }
        .bg-overlay::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(10, 20, 30, 0.8);
            z-index: 0;
            pointer-events: none;
        }
        .neon {
            color: #00ffae;
            text-shadow: 0 0 8px #00ffae88;
        }
        .neon-border {
            border-color: #00ffae !important;
            box-shadow: 0 0 10px #00ffae77;
        }
        .glass {
            background: rgba(20, 40, 50, 0.7);
            backdrop-filter: blur(2px);
        }
        .tetris-main {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100vw;
            position: relative;
            z-index: 1;
        }
        #tetris-canvas {
            background: #000;
            border-radius: 12px;
            border: 3px solid #00ffae;
            box-shadow: 0 0 20px #00ffae77;
            display: block;
            width: 320px;
            height: 640px;
            max-width: 95vw;
            max-height: 80vh;
        }
        .side-panel {
            margin-left: 2.5rem;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2rem;
            min-width: 210px;
        }
        .panel-box {
            background: rgba(20, 40, 50, 0.8);
            border: 2px solid #00ffae;
            border-radius: 14px;
            box-shadow: 0 0 16px #00ffae55;
            padding: 1.2rem 1.4rem;
            margin-bottom: 0;
            width: 100%;
        }
        .panel-box h2 {
            font-size: 1.2rem;
            color: #00ffae;
            text-shadow: 0 0 8px #00ffae88;
            margin-bottom: 0.7rem;
            margin-top: 0;
        }
        .tetris-btn {
            background: #00ffae;
            color: #142832;
            font-weight: bold;
            padding: 0.5rem 2rem;
            border-radius: 8px;
            border: 2px solid #00ffae;
            font-size: 1.1rem;
            text-shadow: 0 0 8px #00ffae88;
            box-shadow: 0 0 10px #00ffae77;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            cursor: pointer;
            margin-bottom: 1rem;
            width: 100%;
        }
        .tetris-btn:hover {
            background: #00c98d;
            color: #fff;
            box-shadow: 0 0 20px #00ffae;
        }
        .tetris-score {
            font-size: 1.5rem;
            color: #00ffae;
            font-weight: bold;
            text-align: center;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }
        .tetris-info {
            color: #a0e9c1;
            font-size: 1rem;
            line-height: 1.5;
            text-align: left;
        }
        @media (max-width: 700px) {
            .side-panel {
                margin-left: 0;
                flex-direction: column;
                width: 100vw;
                min-width: 0;
                gap: 0.5rem;
                align-items: center;
            }
            #tetris-canvas {
                width: 92vw;
                height: 65vw;
                max-width: 98vw;
                max-height: 60vh;
            }
            .panel-box:not(.mobile-show) {
                display: none !important;
            }
            .mobile-controls {
                display: flex !important;
                justify-content: center;
                gap: 0.5rem;
                margin-bottom: 0.5rem;
            }
        }
        .mobile-controls {
            display: none;
            width: 100%;
        }
        .mobile-btn {
            background: #00ffae;
            color: #142832;
            border: 2px solid #00ffae;
            border-radius: 8px;
            font-size: 1.1rem;
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 6px #00ffae77;
            transition: background 0.2s, color 0.2s;
            margin: 0 2px;
            touch-action: manipulation;
        }
        .mobile-btn:active {
            background: #00c98d;
            color: #fff;
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif"
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10">

    <div class="tetris-main">
        <!-- Tetris Board -->
        <canvas id="tetris-canvas" width="240" height="480"></canvas>
        <!-- Side Panel -->
        <div class="side-panel">
            <!-- Mobile Controls (only visible on mobile) -->
            <div class="mobile-controls" style="display:none;">
                <button class="mobile-btn" id="moveLeft" title="Left">←</button>
                <button class="mobile-btn" id="rotate" title="Rotate">⟳</button>
                <button class="mobile-btn" id="moveRight" title="Right">→</button>
                <button class="mobile-btn" id="dropDown" title="Down">↓</button>
            </div>
            <div class="panel-box mobile-show">
                <button class="tetris-btn" onclick="startGame()">Restart</button>
            </div>
            <div class="panel-box" id="score-box">
                <h2>Score</h2>
                <div class="tetris-score" id="score">0</div>
            </div>
            <div class="panel-box" id="controls-box">
                <h2>Controls</h2>
                <div class="tetris-info">
                    <b>←</b> <b>→</b> <b>↓</b> Move<br>
                    <b>↑</b> Rotate<br>
                    <span style="color:#ff3c7e">No scroll, no spacebar action</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle (if used in layout)
        const menuBtn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        if (menuBtn && menu) {
            menuBtn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }

        // Show mobile controls only on mobile
        function handleMobileControls() {
            if (window.innerWidth <= 700) {
                document.querySelector('.mobile-controls').style.display = 'flex';
            } else {
                document.querySelector('.mobile-controls').style.display = 'none';
            }
        }
        handleMobileControls();
        window.addEventListener('resize', handleMobileControls);

        // Prevent scroll on arrow keys/spacebar
        window.addEventListener('keydown', function(e) {
            const keys = ["ArrowUp","ArrowDown","ArrowLeft","ArrowRight"," ","Spacebar","PageUp","PageDown","Home","End"];
            if (keys.includes(e.key)) e.preventDefault();
        });

        // Tetris constants and game logic
        const COLS = 10, ROWS = 20, BLOCK_SIZE = 24;
        const COLORS = [
            null, "#00ffae", "#ff3c7e", "#23a6d5", "#e73c7e", "#ee7752", "#23d5ab", "#d0f9c1"
        ];
        const SHAPES = [
            [],
            [[1,1,1,1]], // I
            [[2,0,0],[2,2,2]], // J
            [[0,0,3],[3,3,3]], // L
            [[4,4],[4,4]], // O
            [[0,5,5],[5,5,0]], // S
            [[0,6,0],[6,6,6]], // T
            [[7,7,0],[0,7,7]]  // Z
        ];

        let arena = createMatrix(COLS, ROWS);
        let score = 0;
        let dropCounter = 0;
        let dropInterval = 500;
        let lastTime = 0;
        let gameOver = false;
        let animationId = null;

        const player = {
            pos: {x: 0, y: 0},
            matrix: null
        };

        const canvas = document.getElementById('tetris-canvas');
        const context = canvas.getContext('2d');
        context.scale(BLOCK_SIZE/12, BLOCK_SIZE/12);

        function createMatrix(w, h) {
            const matrix = [];
            while (h--) matrix.push(new Array(w).fill(0));
            return matrix;
        }

        function drawMatrix(matrix, offset) {
            matrix.forEach((row, y) => {
                row.forEach((value, x) => {
                    if (value) {
                        context.fillStyle = COLORS[value];
                        context.fillRect((x + offset.x)*12, (y + offset.y)*12, 12, 12);
                        context.strokeStyle = "#222";
                        context.strokeRect((x + offset.x)*12, (y + offset.y)*12, 12, 12);
                    }
                });
            });
        }

        function draw() {
            context.fillStyle = "#000";
            context.fillRect(0, 0, canvas.width, canvas.height);
            drawMatrix(arena, {x:0, y:0});
            drawMatrix(player.matrix, player.pos);
        }

        function merge(arena, player) {
            player.matrix.forEach((row, y) => {
                row.forEach((value, x) => {
                    if (value) arena[y + player.pos.y][x + player.pos.x] = value;
                });
            });
        }

        function collide(arena, player) {
            const m = player.matrix, o = player.pos;
            for (let y = 0; y < m.length; ++y) {
                for (let x = 0; x < m[y].length; ++x) {
                    if (m[y][x] && (arena[y + o.y] && arena[y + o.y][x + o.x]) !== 0) {
                        return true;
                    }
                }
            }
            return false;
        }

        function playerDrop() {
            player.pos.y++;
            if (collide(arena, player)) {
                player.pos.y--;
                merge(arena, player);
                playerReset();
                arenaSweep();
                updateScore();
                if (collide(arena, player)) {
                    gameOver = true;
                    cancelAnimationFrame(animationId);
                    alert("Game Over! Your score: " + score);
                }
            }
            dropCounter = 0;
        }

        function playerMove(dir) {
            player.pos.x += dir;
            if (collide(arena, player)) player.pos.x -= dir;
        }

        function playerRotate() {
            const pos = player.pos.x;
            let offset = 1;
            rotate(player.matrix);
            while (collide(arena, player)) {
                player.pos.x += offset;
                offset = -(offset + (offset > 0 ? 1 : -1));
                if (offset > player.matrix[0].length) {
                    rotate(player.matrix, true);
                    player.pos.x = pos;
                    return;
                }
            }
        }

        function rotate(matrix, reverse) {
            for (let y = 0; y < matrix.length; ++y) {
                for (let x = 0; x < y; ++x) {
                    [matrix[x][y], matrix[y][x]] = [matrix[y][x], matrix[x][y]];
                }
            }
            if (reverse) matrix.forEach(row => row.reverse());
            else matrix.reverse();
        }

        function playerReset() {
            const pieces = "IJLOSTZ";
            const type = pieces[Math.floor(Math.random() * pieces.length)];
            player.matrix = SHAPES["IJLOSTZ".indexOf(type) + 1].map(row => [...row]);
            player.pos.y = 0;
            player.pos.x = Math.floor(COLS / 2) - Math.floor(player.matrix[0].length / 2);
            if (collide(arena, player)) {
                arena.forEach(row => row.fill(0));
                score = 0;
                updateScore();
            }
        }

        function arenaSweep() {
            let rowCount = 1;
            outer: for (let y = arena.length - 1; y >= 0; --y) {
                for (let x = 0; x < arena[y].length; ++x) {
                    if (!arena[y][x]) continue outer;
                }
                const row = arena.splice(y, 1)[0].fill(0);
                arena.unshift(row);
                score += rowCount * 10;
                rowCount *= 2;
                y++;
            }
        }

        function updateScore() {
            document.getElementById('score').textContent = score;
        }

        function update(time = 0) {
            if (gameOver) return;
            const deltaTime = time - lastTime;
            lastTime = time;
            dropCounter += deltaTime;
            if (dropCounter > dropInterval) {
                playerDrop();
            }
            draw();
            animationId = requestAnimationFrame(update);
        }

        document.addEventListener('keydown', event => {
            if (gameOver) return;
            if (event.key === "ArrowLeft") playerMove(-1);
            else if (event.key === "ArrowRight") playerMove(1);
            else if (event.key === "ArrowDown") playerDrop();
            else if (event.key === "ArrowUp") playerRotate();
        });

        // Mobile Controls
        document.getElementById('moveLeft').addEventListener('touchstart', function(e) {
            e.preventDefault();
            playerMove(-1);
        });
        document.getElementById('moveRight').addEventListener('touchstart', function(e) {
            e.preventDefault();
            playerMove(1);
        });
        document.getElementById('rotate').addEventListener('touchstart', function(e) {
            e.preventDefault();
            playerRotate();
        });
        document.getElementById('dropDown').addEventListener('touchstart', function(e) {
            e.preventDefault();
            playerDrop();
        });

        function startGame() {
            gameOver = false;
            arena = createMatrix(COLS, ROWS);
            score = 0;
            updateScore();
            playerReset();
            cancelAnimationFrame(animationId);
            update();
        }

        // Auto-start on load
        startGame();
    </script>
@endsection
