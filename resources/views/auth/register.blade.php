@extends('layouts.app')

@section('title', 'Register - Antonis Tsoukkas')

@section('content')
    <style>
        .glass-card {
            max-width: 450px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            background: rgba(20, 40, 50, 0.8);
            border-radius: 16px;
            box-shadow: 0 0 30px #00ffae55;
            padding: 2.5rem 2rem;
            backdrop-filter: blur(2px);
            position: relative;
            z-index: 2;
            margin: 40px auto;
        }
        input::placeholder {
            color: #00ffaeaa;
        }
        ::-webkit-scrollbar {
            display: none;
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img 
        src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif"
        alt="Coding Image"
        class="fixed inset-0 w-full h-full object-cover -z-10" />

    <main class="flex-grow flex items-center justify-center px-4 pt-20 pb-10">
        <section class="glass-card neon-border flex flex-col">
            <h2 class="neon text-4xl font-bold mb-6 text-center select-none">Register</h2>

            @if ($errors->any())
                <div class="mb-6 bg-red-900 bg-opacity-50 rounded p-4 text-red-400 max-h-40 overflow-auto">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate class="flex flex-col gap-5">
                @csrf

                <div>
                    <label for="name" class="block neon mb-1 font-semibold select-none">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        placeholder="Your full name"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <div>
                    <label for="email" class="block neon mb-1 font-semibold select-none">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        placeholder="you@example.com"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <div>
                    <label for="password" class="block neon mb-1 font-semibold select-none">Password</label>
                    <input id="password" type="password" name="password" required
                        placeholder="Enter password"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <div>
                    <label for="password_confirmation" class="block neon mb-1 font-semibold select-none">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        placeholder="Re-enter password"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <button type="submit" 
                        class="w-full py-3 rounded neon-border border-2 text-[#00ffae] hover:bg-[#00ffae22] font-bold transition select-none">
                    Register
                </button>
            </form>

            <!-- Google sign-in icon button -->
            <div class="flex items-center justify-center mt-4">
                <a href="{{ route('google.login') }}" title="Sign in with Google"
                    class="inline-flex items-center justify-center rounded-full border-2 neon-border p-2 hover:bg-[#00ffae22] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 48 48">
                        <g>
                            <circle cx="24" cy="24" r="24" fill="#fff"/>
                            <path fill="#4285F4" d="M34.6 24.2c0-.7-.1-1.4-.2-2H24v4.1h6c-.3 1.5-1.3 2.8-2.7 3.6v3h4.4c2.6-2.4 4.1-5.9 4.1-9.7z"/>
                            <path fill="#34A853" d="M24 36c2.7 0 4.9-.9 6.5-2.4l-4.4-3c-1.2.8-2.7 1.3-4.3 1.3-3.3 0-6.1-2.2-7.1-5.2h-4.5v3.2C13.7 33.8 18.5 36 24 36z"/>
                            <path fill="#FBBC05" d="M16.9 26.7c-.3-.8-.5-1.7-.5-2.7s.2-1.9.5-2.7v-3.2h-4.5C11.3 20.2 10.8 22 10.8 24s.5 3.8 1.6 5.3l4.5-3.2z"/>
                            <path fill="#EA4335" d="M24 17.9c1.5 0 2.8.5 3.8 1.5l2.8-2.8C28.9 14.8 26.7 14 24 14c-5.5 0-10.3 2.2-13.7 5.7l4.5 3.2c1-3 3.8-5.2 7.2-5.2z"/>
                            <path fill="none" d="M0 0h48v48H0z"/>
                        </g>
                    </svg>
                </a>
            </div>

            <p class="mt-6 text-center neon select-none">
                Already have an account? 
                <a href="{{ url('/login') }}" class="underline hover:text-white">Sign In</a>
            </p>
        </section>
    </main>
@endsection
