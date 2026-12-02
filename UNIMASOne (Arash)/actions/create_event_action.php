<?php
/*
 * Handler: Create Event Form Handler (Create)
 * Incoming data: POST fields - title, description, event_date, venue, max_capacity, fee_amount; SESSION - role, organizer_id
 * Database table(s): organizers (SELECT FK verification), events (INSERT)
 * After processing: Redirects to ../pages/events.php?msg=created on success, or ../pages/create_event.php?err=... on validation failure
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/events.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'Organizer') {
    header('Location: ../pages/events.php?err=' . urlencode('Unauthorized action.'));
    exit;
}

$organizerId = (int)($_SESSION['organizer_id'] ?? 0);
$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$rawDate     = trim($_POST['event_date'] ?? '');
$venue       = trim($_POST['venue'] ?? '');
$maxCapacity = filter_input(INPUT_POST, 'max_capacity', FILTER_VALIDATE_INT);
$feeAmount   = filter_input(INPUT_POST, 'fee_amount', FILTER_VALIDATE_FLOAT);

// Server-side validation
if ($title === '' || $rawDate === '' || $venue === '') {
    header('Location: ../pages/create_event.php?err=' . urlencode('Title, date/time, and venue are required.'));
    exit;
}

if ($maxCapacity === false || $maxCapacity < 1) {
    header('Location: ../pages/create_event.php?err=' . urlencode('Maximum capacity must be at least 1.'));
    exit;
}

if ($feeAmount === false || $feeAmount < 0) {
    header('Location: ../pages/create_event.php?err=' . urlencode('Fee amount cannot be negative.'));
    exit;
}

$parsedDate = date_create($rawDate);
if (!$parsedDate) {
    header('Location: ../pages/create_event.php?err=' . urlencode('Invalid event date format.'));
    exit;
}
$eventDate = $parsedDate->format('Y-m-d H:i:s');

// Foreign key existence check on organizers table
$fkStmt = $conn->prepare("SELECT organizer_id FROM organizers WHERE organizer_id = ?");
$fkStmt->bind_param('i', $organizerId);
$fkStmt->execute();
if (!$fkStmt->get_result()->fetch_assoc()) {
    $fkStmt->close();
    header('Location: ../pages/create_event.php?err=' . urlencode('Invalid organizing body linked to your account.'));
    exit;
}
$fkStmt->close();

// Insert new event using prepared statement
$stmt = $conn->prepare(
    "INSERT INTO events (title, description, event_date, venue, max_capacity, fee_amount, organizer_id)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('ssssidi', $title, $description, $eventDate, $venue, $maxCapacity, $feeAmount, $organizerId);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: ../pages/events.php?msg=created');
    exit;
} else {
    $stmt->close();
    header('Location: ../pages/create_event.php?err=' . urlencode('Database error: unable to publish event.'));
    exit;
}