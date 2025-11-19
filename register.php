<?php include 'inc/header.php'; ?>
<?php require 'config.php'; ?>

<main class="register-page">
    <section class="page-hero" style="background-image: url('img/register-hero.jpg');">
        <div class="container">
            <h1 data-aos="fade-right">Daftar Pelatihan</h1>
        </div>
    </section>

    <section class="register-form-section container" data-aos="fade-up">
        <?php
        if(isset($_GET['id'])){
            $jadwal_id = $_GET['id'];
            $result = $conn->query("SELECT nama_pelatihan FROM jadwal WHERE id = $jadwal_id");
            if($result->num_rows > 0){
                $jadwal = $result->fetch_assoc();
        ?>
                <h2 class="section-title">Form Pendaftaran: <?php echo htmlspecialchars($jadwal['nama_pelatihan']); ?></h2>
                <form action="save_register.php" method="POST" class="contact-form">
                    <input type="hidden" name="jadwal_id" value="<?php echo $jadwal_id; ?>">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="telepon">Nomor Telepon</label>
                        <input type="tel" id="telepon" name="telepon" required>
                    </div>
                    <div class="form-group">
                        <label for="perusahaan">Nama Perusahaan (Opsional)</label>
                        <input type="text" id="perusahaan" name="perusahaan">
                    </div>
                    <button type="submit" class="cta-button">Daftar</button>
                </form>
        <?php
            } else {
                echo "<p>Jadwal tidak ditemukan.</p>";
            }
        } else {
            echo "<p>Silakan pilih jadwal terlebih dahulu.</p>";
        }
        ?>
    </section>
</main>

<?php include 'inc/footer.php'; ?>
