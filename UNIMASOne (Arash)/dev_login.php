<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$as = $_GET['as'] ?? '';

if ($as === 'student') {
    $_SESSION['user_id'] = 1;
    $_SESSION['name']    = 'Alice Tan (Student)';
    $_SESSION['role']    = 'Student';
    unset($_SESSION['organizer_id']);
} elseif ($as === 'organizer') {
    $_SESSION['user_id']      = 2;
    $_SESSION['name']         = 'Daniel Lim (JPK Rep)';
    $_SESSION['role']         = 'Organizer';
    $_SESSION['organizer_id'] = 1;
} elseif ($as === 'logout') {
    session_unset();
    session_destroy();
}

header('Location: pages/events.php');
exit;