<?php
/*
 * Handler: Student Personal Registrations View (Read)
 * Incoming data: SESSION - user_id, role; GET - msg, err
 * Database table(s): registrations, events, organizers, payments (SELECT with JOIN)
 * After processing: Displays the logged-in student's registrations and cancel button
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if (($_SESSION['role'] ?? '') !== 'Student') {
    header('Location: events.php?err=' . urlencode('Student access only.'));
    exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT r.registration_id, r.registration_date,
            e.event_id, e.title, e.event_date, e.venue, e.fee_amount,
            o.organizer_name,
            p.payment_status
     FROM registrations r
     INNER JOIN events e ON r.event_id = e.event_id
     LEFT JOIN organizers o ON e.organizer_id = o.organizer_id
     LEFT JOIN payments p ON r.registration_id = p.registration_id
     WHERE r.user_id = ?
     ORDER BY e.event_date ASC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$registrations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <h1>My Event Registrations</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?= $_GET['msg'] === 'cancelled' ? 'Registration cancelled successfully.' : 'Successfully registered for the event!' ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['err'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (empty($registrations)): ?>
        <p>You have not registered for any events yet. <a href="events.php">Browse campus events</a>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Organizer</th>
                    <th>Date & Venue</th>
                    <th>Fee</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $reg): ?>
                    <tr>
                        <td><a href="event_details.php?id=<?= (int)$reg['event_id'] ?>"><?= htmlspecialchars($reg['title'], ENT_QUOTES, 'UTF-8') ?></a></td>
                        <td><?= htmlspecialchars($reg['organizer_name'] ?? 'UNIMAS', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?= htmlspecialchars(date('d M Y, h:i A', strtotime($reg['event_date'])), ENT_QUOTES, 'UTF-8') ?><br>
                            <small><?= htmlspecialchars($reg['venue'], ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                        <td><?= (float)$reg['fee_amount'] == 0 ? 'Free' : 'RM ' . number_format((float)$reg['fee_amount'], 2) ?></td>
                        <td><?= (float)$reg['fee_amount'] == 0 ? 'Not Required' : htmlspecialchars($reg['payment_status'] ?? 'Pending', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="POST" action="../actions/cancel_registration_action.php"
                                  onsubmit="return confirm('Cancel your registration for this event?');">
                                <input type="hidden" name="registration_id" value="<?= (int)$reg['registration_id'] ?>">
                                <button type="submit" class="btn btn-danger">Cancel</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>