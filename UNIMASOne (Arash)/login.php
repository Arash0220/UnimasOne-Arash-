<?php
session_start();
require_once 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $stmt = $pdo->prepare("
                SELECT user_id, user_name, user_password_hash, user_account_role, user_account_status
                FROM Users
                WHERE user_email = :email
                LIMIT 1
            ");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['user_password_hash'])) {
                if ($user['user_account_status'] !== 'active') {
                    $error = 'Your account is currently inactive. Please contact an administrator.';
                } else {
                    // Mitigate session fixation
                    session_regenerate_id(true);

                    $_SESSION['user_id']           = $user['user_id'];
                    $_SESSION['user_name']         = $user['user_name'];
                    $_SESSION['user_account_role'] = $user['user_account_role'];

                    header("Location: index.php");
                    exit();
                }
            } else {
                // Uniform non-enumerating error message
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = 'An unexpected error occurred. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - UNIMASOne</title>
</head>
<body>
    <h2>Login to UNIMASOne</h2>
    <?php if (isset($_GET['registered'])): ?>
        <p style="color: green;">Registration successful! Please log in.</p>
    <?php endif; ?>
    <?php if (isset($_GET['logged_out'])): ?>
        <p style="color: green;">You have been logged out securely.</p>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
        <p style="color: red;">Please log in to access that page.</p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>UNIMAS Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>