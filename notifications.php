
<?php
session_start();
require_once __DIR__ . "/config/database.php";

// Only logged-in students can view notifications
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];

// Get this student's recent registrations
$stmt = $conn->prepare("
    SELECT e.title, e.event_date, r.registration_date, r.status
    FROM registrations r
    JOIN events e ON e.id = r.event_id
    WHERE r.user_id = ?
    ORDER BY r.registration_date DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$registrations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get upcoming campus events
$stmt = $conn->prepare("
    SELECT title, event_date, event_time, venue
    FROM events
    WHERE event_date >= CURDATE() AND status = 'approved'
    ORDER BY event_date ASC
");
$stmt->execute();
$upcomingEvents = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | Campus Vibe</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: #090d1b;
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 35px;
        }
        .notification-page {
            max-width: 950px;
            margin: 0 auto;
        }
        .back-link {
            color: #b5a1ff;
            text-decoration: none;
        }
        .notification-card {
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 18px;
            padding: 22px;
            margin: 18px 0;
            backdrop-filter: blur(15px);
        }
        .notification-card h3 {
            margin: 0 0 10px;
        }
        .notification-card p {
            color: #c4c8dc;
            margin: 7px 0;
        }
        .empty {
            color: #c4c8dc;
            padding: 20px 0;
        }
        .tag {
            color: #b5a1ff;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
<div class="notification-page">

    <a class="back-link" href="index.php">← Back to Dashboard</a>

    <h1>Notifications</h1>
    <p>Stay updated with your campus activities.</p>

    <h2>Registration Updates</h2>

    <?php if (count($registrations) > 0): ?>
        <?php foreach ($registrations as $item): ?>
            <div class="notification-card">
                <span class="tag">Registration</span>
                <h3>Registration recorded successfully!</h3>
                <p>You registered for
                    <strong><?= htmlspecialchars($item['title']) ?></strong>.
                </p>
                <p>Event date:
                    <?= date("d M Y", strtotime($item['event_date'])) ?>
                </p>
                <p>Status:
                    <?= htmlspecialchars($item['status']) ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="empty">No registration updates yet. Explore events to register.</p>
    <?php endif; ?>

    <h2>Upcoming Event Reminders</h2>

    <?php if (count($upcomingEvents) > 0): ?>
        <?php foreach ($upcomingEvents as $event): ?>
            <div class="notification-card">
                <span class="tag">Upcoming Event</span>
                <h3><?= htmlspecialchars($event['title']) ?></h3>
                <p>Date:
                    <?= date("d M Y", strtotime($event['event_date'])) ?>
                </p>
                <p>Time:
                    <?= date("h:i A", strtotime($event['event_time'])) ?>
                </p>
                <p>Venue: <?= htmlspecialchars($event['venue']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="empty">No upcoming events at the moment.</p>
    <?php endif; ?>

</div>
</body>
</html>
