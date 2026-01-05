<?php

// connect to database and include authentication functions

require "../config/db.php";
require "../actions/authentication.php";
session_start();

// Check if logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user = getUserById($conn, $_SESSION["user_id"]);
$success = "";
$error = "";

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name   = trim($_POST["full_name"]);
    $username    = trim($_POST["username"]);
    $theme       = $_POST["theme"];
    $intro       = trim($_POST["introduction"]);

    // Validate username uniqueness
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $stmt->bind_param("si", $username, $_SESSION["user_id"]);
    $stmt->execute();
    $check_result = $stmt->get_result();
   
     // Username taken? or not?
    if ($check_result->num_rows > 0) {
        $error = "Username is already taken!";
    } else {

        // Update user info
        $stmt = $conn->prepare("
            UPDATE users 
            SET full_name = ?, username = ?, introduction = ?
            WHERE id = ?
        ");

        $stmt->bind_param("sssi", $full_name, $username, $intro, $_SESSION["user_id"]);
        $stmt->execute();

        // refresh user data
        $user = getUserById($conn, $_SESSION["user_id"]);
        $success = "Profile updated successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>

    <style>
        body { font-family: Arial; padding: 20px; background: #f7f7f7; }
        form {
            background: white; padding: 20px;
            border-radius: 10px; width: 500px;
        }
        input, textarea, select {
            width: 100%; padding: 10px;
            margin: 10px 0; font-size: 16px;
        }
        button {
            padding: 10px 15px; font-size: 16px;
        }
        .msg-success { color: green; }
        .msg-error { color: red; }
    </style>
</head>
<body>

<h2>Edit Profile</h2>

<?php if ($success): ?>
    <p class="msg-success"><?= $success ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p class="msg-error"><?= $error ?></p>
<?php endif; ?>

<form method="POST">
    
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>">

    <label>Username</label>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
  

    <label>Introduction</label>
    <textarea name="introduction" rows="8"><?= htmlspecialchars($user['introduction']) ?></textarea>

    <button type="submit">Save Changes</button>
</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>

