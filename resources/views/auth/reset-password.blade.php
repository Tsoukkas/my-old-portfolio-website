@extends('layouts.app')

@section('title', 'Reset Password')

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

    <div class="pt-24">
        <section class="glass-card neon-border flex flex-col">
            <h2 class="neon text-3xl font-bold mb-6 text-center select-none">Reset Password</h2>

            @if ($errors->any())
                <div class="mb-6 bg-red-900 bg-opacity-50 rounded p-4 text-red-400 max-h-40 overflow-auto">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                <div>
                    <label for="password" class="block neon mb-1 font-semibold select-none">New Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="New password"
                           class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <div>
                    <label for="password_confirmation" class="block neon mb-1 font-semibold select-none">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           placeholder="Repeat new password"
                           class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>

                <button type="submit"
                        class="w-full py-3 rounded neon-border border-2 text-[#00ffae] hover:bg-[#00ffae22] font-bold transition select-none">
                    Reset Password
                </button>
            </form>

            <p class="mt-6 text-center neon select-none">
                <a href="{{ route('login') }}" class="underline hover:text-white">Back to Login</a>
            </p>
        </section>
    </div>
@endsection
