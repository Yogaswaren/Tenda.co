<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image']) && isset($_POST['section_name'])) {
    $section_name = $conn->real_escape_string($_POST['section_name']);

    // Directory setup
    $target_dir = "../wp-content/uploads/dynamic/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (in_array($file_ext, $allowed_exts)) {
        $new_filename = $section_name . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $db_filepath = "wp-content/uploads/dynamic/" . $new_filename;

            // Check if exist
            $check = $conn->query("SELECT id FROM homepage_images WHERE section_name='$section_name'");
            if ($check->num_rows > 0) {
                $sql = "UPDATE homepage_images SET image_path='$db_filepath' WHERE section_name='$section_name'";
            } else {
                $sql = "INSERT INTO homepage_images (section_name, image_path) VALUES ('$section_name', '$db_filepath')";
            }

            if ($conn->query($sql) === TRUE) {
                $_SESSION['msg'] = "Gambar berhasil diperbarui!";
            } else {
                $_SESSION['err'] = "Gagal memperbarui database.";
            }
        } else {
            $_SESSION['err'] = "Gagal mengunggah file gambar.";
        }
    } else {
        $_SESSION['err'] = "Format file tidak didukung. Harap gunakan JPG, PNG, WEBP, atau GIF.";
    }
} else {
    $_SESSION['err'] = "Permintaan tidak valid.";
}

header("Location: index.php");
exit();
?>