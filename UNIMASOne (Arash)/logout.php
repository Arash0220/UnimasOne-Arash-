<?php
/*
Handler: User session termination and logout handler
Incoming data: Active PHP $_SESSION variables and session cookie
Database table(s): None (clears server-side session state)
After processing: Destroys the active session and redirects the user to login.php?logged_out=1
*/

session_start();

// Clear all session variables
$_SESSION = [];

// Delete the session cookie in the browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session on the server
session_destroy();

header("Location: login.php?logged_out=1");
exit();
?>
