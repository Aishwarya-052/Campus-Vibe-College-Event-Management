
<?php
session_start();
require_once __DIR__ . "/config/database.php";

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
        $conn->begin_transaction();
        $transactionStarted = true;

        // Lock event row while checking available seats
        $stmt = $conn->prepare(
            "SELECT id, title, capacity
             FROM events
             WHERE id = ? AND status = 'approved'
             FOR UPDATE"
        );
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $event = $stmt->get_result()->fetch_assoc();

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
        $stmt->bind_param("ii", $userId, $eventId);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            throw new Exception("You have already registered for this event.");
        }

        // Count confirmed registrations
        $stmt = $conn->prepare(
            "SELECT COUNT(*) FROM registrations
             WHERE event_id = ? AND status = 'registered'"
        );
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $registeredCount = (int) $stmt->get_result()->fetch_row()[0];

        if ($registeredCount >= (int) $event['capacity']) {
            throw new Exception("Sorry, this event is full.");
        }

        // Save registration
        $stmt = $conn->prepare(
            "INSERT INTO registrations (user_id, event_id, status)
             VALUES (?, ?, 'registered')"
        );
        $stmt->bind_param("ii", $userId, $eventId);
        $stmt->execute();

        $conn->commit();
        $transactionStarted = false;

        $success = true;
        $message = "You have successfully registered for " .
                   htmlspecialchars($event['title']) . "!";

    } catch (mysqli_sql_exception $e) {
        if (!empty($transactionStarted)) {
            $conn->rollback();
        }
        if ($e->getCode() === 1062) {
            $message = "You have already registered for this event.";
        } else {
            $message = "Something went wrong. Please try again.";
        }
    } catch (Exception $e) {
        if (!empty($transactionStarted)) {
            $conn->rollback();
        }
        $message = $e->getMessage();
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
