
<?php
require_once __DIR__ . "/config/database.php";

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM events WHERE status = 'approved'";
$params = [];

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR description LIKE ? OR venue LIKE ?)";
    $term = "%$search%";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if ($category !== '' && in_array($category, ['Technical', 'Cultural', 'Sports'])) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY event_date ASC";

$stmt = $conn->prepare($sql);
if ($params) {
    $types = str_repeat("s", count($params));
    $bindParams = [$types];
    foreach ($params as $key => $value) {
        $bindParams[] = &$params[$key];
    }
    call_user_func_array([$stmt, "bind_param"], $bindParams);
}
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$categories = ['All', 'Technical', 'Cultural', 'Sports'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Events | Campus Vibe</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="app-layout">

<aside class="sidebar">

<a href="index.php" class="brand">
<span class="brand-icon">✦</span>
CAMPUS<span>VIBE</span>
</a>

<div class="side-label">WORKSPACE</div>

<nav class="side-nav">
<a href="index.php"><span>◈</span> Overview</a>
<a class="active" href="events.php"><span>▦</span> Explore Events</a>
<a href="login.php"><span>▤</span> My Registrations</a>
<a href="#calendar"><span>▦</span> Calendar</a>
</nav>

<div class="side-label">PERSONAL</div>

<nav class="side-nav">
<a href="#notifications"><span>♧</span> Notifications</a>
<a href="login.php"><span>◎</span> My Profile</a>
<a href="#settings"><span>⚙</span> Settings</a>
</nav>

<div class="sidebar-bottom">
<div class="help-card">
<div class="help-icon">✧</div>
<h3>Need some help?</h3>
<p>Discover and enjoy your campus experience.</p>
<a href="#contact">Get support ↗</a>
</div>
<div class="sidebar-footer">CAMPUS VIBE · 2026</div>
</div>

</aside>

<main class="main-content">

<header class="topbar">
<div>
<div class="breadcrumb">WORKSPACE / EVENTS</div>
<h2>Explore Events</h2>
</div>

<div class="top-actions">
<a href="index.php" class="secondary-btn">← Dashboard</a>
<a href="login.php" class="profile">
<div class="avatar">S</div>
<div class="profile-info">
<strong>Guest Student</strong>
<small>Student Account</small>
</div>
</a>
</div>
</header>

<section class="explorer-hero">
<div class="welcome-tag">✦ CAMPUS EXPERIENCES</div>
<h1>Find your next <span>big moment.</span></h1>
<p>Explore exciting events, discover your interests and be part of something extraordinary.</p>

<form method="GET" class="event-search-form">
<input
type="text"
name="search"
placeholder="Search events, venues, activities..."
value="<?= htmlspecialchars($search) ?>"
>
<button type="submit">Search ↗</button>
</form>
</section>

<section class="explorer-content">

<div class="section-heading">
<div>
<div class="section-kicker">DISCOVER & PARTICIPATE</div>
<h2>All <span>Events.</span></h2>
</div>
<div class="event-count">
<?= count($events) ?> EVENTS FOUND
</div>
</div>

<div class="category-filters">
<?php foreach ($categories as $cat): ?>
<a
class="category-chip <?= ($category === $cat || ($cat === 'All' && $category === '')) ? 'selected' : '' ?>"
href="events.php<?= $cat === 'All' ? '' : '?category='.urlencode($cat) ?>"
>
<?= htmlspecialchars($cat) ?>
</a>
<?php endforeach; ?>
</div>

<div class="event-grid explorer-grid">

<?php if (count($events) > 0): ?>

<?php foreach ($events as $event): ?>

<article class="event-card">

<div class="event-art <?= strtolower($event['category'] ?? 'purple') ?>">

<?php if (!empty($event['image'])): ?>
<img
src="<?= htmlspecialchars($event['image']) ?>"
alt="<?= htmlspecialchars($event['title']) ?>"
class="event-poster"
>
<?php else: ?>
<span class="event-symbol">
<?= match(strtolower($event['category'] ?? '')) {
    'technical' => '💻',
    'cultural' => '🎵',
    'sports' => '🏆',
    default => '✦'
} ?>
</span>
<?php endif; ?>

<span class="event-category">
<?= htmlspecialchars($event['category'] ?? 'CAMPUS EVENT') ?>
</span>

</div>

<div class="event-details">

<div class="event-date">
◷ <?= date('d M Y', strtotime($event['event_date'])) ?>
</div>

<h3><?= htmlspecialchars($event['title']) ?></h3>

<p>⌖ <?= htmlspecialchars($event['venue'] ?? 'Campus Venue') ?></p>

<p>◷ <?= htmlspecialchars(date('h:i A', strtotime($event['event_time']))) ?></p>

<div class="event-description">
<?= htmlspecialchars($event['description'] ?? '') ?>
</div>

<a href="event-details.php?id=<?= (int)$event['id'] ?>">
    View Details <span>↗</span>
</a>
</div>
</article>

<?php endforeach; ?>

<?php else: ?>

<div class="empty-events">
<div>✧</div>
<h3>No events found</h3>
<p>Try another search or choose a different category.</p>
<a href="events.php">Clear filters ↗</a>
</div>

<?php endif; ?>

</div>

</section>

<footer class="dashboard-footer">
<span>© 2026 CAMPUS VIBE</span>
<span>DISCOVER · PARTICIPATE · CELEBRATE</span>
</footer>

</main>
</div>

</body>
</html>
