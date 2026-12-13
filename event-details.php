
<?php
session_start();
require_once __DIR__ . "/config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid event ID. <a href='events.php'>Go back</a>");
}

$stmt = $conn->prepare(
    "SELECT * FROM events WHERE id = ? AND status = 'approved'"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    die("Event not found. <a href='events.php'>Explore Events</a>");
}

$title = htmlspecialchars($event['title']);
$category = htmlspecialchars($event['category'] ?? 'Campus Event');
$description = htmlspecialchars($event['description'] ?? 'More information coming soon.');
$venue = htmlspecialchars($event['venue'] ?? 'Campus Venue');
$capacity = (int)($event['capacity'] ?? 0);

$date = date('d F Y', strtotime($event['event_date']));
$time = date('h:i A', strtotime($event['event_time']));

$image = trim($event['image'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $title ?> | Campus Vibe</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    background:
        radial-gradient(ellipse at 15% 10%, #4935a055, transparent 40%),
        radial-gradient(ellipse at 90% 80%, #813eaa30, transparent 40%),
        #090b19;
    color: #fff;
    font-family: 'Inter', sans-serif;
    padding: 35px 6%;
}

a {
    text-decoration: none;
    color: inherit;
}

.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 40px;
}

.brand {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -1px;
}

.brand span {
    color: #ae9aff;
}

.back-btn {
    padding: 12px 20px;
    border: 1px solid #ffffff25;
    border-radius: 12px;
    background: #ffffff0b;
    backdrop-filter: blur(20px);
    color: #ddd;
    font-size: 12px;
}

.details-container {
    max-width: 1100px;
    margin: auto;
}

.event-hero {
    position: relative;
    min-height: 350px;
    overflow: hidden;
    border: 1px solid #ffffff25;
    border-radius: 25px;
    background:
        radial-gradient(circle at 75% 30%, #a58aff99, transparent 35%),
        linear-gradient(125deg, #292052, #16152f 75%);
    box-shadow: 0 25px 80px #0005;
    display: flex;
    align-items: center;
    justify-content: center;
}

.event-hero img {
    width: 100%;
    height: 350px;
    object-fit: cover;
}

.hero-symbol {
    font-size: 100px;
    filter: drop-shadow(0 0 35px #c1aaff);
}

.event-info {
    display: grid;
    grid-template-columns: 1.5fr 0.8fr;
    gap: 25px;
    margin-top: 28px;
}

.glass-card {
    padding: 30px;
    background: #ffffff0b;
    border: 1px solid #ffffff20;
    border-radius: 22px;
    backdrop-filter: blur(25px);
    box-shadow: inset 0 1px #ffffff12, 0 15px 45px #0003;
}

.category {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 30px;
    background: #a58aff25;
    border: 1px solid #a58aff60;
    color: #c7baff;
    font-size: 11px;
    font-weight: 700;
}

h1 {
    font-size: clamp(30px, 5vw, 43px);
    letter-spacing: -2px;
    margin: 20px 0;
}

.description {
    color: #a6a8c0;
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 25px;
}

.section-title {
    font-size: 16px;
    margin-bottom: 20px;
}

.info-row {
    display: flex;
    gap: 14px;
    align-items: center;
    padding: 17px 0;
    border-bottom: 1px solid #ffffff13;
}

.info-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: #9c83ff20;
    font-size: 19px;
}

.info-text small {
    display: block;
    color: #9295ad;
    font-size: 10px;
    margin-bottom: 6px;
}

.info-text strong {
    font-size: 13px;
}

.capacity {
    margin: 20px 0;
    padding: 18px;
    background: #ffffff08;
    border-radius: 14px;
}

.capacity small {
    color: #a5a5bd;
    font-size: 11px;
}

.capacity h2 {
    font-size: 30px;
    margin-top: 8px;
}

.register-btn {
    display: block;
    width: 100%;
    padding: 16px;
    margin-top: 20px;
    border-radius: 13px;
    text-align: center;
    font-size: 13px;
    font-weight: 800;
    background: linear-gradient(110deg, #a58aff, #7359e7);
    box-shadow: 0 8px 30px #8060ff45;
    transition: .3s;
}

.register-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px #8060ff75;
}

.footer {
    max-width: 1100px;
    margin: 50px auto 10px;
    padding-top: 20px;
    border-top: 1px solid #ffffff15;
    color: #777b98;
    font-size: 10px;
    letter-spacing: 1px;
    display: flex;
    justify-content: space-between;
}

@media(max-width:750px) {
    body { padding: 20px 5%; }

    .event-info {
        grid-template-columns: 1fr;
    }

    .event-hero,
    .event-hero img {
        min-height: 220px;
        height: 220px;
    }

    .glass-card {
        padding: 22px;
    }

    .footer {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
</head>

<body>

<header class="navbar">
    <a href="index.php" class="brand">
        ✦ CAMPUS <span>VIBE</span>
    </a>

    <a href="events.php" class="back-btn">
        ← Back to Events
    </a>
</header>

<main class="details-container">

    <section class="event-hero">

        <?php if ($image !== ''): ?>
            <img
                src="<?= htmlspecialchars($image) ?>"
                alt="<?= $title ?>"
            >
        <?php else: ?>
            <div class="hero-symbol">
                ✦
            </div>
        <?php endif; ?>

    </section>

    <section class="event-info">

        <div class="glass-card">

            <span class="category"><?= $category ?></span>

            <h1><?= $title ?></h1>

            <p class="description">
                <?= nl2br($description) ?>
            </p>

            <h3 class="section-title">About This Event</h3>

            <p class="description">
                Be part of this exciting campus experience.
                Join fellow students, explore your interests
                and make unforgettable memories.
            </p>

        </div>

        <aside class="glass-card">

            <h3 class="section-title">Event Information</h3>

            <div class="info-row">
                <div class="info-icon">📅</div>
                <div class="info-text">
                    <small>EVENT DATE</small>
                    <strong><?= $date ?></strong>
                </div>
            </div>

            <div class="info-row">
                <div class="info-icon">◷</div>
                <div class="info-text">
                    <small>EVENT TIME</small>
                    <strong><?= $time ?></strong>
                </div>
            </div>

            <div class="info-row">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <small>VENUE</small>
                    <strong><?= $venue ?></strong>
                </div>
            </div>

            <div class="capacity">
                <small>TOTAL EVENT CAPACITY</small>
                <h2><?= $capacity ?></h2>
                <small>Maximum participants</small>
            </div>

          
<?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
    <form action="register-event.php" method="POST">
        <input type="hidden" name="event_id" value="<?= (int)$id ?>">
        <button type="submit" class="register-btn">
            Register Now ↗
        </button>
    </form>
<?php else: ?>
    <a href="login.php?redirect=event-details.php%3Fid%3D<?= (int)$id ?>" class="register-btn">
        Register Now ↗
    </a>
<?php endif; ?>


        </aside>

    </section>

</main>

<footer class="footer">
    <span>© 2026 CAMPUS VIBE</span>
    <span>DISCOVER · PARTICIPATE · CELEBRATE</span>
</footer>

</body>
</html>
