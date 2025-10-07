@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
    <style>
        .glass-card {
            max-width: 400px;
            margin: 0 auto;
            background: rgba(20, 40, 50, 0.85);
            border-radius: 16px;
            box-shadow: 0 0 30px #00ffae55;
            padding: 2.5rem 2rem;
            /* margin-top: 120px;  <-- REMOVED */
            backdrop-filter: blur(2px);
            position: relative;
            z-index: 2;
        }
        input::placeholder { color: #00ffaeaa; }
    </style>

    <div class="pt-24"> {{-- Adjust pt-24 if your navbar is taller/shorter --}}
        <section class="glass-card neon-border flex flex-col">
            <h2 class="neon text-3xl font-bold mb-6 text-center select-none">Change Password</h2>

            @if (session('success'))
                <div class="mb-6 p-4 rounded-lg bg-green-900 text-green-200 neon-border text-center font-bold shadow">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-900 text-red-200 neon-border text-center font-bold shadow">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-900 text-red-200 neon-border text-center font-bold shadow">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('postChangePassword') }}" class="flex flex-col gap-5">
                @csrf
                <div>
                    <label for="current_password" class="block neon mb-1 font-semibold select-none">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required
                        placeholder="Current password"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>
                <div>
                    <label for="new_password" class="block neon mb-1 font-semibold select-none">New Password</label>
                    <input id="new_password" type="password" name="new_password" required
                        placeholder="New password"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>
                <div>
                    <label for="new_password_confirmation" class="block neon mb-1 font-semibold select-none">Confirm New Password</label>
                    <input id="new_password_confirmation" type="password" name="new_password_confirmation" required
                        placeholder="Repeat new password"
                        class="w-full rounded border border-[#00ffae] bg-transparent px-3 py-2 neon text-[#00ffae] placeholder-[#00ffaeaa] focus:outline-none focus:ring-2 focus:ring-[#00ffae]" />
                </div>
                <button type="submit"
                        class="w-full py-3 rounded neon-border border-2 text-[#00ffae] hover:bg-[#00ffae22] font-bold transition select-none">
                    Change Password
                </button>
            </form>
        </section>
    </div>
@endsection
