<?php
// connect to database and include authentication functions
require "../config/db.php";
require "../actions/authentication.php";
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";
$error = "";

// Allowed file types
$allowed_ext = ["jpg","jpeg","png","pdf"];

// Upload certificate
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["certificate"])) {

    $file = $_FILES["certificate"];
    $title = trim($_POST["title"]);
    $issued_by = trim($_POST["issued_by"]);
    $issue_date = $_POST["issue_date"];

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        $error = "Invalid file type! Allowed: JPG, PNG, PDF";
    } else {
        $newName = uniqid() . "." . $ext;
        $target = "../uploads/certifications/" . $newName;

        if (move_uploaded_file($file["tmp_name"], $target)) {
            $stmt = $conn->prepare("INSERT INTO certifications 
                (user_id, filename, title, issued_by, issue_date) 
                VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $user_id, $newName, $title, $issued_by, $issue_date);
            $stmt->execute();

            $message = "Certificate uploaded successfully!";
        } else {
            $error = "Failed to upload file.";
        }
    }
}

// Delete certificate
if (isset($_GET["delete"])) {
    $cert_id = $_GET["delete"];

    // Remove file from server
    $stmt = $conn->prepare("SELECT filename FROM certifications WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cert_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cert = $result->fetch_assoc();

    if ($cert) {
        if (file_exists("../uploads/certifications/".$cert["filename"])) {
            unlink("../uploads/certifications/".$cert["filename"]);
        }
        // Delete record
        $stmt = $conn->prepare("DELETE FROM certifications WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cert_id, $user_id);
        $stmt->execute();

        $message = "Certificate deleted!";
    }
}

// Fetch certificates
$stmt = $conn->prepare("SELECT * FROM certifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$certifications = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Certifications</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { background: #fff; padding: 20px; border-radius: 10px; width: 400px; }
        input, button { width: 100%; padding: 10px; margin: 10px 0; }
        table { border-collapse: collapse; width: 600px; margin-top: 20px; }
        th, td { border: 1px solid #aaa; padding: 10px; }
        .delete-btn { color: white; background: red; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Certifications</h2>

<?php if ($message): ?>
    <p style="color:green;"><?= $message ?></p>
<?php endif; ?>
<?php if ($error): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<h3>Upload Certificate</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Certificate Title" required>
    <input type="text" name="issued_by" placeholder="Issued By" required>
    <input type="date" name="issue_date" required>
    <input type="file" name="certificate" accept=".jpg,.jpeg,.png,.pdf" required>
    <button type="submit">Upload</button>
</form>

<h3>Your Certificates</h3>
<table>
    <tr>
        <th>File</th>
        <th>Title</th>
        <th>Issued By</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    <?php foreach ($certifications as $c): ?>
        <tr>
            <td>
                <a href="../uploads/certifications/<?= $c['filename'] ?>" target="_blank">
                    <?= htmlspecialchars($c['filename']) ?>
                </a>
            </td>
            <td><?= htmlspecialchars($c['title']) ?></td>
            <td><?= htmlspecialchars($c['issued_by']) ?></td>
            <td><?= $c['issue_date'] ?></td>
            <td>
                <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete this certificate?')">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
