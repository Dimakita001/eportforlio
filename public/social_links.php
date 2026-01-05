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

// Add social link
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["platform"])) {
    $platform = trim($_POST["platform"]);
    $url = trim($_POST["url"]);

    if ($platform !== "" && $url !== "") {
        $stmt = $conn->prepare("INSERT INTO social_links (user_id, platform, url) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $platform, $url);
        $stmt->execute();
        $message = "Social link added!";
    }
}

// Delete link
if (isset($_GET["delete"])) {
    $link_id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM social_links WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $link_id, $user_id);
    $stmt->execute();
    $message = "Link deleted!";
}

// Fetch links
$stmt = $conn->prepare("SELECT * FROM social_links WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$links = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Social Links</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { background: #fff; padding: 20px; border-radius: 10px; width: 350px; }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; }
        table { width: 500px; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #aaa; padding: 10px; text-align: left; }
        .delete-btn { color: white; background: red; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Manage Social Links</h2>

<?php if ($message): ?>
    <p style="color:green;"><?= $message ?></p>
<?php endif; ?>

<h3>Add Social Link</h3>
<form method="POST">
    <label>Platform (e.g. Facebook, IG, X, LinkedIn)</label>
    <input type="text" name="platform" required>

    <label>URL</label>
    <input type="url" name="url" required>

    <button type="submit">Add Link</button>
</form>

<h3>Your Links</h3>
<table>
    <tr>
        <th>Platform</th>
        <th>URL</th>
        <th>Action</th>
    </tr>
    <?php foreach ($links as $l): ?>
    <tr>
        <td><?= htmlspecialchars($l['platform']) ?></td>
        <td>
            <a href="<?= htmlspecialchars($l['url']) ?>" target="_blank">
                <?= htmlspecialchars($l['url']) ?>
            </a>
        </td>
        <td>
            <a href="?delete=<?= $l['id'] ?>" onclick="return confirm('Delete this link?')">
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
