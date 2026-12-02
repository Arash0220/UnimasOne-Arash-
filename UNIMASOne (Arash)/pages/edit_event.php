<?php
/*
 * Handler: Edit Event Pre-filled Form View (Update)
 * Incoming data: GET parameter - id (event_id), err (optional message); SESSION - role, organizer_id
 * Database table(s): events (SELECT filtered by event_id and organizer_id)
 * After processing: Renders pre-populated form posting to ../actions/update_event_action.php
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if (($_SESSION['role'] ?? '') !== 'Organizer') {
    header('Location: events.php?err=' . urlencode('Unauthorized: Organizer access only.'));
    exit;
}

$eventId     = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$organizerId = (int)($_SESSION['organizer_id'] ?? 0);

if (!$eventId) {
    header('Location: events.php?err=' . urlencode('Invalid event ID.'));
    exit;
}

// Fetch event only if it belongs to the logged-in organizer's organization
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ? AND organizer_id = ?");
$stmt->bind_param('ii', $eventId, $organizerId);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    header('Location: events.php?err=' . urlencode('Event not found or you do not have permission to edit it.'));
    exit;
}

$formattedDate = date('Y-m-d\TH:i', strtotime($event['event_date']));

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <h1>Edit Event</h1>

    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['err'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="../actions/update_event_action.php" class="crud-form">
        <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">

        <label for="title">Event Title *</label>
        <input type="text" id="title" name="title" maxlength="150" required
               value="<?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($event['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="event_date">Date & Time *</label>
        <input type="datetime-local" id="event_date" name="event_date" required
               value="<?= htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8') ?>">

        <label for="venue">Venue *</label>
        <input type="text" id="venue" name="venue" required
               value="<?= htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="max_capacity">Maximum Capacity *</label>
        <input type="number" id="max_capacity" name="max_capacity" min="1" required
               value="<?= (int)$event['max_capacity'] ?>">

        <label for="fee_amount">Registration Fee (RM) *</label>
        <input type="number" id="fee_amount" name="fee_amount" min="0" step="0.01" required
               value="<?= number_format((float)$event['fee_amount'], 2, '.', '') ?>">

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="events.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>