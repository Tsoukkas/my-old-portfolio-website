@extends('layouts.app')

@section('title', 'Antonis Tsoukkas - Web Developer')

@section('content')
    <style>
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
        .slide-content {
            position: relative;
            z-index: 2;
            padding: 2rem 3rem;
            border-radius: 16px;
            box-shadow: 0 0 30px #00ffae44;
            max-width: 90vw;
        }
        @media (max-width: 640px) {
            .slide-content {
                padding: 1rem 0.5rem;
            }
        }
        .tool-icon {
            background: rgba(30, 45, 55, 0.6);
            backdrop-filter: blur(4px);
            border-radius: 12px;
            border: 2px solid #00ffae;
            box-shadow: 0 0 10px #00ffae77;
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
            transition: background 0.2s;
        }
        .tool-icon img {
            height: 48px;
            width: 48px;
            filter: drop-shadow(0 0 4px #00ffae88);
        }
        .tool-item:hover .tool-icon {
            background: rgba(0,255,174,0.08);
        }
        /* Hero Section Animation */
        .hero-bg-anim {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .bubble {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            animation: float 12s infinite linear;
            background: linear-gradient(135deg, #00ffae 0%, #1a2a2f 100%);
        }
        .bubble:nth-child(1) { width: 120px; height: 120px; left: 10%; top: 60%; animation-delay: 0s;}
        .bubble:nth-child(2) { width: 80px; height: 80px; left: 70%; top: 70%; animation-delay: 2s;}
        .bubble:nth-child(3) { width: 160px; height: 160px; left: 50%; top: 20%; animation-delay: 4s;}
        .bubble:nth-child(4) { width: 100px; height: 100px; left: 80%; top: 30%; animation-delay: 6s;}
        .bubble:nth-child(5) { width: 60px; height: 60px; left: 25%; top: 40%; animation-delay: 8s;}
        @keyframes float {
            0% { transform: translateY(0) scale(1);}
            50% { transform: translateY(-40px) scale(1.1);}
            100% { transform: translateY(0) scale(1);}
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10">

    <!-- Hero Section: Web Developer Spotlight -->
    <section id="hero" class="relative flex items-center justify-center min-h-screen pt-32 pb-16">
        <!-- Animated Bubbles Background -->
        <div class="hero-bg-anim">
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
        </div>
        <div class="slide-content glass neon-border mx-auto text-center" style="z-index:2;">
            <h1 class="text-4xl md:text-5xl font-bold neon mb-4 animate-pulse">Antonis Tsoukkas</h1>
            <h2 class="text-2xl md:text-3xl neon mb-6 font-semibold">Web Developer</h2>
            <p class="mb-8 text-lg md:text-xl text-[#a0e9c1]">
                I build <span class="neon">beautiful</span>, <span class="neon">responsive</span> websites and web apps.<br>
                <span class="hidden sm:inline">Let's turn your ideas into reality with code and creativity.</span>
            </p>
            <a href="/projects" class="inline-block neon-border neon px-8 py-3 rounded-lg font-bold transition hover:bg-[#00ffae] hover:text-[#142832] text-lg">
                See My Work
            </a>
        </div>
    </section>

    <!-- My Tools Section -->
    <section id="tools-section" class="relative flex flex-col items-center justify-center py-24">
        <h2 class="text-3xl md:text-4xl font-bold neon mb-12">My Tools</h2>
        <div class="w-full max-w-5xl grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-10 glass neon-border px-8 py-8 rounded-xl shadow-lg">
            <!-- Tool: ChatGPT -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://cdn-icons-png.flaticon.com/256/11865/11865313.png" alt="ChatGPT" />
                </div>
                <span class="neon text-sm">ChatGPT</span>
            </div>
            <!-- Tool: Canva -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://i.pinimg.com/736x/c1/b8/3a/c1b83ab03539d3eb6448148aa01c45a4.jpg" alt="Canva" />
                </div>
                <span class="neon text-sm">Canva</span>
            </div>
            <!-- Tool: StackOverflow -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://cdn.iconscout.com/icon/free/png-256/stackoverflow-2-432547.png" alt="StackOverflow" />
                </div>
                <span class="neon text-sm">StackOverflow</span>
            </div>
            <!-- Tool: Picsart -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://play-lh.googleusercontent.com/1JMJ518jogwPeaD0pYn2mBu1cRLD0xRi45wNbtTIRvam1_xx-y3KJOjRAx-W9P4Lf0U=s256-rw" alt="Picsart" />
                </div>
                <span class="neon text-sm">Picsart</span>
            </div>
            <!-- Tool: GitHub -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://cdn.iconscout.com/icon/free/png-256/github-153-675523.png" alt="GitHub" />
                </div>
                <span class="neon text-sm">GitHub</span>
            </div>
            <!-- Tool: Visual Studio Code -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://cdn.iconscout.com/icon/free/png-256/visual-studio-code-1868944-1583105.png" alt="VS Code" />
                </div>
                <span class="neon text-sm">VS Code</span>
            </div>
            <!-- Tool: Figma -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://cdn.iconscout.com/icon/free/png-256/figma-3521426-2944881.png" alt="Figma" />
                </div>
                <span class="neon text-sm">Figma</span>
            </div>
            <!-- Tool: Notion -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbUK_NZ-PWhqQ90I0bRgyuwbTgR-FFcURLCg&s" alt="Notion" />
                </div>
                <span class="neon text-sm">Notion</span>
            </div>
            <!-- Tool: Google Drive -->
            <div class="tool-item flex flex-col items-center group">
                <div class="tool-icon">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8kMS0rhW773GfJ6YMsmGe0Vhu9sd3cQzsDQ&s" alt="Google Drive" />
                </div>
                <span class="neon text-sm">Google Drive</span>
            </div>
        </div>
    </section>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        if(menuBtn && menu) {
            menuBtn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
@endsection
