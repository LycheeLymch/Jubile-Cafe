<?php
require '../config.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){ header("location: login.php"); exit; }

// Initialize variables for the form
$edit_id = '';
$edit_nama = '';
$edit_mulai = '';
$edit_selesai = '';
$edit_lokasi = '';

// Handle form submission for adding/editing schedule
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_jadwal'])) {
    $nama = $_POST['nama_pelatihan'];
    $mulai = $_POST['tanggal_mulai'];
    $selesai = $_POST['tanggal_selesai'];
    $lokasi = $_POST['lokasi'];
    $id = $_POST['id'];

    if (empty($id)) {
        // Add new
        $sql = "INSERT INTO jadwal (nama_pelatihan, tanggal_mulai, tanggal_selesai, lokasi) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nama, $mulai, $selesai, $lokasi);
    } else {
        // Update existing
        $sql = "UPDATE jadwal SET nama_pelatihan=?, tanggal_mulai=?, tanggal_selesai=?, lokasi=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nama, $mulai, $selesai, $lokasi, $id);
    }

    $stmt->execute();
    header("location: jadwal-manage.php");
    exit;
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM jadwal WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("location: jadwal-manage.php");
    exit;
}

// Handle edit request
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $sql = "SELECT * FROM jadwal WHERE id = ?";
    if($stmt = $conn->prepare($sql)){
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows == 1){
            $row = $result->fetch_assoc();
            $edit_id = $row['id'];
            $edit_nama = $row['nama_pelatihan'];
            $edit_mulai = $row['tanggal_mulai'];
            $edit_selesai = $row['tanggal_selesai'];
            $edit_lokasi = $row['lokasi'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jadwal</title>
    <link rel="stylesheet" href="../css/admin-styles.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <h2><?php echo empty($edit_id) ? 'Tambah Jadwal Baru' : 'Edit Jadwal'; ?></h2>

            <form action="jadwal-manage.php" method="post" class="admin-form">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                <div class="form-group">
                    <label>Nama Pelatihan</label>
                    <input type="text" name="nama_pelatihan" value="<?php echo htmlspecialchars($edit_nama); ?>" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="<?php echo $edit_mulai; ?>" required>
                </div>
                 <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="<?php echo $edit_selesai; ?>" required>
                </div>
                 <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" value="<?php echo htmlspecialchars($edit_lokasi); ?>" required>
                </div>
                <button type="submit" name="save_jadwal" class="btn"><?php echo empty($edit_id) ? 'Simpan' : 'Update'; ?></button>
            </form>

            <h2 style="margin-top: 2rem;">Daftar Jadwal</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelatihan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM jadwal ORDER BY id DESC");
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".$row['id']."</td>";
                        echo "<td>".$row['nama_pelatihan']."</td>";
                        echo "<td>".$row['tanggal_mulai']." s/d ".$row['tanggal_selesai']."</td>";
                        echo "<td>".$row['lokasi']."</td>";
                        echo "<td><a href='?edit=".$row['id']."'>Edit</a> | <a href='?delete=".$row['id']."'>Hapus</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
