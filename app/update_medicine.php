
<?php
require_once __DIR__ . '/../config/db.local.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = "";

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid medicine ID.");
}

$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$id]);
$medicine = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medicine) {
    http_response_code(404);
    exit("Medicine not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["medicine_name"] ?? "");
    $quantity = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);
    $expiry = $_POST["expiry_date"] ?? "";

    if ($name === "" || $quantity === false || $quantity < 0 || $expiry === "") {
        $message = "Please enter valid medicine information.";
    } else {
        $update = $pdo->prepare(
            "UPDATE medicines
             SET medicine_name = ?, quantity = ?, expiry_date = ?
             WHERE id = ?"
        );

        $update->execute([$name, $quantity, $expiry, $id]);

        header("Location: view_medicines.php?updated=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Medicine | SmartCare Pharmacy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <span class="brand-icon">✚</span>
            <div>
                <h2>SmartCare</h2>
                <small>Pharmacy System</small>
            </div>
        </div>

        <p class="menu-label">MAIN MENU</p>

        <nav>
            <a href="index.php">▦ Dashboard</a>
            <a class="active" href="view_medicines.php">▤ Medicines</a>
            <a href="add_medicine.php">＋ Add Medicine</a>
            <a href="alerts.php">⚑ Alerts</a>
        </nav>

        <div class="sidebar-footer">
            <strong>SmartCare Pharmacy</strong>
            <small>Inventory Management</small>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Update Medicine</h1>
                <p>Edit the selected medicine information.</p>
            </div>
            <div class="admin-label">Administrator</div>
        </header>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>Medicine Information</h2>
                    <p>Update the fields below.</p>
                </div>
            </div>

            <?php if ($message !== ""): ?>
                <p><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form method="POST">

                <p>
                    <label>Medicine Name</label><br><br>
                    <input type="text" name="medicine_name"
                           value="<?= htmlspecialchars($medicine['medicine_name']) ?>"
                           required>
                </p>

                <br>

                <p>
                    <label>Quantity</label><br><br>
                    <input type="number" name="quantity"
                           min="0"
                           value="<?= (int)$medicine['quantity'] ?>"
                           required>
                </p>

                <br>

                <p>
                    <label>Expiry Date</label><br><br>
                    <input type="date" name="expiry_date"
                           value="<?= htmlspecialchars($medicine['expiry_date']) ?>"
                           required>
                </p>

                <br>

                <button type="submit" class="primary-btn">
                    Update Medicine
                </button>

                <a href="view_medicines.php">Cancel</a>

            </form>

        </section>

        <footer>
            SmartCare Pharmacy © 2026 · Medicine Inventory Management System
        </footer>

    </main>

</div>

</body>
</html>

<?php
require_once __DIR__ . '/../config/db.local.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = "";

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid medicine ID.");
}

$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$id]);
$medicine = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medicine) {
    http_response_code(404);
    exit("Medicine not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["medicine_name"] ?? "");
    $quantity = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);
    $expiry = $_POST["expiry_date"] ?? "";

    if ($name === "" || $quantity === false || $quantity < 0 || $expiry === "") {
        $message = "Please enter valid medicine information.";
    } else {
        $update = $pdo->prepare(
            "UPDATE medicines
             SET medicine_name = ?, quantity = ?, expiry_date = ?
             WHERE id = ?"
        );

        $update->execute([$name, $quantity, $expiry, $id]);

        header("Location: view_medicines.php?updated=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Medicine | SmartCare Pharmacy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <span class="brand-icon">✚</span>
            <div>
                <h2>SmartCare</h2>
                <small>Pharmacy System</small>
            </div>
        </div>

        <p class="menu-label">MAIN MENU</p>

        <nav>
            <a href="index.php">▦ Dashboard</a>
            <a class="active" href="view_medicines.php">▤ Medicines</a>
            <a href="add_medicine.php">＋ Add Medicine</a>
            <a href="alerts.php">⚑ Alerts</a>
        </nav>

        <div class="sidebar-footer">
            <strong>SmartCare Pharmacy</strong>
            <small>Inventory Management</small>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Update Medicine</h1>
                <p>Edit the selected medicine information.</p>
            </div>
            <div class="admin-label">Administrator</div>
        </header>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>Medicine Information</h2>
                    <p>Update the fields below.</p>
                </div>
            </div>

            <?php if ($message !== ""): ?>
                <p><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form method="POST">

                <p>
                    <label>Medicine Name</label><br><br>
                    <input type="text" name="medicine_name"
                           value="<?= htmlspecialchars($medicine['medicine_name']) ?>"
                           required>
                </p>

                <br>

                <p>
                    <label>Quantity</label><br><br>
                    <input type="number" name="quantity"
                           min="0"
                           value="<?= (int)$medicine['quantity'] ?>"
                           required>
                </p>

                <br>

                <p>
                    <label>Expiry Date</label><br><br>
                    <input type="date" name="expiry_date"
                           value="<?= htmlspecialchars($medicine['expiry_date']) ?>"
                           required>
                </p>

                <br>

                <button type="submit" class="primary-btn">
                    Update Medicine
                </button>

                <a href="view_medicines.php">Cancel</a>

            </form>

        </section>

        <footer>
            SmartCare Pharmacy © 2026 · Medicine Inventory Management System
        </footer>

    </main>

</div>

</body>
</html>
