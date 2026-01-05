<?php
require "../config/db.php";
require "../actions/authentication.php";
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";

// Add skill
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["skill_name"])) {
    $skill_name = trim($_POST["skill_name"]);
    $proficiency = $_POST["proficiency"];

    if ($skill_name !== "") {
        $stmt = $conn->prepare("INSERT INTO skills (user_id, skill_name, proficiency) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $skill_name, $proficiency);
        $stmt->execute();

        $message = "Skill added!";
    }
}

// Delete skill
if (isset($_GET["delete"])) {
    $skill_id = $_GET["delete"];

    $stmt = $conn->prepare("DELETE FROM skills WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $skill_id, $user_id);
    $stmt->execute();

    $message = "Skill deleted!";
}

// Fetch skills list
$stmt = $conn->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$skills = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Skills</title>

    <style>
        body { font-family: Arial; padding: 20px; }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 350px;
        }
        input, select {
            width: 100%; padding: 10px;
            margin: 10px 0;
        }
        table {
            width: 500px;
            margin-top: 20px;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #aaa;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        button {
            padding: 8px 12px;
        }
        .delete-btn {
            background: red;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>

</head>
<body>

<h2>Skills Management</h2>

<?php if ($message): ?>
    <p style="color: green;"><?= $message ?></p>
<?php endif; ?>

<h3>Add Skill</h3>

<form method="POST">
    <label>Skill Name:</label>
    <input type="text" name="skill_name" placeholder="e.g. HTML, Java, SQL" required>

    <label>Proficiency:</label>
    <select name="proficiency">
        <option>Beginner</option>
        <option>Intermediate</option>
        <option>Advanced</option>
        <option>Expert</option>
    </select>

    <button type="submit">Add Skill</button>
</form>

<h3>Your Skills</h3>

<table>
    <tr>
        <th>Skill</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php foreach ($skills as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s["skill_name"]) ?></td>
        <td><?= $s["proficiency"] ?></td>
        <td>
            <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this skill?')">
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
