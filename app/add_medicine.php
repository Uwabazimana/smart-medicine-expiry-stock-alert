k
<?php
require_once __DIR__ . '/../config/db.local.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $medicineName = trim($_POST["medicine_name"] ?? "");
    $quantity = $_POST["quantity"] ?? "";
    $expiryDate = $_POST["expiry_date"] ?? "";

    if ($medicineName === "" || !is_numeric($quantity)
        || filter_var($quantity, FILTER_VALIDATE_INT) === false
        || (int)$quantity < 0 || $expiryDate === "") {

        $error = "Please enter valid medicine information.";

    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO medicines (medicine_name, quantity, expiry_date)
             VALUES (:name, :quantity, :expiry)"
        );

        $stmt->execute([
            "name" => $medicineName,
            "quantity" => (int)$quantity,
            "expiry" => $expiryDate
        ]);

        header("Location: view_medicines.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Medicine - SmartCare Pharmacy</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
}

.container {
    background: #ffffff;
    width: 520px;
    max-width: 100%;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.header h1 {
    color: #1e293b;
    font-size: 26px;
    margin-bottom: 8px;
}

.header p {
    color: #64748b;
    font-size: 14px;
}

.section-title {
    color: #1e293b;
    font-size: 18px;
    margin-bottom: 8px;
}

.description {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 25px;
}

label {
    display: block;
    color: #334155;
    font-weight: bold;
    margin-bottom: 9px;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    margin-bottom: 22px;
    font-size: 15px;
    background: #ffffff;
}

input:focus {
    outline: none;
    border-color: #2563eb;
}

.buttons {
    display: flex;
    gap: 12px;
    margin-top: 5px;
}

button, .cancel {
    flex: 1;
    padding: 13px;
    border-radius: 6px;
    font-size: 15px;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
}

button {
    background: #2563eb;
    color: white;
    border: none;
}

button:hover {
    background: #1d4ed8;
}

.cancel {
    background: #e2e8f0;
    color: #334155;
}

.cancel:hover {
    background: #cbd5e1;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>SmartCare Pharmacy</h1>
        <p>Administrator</p>
    </div>

    <h2 class="section-title">Medicine Information</h2>
    <p class="description">Enter the details below.</p>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Medicine Name</label>
        <input
            type="text"
            name="medicine_name"
            placeholder="Enter medicine name"
            required
        >

        <label>Quantity</label>
        <input
            type="number"
            name="quantity"
            min="0"
            placeholder="Enter quantity"
            required
        >

        <label>Expiry Date</label>
        <input
            type="date"
            name="expiry_date"
            required
        >

        <div class="buttons">
            <button type="submit">Save Medicine</button>

            <a class="cancel" href="view_medicines.php">
                Cancel
            </a>
        </div>

    </form>

</div>

</body>
</html>

