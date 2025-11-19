<?php
require '../config.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){ header("location: login.php"); exit; }

// Handle file upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["gambar"])) {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];

    $target_dir = "../img/gallery/";
    $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $path = "img/gallery/" . basename($_FILES["gambar"]["name"]);
            $sql = "INSERT INTO galeri (judul, kategori, path_gambar) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $judul, $kategori, $path);
            $stmt->execute();
        }
    }
    header("location: gallery-manage.php");
    exit;
}

// Handle deletion
if (isset($_GET['delete'])) {
    // First, get the file path to delete the actual file
    $id = $_GET['delete'];
    $sql_select = "SELECT path_gambar FROM galeri WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $stmt_select->bind_result($path_gambar);
    if($stmt_select->fetch()){
        if (file_exists('../' . $path_gambar)) {
            unlink('../' . $path_gambar);
        }
    }
    $stmt_select->close();

    // Then, delete the record from the database
    $sql_delete = "DELETE FROM galeri WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    $stmt_delete->execute();
    header("location: gallery-manage.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Galeri</title>
    <link rel="stylesheet" href="../css/admin-styles.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <h2>Kelola Galeri</h2>

            <form action="gallery-manage.php" method="post" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>Judul Gambar</label>
                    <input type="text" name="judul" required>
                </div>
                 <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="Wahana">Wahana Pelatihan</option>
                        <option value="Kelas">Ruang Kelas</option>
                        <option value="Alat">Alat Pelatihan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Upload Gambar</label>
                    <input type="file" name="gambar" required>
                </div>
                <button type="submit" class="btn">Upload</button>
            </form>

            <div class="gallery-admin-grid">
                 <?php
                    $result = $conn->query("SELECT * FROM galeri ORDER BY id DESC");
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='gallery-admin-item'>";
                        echo "<img src='../".$row['path_gambar']."' alt='".$row['judul']."'>";
                        echo "<p>".$row['judul']."</p>";
                        echo "<a href='?delete=".$row['id']."'>Hapus</a>";
                        echo "</div>";
                    }
                ?>
            </div>
        </main>
    </div>
</body>
</html>
