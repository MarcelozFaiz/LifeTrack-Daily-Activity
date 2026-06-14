<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Tangkap data
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $bio = $_POST['bio'];
    $goals = $_POST['goals'];

    // Update nama di session untuk Topbar
    $_SESSION['name'] = $name;

    $profile_pic_query_part = ""; 
    
    // Logika Upload Gambar
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        $file_name = $_FILES['profile_pic']['name'];
        $file_size = $_FILES['profile_pic']['size'];
        
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $allowed_ext)) {
            if ($file_size <= 2097152) { // Maks 2MB
                $new_file_name = "profil_" . $user_id . "_" . time() . "." . $file_ext;
                $upload_dir = "../uploads/";

                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    $profile_pic_query_part = ", profile_pic = '$new_file_name'";
                }
            } else {
                die("<script>alert('Ukuran gambar maksimal 50MB!'); window.history.back();</script>");
            }
        } else {
            die("<script>alert('Format wajib JPG/PNG!'); window.history.back();</script>");
        }
    }

    // Eksekusi update
    $query = "UPDATE users SET name = ?, gender = ?, bio = ?, goals = ? $profile_pic_query_part WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssi", $name, $gender, $bio, $goals, $user_id);
    
    if ($stmt->execute()) {
        header("Location: ../pages/profile.php?status=success");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../pages/profile.php");
}
?>