<?php
/*
 * Handler: Cancel Event Registration Handler (Delete)
 * Incoming data: POST field - registration_id; SESSION - user_id, role
 * Database table(s): registrations (DELETE filtered by registration_id and user_id; cascades to payments)
 * After processing: Redirects to ../pages/my_registrations.php?msg=cancelled on success, or with ?err=... on failure
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'Student') {
    header('Location: ../pages/events.php?err=' . urlencode('Unauthorized request.'));
    exit;
}

$registrationId = filter_input(INPUT_POST, 'registration_id', FILTER_VALIDATE_INT);
$userId         = (int)($_SESSION['user_id'] ?? 0);

if (!$registrationId) {
    header('Location: ../pages/my_registrations.php?err=' . urlencode('Invalid registration ID.'));
    exit;
}

// Delete only if the registration belongs to the logged-in student
$stmt = $conn->prepare("DELETE FROM registrations WHERE registration_id = ? AND user_id = ?");
$stmt->bind_param('ii', $registrationId, $userId);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $stmt->close();
    header('Location: ../pages/my_registrations.php?msg=cancelled');
    exit;
} else {
    $stmt->close();
    header('Location: ../pages/my_registrations.php?err=' . urlencode('Unable to cancel registration.'));
    exit;
}