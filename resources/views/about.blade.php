@extends('layouts.app')

@section('content')
    <!-- Coding GIF as background -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" 
         class="fixed inset-0 w-full h-full object-cover -z-10">

    <!-- About Me Section -->
    <section id="home" class="pt-32 pb-16 px-2 min-h-screen flex items-start justify-center">
        <div class="glass-card neon-border">
            <h2 class="neon text-4xl font-bold mb-4 text-center">About Me</h2>
            <h3 class="text-xl font-semibold neon mb-6 text-center">Web Developer</h3>

            <p class="mb-6">
                Antonis Tsoukkas is a skilled <span class="neon">Web Developer</span> at Citizens in Power, with a Bachelor’s degree in Computer Science and Applied Informatics from the University of Macedonia. Antonis works on a variety of websites, where he not only develops them but also creates and adds content, ensuring seamless integration and an engaging user experience.
            </p>
            <p class="mb-6">
                His expertise spans multiple programming languages including <span class="neon">HTML5</span>, <span class="neon">PHP</span>, <span class="neon">Java</span>, <span class="neon">CSS</span>, <span class="neon">C</span>, <span class="neon">C++</span>, <span class="neon">C#</span>, and more. He also has hands-on experience with <span class="neon">Android Studio</span> and other relevant software tools, enabling him to develop applications and manage diverse technical environments.
            </p>
            <p class="mb-6">
                In addition to development, Antonis is proficient in server management, as well as domain and DNS management, ensuring that websites and applications run smoothly and securely. He is also skilled at troubleshooting technical issues, optimizing performance, and integrating content seamlessly.
            </p>
            <p class="mb-6">
                Antonis further enhances user experience with his <span class="neon">Canva</span> design skills, creating visually engaging content for web platforms.
            </p>
            <p class="mb-6">
                Driven by a passion for technology, Antonis combines his broad skill set to deliver high-quality, impactful solutions tailored to each project’s unique needs.
            </p>
        </div>
    </section>
@endsection
