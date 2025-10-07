@extends('layouts.app')

@section('title', 'Projects - Antonis Tsoukkas')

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
        .project-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .project-card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 0 32px #00ffae55, 0 6px 24px rgba(0,0,0,0.15);
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10">

    <!-- Projects Section -->
    <section class="relative flex flex-col items-center justify-center min-h-screen pt-32 pb-16 w-full">
        <h1 class="text-4xl md:text-5xl font-bold neon mb-12">My Projects</h1>
        <div class="w-full max-w-7xl px-2 md:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
               
                <!-- Project Card: Tetris -->
                <div class="project-card glass neon-border rounded-xl p-4 flex flex-col items-center shadow-lg">
                    <div class="w-full h-32 flex items-center justify-center mb-4 overflow-hidden rounded-lg bg-[#1a2a2f] border-2 neon-border">
                        <a href="/tetris" target="_blank" title="View Tetris Project">
                            <img src="https://media4.giphy.com/media/v1.Y2lkPTc5MGI3NjExb2p1YnNpN2M1ZGc2cXdiZXNoaWZtZWhndHd6b2QzYXl4bHlmZTZieCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/MOSebUr4rvZS0/giphy.gif" />
                        </a>
                    </div>
                    <h2 class="text-lg font-bold neon mb-1 text-center">Tetris!</h2>
                    <p class="text-xs text-[#a0e9c1] text-center mb-2">
                        A simple, tetris game with HTML, CSS, and JavaScript.
                    </p>
                    <a href="/tetris" target="_blank" class="neon-border neon px-3 py-1 rounded-lg font-bold transition hover:bg-[#00ffae] hover:text-[#142832] text-xs text-center shadow">
                        View Project
                    </a>
                </div>
                <!-- Project Card: Weather App -->
                <div class="project-card glass neon-border rounded-xl p-4 flex flex-col items-center shadow-lg">
                    <div class="w-full h-32 flex items-center justify-center mb-4 overflow-hidden rounded-lg bg-[#1a2a2f] border-2 neon-border">
                        <a href="/weather" target="_blank" title="View Weather App Project">
                            <img src="https://media1.giphy.com/media/v1.Y2lkPTc5MGI3NjExcmM0NmphcGhqemZjdHNkcHJkanJxM2huM2lsbnc1a25jbjU3ZDU3MiZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/pjw5mc8Ze2mH5m5yZ6/giphy.gif" />
                        </a>
                    </div>
                    <h2 class="text-lg font-bold neon mb-1 text-center">Weather App</h2>
                    <p class="text-xs text-[#a0e9c1] text-center mb-2">
                        A simple, weather app with HTML, CSS, and JavaScript.
                    </p>
                    <a href="/weather" target="_blank" class="neon-border neon px-3 py-1 rounded-lg font-bold transition hover:bg-[#00ffae] hover:text-[#142832] text-xs text-center shadow">
                        View Project
                    </a>
                </div>
                <!-- Add more project cards here as needed -->
            </div>
        </div>
    </section>
@endsection
