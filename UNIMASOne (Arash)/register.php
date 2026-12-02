<?php
session_start();
require_once 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        try {
            // Check if user_email already exists
            $stmt = $pdo->prepare("SELECT user_id FROM Users WHERE user_email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);

            if ($stmt->fetch()) {
                $error = 'This email is already registered.';
            } else {
                // Hash password securely with bcrypt
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user with default 'student' role and 'active' status
                $insert = $pdo->prepare("
                    INSERT INTO Users (user_name, user_email, user_password_hash, user_account_role, user_account_status)
                    VALUES (:name, :email, :password_hash, 'student', 'active')
                ");
                $insert->execute([
                    ':name'          => $name,
                    ':email'         => $email,
                    ':password_hash' => $passwordHash
                ]);

                header("Location: login.php?registered=1");
                exit();
            }
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $error = 'An unexpected error occurred. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - UNIMASOne</title>
</head>
<body>
    <h2>Register for UNIMASOne</h2>
    <?php if ($error): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
    <form method="POST" action="register.php">
        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>UNIMAS Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password (min 8 characters):</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>