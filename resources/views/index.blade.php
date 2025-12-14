<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulang.ST</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/script.js') }}?v={{ time() }}"></script>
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
                <li><a href="#home" class="nav-link active">Home</a></li>
                <li><a href="{{ route('about') }}" class="nav-link">About</a></li>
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

    <!-- Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1 class="hero-title">PULANG</h1>
            <p class="hero-subtitle">SUDAH SEMESTINYA</p>
        </div>
        <div class="hero-image">
            <img src="{{ asset('image/home.jpeg') }}" alt="Pulang ST Logo">
        </div>
    </section>

    <section class="about" id="about">
        <div class="about-container">
            <div class="about-image">
                <img src="{{ asset('image/ab.png') }}" alt="Coffee">
            </div>
            <div class="about-content">
                <div class="about-box">
                    <p class="about-text">
                       "Terletak di dekat Bambu Runcing Surabaya yang ikonik, 
                        Vintage Cafe hadir dengan sentuhan unik, 
                        menghadirkan mobil klasik yang bagus sebagai daya tarik utama. 
                        Tempat ini memadukan kehangatan kedai kopi yang nyaman 
                        dengan nuansa hangout bertema retro yang dikelilingi koleksi mobil klasik."
                    </p>
                    <div class="flex justify-center mt-4">
                    <button
                    onclick="window.location='{{ route('about') }}'" 
                    class="btn-more">About</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tagline">
        <div class="tagline-container">
            <div class="tagline-logo">
                <img src="{{ asset('image/logo.png') }}" alt="Pulang Logo">
            </div>
            <h2 class="tagline-text">Mampir untuk bersantai dan minum kopi</h2>
            <p class="tagline-quote">
                "Nikmati berbagai pilihan menu di Kedai Pulang, mulai dari Nasi Goreng Bapak,
                 Nasi Ayam Katsu, Spaghetti Katsu, Indomie Special, hingga camilan seperti Roti Panggang,
                  Lumpia Semarang, Chicken Wing, Kentang, dan Platter. Untuk minuman, tersedia Kopi Tubruk,
                   Kopi Susu Gula Aren, Teh Tarik, Kopi Coklat, aneka latte, Wedang Uwuh,
                    hingga minuman segar seperti Milo Dinosaur, Juice Buah, Thai Tea, Green Tea, 
                    Es Teh, Es Jeruk, Es Susu, dan Air Mineral."
            </p>
        </div>
    </section>

    <section class="gallery" id="galery">
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('image/kopi1.png') }}" alt="kopi 1">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('image/kopi2.png') }}" alt="kopi 2">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('image/kopi3.png') }}" alt="kopi 3">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('image/kopi4.jpeg') }}" alt="kopi 4">
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.763099928395!2d112.74182397432389!3d-7.267777992739159!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbddb2a74839%3A0x88761ff5fd601d21!2sMonumen%20Bambu%20Runcing!5e0!3m2!1sid!2sid!4v1765641169081!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="contact-form">
                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <input type="text" placeholder="Nama" style="display:block; width:350px; margin-bottom:20px; padding:15px; border-radius:5px; border:1px solid #ccc;" />
                    <input type="email" placeholder="Email" style="display:block; width:350px; margin-bottom:20px; padding:15px; border-radius:5px; border:1px solid #ccc;" />
                    <input type="text" placeholder="WhatsApp" style="display:block; width:350px; margin-bottom:20px; padding:15px; border-radius:5px; border:1px solid #ccc;" />
                    <button class='submit' type="submit">Kirim</button>
                </form>
            </div>
        </div>
    </section>

<!-- Footer -->
<footer class="footer-custom">
    <div class="footer-container">
        <!-- Main Footer Content -->
        <div class="footer-main">
            <!-- Logo & Brand - KIRI -->
            <div class="footer-brand">
                <img src="{{ asset('image/logo.png') }}" alt="Pulang.ST Logo" class="footer-logo">
                <div class="footer-brand-text">
                    <h3 class="footer-title">PULANG.ST</h3>
                    <p class="footer-subtitle">Vintage Coffee Experience</p>
                </div>
            </div>

            <!-- Social Media - KANAN -->
            <div class="footer-social">
                <!-- Instagram -->
                <a href="https://instagram.com/pulang.st" target="_blank" class="social-link">
                    <svg class="social-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span class="social-text">pulang.st</span>
                </a>

                <!-- TikTok -->
                <a href="https://tiktok.com/@PULANG.st" target="_blank" class="social-link">
                    <svg class="social-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                    </svg>
                    <span class="social-text">PULANG.st</span>
                </a>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-copyright">
            <p>© {{ date('Y') }} Pulang.ST. All rights reserved.</p>
        </div>
    </div>
</footer>
<script type="text/javascript">
  (function(d, t) {
      var v = d.createElement(t), s = d.getElementsByTagName(t)[0];
      v.onload = function() {
        window.voiceflow.chat.load({
          verify: { projectID: '6929a704493dc623dd4cc033' },
          url: 'https://general-runtime.voiceflow.com',
          versionID: 'production',
          voice: {
            url: "https://runtime-api.voiceflow.com"
          }
        });
      }
      v.src = "https://cdn.voiceflow.com/widget-next/bundle.mjs"; v.type = "text/javascript"; s.parentNode.insertBefore(v, s);
  })(document, 'script');
</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>