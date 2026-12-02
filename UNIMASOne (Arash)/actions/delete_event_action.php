<?php
/*
 * Handler: Delete Event Handler (Delete)
 * Incoming data: POST field - event_id; SESSION - role, organizer_id
 * Database table(s): events (DELETE filtered by event_id and organizer_id; enforces FK rules on registrations)
 * After processing: Redirects to ../pages/events.php?msg=deleted on success, or ../pages/events.php?err=... on failure
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'Organizer') {
    header('Location: ../pages/events.php?err=' . urlencode('Unauthorized delete request.'));
    exit;
}

$eventId     = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$organizerId = (int)($_SESSION['organizer_id'] ?? 0);

if (!$eventId) {
    header('Location: ../pages/events.php?err=' . urlencode('Invalid event ID.'));
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ? AND organizer_id = ?");
    $stmt->bind_param('ii', $eventId, $organizerId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $stmt->close();
        header('Location: ../pages/events.php?msg=deleted');
        exit;
    } else {
        $stmt->close();
        header('Location: ../pages/events.php?err=' . urlencode('Event not found or permission denied.'));
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Handles ON DELETE RESTRICT if active student registrations exist
    header('Location: ../pages/events.php?err=' . urlencode('Cannot delete this event while active student registrations exist.'));
    exit;
}