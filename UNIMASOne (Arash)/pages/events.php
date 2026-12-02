<?php
/*
 * Handler: Event Directory & Search/Filter View (Read)
 * Incoming data: GET parameters - search (string), category (string), sort (string), msg (string), err (string)
 * Database table(s): events, organizers, registrations (SELECT with LEFT JOIN)
 * After processing: Renders the filtered and sorted HTML event listing page
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort     = $_GET['sort'] ?? 'date_asc';

// Whitelist allowed ORDER BY clauses to prevent SQL injection
$orderByMap = [
    'date_asc'  => 'e.event_date ASC',
    'date_desc' => 'e.event_date DESC',
    'fee_asc'   => 'e.fee_amount ASC',
    'fee_desc'  => 'e.fee_amount DESC',
    'title_asc' => 'e.title ASC'
];
$orderBy = $orderByMap[$sort] ?? 'e.event_date ASC';

$sql = "SELECT e.event_id, e.title, e.description, e.event_date, e.venue, 
               e.max_capacity, e.fee_amount, e.organizer_id,
               o.organizer_name, o.organizer_category,
               COUNT(r.registration_id) AS registered_count
        FROM events e
        LEFT JOIN organizers o ON e.organizer_id = o.organizer_id
        LEFT JOIN registrations r ON e.event_id = r.event_id
        WHERE 1=1";

$params = [];
$types  = '';

if ($search !== '') {
    $sql .= " AND (e.title LIKE ? OR e.venue LIKE ?)";
    $likeSearch = '%' . $search . '%';
    $params[] = $likeSearch;
    $params[] = $likeSearch;
    $types   .= 'ss';
}

$allowedCategories = ['JPK', 'JPF', 'Club', 'MPP'];
if (in_array($category, $allowedCategories, true)) {
    $sql .= " AND o.organizer_category = ?";
    $params[] = $category;
    $types   .= 's';
}

$sql .= " GROUP BY e.event_id ORDER BY " . $orderBy;

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$role          = $_SESSION['role'] ?? '';
$myOrganizerId = (int)($_SESSION['organizer_id'] ?? 0);

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container">
    <div class="page-header">
        <h1>UNIMAS Campus Events</h1>
        <?php if ($role === 'Organizer'): ?>
            <a href="create_event.php" class="btn btn-primary">+ Publish New Event</a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php
            $messages = [
                'created' => 'Event published successfully.',
                'updated' => 'Event details updated successfully.',
                'deleted' => 'Event deleted successfully.'
            ];
            echo htmlspecialchars($messages[$_GET['msg']] ?? 'Action completed.', ENT_QUOTES, 'UTF-8');
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['err'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_GET['err'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Search, Filter, and Sort Bar (GET) -->
    <form method="GET" action="events.php" class="filter-bar">
        <input type="text" name="search" placeholder="Search event title or venue..."
               value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($allowedCategories as $cat): ?>
                <option value="<?= $cat ?>" <?= $category === $cat ? 'selected' : '' ?>>
                    <?= $cat ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="sort">
            <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Date: Earliest First</option>
            <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Date: Latest First</option>
            <option value="fee_asc" <?= $sort === 'fee_asc' ? 'selected' : '' ?>>Fee: Lowest First</option>
            <option value="fee_desc" <?= $sort === 'fee_desc' ? 'selected' : '' ?>>Fee: Highest First</option>
            <option value="title_asc" <?= $sort === 'title_asc' ? 'selected' : '' ?>>Title: A–Z</option>
        </select>

        <button type="submit" class="btn btn-secondary">Apply</button>
        <a href="events.php" class="btn btn-link">Reset</a>
    </form>

    <?php if (empty($events)): ?>
        <p>No campus events matched your search or filter criteria.</p>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <?php
                $spotsLeft = max(0, (int)$event['max_capacity'] - (int)$event['registered_count']);
                $isOwner   = ($role === 'Organizer' && $myOrganizerId === (int)$event['organizer_id']);
                ?>
                <article class="event-card">
                    <span class="badge">
                        <?= htmlspecialchars($event['organizer_category'] ?? 'General', ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <h2><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer_name'] ?? 'UNIMAS', ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Date & Time:</strong> <?= htmlspecialchars(date('d M Y, h:i A', strtotime($event['event_date'])), ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Fee:</strong> <?= (float)$event['fee_amount'] == 0 ? 'Free' : 'RM ' . number_format((float)$event['fee_amount'], 2) ?></p>
                    <p><strong>Availability:</strong> <?= $spotsLeft ?> / <?= (int)$event['max_capacity'] ?> seats left</p>

                    <div class="card-actions">
                        <a href="event_details.php?id=<?= (int)$event['event_id'] ?>" class="btn btn-primary">View Details</a>

                        <?php if ($isOwner): ?>
                            <a href="edit_event.php?id=<?= (int)$event['event_id'] ?>" class="btn btn-warning">Edit</a>
                            <form method="POST" action="../actions/delete_event_action.php" style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this event?');">
                                <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>