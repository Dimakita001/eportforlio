<?php
// connect to database
require "../config/db.php";

// Get username from URL parameter
$username = isset($_GET['user']) ? trim($_GET['user']) : (isset($argv[1]) ? $argv[1] : null);

if (!$username) {
    // Try to get from URL path
    $path = trim($_SERVER['REQUEST_URI'], '/');
    $segments = explode('/', $path);
    $username = end($segments);
    
    if ($username === 'portfolio' || $username === 'index.php' || empty($username)) {
        die("No user specified.");
    }
}

// Get user by username
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

$user_id = $user['id'];

// Fetch user skills
$stmt = $conn->prepare("SELECT * FROM skills WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$skills_result = $stmt->get_result();
$skills = $skills_result->fetch_all(MYSQLI_ASSOC);

// Fetch user certifications
$stmt = $conn->prepare("SELECT * FROM certifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$certs_result = $stmt->get_result();
$certifications = $certs_result->fetch_all(MYSQLI_ASSOC);

// Fetch user social links
$stmt = $conn->prepare("SELECT * FROM social_links WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$links_result = $stmt->get_result();
$social_links = $links_result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user['username']) ?> - Portfolio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            margin: 20px auto;
            display: block;
        }

        .banner {
            width: 100%;
            height: 300px;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }

        h1 {
            font-size: 2.5em;
            margin: 20px 0;
        }

        .intro {
            font-size: 1.1em;
            margin: 10px 0;
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        section {
            background: white;
            padding: 30px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        h2 {
            color: #6a11cb;
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 3px solid #2575fc;
            padding-bottom: 10px;
        }

        .skill-item {
            display: inline-block;
            background: #e8f0fe;
            color: #2575fc;
            padding: 8px 15px;
            margin: 8px;
            border-radius: 20px;
            font-size: 0.95em;
        }

        .skill-proficiency {
            font-size: 0.85em;
            opacity: 0.7;
        }

        .certification-item {
            background: #f9f9f9;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #2575fc;
            border-radius: 5px;
        }

        .certification-item h4 {
            color: #6a11cb;
            margin-bottom: 5px;
        }

        .certification-item p {
            margin: 5px 0;
            font-size: 0.95em;
        }

        .cert-image {
            width: 100%;
            max-width: 400px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .social-links {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .social-link {
            display: inline-block;
            padding: 12px 20px;
            background: #2575fc;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .social-link:hover {
            background: #6a11cb;
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #333;
            color: white;
            margin-top: 40px;
        }

        .empty-message {
            text-align: center;
            color: #999;
            padding: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>

    <?php if ($user['banner']): ?>
        <img src="../uploads/users/<?= htmlspecialchars($user['banner']) ?>" alt="Banner" class="banner">
    <?php endif; ?>

    <header>
        <div class="header-content">
            <?php if ($user['profile_picture']): ?>
                <img src="../uploads/users/<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile" class="profile-image">
            <?php else: ?>
                <div class="profile-image" style="background: #ddd; display: flex; align-items: center; justify-content: center; font-size: 3em;">👤</div>
            <?php endif; ?>
            
            <h1><?= htmlspecialchars($user['username']) ?></h1>
            <?php if ($user['full_name']): ?>
                <p class="intro"><strong><?= htmlspecialchars($user['full_name']) ?></strong></p>
            <?php endif; ?>
            <?php if ($user['introduction']): ?>
                <p class="intro"><?= htmlspecialchars($user['introduction']) ?></p>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">

        <!-- Skills Section -->
        <?php if (!empty($skills)): ?>
        <section>
            <h2>💡 Skills</h2>
            <div>
                <?php foreach ($skills as $skill): ?>
                    <span class="skill-item">
                        <?= htmlspecialchars($skill['skill_name']) ?>
                        <span class="skill-proficiency">(<?= htmlspecialchars($skill['proficiency']) ?>)</span>
                    </span>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Certifications Section -->
        <?php if (!empty($certifications)): ?>
        <section>
            <h2>🎓 Certifications</h2>
            <?php foreach ($certifications as $cert): ?>
                <div class="certification-item">
                    <h4><?= htmlspecialchars($cert['title']) ?></h4>
                    <p><strong>Issued by:</strong> <?= htmlspecialchars($cert['issued_by']) ?></p>
                    <p><strong>Date:</strong> <?= htmlspecialchars($cert['issue_date']) ?></p>
                    <?php 
                    $cert_path = "../uploads/certifications/" . htmlspecialchars($cert['filename']);
                    if (file_exists($cert_path)): 
                    ?>
                        <img src="<?= $cert_path ?>" alt="<?= htmlspecialchars($cert['title']) ?>" class="cert-image">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
        <?php endif; ?>

        <!-- Social Links Section -->
        <?php if (!empty($social_links)): ?>
        <section>
            <h2>🔗 Connect</h2>
            <div class="social-links">
                <?php foreach ($social_links as $link): ?>
                    <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" class="social-link">
                        <?= htmlspecialchars($link['platform']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Empty state message -->
        <?php if (empty($skills) && empty($certifications) && empty($social_links)): ?>
            <section>
                <p class="empty-message">This portfolio is still under development. Check back soon!</p>
            </section>
        <?php endif; ?>

    </div>

    <footer>
        <p>&copy; 2025 E-Portfolio. All rights reserved.</p>
    </footer>

</body>
</html>
