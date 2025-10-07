<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kanban To-Do List - Antonis Tsoukkas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body {
            background: #121a22;
            font-family: 'Fira Mono', 'Consolas', monospace;
            color: #d0f9c1;
            margin: 0;
            min-height: 100vh;
        }
        .neon {
            color: #00ffae;
            text-shadow: 0 0 8px #00ffae88;
        }
        .neon-border {
            border-color: #00ffae !important;
            box-shadow: 0 0 10px #00ffae77;
        }
        /* --- Navbar --- */
        .navbar-btn, .navbar-link {
            border: none;
            background: none;
            color: #00ffae;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: none;
            margin-left: 0.5rem;
            padding: 0.35rem 0.7rem;
            border-radius: 0;
            transition: color 0.2s;
        }
        .navbar-btn:hover, .navbar-btn:focus,
        .navbar-link:hover, .navbar-link:focus {
            background: none;
            color: #fff;
        }
        .navbar {
            height: 58px;
        }
        @media (max-width: 900px) {
            .kanban-container {
                flex-direction: column;
                align-items: center;
                gap: 1.5rem;
            }
            .kanban-column {
                width: 95vw;
                max-width: 500px;
            }
        }
        @media (max-width: 640px) {
            .kanban-container {
                gap: 1rem;
                margin-top: 1rem;
            }
            .kanban-title {
                font-size: 1.1rem;
            }
            .kanban-column {
                padding: 1rem 0.3rem 0.7rem 0.3rem;
            }
            .download-btn {
                font-size: 1rem;
                padding: 0.5rem 1.2rem;
            }
        }
        /* --- Kanban Board --- */
        .kanban-container {
            display: flex;
            gap: 2rem;
            margin: 0 auto;
            margin-top: 2rem;
            width: 95vw;
            max-width: 1100px;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .kanban-column {
            background: rgba(20,40,50,0.85);
            box-shadow: 0 0 30px #00ffae44;
            border: 2px solid #00ffae;
            border-radius: 18px;
            padding: 1.5rem 1rem 1rem 1rem;
            min-width: 260px;
            max-width: 320px;
            flex: 1 1 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .kanban-title {
            color: #00ffae;
            text-shadow: 0 0 8px #00ffae88;
            text-align: center;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }
        .input-row {
            margin-bottom: 1rem;
            display: flex;
            gap: 0.5rem;
            width: 100%;
        }
        .input-row input {
            flex: 1;
            padding: 0.5rem;
            border-radius: 8px;
            border: none;
            background: #1a2a2f;
            color: #d0f9c1;
            font-size: 1rem;
        }
        .input-row button {
            background: #00ffae;
            color: #142832;
            border: none;
            border-radius: 8px;
            padding: 0 1rem;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            box-shadow: 0 0 10px #00ffae77;
        }
        .input-row button:hover {
            background: #00c98d;
            color: #fff;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
            width: 100%;
        }
        li {
            background: #1a2a2f;
            margin-bottom: 0.7rem;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.2s;
            font-size: 1rem;
            box-shadow: 0 0 8px #00ffae22;
            cursor: grab;
            user-select: none;
        }
        .task-text {
            flex: 1;
            word-break: break-word;
        }
        .task-actions {
            display: flex;
            gap: 0.5rem;
            margin-left: 0.5rem;
        }
        .action-btn {
            background: none;
            border: none;
            color: #00ffae;
            font-size: 1.1rem;
            cursor: pointer;
            transition: color 0.2s;
            padding: 0 0.3rem;
        }
        .action-btn:hover {
            color: #ff3c7e;
        }
        .download-btn {
            margin: 2rem auto 0 auto;
            display: block;
            background: #00ffae;
            color: #142832;
            font-weight: bold;
            padding: 0.75rem 2.5rem;
            border-radius: 8px;
            border: 2px solid #00ffae;
            font-size: 1.2rem;
            text-shadow: 0 0 8px #00ffae88;
            box-shadow: 0 0 10px #00ffae77;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        .download-btn:hover {
            background: #00c98d;
            color: #fff;
            box-shadow: 0 0 20px #00ffae;
        }
    </style>

    <!-- Background GIF -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif"
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10" />

    <!-- Navbar -->
    <nav class="fixed w-full z-20 bg-[#142832] border-b-2 border-[#00ffae] shadow-lg">
        <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-14 relative">
            <!-- Logo -->
            <div>
                <a href="/" class="flex items-center py-2 px-2 neon hover:text-white transition select-none">
                    <img src="https://citizensinpower.org/wp-content/uploads/2025/03/Untitled-design-2025-03-05T084450.667-300x300.png"
                         alt="Logo"
                         class="h-8 w-8 mr-2 rounded-full border-2 neon-border" />
                    <span class="font-bold text-lg select-none">Antonis Tsoukkas</span>
                </a>
            </div>
            <!-- Hamburger Icon (Mobile) -->
            <button id="menu-btn" aria-label="Toggle menu" class="md:hidden text-[#00ffae] hover:text-white focus:outline-none z-30">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <!-- Desktop Menu -->
            <ul class="hidden md:flex items-center space-x-2">
                <li><a href="/" class="navbar-link neon">Home</a></li>
                <li><a href="/about" class="navbar-link neon">About</a></li>
                <li><a href="/myresume" class="navbar-link neon">CV</a></li>
                <li><a href="/code" class="navbar-link neon">Playground</a></li>
                <li><a href="/projects" class="navbar-link neon">Projects</a></li>
                <li><a href="/contact" class="navbar-link neon">Contact</a></li>
                @guest
                <li>
                    <a href="{{ url('/login') }}" class="navbar-btn">Login</a>
                </li>
                @endguest
                @auth
                <li>
                    <a href="{{ url('/dashboard') }}" class="navbar-btn">Dashboard</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="navbar-btn">Logout</button>
                    </form>
                </li>
                @endauth
            </ul>
        </div>
        <!-- Mobile Menu -->
        <div id="menu" class="md:hidden hidden px-2 pb-4 bg-[#142832] border-b-2 border-[#00ffae]">
            <a href="/" class="block py-2 px-4 neon hover:text-white transition">Home</a>
            <a href="/about" class="block py-2 px-4 neon hover:text-white transition">About</a>
            <a href="/myresume" class="block py-2 px-4 neon hover:text-white transition">CV</a>
            <a href="/code" class="block py-2 px-4 neon hover:text-white transition">Playground</a>
            <a href="/projects" class="block py-2 px-4 neon hover:text-white transition">Projects</a>
            <a href="/contact" class="block py-2 px-4 neon hover:text-white transition">Contact</a>
            @guest
            <a href="{{ url('/login') }}"
               class="block w-full px-0 py-2 navbar-btn text-center">
                Login
            </a>
            @endguest
            @auth
            <a href="{{ url('/dashboard') }}"
               class="block w-full px-0 py-2 navbar-btn text-center mb-2">
                Dashboard
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                @csrf
                <button type="submit"
                    class="block w-full px-0 py-2 navbar-btn text-center">
                    Logout
                </button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- Header for the To-Do List -->
    <header class="w-full flex flex-col items-center justify-center pt-28 pb-8">
        <h1 class="text-4xl md:text-5xl font-bold neon mb-2">Kanban To-Do List</h1>
        <p class="text-[#a0e9c1] text-lg text-center max-w-2xl">
            Organize your tasks in <span class="neon">To Do</span>, <span class="neon">Doing</span>, and <span class="neon">Done</span> columns. Add, move, and delete tasks easily!
        </p>
    </header>

    <!-- Kanban Board (wrap in a container for PDF export) -->
    <div id="kanban-board" class="kanban-container">
        <!-- To Do Column -->
        <div class="kanban-column" id="todo-col">
            <div class="kanban-title">To Do</div>
            <div class="input-row">
                <input type="text" id="todo-input" placeholder="Add a new task...">
                <button onclick="addTask('todo')">Add</button>
            </div>
            <ul id="todo-list"></ul>
        </div>
        <!-- Doing Column -->
        <div class="kanban-column" id="doing-col">
            <div class="kanban-title">Doing</div>
            <ul id="doing-list"></ul>
        </div>
        <!-- Done Column -->
        <div class="kanban-column" id="done-col">
            <div class="kanban-title">Done</div>
            <ul id="done-list"></ul>
        </div>
    </div>

    <!-- Download as PDF Button -->
    <button class="download-btn" onclick="downloadPDF()">Download as PDF</button>

    <!-- html2pdf.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        if(menuBtn && menu) {
            menuBtn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }

        // Simple Kanban logic
        function addTask(column) {
            const input = document.getElementById(column + '-input');
            if (!input.value.trim()) return;
            const text = input.value.trim();
            createTask(text, 'todo');
            input.value = '';
            input.focus();
        }

        function createTask(text, column) {
            const li = document.createElement('li');
            const span = document.createElement('span');
            span.className = 'task-text';
            span.textContent = text;
            li.appendChild(span);

            const actions = document.createElement('div');
            actions.className = 'task-actions';

            // Move right
            if (column !== 'done') {
                const right = document.createElement('button');
                right.className = 'action-btn';
                right.title = column === 'todo' ? 'Move to Doing' : 'Move to Done';
                right.innerHTML = '&rarr;';
                right.onclick = () => moveTask(li, column, 'right');
                actions.appendChild(right);
            }
            // Move left
            if (column !== 'todo') {
                const left = document.createElement('button');
                left.className = 'action-btn';
                left.title = column === 'done' ? 'Move to Doing' : 'Move to To Do';
                left.innerHTML = '&larr;';
                left.onclick = () => moveTask(li, column, 'left');
                actions.appendChild(left);
            }
            // Delete
            const del = document.createElement('button');
            del.className = 'action-btn';
            del.title = 'Delete';
            del.innerHTML = '&times;';
            del.onclick = () => li.remove();
            actions.appendChild(del);

            li.appendChild(actions);
            document.getElementById(column + '-list').appendChild(li);
        }

        function moveTask(li, from, dir) {
            const text = li.querySelector('.task-text').textContent;
            li.remove();
            if (from === 'todo' && dir === 'right') createTask(text, 'doing');
            if (from === 'doing' && dir === 'right') createTask(text, 'done');
            if (from === 'doing' && dir === 'left') createTask(text, 'todo');
            if (from === 'done' && dir === 'left') createTask(text, 'doing');
        }

        // Download as PDF using html2pdf.js
        function downloadPDF() {
            document.querySelector('.download-btn').style.display = 'none';
            setTimeout(() => {
                const element = document.getElementById('kanban-board');
                html2pdf().from(element).set({
                    margin: 0.2,
                    filename: 'kanban-todo-list.pdf',
                    html2canvas: { scale: 2 },
                    jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' }
                }).save().then(() => {
                    document.querySelector('.download-btn').style.display = 'block';
                });
            }, 100);
        }
    </script>
</body>
</html>
