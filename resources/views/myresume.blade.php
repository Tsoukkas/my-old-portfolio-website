@extends('layouts.app')

@section('title', 'CV - Antonis Tsoukkas')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('content')
    <style>
        .glass-card {
            max-width: 600px;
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
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            font-size: 1.5rem;
            margin: 0 0.5rem;
            border-radius: 50%;
            border: 2px solid #00ffae;
            color: #00ffae;
            background: rgba(20, 40, 50, 0.7);
            box-shadow: 0 0 10px #00ffae77;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .social-link:hover {
            background: #00ffae;
            color: #142832;
            box-shadow: 0 0 20px #00ffae;
        }
        a.download-btn {
            display: inline-block;
            margin-top: 1rem;
            margin-bottom: 2rem;
            padding: 0.75rem 2.5rem;
            border-radius: 8px;
            border: 2px solid #00ffae;
            background: rgba(0,255,174,0.12);
            color: #00ffae;
            font-weight: bold;
            font-size: 1.2rem;
            text-shadow: 0 0 8px #00ffae88;
            box-shadow: 0 0 10px #00ffae77;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        a.download-btn:hover {
            background: #00ffae;
            color: #142832;
            box-shadow: 0 0 20px #00ffae;
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10">

    <!-- Make sure this line is somewhere before the section if not already in your layout -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<section id="cv" class="pt-32 pb-16 px-2 min-h-screen flex items-start justify-center">
    <div class="glass-card neon-border text-center">
        <h2 class="neon text-4xl font-bold mb-4">My CV</h2>
        <p class="mb-4 text-lg">
            Download my latest CV and connect with me on social media!
        </p>
        <!-- Download CV Button -->
        <a href="https://drive.google.com/uc?export=download&id=1l2Lori1sR5laX-b9GhhyBKdZA9ptYKGl" class="download-btn" download>
            <i class="fas fa-file-download mr-2"></i> Download CV (PDF)
        </a>
        <!-- Social Media Links -->
        <div class="flex justify-center mt-6 mb-2">
            <a href="https://www.facebook.com/andonis.tsoukkas" target="_blank" rel="noopener" class="social-link" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com/tsoukkas01" target="_blank" rel="noopener" class="social-link" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.linkedin.com/in/antonis-tsoukkas-3687101b4/?locale=zh_CN&trk=people-guest_people_search-card" target="_blank" rel="noopener" class="social-link" title="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://github.com/Tsoukkas" target="_blank" rel="noopener" class="social-link" title="GitHub">
                <i class="fab fa-github"></i>
            </a>
            <a href="https://x.com/AndonisTsoukkas" target="_blank" rel="noopener" class="social-link" title="X / Twitter">
    <i class="fab fa-twitter"></i>
</a>

        </div>
        <p class="mt-4 text-base text-[#a0e9c1]">
            I’m always open to new opportunities, collaborations, and networking!
        </p>
    </div>
</section>

@endsection
