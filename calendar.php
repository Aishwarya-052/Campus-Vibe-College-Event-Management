
<?php
session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, title, category, event_date
     FROM events
     WHERE status = 'approved'
     ORDER BY event_date ASC"
);
$stmt->execute();
$events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

if (!checkdate($month, 1, $year)) {
    $month = (int)date('n');
    $year = (int)date('Y');
}

$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = (int)date('t', $firstDay);
$startingDay = (int)date('w', $firstDay);

$previous = strtotime('-1 month', $firstDay);
$next = strtotime('+1 month', $firstDay);

$eventsByDate = [];
foreach ($events as $event) {
    $eventsByDate[$event['event_date']][] = $event;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Calendar | Campus Vibe</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.calendar-page {
    max-width: 1100px;
    margin: 35px auto;
    padding: 25px;
    color: white;
}
.calendar-panel {
    padding: 25px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 22px;
    background: rgba(255,255,255,.07);
    backdrop-filter: blur(18px);
}
.calendar-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}
.calendar-head a, .event-link {
    color: #d5caff;
    text-decoration: none;
}
.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 9px;
}
.day-name {
    text-align: center;
    color: #bdb4ed;
    padding: 12px 2px;
    font-size: 13px;
}
.day {
    min-height: 105px;
    padding: 10px;
    border-radius: 13px;
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.08);
}
.day.today {
    border: 1px solid #a88cff;
    background: rgba(135,100,255,.18);
}
.day-number {
    font-weight: bold;
    margin-bottom: 8px;
}
.event-link {
    display: block;
    font-size: 11px;
    margin-top: 6px;
    overflow-wrap: anywhere;
}
.empty-day {
    min-height: 105px;
}
.back-link {
    display: inline-block;
    margin-bottom: 20px;
    color: #d5caff;
    text-decoration: none;
}
@media(max-width:650px) {
    .calendar-page { padding: 12px; }
    .calendar-panel { padding: 12px; }
    .calendar-grid { gap: 4px; }
    .day { min-height: 75px; padding: 5px; }
    .event-link { font-size: 9px; }
    .day-name { font-size: 10px; }
}
</style>
</head>
<body>
<main class="calendar-page">
    <a class="back-link" href="index.php">← Back to Dashboard</a>

    <h1>Campus Calendar</h1>
    <p>Explore upcoming campus events by date.</p>

    <section class="calendar-panel">
        <div class="calendar-head">
            <a href="?month=<?= date('n', $previous) ?>&year=<?= date('Y', $previous) ?>">← Previous</a>
            <h2><?= date('F Y', $firstDay) ?></h2>
            <a href="?month=<?= date('n', $next) ?>&year=<?= date('Y', $next) ?>">Next →</a>
        </div>

        <div class="calendar-grid">
            <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dayName): ?>
                <div class="day-name"><?= $dayName ?></div>
            <?php endforeach; ?>

            <?php for ($i = 0; $i < $startingDay; $i++): ?>
                <div class="empty-day"></div>
            <?php endfor; ?>

            <?php for ($day = 1; $day <= $daysInMonth; $day++):
                $dateKey = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $isToday = $dateKey === date('Y-m-d');
            ?>
                <div class="day <?= $isToday ? 'today' : '' ?>">
                    <div class="day-number"><?= $day ?></div>

                    <?php if (!empty($eventsByDate[$dateKey])): ?>
                        <?php foreach ($eventsByDate[$dateKey] as $event): ?>
                            <a class="event-link"
                               href="event-details.php?id=<?= (int)$event['id'] ?>">
                                <?= htmlspecialchars($event['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>
    </section>
</main>
</body>
</html>
