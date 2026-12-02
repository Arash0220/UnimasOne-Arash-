<?php
/*
 * Handler: Single Event Details & Registration View (Read)
 * Incoming data: GET parameter - id (event_id), err (optional message)
 * Database table(s): events, organizers, registrations, users (SELECT)
 * After processing: Renders full event details, student registration form, or organizer participant list
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$eventId) {
    header('Location: events.php?err=' . urlencode('Invalid event ID.'));
    exit;
}

$stmt = $conn->prepare(
    "SELECT e.*, o.organizer_name, o.organizer_category,
            (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS registered_count
     FROM events e
     LEFT JOIN organizers o ON e.organizer_id = o.organizer_id
     WHERE e.event_id = ?"
);
$stmt->bind_param('i', $eventId);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    header('Location: events.php?err=' . urlencode('Event not found.'));
    exit;
}

$userId            = (int)($_SESSION['user_id'] ?? 0);
$role              = $_SESSION['role'] ?? '';
$myOrganizerId     = (int)($_SESSION['organizer_id'] ?? 0);
$spotsLeft         = max(0, (int)$event['max_capacity'] - (int)$event['registered_count']);
$alreadyRegistered = false;

if ($role === 'Student' && $userId > 0) {
    $checkStmt = $conn->prepare("SELECT registration_id FROM registrations WHERE user_id = ? AND event_id = ?");
    $checkStmt->bind_param('ii', $userId, $eventId);
    $checkStmt->execute();
    $alreadyRegistered = (bool)$checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();
}

// Fetch registered participants if logged-in user is the owning organizer (FR-11)
$attendees = [];
if ($role === 'Organizer' && $myOrganizerId === (int)$event['organizer_id']) {
    $attStmt = $conn->prepare(
        "SELECT r.registration_id, r.registration_date, u.name, u.email
         FROM registrations r
         INNER JOIN users u ON r.user_id = u.user_id
         WHERE r.event_id = ?
         ORDER BY r.registration_date ASC"
    );
    $attStmt->bind_param('i', $eventId);
    $attStmt->execute();
    $attendees = $attStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $attStmt->close();
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <a href="events.php" class="btn btn-link">&larr; Back to Events</a>

    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['err'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <section class="event-detail-card">
        <span class="badge"><?= htmlspecialchars($event['organizer_category'] ?? 'General', ENT_QUOTES, 'UTF-8') ?></span>
        <h1><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p><strong>Organized by:</strong> <?= htmlspecialchars($event['organizer_name'] ?? 'UNIMAS', ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Date & Time:</strong> <?= htmlspecialchars(date('d M Y, h:i A', strtotime($event['event_date'])), ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Registration Fee:</strong> <?= (float)$event['fee_amount'] == 0 ? 'Free' : 'RM ' . number_format((float)$event['fee_amount'], 2) ?></p>
        <p><strong>Capacity:</strong> <?= (int)$event['registered_count'] ?> registered / <?= (int)$event['max_capacity'] ?> max (<?= $spotsLeft ?> spots remaining)</p>

        <div class="event-description">
            <h3>About This Event</h3>
            <p><?= nl2br(htmlspecialchars($event['description'] ?? 'No description provided.', ENT_QUOTES, 'UTF-8')) ?></p>
        </div>

        <?php if ($role === 'Student'): ?>
            <?php if ($alreadyRegistered): ?>
                <p class="alert alert-info">You are already registered for this event. <a href="my_registrations.php">View My Registrations</a></p>
            <?php elseif ($spotsLeft <= 0): ?>
                <button class="btn btn-secondary" disabled>Event Full</button>
            <?php else: ?>
                <form method="POST" action="../actions/register_event_action.php">
                    <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
                    <button type="submit" class="btn btn-primary">Confirm Event Registration</button>
                </form>
            <?php endif; ?>
        <?php elseif (!$role): ?>
            <p><a href="../login.php">Log in as a Student</a> to register for this event.</p>
        <?php endif; ?>
    </section>

    <?php if ($role === 'Organizer' && $myOrganizerId === (int)$event['organizer_id']): ?>
        <section class="attendee-list">
            <h2>Registered Participants (<?= count($attendees) ?>)</h2>
            <?php if (empty($attendees)): ?>
                <p>No students have registered yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>UNIMAS Email</th>
                            <th>Registered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendees as $index => $att): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($att['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($att['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($att['registration_date'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>