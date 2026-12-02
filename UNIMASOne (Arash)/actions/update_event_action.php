<?php
/*
 * Handler: Update Event Form Handler (Update)
 * Incoming data: POST fields - event_id, title, description, event_date, venue, max_capacity, fee_amount; SESSION - role, organizer_id
 * Database table(s): events (UPDATE filtered by event_id and organizer_id)
 * After processing: Redirects to ../pages/events.php?msg=updated on success, or ../pages/edit_event.php?id=...&err=... on failure
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'Organizer') {
    header('Location: ../pages/events.php?err=' . urlencode('Unauthorized request.'));
    exit;
}

$eventId     = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$organizerId = (int)($_SESSION['organizer_id'] ?? 0);
$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$rawDate     = trim($_POST['event_date'] ?? '');
$venue       = trim($_POST['venue'] ?? '');
$maxCapacity = filter_input(INPUT_POST, 'max_capacity', FILTER_VALIDATE_INT);
$feeAmount   = filter_input(INPUT_POST, 'fee_amount', FILTER_VALIDATE_FLOAT);

if (!$eventId) {
    header('Location: ../pages/events.php?err=' . urlencode('Invalid event ID.'));
    exit;
}

if ($title === '' || $rawDate === '' || $venue === '' || $maxCapacity === false || $maxCapacity < 1 || $feeAmount === false || $feeAmount < 0) {
    header('Location: ../pages/edit_event.php?id=' . $eventId . '&err=' . urlencode('Please fill in all fields with valid values.'));
    exit;
}

$parsedDate = date_create($rawDate);
if (!$parsedDate) {
    header('Location: ../pages/edit_event.php?id=' . $eventId . '&err=' . urlencode('Invalid date format.'));
    exit;
}
$eventDate = $parsedDate->format('Y-m-d H:i:s');

// Update only if event_id belongs to this organizer
$stmt = $conn->prepare(
    "UPDATE events
     SET title = ?, description = ?, event_date = ?, venue = ?, max_capacity = ?, fee_amount = ?
     WHERE event_id = ? AND organizer_id = ?"
);
$stmt->bind_param('ssssidii', $title, $description, $eventDate, $venue, $maxCapacity, $feeAmount, $eventId, $organizerId);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: ../pages/events.php?msg=updated');
    exit;
} else {
    $stmt->close();
    header('Location: ../pages/edit_event.php?id=' . $eventId . '&err=' . urlencode('Unable to update event.'));
    exit;
}