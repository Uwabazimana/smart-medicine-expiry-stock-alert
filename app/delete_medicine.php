
<?php
require_once __DIR__ . '/../config/db.local.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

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
    if (($_POST["confirm"] ?? "") === "yes") {
        $delete = $pdo->prepare("DELETE FROM medicines WHERE id = ?");
        $delete->execute([$id]);

        header("Location: view_medicines.php?deleted=1");
        exit;
    }

    header("Location: view_medicines.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Medicine | SmartCare Pharmacy</title>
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
                <h1>Delete Medicine</h1>
                <p>Confirm the medicine record you want to delete.</p>
            </div>
            <div class="admin-label">Administrator</div>
        </header>

        <section class="table-section">

            <h2>Confirm Deletion</h2>

            <p style="margin-top: 20px;">
                Are you sure you want to delete this medicine?
            </p>

            <p style="margin-top: 15px;">
                <strong>Medicine:</strong>
                <?= htmlspecialchars($medicine['medicine_name']) ?>
            </p>

            <p style="margin-top: 10px;">
                <strong>Quantity:</strong>
                <?= (int)$medicine['quantity'] ?> units
            </p>

            <p style="margin-top: 10px;">
                <strong>Expiry Date:</strong>
                <?= htmlspecialchars($medicine['expiry_date']) ?>
            </p>

            <form method="POST" style="margin-top: 25px;">

                <button type="submit" name="confirm" value="yes"
                        style="background: #d9534f; color: white;
                               padding: 12px 18px; border: none;
                               border-radius: 8px; cursor: pointer;">
                    Yes, Delete Medicine
                </button>

                <button type="submit" name="confirm" value="no"
                        style="background: #e5eaf0; color: #243247;
                               padding: 12px 18px; border: none;
                               border-radius: 8px; cursor: pointer;">
                    Cancel
                </button>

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
    if (($_POST["confirm"] ?? "") === "yes") {
        $delete = $pdo->prepare("DELETE FROM medicines WHERE id = ?");
        $delete->execute([$id]);

        header("Location: view_medicines.php?deleted=1");
        exit;
    }

    header("Location: view_medicines.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Medicine | SmartCare Pharmacy</title>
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
                <h1>Delete Medicine</h1>
                <p>Confirm the medicine record you want to delete.</p>
            </div>
            <div class="admin-label">Administrator</div>
        </header>

        <section class="table-section">

            <h2>Confirm Deletion</h2>

            <p style="margin-top: 20px;">
                Are you sure you want to delete this medicine?
            </p>

            <p style="margin-top: 15px;">
                <strong>Medicine:</strong>
                <?= htmlspecialchars($medicine['medicine_name']) ?>
            </p>

            <p style="margin-top: 10px;">
                <strong>Quantity:</strong>
                <?= (int)$medicine['quantity'] ?> units
            </p>

            <p style="margin-top: 10px;">
                <strong>Expiry Date:</strong>
                <?= htmlspecialchars($medicine['expiry_date']) ?>
            </p>

            <form method="POST" style="margin-top: 25px;">

                <button type="submit" name="confirm" value="yes"
                        style="background: #d9534f; color: white;
                               padding: 12px 18px; border: none;
                               border-radius: 8px; cursor: pointer;">
                    Yes, Delete Medicine
                </button>

                <button type="submit" name="confirm" value="no"
                        style="background: #e5eaf0; color: #243247;
                               padding: 12px 18px; border: none;
                               border-radius: 8px; cursor: pointer;">
                    Cancel
                </button>

            </form>

        </section>

        <footer>
            SmartCare Pharmacy © 2026 · Medicine Inventory Management System
        </footer>

    </main>

</div>

</body>
</html>
