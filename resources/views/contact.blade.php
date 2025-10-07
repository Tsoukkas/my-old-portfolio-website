@extends('layouts.app')

@section('title', 'Contact Us - Antonis Tsoukkas')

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
        .glass {
            background: rgba(20, 40, 50, 0.7);
            backdrop-filter: blur(2px);
        }
        .glass-card {
            max-width: 500px;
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
        input, textarea {
            background: rgba(30, 50, 60, 0.7) !important;
            color: #d0f9c1 !important;
            border: 1.5px solid #00ffae !important;
            font-family: 'Fira Mono', 'Consolas', monospace;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #00ffae;
            box-shadow: 0 0 8px #00ffae77;
            background: rgba(30, 50, 60, 0.9) !important;
        }
        label {
            color: #00ffae;
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10">

    <!-- Contact Form Section -->
    <section id="contact-form" class="pt-32 pb-16 px-2 min-h-screen flex items-start justify-center">
        <div class="glass-card neon-border">
            <h2 class="neon text-center text-3xl font-bold mb-6">Get in Touch</h2>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-green-900 text-green-200 neon-border text-center font-bold shadow">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Contact Form -->
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                @csrf
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Your Name</label>
                    <input type="text" id="name" name="name" required
                           class="mt-1 block w-full px-4 py-2 rounded-md shadow-sm"
                           placeholder="Enter your name">
                </div>
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Your Email</label>
                    <input type="email" id="email" name="email" required
                           class="mt-1 block w-full px-4 py-2 rounded-md shadow-sm"
                           placeholder="Enter your email address">
                </div>
                <!-- Message Field -->
                <div>
                    <label for="message" class="block text-sm font-medium mb-1">Your Message</label>
                    <textarea id="message" name="message" rows="4" required
                              class="mt-1 block w-full px-4 py-2 rounded-md shadow-sm"
                              placeholder="Write your message"></textarea>
                </div>
                <!-- Submit Button -->
                <button type="submit"
                        class="w-full neon-border neon px-8 py-3 rounded-lg font-bold transition hover:bg-[#00ffae] hover:text-[#142832] text-lg text-center">
                    Send Message
                </button>
            </form>
        </div>
    </section>
@endsection
