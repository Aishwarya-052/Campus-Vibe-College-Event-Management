
<?php
session_start();
require_once __DIR__ . "/config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $error = "Please fill all required fields.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    }
    elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    }
    else {
        try {
            $check = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );
            $check->bind_param("s", $email);
            $check->execute();

            if ($check->get_result()->fetch_assoc()) {
                $error = "Email already registered. Please login.";
            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (name, email, password, phone, role)
                    VALUES (?, ?, ?, ?, 'student')"
                );

                $phone = $phone !== "" ? $phone : null;
                $stmt->bind_param("ssss", $name, $email, $hashedPassword, $phone);
                $stmt->execute();

                $success = "Account created successfully!";
            }

        } catch (mysqli_sql_exception $e) {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Account | Campus Vibe</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 25px;
    background:
        radial-gradient(circle at 20% 10%, #5540ad80, transparent 40%),
        radial-gradient(circle at 90% 90%, #813caa50, transparent 40%),
        #090b19;
    color: white;
    font-family: Arial, sans-serif;
}

.register-card {
    width: 100%;
    max-width: 460px;
    padding: 35px;
    background: #ffffff0d;
    border: 1px solid #ffffff25;
    border-radius: 24px;
    backdrop-filter: blur(25px);
    box-shadow: 0 25px 70px #0007;
}

.brand {
    text-align: center;
    font-size: 25px;
    font-weight: 800;
    margin-bottom: 25px;
}

.brand span {
    color: #ad94ff;
}

h2 {
    margin-bottom: 8px;
}

.subtitle {
    color: #aaaac4;
    font-size: 13px;
    margin-bottom: 25px;
}

label {
    display: block;
    font-size: 12px;
    margin: 16px 0 8px;
}

input {
    width: 100%;
    padding: 14px;
    background: #ffffff0b;
    border: 1px solid #ffffff25;
    border-radius: 11px;
    color: white;
    outline: none;
}

input:focus {
    border-color: #a58aff;
    box-shadow: 0 0 15px #a58aff30;
}

button {
    width: 100%;
    padding: 15px;
    margin-top: 24px;
    border: none;
    border-radius: 12px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    background: linear-gradient(110deg, #a58aff, #7053df);
    box-shadow: 0 8px 25px #8060ff40;
}

button:hover {
    transform: translateY(-2px);
}

.message {
    padding: 12px;
    margin-top: 15px;
    border-radius: 10px;
    font-size: 13px;
}

.error {
    background: #ff444420;
    color: #ff9999;
}

.success {
    background: #35d68b20;
    color: #70edb0;
}

.bottom {
    text-align: center;
    font-size: 12px;
    margin-top: 22px;
    color: #aaaac4;
}

a {
    color: #b5a1ff;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="register-card">

    <div class="brand">✦ CAMPUS <span>VIBE</span></div>

    <h2>Create Your Account</h2>

    <p class="subtitle">
        Join your campus community and discover amazing events.
    </p>

    <?php if ($error): ?>
        <div class="message error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success">
            <?= htmlspecialchars($success) ?>
            <br><br>
            <a href="login.php">Login to your account →</a>
        </div>
    <?php else: ?>

    <form method="POST">

        <label>Full Name *</label>
        <input type="text" name="name"
               placeholder="Enter your full name"
               maxlength="100" required>

        <label>Email Address *</label>
        <input type="email" name="email"
               placeholder="Enter your email"
               maxlength="150" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter your phone number"
               maxlength="15">

        <label>Password *</label>
        <input type="password" name="password"
               placeholder="Minimum 8 characters"
               minlength="8" required>

        <label>Confirm Password *</label>
        <input type="password" name="confirm_password"
               placeholder="Re-enter your password"
               minlength="8" required>

        <button type="submit">
            Create Account →
        </button>

    </form>

    <?php endif; ?>

    <div class="bottom">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
