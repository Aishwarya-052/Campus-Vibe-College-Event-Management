
<?php
session_start();
require_once "config/database.php";

// Only logged-in students can register
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// Accept registration only through POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: events.php");
    exit;
}

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$userId = (int) $_SESSION['user_id'];

$message = "";
$success = false;

if (!$eventId || $eventId <= 0) {
    $message = "Invalid event selected.";
} else {
    try {
        $conn->beginTransaction();

        // Lock event row while checking available seats
        $stmt = $conn->prepare(
            "SELECT id, title, capacity
             FROM events
             WHERE id = ? AND status = 'upcoming'
             FOR UPDATE"
        );
        $stmt->execute([$eventId]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$event) {
            throw new Exception("Event not found or registration is unavailable.");
        }

        // Check whether student already registered
        $stmt = $conn->prepare(
            "SELECT id FROM registrations
             WHERE user_id = ? AND event_id = ?
             AND status = 'registered'
             LIMIT 1"
        );
        $stmt->execute([$userId, $eventId]);

        if ($stmt->fetch()) {
            throw new Exception("You have already registered for this event.");
        }

        // Count confirmed registrations
        $stmt = $conn->prepare(
            "SELECT COUNT(*) FROM registrations
             WHERE event_id = ? AND status = 'registered'"
        );
        $stmt->execute([$eventId]);
        $registeredCount = (int) $stmt->fetchColumn();

        if ($registeredCount >= (int) $event['capacity']) {
            throw new Exception("Sorry, this event is full.");
        }

        // Save registration
        $stmt = $conn->prepare(
            "INSERT INTO registrations (user_id, event_id, status)
             VALUES (?, ?, 'registered')"
        );
        $stmt->execute([$userId, $eventId]);

        $conn->commit();

        $success = true;
        $message = "You have successfully registered for " .
                   htmlspecialchars($event['title']) . "!";

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        $message = $e->getMessage();
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        if ($e->getCode() === '23000') {
            $message = "You have already registered for this event.";
        } else {
            $message = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration | Campus Vibe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div style="max-width:650px;margin:100px auto;padding:30px;
                text-align:center;background:rgba(255,255,255,.08);
                border:1px solid rgba(255,255,255,.15);
                border-radius:20px;backdrop-filter:blur(15px);">

        <h1><?= $success ? 'Registration Successful!' : 'Registration Update' ?></h1>

        <p><?= $message ?></p>

        <p>
            <a href="student/my-registrations.php">My Registrations</a>
        </p>

        <p>
            <a href="events.php">Explore More Events</a>
        </p>
    </div>
</body>
</html>
