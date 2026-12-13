
<?php
session_start();
require_once __DIR__ . "/config/database.php";

$totalEvents = $conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
$totalStudents = $conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetch_row()[0];
$totalRegistrations = $conn->query("SELECT COUNT(*) FROM registrations")->fetch_row()[0];
$upcomingCount = $conn->query("SELECT COUNT(*) FROM events WHERE event_date >= CURDATE() AND status='approved'")->fetch_row()[0];

$stmt = $conn->query("
    SELECT e.*, u.name AS organizer_name
    FROM events e
    LEFT JOIN users u ON e.organizer_id = u.id
    WHERE e.status = 'approved'
    ORDER BY e.event_date ASC
    LIMIT 3
");
$events = $stmt->fetch_all(MYSQLI_ASSOC);

$demoEvents = [
    ["title"=>"CodeVerse 2026","category"=>"TECHNOLOGY","event_date"=>"2026-12-20","venue"=>"Innovation Lab","emoji"=>"💻","color"=>"purple"],
    ["title"=>"Rhythm Night","category"=>"CULTURAL","event_date"=>"2026-12-22","venue"=>"Open Auditorium","emoji"=>"🎵","color"=>"pink"],
    ["title"=>"Arena Championship","category"=>"SPORTS","event_date"=>"2026-12-25","venue"=>"Sports Complex","emoji"=>"🏆","color"=>"blue"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Vibe | Dashboard</title>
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
            <a class="active" href="index.php"><span>◈</span> Overview</a>
            <a href="events.php"><span>▦</span> Explore Events</a>
            <a href="student/my-registrations.php"><span>▤</span> My Registrations</a>
            <a href="calendar.php"><span>▦</span> Calendar</a>
        </nav>

        <div class="side-label">PERSONAL</div>

        <nav class="side-nav">
           <a href="notifications.php"><span>♧</span> Notifications</a>
            <a href="student/profile.php"><span>○</span> My Profile</a>
           <a href="settings.php"><span>⚙</span> Settings</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="help-card">
                <div class="help-icon">✧</div>
                <h3>Need some help?</h3>
                <p>We're here to make your campus experience better.</p>
                <a href="#contact">Get support ↗</a>
            </div>
            <div class="sidebar-footer">CAMPUS VIBE · 2026</div>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <div class="breadcrumb">WORKSPACE / OVERVIEW</div>
                <h2>Dashboard</h2>
            </div>

            <div class="top-actions">
            <input
    type="search"
    id="dashboardEventSearch"
    class="search-box"
    placeholder="Search events..."
    aria-label="Search events"
>
                <button class="icon-btn" title="Notifications">♧<i></i></button>
                <a href="student/profile.php" class="profile">
                    <div class="avatar">
    <?= isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'S' ?>
</div>
<div class="profile-info">
    <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Guest Student') ?></strong>
                        <small>Student Account</small>
                    </div>
                    <span>⌄</span>
                </a>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <div class="welcome-tag"><span></span> YOUR CAMPUS EXPERIENCE STARTS HERE</div>
                <h1>Make every moment<br> <span>extraordinary.</span></h1>
                <p>Discover what's happening around your campus. Your next big experience is just one click away.</p>
                <div class="welcome-actions">
                    <a href="#events" class="primary-btn">Explore Events <span>↗</span></a>
                    <a href="register.php" class="secondary-btn">Join Campus Vibe</a>
                </div>
            </div>

            <div class="orbital-art">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="orbital-core">✦</div>
                <div class="float-icon float-one">🎵</div>
                <div class="float-icon float-two">💻</div>
                <div class="float-icon float-three">🎨</div>
                <div class="float-icon float-four">🏆</div>
            </div>
        </section>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-top"><span>Total Events</span><b>▦</b></div>
                <h2><?= number_format((int)$totalEvents) ?></h2>
                <small>Events on campus</small>
            </div>
            <div class="stat-card">
                <div class="stat-top"><span>Upcoming Events</span><b>◷</b></div>
                <h2><?= number_format((int)$upcomingCount) ?></h2>
                <small>Ready to explore</small>
            </div>
            <div class="stat-card">
                <div class="stat-top"><span>Registrations</span><b>♧</b></div>
                <h2><?= number_format((int)$totalRegistrations) ?></h2>
                <small>Total participation</small>
            </div>
            <div class="stat-card">
                <div class="stat-top"><span>Students</span><b>◎</b></div>
                <h2><?= number_format((int)$totalStudents) ?></h2>
                <small>Campus community</small>
            </div>
        </section>

        <section class="events-section" id="events">
            <div class="section-heading">
                <div>
                    <div class="section-kicker">DISCOVER YOUR NEXT EXPERIENCE</div>
                    <h2>Upcoming <span>Events.</span></h2>
                </div>
                <a href="events.php" class="view-all">View all events ↗</a>
            </div>

            <div class="event-grid">
                <?php
                $displayEvents = count($events) ? $events : $demoEvents;
                foreach ($displayEvents as $event):
                    $isDemo = !isset($event['id']);
                    $emoji = $isDemo ? $event['emoji'] : '✦';
                    $color = $isDemo ? $event['color'] : 'purple';
                ?>
                    <article class="event-card">
                        <div class="event-art <?= htmlspecialchars($color) ?>">
                            <span class="event-symbol"><?= htmlspecialchars($emoji) ?></span>
                            <span class="event-category">
                                <?= htmlspecialchars($event['category'] ?? 'CAMPUS EVENT') ?>
                            </span>
                            <span class="art-decoration">✧</span>
                        </div>
                        <div class="event-details">
                            <div class="event-date">
                                ◷ <?= htmlspecialchars(date('d M Y', strtotime($event['event_date']))) ?>
                            </div>
                            <h3><?= htmlspecialchars($event['title']) ?></h3>
                            <p>⌖ <?= htmlspecialchars($event['venue'] ?? 'Campus Venue') ?></p>
                            <a href="login.php">View event <span>↗</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <footer class="dashboard-footer">
            <span>© 2026 CAMPUS VIBE</span>
            <span>BUILT FOR CAMPUS. DESIGNED FOR YOU. ✦</span>
        </footer>

    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("dashboardEventSearch");

    const eventCards = document.querySelectorAll(".event-card");
    const welcomeSection = document.querySelector(".welcome-section");
    const statsGrid = document.querySelector(".stats-grid");
    const eventHeading = document.querySelector(".section-heading");

    if (!searchInput) return;

    searchInput.addEventListener("input", function () {
        const query = this.value.toLowerCase().trim();
        const searching = query.length > 0;
        let count = 0;

        eventCards.forEach(function (card) {
            const match = card.textContent.toLowerCase().includes(query);
            card.style.display = match ? "" : "none";
            if (match) count++;
        });

        if (welcomeSection) welcomeSection.style.display = searching ? "none" : "";
        if (statsGrid) statsGrid.style.display = searching ? "none" : "";
        if (eventHeading) eventHeading.style.display = searching ? "none" : "";
    });
});
</script>
</body>
</html>
