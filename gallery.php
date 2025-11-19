<?php include 'inc/header.php'; ?>
<?php require 'config.php'; ?>

<main class="gallery-page">
    <section class="page-hero" style="background-image: url('img/gallery-hero.jpg');">
        <div class="container">
            <h1 data-aos="fade-right">Galeri Kegiatan</h1>
            <p data-aos="fade-left">Dokumentasi fasilitas dan kegiatan pelatihan kami.</p>
        </div>
    </section>

    <section class="gallery-section container">
        <?php
        $categories = ['Wahana', 'Kelas', 'Alat'];
        foreach ($categories as $category) {
            $sql = "SELECT * FROM galeri WHERE kategori = ? ORDER BY id DESC";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $category);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo '<h2 class="section-title" data-aos="fade-up">' . htmlspecialchars($category) . ' Pelatihan</h2>';
                    echo '<div class="gallery-grid">';
                    while ($row = $result->fetch_assoc()) {
                        echo '<a href="' . htmlspecialchars($row['path_gambar']) . '" class="gallery-item" data-tilt><img src="' . htmlspecialchars($row['path_gambar']) . '" alt="' . htmlspecialchars($row['judul']) . '"></a>';
                    }
                    echo '</div>';
                }
                $stmt->close();
            }
        }
        ?>
    </section>
</main>

<?php include 'inc/footer.php'; ?>

<script>
    window.addEventListener('load', function() {
        baguetteBox.run('.gallery-grid');
    });
</script>
