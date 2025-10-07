<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Antonis Tsoukkas')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Fira Mono', 'Consolas', monospace;
            color: #d0f9c1;
            background: #121a22;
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
        .glass-card {
            max-width: 700px;
            margin: 120px auto 0 auto;
            background: rgba(20, 40, 50, 0.8);
            border-radius: 16px;
            box-shadow: 0 0 30px #00ffae55;
            padding: 2.5rem 2rem;
            backdrop-filter: blur(2px);
            position: relative;
            z-index: 2;
        }
        @media (max-width: 640px) {
            .glass-card {
                padding: 1.5rem 0.5rem;
                margin-top: 80px;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Coding GIF as background (optional, or move to each page if needed) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" 
         class="fixed inset-0 w-full h-full object-cover -z-10">

    <!-- Navbar -->
    <nav class="glass neon-border shadow-lg fixed w-full z-10">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div>
                    <a href="/" class="flex items-center py-5 px-2 neon hover:text-white transition">
                        <img src="https://citizensinpower.org/wp-content/uploads/2025/03/Untitled-design-2025-03-05T084450.667-300x300.png" 
                             alt="Logo" 
                             class="h-8 w-8 mr-2 rounded-full border-2 neon-border">
                        <span class="font-bold text-lg">Antonis Tsoukkas</span>
                    </a>
                </div>
                <!-- Hamburger Icon (Mobile) -->
                <div class="md:hidden">
                    <button id="menu-btn" class="text-[#00ffae] hover:text-white focus:outline-none">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
                <!-- Desktop Menu -->
                <ul class="hidden md:flex items-center space-x-1">
                    <li><a href="/" class="py-5 px-3 neon hover:text-white transition">Home</a></li>
                    <li><a href="/about" class="py-5 px-3 neon hover:text-white transition">About</a></li>
                    <li><a href="/myresume" class="py-5 px-3 neon hover:text-white transition">CV</a></li>
                    <li><a href="/code" class="py-5 px-3 neon hover:text-white transition">Playground</a></li>
                    <li><a href="/projects" class="py-5 px-3 neon hover:text-white transition">Projects</a></li>
                    <li><a href="/contact" class="py-5 px-3 neon hover:text-white transition">Contact</a></li>
                    @guest
                    <li>
                        <a href="{{ url('/login') }}"
                           class="flex items-center gap-2 px-6 py-2 neon-border border-2 rounded-full bg-transparent font-bold text-[#00ffae] text-lg shadow-lg hover:bg-[#00ffae22] hover:text-white transition-all duration-200 select-none">
                            Login
                        </a>
                    </li>
                    @endguest
                    @auth
                    <li>
                        <a href="{{ url('/dashboard') }}"
                           class="px-6 py-2 rounded-full border-2 neon-border font-bold text-[#00ffae] text-lg shadow-lg bg-[#12232e] 
                                  hover:bg-[#00ffae] hover:text-[#12232e] hover:shadow-[0_0_24px_6px_#00ffae] 
                                  transition-all duration-200 select-none">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="px-6 py-2 rounded-full border-2 neon-border font-bold text-[#00ffae] text-lg shadow-lg bg-[#12232e] 
                                       hover:bg-[#00ffae] hover:text-[#12232e] hover:shadow-[0_0_24px_6px_#00ffae] 
                                       transition-all duration-200 select-none">
                                Logout
                            </button>
                        </form>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="menu" class="md:hidden hidden px-2 pb-4">
            <a href="/" class="block py-2 px-4 neon hover:text-white transition">Home</a>
            <a href="/about" class="block py-2 px-4 neon hover:text-white transition">About</a>
            <a href="/myresume" class="block py-2 px-4 neon hover:text-white transition">CV</a>
            <a href="/projects" class="block py-2 px-4 neon hover:text-white transition">Projects</a>
            <a href="/contact" class="block py-2 px-4 neon hover:text-white transition">Contact</a>
            @guest
            <a href="{{ url('/login') }}"
               class="flex items-center justify-center gap-2 w-full px-0 py-3 neon-border border-2 rounded-full bg-transparent font-bold text-[#00ffae] text-lg shadow-lg hover:bg-[#00ffae22] hover:text-white transition-all duration-200 select-none">
                Login
            </a>
            @endguest
            @auth
            <a href="{{ url('/dashboard') }}"
               class="w-full px-0 py-3 rounded-full border-2 neon-border font-bold text-[#00ffae] text-lg shadow-lg bg-[#12232e] 
                      hover:bg-[#00ffae] hover:text-[#12232e] hover:shadow-[0_0_24px_6px_#00ffae] 
                      transition-all duration-200 select-none text-center block mb-2">
                Dashboard
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                @csrf
                <button type="submit"
                    class="w-full px-0 py-3 rounded-full border-2 neon-border font-bold text-[#00ffae] text-lg shadow-lg bg-[#12232e] 
                           hover:bg-[#00ffae] hover:text-[#12232e] hover:shadow-[0_0_24px_6px_#00ffae] 
                           transition-all duration-200 select-none text-center block">
                    Logout
                </button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Mobile Menu Toggle Script -->
    <script>
        const menuBtn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        if(menuBtn) {
            menuBtn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
    <!-- Elfsight AI Chatbot -->
<script src="https://static.elfsight.com/platform/platform.js" async></script>
<div class="elfsight-app-c2c56dc1-7066-4611-99b9-39a691635874" data-elfsight-app-lazy></div>
</body>
</html>
