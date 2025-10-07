@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <style>
        .glass-card {
            max-width: 400px;
            margin: 0 auto;
            background: rgba(20, 40, 50, 0.85);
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
            }
        }
        input::placeholder { color: #00ffaeaa; }
    </style>

    <div class="pt-24"> {{-- Adjust pt-24 as needed for your navbar height --}}
        <section class="glass-card neon-border flex flex-col">
            <h2 class="neon text-3xl font-bold mb-6 text-center select-none">Forgot Password</h2>

            @if (session('status'))
                <div class="mb-6 p-4 rounded-lg bg-green-900 text-green-200 neon-border text-center font-bold shadow">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
                @csrf

                <div>
                    <label for="email" class="block neon mb-1 font-semibold select-none">Email Address</label>
                    <input id="email" type="email" name="email" required autofocus
                           placeholder="you@example.com"
                           class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <button type="submit"
                        class="w-full py-3 rounded neon-border border-2 text-[#00ffae] hover:bg-[#00ffae22] font-bold transition select-none">
                    Send Password Reset Link
                </button>
            </form>

            <p class="mt-6 text-center neon select-none">
                <a href="{{ route('login') }}" class="underline hover:text-white">Back to Login</a>
            </p>
        </section>
    </div>
@endsection
