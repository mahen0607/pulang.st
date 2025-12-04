<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo - Pulang.ST</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .title-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <img src="{{ asset('image/logo.png') }}" alt="Pulang ST Logo">
            </div>
            <ul class="nav-menu">
                <li><a href="{{ route('home') }}" class="nav-link">Home</a></li>
                <li><a href="{{ route('about')}}" class="nav-link">About</a></li>
                <li><a href="#promosi" class="nav-link">Promosi</a></li>
                <li><a href="{{ route('menuku')}}" class="nav-link">Menu</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
   <body class="bg-white">
    <!-- Header/Navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <nav class="flex items-center justify-between">
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </nav>
        </div>
    </header>

   <section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-8 text-gray-800"></h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri1.png" alt="Foto 1" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri2.png" alt="Foto 2" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri3.png" alt="Foto 3" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri4.png" alt="Foto 4" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri5.png" alt="Foto 5" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri6.png" alt="Foto 6" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri7.png" alt="Foto 7" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri8.png" alt="Foto 8" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri9.png" alt="Foto 9" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-md">
                <img src="/image/galeri10.png" alt="Foto 10" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <footer class="bg-gray-100 py-12">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-3 mb-6 md:mb-0">
                    <div class="w-16 h-16 bg-500 rounded-xl flex items-center justify-center">
                        <span class="text-white text-3xl"><img src="{{ asset('image/logo.png') }}" alt="Pulang ST Logo"></span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">PULANG.ST</h3>
                        <p class="text-sm text-gray-600">Vintage Coffee Experience</p>
                    </div>
                </div>

                <!-- Social Media Links -->
                <div class="space-y-3">
                    <a href="https://instagram.com/pulang.st" target="_blank" class="flex items-center gap-3 text-gray-700 hover:text-pink-600 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        <span>pulang.st</span>
                    </a>
                    
                    <a href="https://tiktok.com/@PULANG.st" target="_blank" class="flex items-center gap-3 text-gray-700 hover:text-black transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                        <span>PULANG.st</span>
                    </a>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-gray-300 text-center text-gray-600 text-sm">
                <p>&copy; 2025 Pulang.ST. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>