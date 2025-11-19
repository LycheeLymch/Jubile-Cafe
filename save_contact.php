<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve form data
    $nama = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $telepon = $conn->real_escape_string(trim($_POST['phone']));
    $pesan = $conn->real_escape_string(trim($_POST['message']));

    // Simple validation
    if (!empty($nama) && !empty($email) && !empty($pesan) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sql = "INSERT INTO kontak (nama, email, telepon, pesan) VALUES (?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $nama, $email, $telepon, $pesan);

            if ($stmt->execute()) {
                // Redirect to a thank you page or back to contact with a success message
                header("Location: contact.php?status=success");
                exit();
            } else {
                // Handle execution error
                header("Location: contact.php?status=error");
                exit();
            }
            $stmt->close();
        } else {
            // Handle preparation error
            header("Location: contact.php?status=error");
            exit();
        }
    } else {
        // Handle invalid data
        header("Location: contact.php?status=invalid");
        exit();
    }
    $conn->close();
} else {
    // Redirect if accessed directly
    header("Location: contact.php");
    exit();
}
?>
