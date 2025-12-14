<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Pulang.ST</title>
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
                <li><a href="{{ route('about')}}" class="nav-link">About</a></li>
                <li><a href="{{ route('promo')}}" class="nav-link">Promosi</a></li>
                <li><a href="#menu" class="nav-link active">Menu</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

<div style="margin:0; padding:30px; font-family: Times new romans, bold; background: #fff;">
    <!-- Container utama -->
  <div style="position: relative; width: 1100px; margin: 120px auto 0 auto; padding: 36px 44px; 
              border: 4px solid #000; border-radius: 12px; box-sizing: border-box; overflow: hidden;">

    <!-- Garis biru atas -->
    <div style="position: absolute; left: 6px; right: 6px; top: 6px; height: 6px; background: #0ea1e0; border-radius: 6px 6px 0 0;"></div>

    <!-- WATERMARK -->
    <img src="{{ asset('image/logo.png') }}" alt="watermark" style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%) scale(1.6); 
                                               opacity: 0.07; pointer-events: none; z-index: 1; width: 300px;">

    <!-- Konten utama -->
    <div style="position: relative; z-index: 2;">

      <!-- Logo kanan atas -->
      <div style="display: flex; justify-content: flex-end; align-items: flex-start; margin-bottom: 12px;">
        <img src="{{ asset('image/logo.png') }}" alt="logo" style="width: 160px; height: auto; display: block;">
      </div>

      <!-- Bagian konten: dua kolom -->
      <div style="display: flex; gap: 40px; align-items: flex-start;">

        <!-- Kiri: daftar menu (DYNAMIC) -->
        <div style="flex: 1 1 520px; box-sizing: border-box; padding-right: 10px;">

          <!-- Loading State -->
          <div id="loading" style="text-align: center; padding: 40px; font-size: 16px; color: #666;">
            <i class="fas fa-spinner fa-spin"></i> Memuat menu...
          </div>

          <!-- Error State -->
          <div id="error" style="display: none; text-align: center; padding: 20px; color: #e74c3c;">
            <p>❌ Gagal memuat menu. <a href="#" onclick="location.reload()" style="color: #3498db; text-decoration: underline;">Coba lagi</a></p>
          </div>

          <!-- Kategori Coffee -->
          <div id="coffee-section" style="margin-bottom: 0; display: none;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-bottom: 8px;">Coffee</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div id="coffee-items" style="font-size: 16px; line-height: 1.8;"></div>
          </div>

          <!-- Kategori Non Kopi -->
          <div id="nonkopi-section" style="margin-top: 18px; margin-bottom: 8px; display: none;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-bottom: 8px;">Non Kopi</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div id="nonkopi-items" style="font-size: 16px; line-height: 1.8;"></div>
          </div>

          <!-- Kategori Food -->
          <div id="food-section" style="margin-top: 28px; margin-bottom: 12px; display: none;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 100%; margin-bottom: 6px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-top:8px;">Food</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 100%; margin-top:8px;"></div>
            <div id="food-items" style="display:flex; gap: 24px; font-size:16px; margin-top: 12px;"></div>
          </div>

          <!-- Kategori Snack -->
          <div id="snack-section" style="margin-top: 18px; display: none;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-bottom: 8px;">Snack</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div id="snack-items" style="font-size: 16px; line-height: 1.8;"></div>
          </div>

        </div>

        <!-- Kanan: deskripsi -->
        <div style="flex: 0 0 360px; box-sizing: border-box; padding-left: 10px;">
          <div style="font-family: 'Times New Roman', Times, serif; font-size: 14px; text-align: center; line-height:1.6; margin-bottom: 50px;">
            <em>"Terletak di dekat Bambu Runcing Surabaya yang ikonik, Vintage Café hadir dengan sentuhan unik, menghadirkan mobil klasik yang bagus sebagai daya tarik utama. Tempat ini memadukan kehangatan kedai kopi yang nyaman dengan nuansa hangout bernuansa retro yang dikelilingi koleksi mobil klasik."</em>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Garis biru bawah -->
    <div style="position: absolute; left: 6px; right: 6px; bottom: 6px; height: 6px; background: #0ea1e0; border-radius: 0 0 6px 6px;"></div>
  </div>
