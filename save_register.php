<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jadwal_id = $_POST['jadwal_id'];
    $nama = $conn->real_escape_string(trim($_POST['nama_lengkap']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $telepon = $conn->real_escape_string(trim($_POST['telepon']));
    $perusahaan = $conn->real_escape_string(trim($_POST['perusahaan']));

    // Simple validation
    if (!empty($nama) && !empty($email) && !empty($telepon) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sql = "INSERT INTO peserta (jadwal_id, nama_lengkap, email, telepon, perusahaan) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("issss", $jadwal_id, $nama, $email, $telepon, $perusahaan);

            if ($stmt->execute()) {
                header("Location: schedule.php?status=success");
                exit();
            } else {
                header("Location: register.php?id=$jadwal_id&status=error");
                exit();
            }
            $stmt->close();
        }
    } else {
        header("Location: register.php?id=$jadwal_id&status=invalid");
        exit();
    }
    $conn->close();
} else {
    header("Location: schedule.php");
    exit();
}
?>
