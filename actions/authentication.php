<?php

// registration function
function registerUser($conn, $data) {
    $username = trim($data['username']);
    $email = trim($data['email']);
    $password = $data['password'];

    // Password Strength Validation

   function validate_password_strength($password) {

    // 1. Minimum Length Check (at least 6 characters)
    if (strlen($password) < 6) {
        return ["success" => false, "message" => "Password must be at least 6 characters long."];
    }

    // 2. Regular Expression for Strength
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+={}\[\]:;<>,.?\/~`]).{6,}$/';
    
    // Check if the password matches all criteria
    if (preg_match($pattern, $password)) {
        return ["success" => true, "message" => "Password strength is acceptable."];
    } else {
        // Find out which specific requirement was missed for a helpful error message
        $missing = [];
        if (!preg_match('/[A-Z]/', $password)) {
            $missing[] = "1 capital letter";
        }
        if (!preg_match('/\d/', $password)) {
            $missing[] = "1 number";
        }
        // Note: You must escape special characters in the pattern like \.
        if (!preg_match('/[!@#$%^&*()_+={}\[\]:;<>,.?\/~`]/', $password)) {
            $missing[] = "1 special character";
        }

        $message = "Password must contain: " . implode(", ", $missing) . ".";
        return ["success" => false, "message" => $message];
    }
}
    // Validate password strength
    $strength_check = validate_password_strength($password);
    if (!$strength_check["success"]) {
        return $strength_check;
    }
    // Check if username or email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        return ["success" => false, "message" => "Username or Email already exists."];
    }

    // Hash the password encryption and insert the new user
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hash);
    $stmt->execute();

    return ["success" => true];
}

// login function

function loginUser($conn, $login, $password) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch the user record
    $user = $result->fetch_assoc();
    if (!$user) return ["success" => false, "message" => "Account not found."];
    
    // Verify the password
    if (!password_verify($password, $user["password"])) {
        return ["success" => false, "message" => "Wrong password."];
    }

    session_start();
    unset($user["password"]);
    $_SESSION["user"] = $user;

    return ["success" => true];
}

// Get user by ID function
function getUserById($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }
    
    return null;
}

?>