<?php include 'inc/header.php'; ?>

<main class="contact-page">
    <section class="page-hero" style="background-image: url('img/contact-hero.jpg');">
        <div class="container">
            <h1 data-aos="fade-right">Hubungi Kami</h1>
            <p data-aos="fade-left">Kami siap membantu Anda. Kirimkan pertanyaan Anda melalui form di bawah ini.</p>
        </div>
    </section>

    <section class="contact-section container">
        <div class="contact-info" data-aos="fade-right">
            <h2>Informasi Kontak</h2>
            <p><i class="fas fa-map-marker-alt"></i> Jl. Contoh Alamat No. 123, Jakarta, Indonesia</p>
            <p><i class="fas fa-phone"></i> (021) 123-4567</p>
            <p><i class="fas fa-envelope"></i> info@mitratama.co.id</p>

            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521160352596!2d106.82715281534226!3d-6.194420195514935!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4236a2b0e09%3A0x33b123a11f2f275b!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1623145698888!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <div class="contact-form" data-aos="fade-left">
            <h2>Kirim Pesan</h2>
            <form action="save_contact.php" method="POST">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                 <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="cta-button">Kirim</button>
            </form>
        </div>
    </section>
</main>

<?php include 'inc/footer.php'; ?>
