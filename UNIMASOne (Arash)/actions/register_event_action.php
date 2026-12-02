<?php
/*
 * Handler: Student Event Registration Handler (Create)
 * Incoming data: POST field - event_id; SESSION - user_id, role
 * Database table(s): events (SELECT capacity), registrations (SELECT duplicate check & INSERT)
 * After processing: Redirects to ../pages/my_registrations.php?msg=registered on success, or ../pages/event_details.php?id=...&err=... on failure
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'Student') {
    header('Location: ../pages/events.php?err=' . urlencode('Only logged-in students can register for events.'));
    exit;
}

$userId  = (int)($_SESSION['user_id'] ?? 0);
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

if (!$eventId || $userId <= 0) {
    header('Location: ../pages/events.php?err=' . urlencode('Invalid registration request.'));
    exit;
}

// 1. Check if already registered
$dupStmt = $conn->prepare("SELECT registration_id FROM registrations WHERE user_id = ? AND event_id = ?");
$dupStmt->bind_param('ii', $userId, $eventId);
$dupStmt->execute();
if ($dupStmt->get_result()->fetch_assoc()) {
    $dupStmt->close();
    header('Location: ../pages/event_details.php?id=' . $eventId . '&err=' . urlencode('You are already registered for this event.'));
    exit;
}
$dupStmt->close();

// 2. Check event existence and remaining capacity
$capStmt = $conn->prepare(
    "SELECT e.max_capacity,
            (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS current_count
     FROM events e WHERE e.event_id = ?"
);
$capStmt->bind_param('i', $eventId);
$capStmt->execute();
$capData = $capStmt->get_result()->fetch_assoc();
$capStmt->close();

if (!$capData) {
    header('Location: ../pages/events.php?err=' . urlencode('Event not found.'));
    exit;
}

if ((int)$capData['current_count'] >= (int)$capData['max_capacity']) {
    header('Location: ../pages/event_details.php?id=' . $eventId . '&err=' . urlencode('Sorry, this event has reached maximum capacity.'));
    exit;
}

// 3. Insert registration
$insStmt = $conn->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
$insStmt->bind_param('ii', $userId, $eventId);

if ($insStmt->execute()) {
    $insStmt->close();
    header('Location: ../pages/my_registrations.php?msg=registered');
    exit;
} else {
    $insStmt->close();
    header('Location: ../pages/event_details.php?id=' . $eventId . '&err=' . urlencode('Registration failed. Please try again.'));
    exit;
}