<?php
// connect to database and include authentication functions
require "../config/db.php";
require "../actions/authentication.php";

session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Get user info
$user = getUserById($conn, $_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .menu a {
            display: block;
            margin: 8px 0;
            padding: 10px;
            background: #eee;
            width: 250px;
            text-decoration: none;
            border-radius: 5px;
        }
        .menu a:hover { background: #ccc; }
    </style>

</head>
<body>

<h2>Welcome, <?= htmlspecialchars($user["username"]) ?>!</h2>

<p>Your account is ready. Choose what you want to do:</p>

<div class="menu">
    <a href="edit_profile.php">✏ Edit Profile</a>
    <a href="upload_picture.php">📷 Upload Profile Picture / Banner</a>
    <a href="skills.php">💡 Manage Skills</a>
    <a href="certifications.php">🎓 Upload Certifications</a>
    <a href="social_links.php">🔗 Social Links</a>
    <a href="../portfolio/?user=<?= urlencode($user['username']) ?>" target="_blank">🌐 View Public Portfolio</a>
    <a href="logout.php" style="color:red;">Logout</a>
</div>

</body>
</html>
