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
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="{{ route('promo')}}" class="nav-link">Promosi</a></li>
                <li><a href="#menu" class="nav-link">Menu</a></li>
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

    <!-- Garis biru atas (di dalam border) -->
    <div style="position: absolute; left: 6px; right: 6px; top: 6px; height: 6px; background: #0ea1e0; border-radius: 6px 6px 0 0;"></div>

    <!-- Garis biru kiri (opsional tipis) -->
    <div style="position: absolute; left: 6px; top: 6px; bottom: 6px; width: 6px; background: transparent; border-radius: 6px;"></div>

    <!-- WATERMARK (logo diperbesar, transparan) -->
    <img src="image/logo.png" alt="watermark" style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%) scale(1.6); 
                                               opacity: 0.07; pointer-events: none; z-index: 1; width: 300px;">

    <!-- Konten utama di atas watermark (z-index lebih tinggi) -->
    <div style="position: relative; z-index: 2;">

      <!-- Logo kanan atas -->
      <div style="display: flex; justify-content: flex-end; align-items: flex-start; margin-bottom: 12px;">
        <img src="image/logo.png" alt="logo" style="width: 160px; height: auto; display: block;">
      </div>

      <!-- Bagian konten: dua kolom -->
      <div style="display: flex; gap: 40px; align-items: flex-start;">

        <!-- Kiri: daftar menu (lebar besar) -->
        <div style="flex: 1 1 520px; box-sizing: border-box; padding-right: 10px;">

          <!-- Kategori Kopi -->
          <div style="margin-bottom: 0;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-bottom: 8px;">Kopi</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>

            <!-- Item list -->
            <div style="font-size: 16px; line-height: 1.8;">
              <div style="display:flex; justify-content:space-between;"><div>~Kopi Tubruk</div><div style="min-width:50px; text-align:right;">10k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Kopi susu gula aren</div><div style="min-width:50px; text-align:right;">12k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Kopi coklat</div><div style="min-width:50px; text-align:right;">12k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Kopi Oreo latte</div><div style="min-width:50px; text-align:right;">15k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Kopi Caramel latte</div><div style="min-width:50px; text-align:right;">15k</div></div>
            </div>
          </div>

          <!-- Non kopi -->
          <div style="margin-top: 18px; margin-bottom: 8px;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-bottom: 8px;">Non kopi</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 80%; margin-bottom: 8px;"></div>

            <div style="font-size: 16px; line-height: 1.8;">
              <div style="display:flex; justify-content:space-between;"><div>~Lemon Tea</div><div style="min-width:50px; text-align:right;">10k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Tea Panas</div><div style="min-width:50px; text-align:right;">8k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Tea Tarik</div><div style="min-width:50px; text-align:right;">12k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Wedang Uwuh</div><div style="min-width:50px; text-align:right;">10k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Thai Tea</div><div style="min-width:50px; text-align:right;">15k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Green Tea</div><div style="min-width:50px; text-align:right;">12k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Lemon Tea</div><div style="min-width:50px; text-align:right;">10k</div></div>
            </div>
          </div>

          <!-- Garis pemisah kategori makanan (panjang) -->
          <div style="margin-top: 28px; margin-bottom: 12px;">
            <div style="height: 6px; border-bottom: 3px solid #111; width: 100%; margin-bottom: 6px;"></div>
            <div style="font-family: 'Times New Roman', Times, serif; font-size: 18px; margin-top:8px;">Makanan</div>
            <div style="height: 6px; border-bottom: 3px solid #111; width: 100%; margin-top:8px;"></div>
          </div>

          <!-- Makanan: dua kolom kecil di dalam kolom kiri (agar layout mirip figma - tapi akan sejajar dengan kolom kanan) -->
          <div style="display:flex; gap: 24px; font-size:16px;">
            <div style="flex:1;">
              <div style="display:flex; justify-content:space-between;"><div>~Nasi Goreng Bapak</div><div style="min-width:50px; text-align:right;">15k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Nasi Ayam Katsu</div><div style="min-width:50px; text-align:right;">15k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Spaghetti Katsu</div><div style="min-width:50px; text-align:right;">20k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Spaghetti</div><div style="min-width:50px; text-align:right;">12k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Indomie Spesial</div><div style="min-width:50px; text-align:right;">10k</div></div>
            </div>

            <div style="flex:1;">
              <div style="display:flex; justify-content:space-between;"><div>~Roti Panggang</div><div style="min-width:50px; text-align:right;">10k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Kentang</div><div style="min-width:50px; text-align:right;">15k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Chiken Wings</div><div style="min-width:50px; text-align:right;">20k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Lumpia Semarang</div><div style="min-width:50px; text-align:right;">17k</div></div>
              <div style="display:flex; justify-content:space-between;"><div>~Sosis bakar</div><div style="min-width:50px; text-align:right;">10k</div></div>
            </div>
          </div>

        </div> <!-- akhir kiri -->

        <!-- Kanan: deskripsi & beberapa item ringkas -->
        <div style="flex: 0 0 360px; box-sizing: border-box; padding-left: 10px;">

          <!-- Deskripsi (tengah kanan) -->
          <div style="font-family: 'Times New Roman', Times, serif; font-size: 14px; text-align: justify; line-height:1.6; margin-bottom: 24px;">
            <em>“Terletak di dekat Bambu Runcing Surabaya yang ikonik, Vintage Café hadir dengan sentuhan unik, menghadirkan mobil klasik yang bagus sebagai daya tarik utama. Tempat ini memadukan kehangatan kedai kopi yang nyaman dengan nuansa hangout bernuansa retro yang dikelilingi koleksi mobil klasik.”</em>
          </div>

          <!-- Beberapa item di kanan (agar tampak seimbang dengan kiri) -->
          <div style="font-size:16px; line-height:1.9;">
            <div style="display:flex; justify-content:space-between;"><div>Roti Panggang</div><div style="min-width:50px; text-align:right;">10k</div></div>
            <div style="display:flex; justify-content:space-between;"><div>Kentang</div><div style="min-width:50px; text-align:right;">10k</div></div>
            <div style="display:flex; justify-content:space-between;"><div>Chiken Wings</div><div style="min-width:50px; text-align:right;">20k</div></div>
            <div style="display:flex; justify-content:space-between;"><div>Lumpia Semarang</div><div style="min-width:50px; text-align:right;">17k</div></div>
            <div style="display:flex; justify-content:space-between;"><div>Sosis bakar</div><div style="min-width:50px; text-align:right;">10k</div></div>
          </div>

        </div> <!-- akhir kanan -->

      </div> <!-- akhir row dua kolom -->

    </div> <!-- akhir konten utama over watermark -->

    <!-- Garis biru bawah (di dalam border) -->
    <div style="position: absolute; left: 6px; right: 6px; bottom: 6px; height: 6px; background: #0ea1e0; border-radius: 0 0 6px 6px;"></div>

  </div> <!-- akhir container utama -->
  </div>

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
</body>
</html>