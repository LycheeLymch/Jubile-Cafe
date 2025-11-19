<?php include 'inc/header.php'; ?>
<?php require 'config.php'; ?>

<main class="schedule-page">
    <section class="page-hero" style="background-image: url('img/schedule-hero.jpg');">
        <div class="container">
            <h1 data-aos="fade-right">Jadwal Pelatihan</h1>
            <p data-aos="fade-left">Temukan jadwal pelatihan yang sesuai dengan kebutuhan Anda dan daftar sekarang.</p>
        </div>
    </section>

    <section class="schedule-table-section container" data-aos="fade-up">
        <h2 class="section-title">Jadwal Pelatihan 2025</h2>
        <div class="table-responsive">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th>Tanggal</th>
                        <th>Training</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch schedule data from the database
                    $sql = "SELECT * FROM jadwal ORDER BY tanggal_mulai ASC";
                    $result = $conn->query($sql);
                    $count = 1;

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Format the date
                            $month = date('F', strtotime($row["tanggal_mulai"]));
                            $date_range = date('d', strtotime($row["tanggal_mulai"])) . " - " . date('d', strtotime($row["tanggal_selesai"]));

                            echo "<tr>";
                            echo "<td>" . $count++ . "</td>";
                            echo "<td>" . htmlspecialchars($month) . "</td>";
                            echo "<td>" . htmlspecialchars($date_range) . "</td>";
                            echo "<td>" . htmlspecialchars($row["nama_pelatihan"]) . "</td>";
                            echo '<td><a href="register.php?id=' . $row["id"] . '" class="cta-button-secondary">Daftar</a></td>';
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Belum ada jadwal yang tersedia.</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include 'inc/footer.php'; ?>
