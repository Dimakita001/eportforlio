<?php

// connect to database and include authentication functions
require "../config/db.php";
require "../actions/authentication.php";
session_start();

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user = getUserById($conn, $_SESSION["user_id"]);
$success = "";
$error = "";

// Allowed file types
$allowed_ext = ["jpg", "jpeg", "png"];

function uploadFile($fileKey, $uploadPath, $allowed_ext) {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]["error"] !== UPLOAD_ERR_OK) {
        return ["success" => false, "message" => "No file uploaded."];
    }

    $fileTmp = $_FILES[$fileKey]["tmp_name"];
    $fileName = $_FILES[$fileKey]["name"];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        return ["success" => false, "message" => "Invalid file type! JPG/PNG only."];
    }

    $newName = uniqid() . "." . $ext;  
    $target = $uploadPath . $newName;

    if (move_uploaded_file($fileTmp, $target)) {
        return ["success" => true, "filename" => $newName];
    }

    return ["success" => false, "message" => "Failed to upload file."];
}

// Handle uploads
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Upload profile picture
    if (isset($_FILES["profile_picture"])) {
        $upload = uploadFile("profile_picture", "../uploads/users/", $allowed_ext);

        if ($upload["success"]) {
            // Save to Database
            $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
            $stmt->bind_param("si", $upload["filename"], $_SESSION["user_id"]);
            $stmt->execute();
            $success = "Profile picture updated!";
        } else {
            $error = $upload["message"];
        }
    }

    // Upload banner
    if (isset($_FILES["banner"])) {
        $upload = uploadFile("banner", "../uploads/users/", $allowed_ext);

        if ($upload["success"]) {
            $stmt = $conn->prepare("UPDATE users SET banner = ? WHERE id = ?");
            $stmt->bind_param("si", $upload["filename"], $_SESSION["user_id"]);
            $stmt->execute();
            $success = "Banner updated!";
        } else {
            $error = $upload["message"];
        }
    }

    // Refresh info
    $user = getUserById($conn, $_SESSION["user_id"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Images</title>

    <style>
        body { font-family: Arial; padding: 20px; }

        .preview img {
            width: 180px; 
            height: auto;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .banner-preview img {
            width: 100%;
            max-width: 500px;
            border-radius: 10px;
        }

        input[type=file] {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<h2>Upload Profile Picture and Banner</h2>

<?php if ($success): ?>
    <p style="color: green;"><?= $success ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<h3>Current Profile Picture</h3>
<div class="preview">
    <?php if ($user["profile_picture"]): ?>
        <img src="../uploads/users/<?= $user['profile_picture'] ?>" alt="Profile Picture">
    <?php else: ?>
        <p>No profile picture yet</p>
    <?php endif; ?>
</div>

<form method="POST" enctype="multipart/form-data">
    <label>Upload New Profile Picture:</label>
    <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png">
    <button type="submit">Upload</button>
</form>

<hr>

<h3>Current Banner</h3>
<div class="banner-preview">
    <?php if ($user["banner"]): ?>
        <img src="../uploads/users/<?= $user['banner'] ?>" alt="Banner">
    <?php else: ?>
        <p>No banner uploaded</p>
    <?php endif; ?>
</div>

<form method="POST" enctype="multipart/form-data">
    <label>Upload New Banner:</label>
    <input type="file" name="banner" accept=".jpg,.jpeg,.png">
    <button type="submit">Upload</button>
</form>

<br><br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
