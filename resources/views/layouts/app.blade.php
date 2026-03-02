<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RestoranQ - @yield('title', 'Pengalaman Bersantap Modern')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #fcfcfc;
            }
            h1, h2, h3, h4, h5, h6, .font-serif {
                font-family: 'Playfair Display', serif;
            }
        </style>
    </head>
    <body class="antialiased text-gray-800">
        
        @include('partials.navbar')

        <main>
            @yield('content')
        </main>

        @include('partials.footer')

        <!-- Scroll listener for navbar transparency -->
        <script>
            window.addEventListener('scroll', function() {
                var navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('bg-white/95', 'shadow-sm');
                    navbar.classList.remove('bg-transparent');
                } else {
                    navbar.classList.remove('bg-white/95', 'shadow-sm');
                    navbar.classList.add('bg-transparent');
                }
            });
        </script>
    </body>
</html>
