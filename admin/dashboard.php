<?php
// Initialize the session
require '../config.php';

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/admin-styles.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>
            </header>
            <section class="dashboard-summary">
                <div class="summary-card">
                    <h4>Total Jadwal</h4>
                    <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) FROM jadwal");
                        echo $result->fetch_row()[0];
                        ?>
                    </p>
                </div>
                <div class="summary-card">
                    <h4>Total Pesan Kontak</h4>
                     <p>
                        <?php
                        $result = $conn->query("SELECT COUNT(*) FROM kontak");
                        echo $result->fetch_row()[0];
                        ?>
                    </p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
