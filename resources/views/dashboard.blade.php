@extends('layouts.app')

@section('title', 'Dashboard - Antonis Tsoukkas')

@section('content')
    <style>
        .dashboard-card {
            max-width: 900px;
            margin: 0 auto 3rem auto;
            background: #142832;
            border-radius: 16px;
            box-shadow: 0 0 32px #00ffae44, 0 6px 24px rgba(0,0,0,0.15);
            padding: 2.5rem 2rem;
            border: 2px solid #00ffae;
            position: relative;
            z-index: 2;
        }
        .dashboard-link {
            background: #001e1a;
            border: 2px solid #00ffae;
            border-radius: 12px;
            box-shadow: 0 0 12px #00ffae33;
            color: #00ffae;
            font-weight: bold;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            padding: 2rem 1rem;
            text-align: center;
            display: block;
        }
        .dashboard-link:hover {
            background: #00332e;
            color: #fff;
            box-shadow: 0 0 24px #00ffae99;
        }
        .dashboard-welcome {
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #00ffae;
            text-shadow: 0 0 8px #00ffae88;
            text-align: center;
        }
        .dashboard-desc {
            color: #a0e9c1;
            text-align: center;
            margin-bottom: 2.5rem;
        }
        @media (max-width: 900px) {
            .dashboard-card {
                padding: 1.2rem 0.5rem;
            }
        }
        @media (max-width: 640px) {
            .dashboard-card {
                padding: 0.7rem 0.2rem;
            }
            .dashboard-link {
                padding: 1.2rem 0.5rem;
                font-size: 1rem;
            }
        }
    </style>

    <main class="flex-grow pt-28">
        <section class="dashboard-card">
            <div class="dashboard-welcome">
                Welcome, {{ Auth::user()->name }}!
            </div>
            <p class="dashboard-desc">
                You have successfully registered and logged in.<br>
                This is your dashboard where you can manage your profile and explore your projects.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 justify-center">
                <a href="{{ url('/projects') }}" class="dashboard-link">
                    <h2 class="text-xl font-semibold mb-2">Projects</h2>
                    <p>Explore projects and contributions.</p>
                </a>
                <a href="{{ url('/contact') }}" class="dashboard-link">
                    <h2 class="text-xl font-semibold mb-2">Contact Support</h2>
                    <p>Get in touch with me!</p>
                </a>
                <a href="{{ route('changePassword') }}" class="dashboard-link">
                    <h2 class="text-xl font-semibold mb-2">Change Password</h2>
                    <p>Update your account password securely.</p>
                </a>
            </div>
        </section>
    </main>
@endsection
