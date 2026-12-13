
<?php
session_start();
require_once __DIR__ . "/config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {

        if ($user["role"] !== "student") {
            $error = "Student account only.";
        } else {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

        $redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? 'index.php';

if (preg_match('/^event-details\.php\?id=\d+$/', $redirect)) {
    header("Location: " . $redirect);
} else {
    header("Location: index.php");
}
            exit;
        }

    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Campus Vibe</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    min-height: 100vh;
    display: grid;
    place-items: center;
    background: radial-gradient(circle at top, #383075, #090b19 65%);
    color: white;
    font-family: Arial, sans-serif;
    padding: 20px;
}

.login-card {
    width: 100%;
    max-width: 420px;
    padding: 38px;
    background: #ffffff0d;
    border: 1px solid #ffffff25;
    border-radius: 24px;
    backdrop-filter: blur(25px);
    box-shadow: 0 25px 70px #0007;
}

.brand {
    text-align: center;
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 30px;
}

.brand span { color: #ad94ff; }

h2 { margin-bottom: 10px; }

p {
    color: #aaaac4;
    font-size: 13px;
    margin-bottom: 25px;
}

label {
    display: block;
    font-size: 12px;
    margin: 17px 0 9px;
}

input {
    width: 100%;
    padding: 15px;
    color: white;
    background: #ffffff0b;
    border: 1px solid #ffffff25;
    border-radius: 11px;
    outline: none;
}

input:focus { border-color: #a58aff; }

button {
    width: 100%;
    padding: 15px;
    margin-top: 25px;
    border: none;
    border-radius: 11px;
    background: linear-gradient(110deg, #a58aff, #7053df);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.error {
    color: #ff8585;
    font-size: 13px;
    margin-top: 15px;
}

.signup {
    text-align: center;
    margin-top: 22px;
    font-size: 12px;
}

a { color: #b5a1ff; }
</style>
</head>

<body>

<div class="login-card">

    <div class="brand">✦ CAMPUS <span>VIBE</span></div>

    <h2>Welcome Back</h2>
    <p>Login to explore your campus experiences.</p>

    <form method="POST">
<input type="hidden" name="redirect"
       value="<?= htmlspecialchars($_GET['redirect'] ?? '', ENT_QUOTES) ?>">
        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login →</button>

    </form>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="signup">
        Don't have an account?
        <a href="register.php">Create Account</a>
    </div>

</div>

</body>
</html>
