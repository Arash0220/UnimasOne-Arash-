<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Role-Based Access Control: block non-organizers from direct URL access
if (($_SESSION['role'] ?? '') !== 'Organizer') {
    header('Location: events.php?err=' . urlencode('Unauthorized: Organizer access only.'));
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <h1>Publish New Campus Event</h1>

    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['err'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="../actions/create_event_action.php" class="crud-form">
        <label for="title">Event Title *</label>
        <input type="text" id="title" name="title" maxlength="150" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" placeholder="Event details, schedule, and contact info..."></textarea>

        <label for="event_date">Date & Time *</label>
        <input type="datetime-local" id="event_date" name="event_date" required>

        <label for="venue">Venue *</label>
        <input type="text" id="venue" name="venue" required placeholder="e.g., DeTAR PUTRA / FCSHD Lab A">

        <label for="max_capacity">Maximum Capacity *</label>
        <input type="number" id="max_capacity" name="max_capacity" min="1" required value="50">

        <label for="fee_amount">Registration Fee (RM) *</label>
        <input type="number" id="fee_amount" name="fee_amount" min="0" step="0.01" required value="0.00">

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Publish Event</button>
            <a href="events.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>