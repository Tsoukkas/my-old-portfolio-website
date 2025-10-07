@extends('layouts.app')

@section('title', 'Weather App - Antonis Tsoukkas')

@section('content')
    <style>
        .weather-card {
            max-width: 350px;
            margin: 0 auto;
            margin-top: 7rem;
            border-radius: 18px;
            box-shadow: 0 0 30px #00ffae44;
            background: rgba(20,40,50,0.9);
            padding: 2.5rem 2rem;
        }
        .weather-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem auto;
            display: block;
        }
        @media (max-width: 500px) {
            .weather-card {
                margin-top: 3.5rem;
                padding: 1.5rem 0.5rem;
            }
        }
    </style>

    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif"
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10" />

    <!-- Weather App Card -->
    <div class="pt-24 flex justify-center items-start min-h-screen">
        <div class="weather-card neon-border">
            <h1 class="text-3xl font-bold neon mb-6 text-center">Weather App</h1>
            <div class="flex flex-col items-center">
                <input type="text" id="cityInput"
                       class="px-4 py-2 rounded neon-border mb-4 w-full text-center bg-[#1a2a2f] text-[#d0f9c1] focus:outline-none focus:ring-2 focus:ring-[#00ffae]"
                       placeholder="Enter city name">
                <button onclick="getWeather()"
                        class="neon-border neon px-6 py-2 rounded-lg font-bold hover:bg-[#00ffae] hover:text-[#142832] transition mb-2">
                    Check
                </button>
                <div id="weatherResult" class="mt-6 text-lg w-full text-center"></div>
            </div>
        </div>
    </div>

    <script>
        // Weather App Logic
        async function getWeather() {
            const city = document.getElementById('cityInput').value.trim();
            if (!city) {
                showError("Please enter a city name");
                return;
            }

            const apiKey = 'bd1596382938b233b1cd507e25a7754c'; // Your API key here
            const url = `https://api.openweathermap.org/data/2.5/weather?q=${encodeURIComponent(city)}&appid=${apiKey}&units=metric`;

            try {
                showLoading();
                const res = await fetch(url);

                if (!res.ok) {
                    const errorData = await res.json();
                    throw new Error(errorData.message || 'City not found');
                }

                const data = await res.json();
                displayWeather(data);
            } catch (error) {
                showError(error.message);
            }
        }

        function displayWeather(data) {
            const weatherHTML = `
              
                <div class="neon text-2xl mb-2">${data.name}, ${data.sys?.country || ''}</div>
                <div class="mb-1">🌡️ <b>${Math.round(data.main.temp)}°C</b></div>
                <div class="mb-1 capitalize">${data.weather[0].description}</div>
                <div class="mb-1">💧 Humidity: ${data.main.humidity}%</div>
                <div>💨 Wind: ${data.wind.speed} m/s</div>
            `;
            document.getElementById('weatherResult').innerHTML = weatherHTML;
        }

        function showError(message) {
            document.getElementById('weatherResult').innerHTML = `
                <div class="text-[#ff3c7e]">${message}</div>
            `;
        }

        function showLoading() {
            document.getElementById('weatherResult').innerHTML = `
                <div class="neon">Loading...</div>
            `;
        }

        // Enter key support
        document.getElementById('cityInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') getWeather();
        });
    </script>
@endsection
