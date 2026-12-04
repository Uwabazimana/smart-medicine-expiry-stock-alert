
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["username"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.local.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($password) < 8) {
        $error = "Username is required and password must have at least 8 characters.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);

        if ($check->fetch()) {
            $error = "This username already exists!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (username, password) VALUES (?, ?)"
            );
            $stmt->execute([$username, $hashedPassword]);

            $message = "New user account created successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Staff - SmartCare Pharmacy</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef2f7;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: white;
    width: 420px;
    max-width: 92%;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.10);
}

h2 {
    color: #1e293b;
    text-align: center;
    margin-bottom: 8px;
}

.subtitle {
    color: #64748b;
    text-align: center;
    margin-bottom: 28px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 13px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.success {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 18px;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 18px;
}

.back {
    display: block;
    text-align: center;
    margin-top: 22px;
    color: #2563eb;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

    <h2>SmartCare Pharmacy</h2>
    <p class="subtitle">Create a New Staff Account</p>

    <?php if ($message): ?>
        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Staff Username</label>
        <input type="text" name="username"
               placeholder="Enter username" required>

        <label>Staff Password</label>
        <input type="password" name="password"
               placeholder="At least 8 characters"
               minlength="8" required>

        <button type="submit">Create Account</button>

    </form>

    <a class="back" href="index.php">Back to Dashboard</a>

</div>

</body>
</html>

