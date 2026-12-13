
<?php
session_start();
require_once __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];
$message = "";
$error = "";

$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $storedPassword = $stmt->get_result()->fetch_assoc()['password'] ?? null;

    if (!$storedPassword || !password_verify($currentPassword, $storedPassword)) {
        $error = "Current password is incorrect.";
    } elseif (strlen($newPassword) < 8) {
        $error = "New password must be at least 8 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New passwords do not match.";
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashedPassword, $userId);
        $stmt->execute();
        $message = "Password changed successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings | Campus Vibe</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body {
    background: #090d1b;
    color: white;
    font-family: Arial, sans-serif;
    padding: 35px;
}
.settings-page {
    max-width: 800px;
    margin: auto;
}
.back-link {
    color: #b5a1ff;
    text-decoration: none;
}
.settings-card {
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 20px;
    padding: 25px;
    margin: 22px 0;
    backdrop-filter: blur(15px);
}
.settings-card p {
    color: #c5c8dc;
}
input {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    margin: 10px 0 18px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.08);
    color: white;
}
button {
    padding: 13px 22px;
    border: 0;
    border-radius: 10px;
    background: #8b70ff;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
.success { color: #79e6a5; }
.error { color: #ff8585; }
label { color: #d9d9e8; }
</style>
</head>
<body>
<div class="settings-page">

<a class="back-link" href="index.php">← Back to Dashboard</a>
<h1>Settings</h1>
<p>Manage your Campus Vibe account.</p>

<div class="settings-card">
    <h2>Account Details</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name'] ?? '') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? '') ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone'] ?? 'Not provided') ?></p>
    <p><strong>Role:</strong> Student</p>
</div>

<div class="settings-card">
    <h2>Change Password</h2>

    <?php if ($message): ?>
        <p class="success"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" minlength="8" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" minlength="8" required>

        <button type="submit">Update Password</button>
    </form>
</div>

<div class="settings-card">
    <h2>Account Actions</h2>
    <p>Want to leave your account?</p>
    <a href="logout.php" style="color:#ff8585;">Logout →</a>
</div>

</div>
</body>
</html>
