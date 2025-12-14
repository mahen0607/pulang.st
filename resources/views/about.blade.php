<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Pulang.ST</title>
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
                <li><a href="#about" class="nav-link active">About</a></li>
                <li><a href="{{ route('promo')}}" class="nav-link">Promosi</a></li>
                <li><a href="{{ route('menuku')}}" class="nav-link">Menu</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
    <!-- Hero Section with Images -->
    <section class="container mx-auto px-6 py-16 pt-24">
        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- Image 1 - Coffee Pour -->
            <div class="rounded-2xl overflow-hidden shadow-xl">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800" alt="Coffee Making" class="w-full h-96 object-cover">
            </div>
            
            <!-- Image 2 - Cafe Interior -->
            <div class="rounded-2xl overflow-hidden shadow-xl relative">
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800" alt="Pulang.ST Cafe" class="w-full h-96 object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end">
                    <div class="p-8 text-white">
                        <p class="text-sm mb-2">#ngopijadulu</p>
                        <h2 class="text-3xl title-font font-bold mb-2">PULANG.ST</h2>
                        <p class="text-sm">Vintage Café with a Classic Touch</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Content -->
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl title-font font-bold text-gray-800 mb-6">
                Coffe Pulang ST
            </h1>
            
            <div class="space-y-4 text-gray-700 leading-relaxed">
                <p class="text-lg">
                    Terletak di dekat <span class="font-semibold">Bambu Runcing Surabaya yang ikonik, </span>,
                </p>
                
                <p class="text-lg">
                    <span class="font-semibold">Vintage Café hadir dengan sentuhan unik</span>, menghadirkan mobil klasik yang bagus sebagai daya tarik utama.
                </p>

                <p class="text-2xl font-bold text-gray-800 mt-8">
                    no tlp 085xxxxx
                </p>
            </div>
        </div>
    </section>

    <!-- Gallery Section (Optional) -->
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl title-font font-bold text-center mb-12">Suasana Cafe</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                    <img src="https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=600" alt="Coffee" class="w-full h-64 object-cover">
                </div>
                <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                    <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600" alt="Interior" class="w-full h-64 object-cover">
                </div>
                <div class="rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=600" alt="Vintage Car" class="w-full h-64 object-cover">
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