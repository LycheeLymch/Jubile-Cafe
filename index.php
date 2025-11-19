<?php include 'inc/header.php'; ?>

<main>
    <!-- Mega Slider Section -->
    <section class="mega-slider">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide" style="background-image: url('img/slide1.jpg');">
                    <div class="slide-content">
                        <h1>Pelatihan Profesional K3</h1>
                        <p>Tingkatkan kompetensi dan keselamatan kerja bersama kami.</p>
                        <a href="services.php" class="cta-button">Lihat Layanan</a>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide" style="background-image: url('img/slide2.jpg');">
                     <div class="slide-content">
                        <h1>Konsultasi ISO Terpercaya</h1>
                        <p>Raih sertifikasi internasional dengan bimbingan ahli.</p>
                        <a href="services.php" class="cta-button">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide" style="background-image: url('img/slide3.jpg');">
                     <div class="slide-content">
                        <h1>Solusi Keselamatan Terpadu</h1>
                        <p>Dari perencanaan hingga pengujian alat, kami siap membantu.</p>
                        <a href="contact.php" class="cta-button">Hubungi Kami</a>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </section>

    <!-- About Us Short Section -->
    <section class="about-short container" data-aos="fade-up">
        <div class="glass-card">
            <h2>Tentang Kami</h2>
            <p>Mitratama Servisindo Jaya, berdiri pada bulan September tahun 2018. Dibangun dengan manajemen yang terkelola dengan baik. Dari segi kualitas kelembagaan, dan sumber daya manusia, dengan mengutamakan kepuasan pelanggan.</p>
            <a href="about.php" class="link-arrow">Profil Lengkap</a>
        </div>
    </section>

    <!-- Main Services Section -->
    <section class="main-services container" data-aos="fade-up">
        <h2 class="section-title">Layanan Unggulan Kami</h2>
        <div class="services-grid">
            <div class="service-card" data-tilt>
                <i class="service-icon fas fa-hard-hat"></i>
                <h3>Pelatihan WAH</h3>
                <p>Pelatihan bekerja di ketinggian dengan standar internasional.</p>
            </div>
            <div class="service-card" data-tilt>
                <i class="service-icon fas fa-certificate"></i>
                <h3>Konsultasi ISO</h3>
                <p>Bimbingan lengkap untuk sertifikasi ISO perusahaan Anda.</p>
            </div>
            <div class="service-card" data-tilt>
                <i class="service-icon fas fa-project-diagram"></i>
                <h3>Perencanaan Jaringan</h3>
                <p>Desain dan perencanaan jaringan yang efisien dan aman.</p>
            </div>
             <div class="service-card" data-tilt>
                <i class="service-icon fas fa-tools"></i>
                <h3>Tes Alat Jatuh</h3>
                <p>Pengujian alat pelindung jatuh untuk menjamin keamanan.</p>
            </div>
        </div>
    </section>

    <!-- Counter Section -->
    <section class="counter-section" data-aos="fade-up">
        <div class="container">
            <div class="counter-item">
                <h3 class="counter" data-target="6">0</h3>
                <p>Tahun Pengalaman</p>
            </div>
            <div class="counter-item">
                <h3 class="counter" data-target="1000">0</h3>
                <p>Sertifikat Diterbitkan</p>
            </div>
            <div class="counter-item">
                <h3 class="counter" data-target="50">0</h3>
                <p>Klien Korporat</p>
            </div>
        </div>
    </section>

    <!-- Wahana Pelatihan Grid -->
    <section class="wahana-grid container" data-aos="fade-up">
        <h2 class="section-title">Wahana Pelatihan Modern</h2>
        <div class="wahana-gallery">
            <div class="wahana-item"><img src="img/gallery/wahana1.jpg" alt="Wahana 1"></div>
            <div class="wahana-item"><img src="img/gallery/wahana2.jpg" alt="Wahana 2"></div>
            <div class="wahana-item"><img src="img/gallery/wahana3.jpg" alt="Wahana 3"></div>
        </div>
    </section>

    <!-- Clients Logo List -->
    <section class="clients-section container" data-aos="fade-up">
        <h2 class="section-title">Dipercaya oleh</h2>
        <div class="clients-logos">
            <img src="img/clients/logo1.png" alt="Client 1">
            <img src="img/clients/logo2.png" alt="Client 2">
            <img src="img/clients/logo3.png" alt="Client 3">
            <img src="img/clients/logo4.png" alt="Client 4">
        </div>
    </section>

    <!-- Floating Bubbles Placeholder -->
    <div class="floating-bubbles"></div>

    <!-- Sticky CTA -->
    <a href="contact.php" class="sticky-cta">Daftar Pelatihan</a>

</main>

<?php include 'inc/footer.php'; ?>