</div>

  <div class="flex justify-center mt-6">
    <button 
        onclick="window.location='{{ auth()->check() && auth()->user()->role === 'admin' ? route('orders.create') : route('checkout') }}'" 
        class="bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800 mb-20">
        Pesan Sekarang
    </button>
  </div>

     <!-- Footer -->
    <footer class="bg-gray-100 py-12">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="flex items-center gap-3 mb-6 md:mb-0">
                    <div class="w-16 h-16 bg-500 rounded-xl flex items-center justify-center">
                        <span class="text-white text-3xl"><img src="{{ asset('image/logo.png') }}" alt="Pulang ST Logo"></span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">PULANG.ST</h3>
                        <p class="text-sm text-gray-600">Vintage Coffee Experience</p>
                    </div>
                </div>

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
    
    <!-- JavaScript untuk Load Menu dari API -->
    <script>
    // Format harga singkat (10k, 15k, dll)
    function formatHargaSingkat(angka) {
        const ribuan = Math.round(angka / 1000);
        return ribuan + 'k';
    }

    // Load Menu dari API
    async function loadMenus() {
        try {
            const response = await fetch('/api/menus');
            
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            
            const menus = await response.json();
            
            console.log('Menus loaded:', menus); // Debug - CEK INI DI CONSOLE
            
            // Hide loading
            document.getElementById('loading').style.display = 'none';
            
            // Display Coffee (support berbagai variasi)
            const coffeeItems = menus.Coffee || menus.coffee || menus.Kopi || menus.kopi || [];
            if (coffeeItems.length > 0) {
                document.getElementById('coffee-section').style.display = 'block';
                document.getElementById('coffee-items').innerHTML = coffeeItems.map(item => `
                    <div style="display:flex; justify-content:space-between;">
                        <div>~${item.name}</div>
                        <div style="min-width:50px; text-align:right;">${formatHargaSingkat(item.price)}</div>
                    </div>
                `).join('');
            }
            
            // Display Non Kopi (support SEMUA variasi)
            const nonKopiItems = menus['Non-Kopi'] || 
                                 menus['Non-kopi'] || 
                                 menus['NonKopi'] || 
                                 menus['non-kopi'] || 
                                 menus['Non-Coffee'] || 
                                 menus['non-coffee'] || 
                                 [];
            
            if (nonKopiItems.length > 0) {
                document.getElementById('nonkopi-section').style.display = 'block';
                document.getElementById('nonkopi-items').innerHTML = nonKopiItems.map(item => `
                    <div style="display:flex; justify-content:space-between;">
                        <div>~${item.name}</div>
                        <div style="min-width:50px; text-align:right;">${formatHargaSingkat(item.price)}</div>
                    </div>
                `).join('');
            }
            
            // Display Food
            const foodItems = menus.Food || menus.food || menus.Makanan || menus.makanan || [];
            if (foodItems.length > 0) {
                document.getElementById('food-section').style.display = 'block';
                
                // Split into 2 columns
                const mid = Math.ceil(foodItems.length / 2);
                const col1 = foodItems.slice(0, mid);
                const col2 = foodItems.slice(mid);
                
                document.getElementById('food-items').innerHTML = `
                    <div style="flex:1;">
                        ${col1.map(item => `
                            <div style="display:flex; justify-content:space-between;">
                                <div>~${item.name}</div>
                                <div style="min-width:50px; text-align:right;">${formatHargaSingkat(item.price)}</div>
                            </div>
                        `).join('')}
                    </div>
                    <div style="flex:1;">
                        ${col2.map(item => `
                            <div style="display:flex; justify-content:space-between;">
                                <div>~${item.name}</div>
                                <div style="min-width:50px; text-align:right;">${formatHargaSingkat(item.price)}</div>
                            </div>
                        `).join('')}
                    </div>
                `;
            }
            
            // Display Snack
            const snackItems = menus.Snack || menus.snack || [];
            if (snackItems.length > 0) {
                document.getElementById('snack-section').style.display = 'block';
                document.getElementById('snack-items').innerHTML = snackItems.map(item => `
                    <div style="display:flex; justify-content:space-between;">
                        <div>~${item.name}</div>
                        <div style="min-width:50px; text-align:right;">${formatHargaSingkat(item.price)}</div>
                    </div>
                `).join('');
            }
            
            // Jika tidak ada menu sama sekali
            const hasAnyMenu = coffeeItems.length > 0 || nonKopiItems.length > 0 || 
                               foodItems.length > 0 || snackItems.length > 0;
            
            if (!hasAnyMenu) {
                document.getElementById('loading').innerHTML = '<p style="color: #999;">Belum ada menu tersedia.</p>';
                document.getElementById('loading').style.display = 'block';
            }
            
        } catch (error) {
            console.error('Error loading menus:', error);
            document.getElementById('loading').style.display = 'none';
            document.getElementById('error').style.display = 'block';
        }
    }

    // Load saat halaman siap
    document.addEventListener('DOMContentLoaded', loadMenus);
</script>
</body>
</html>