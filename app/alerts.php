
<?php
require_once __DIR__ . '/../config/db.local.php';

$lowStock = $pdo->query(
    "SELECT * FROM medicines
     WHERE quantity <= 10
     ORDER BY quantity ASC"
)->fetchAll(PDO::FETCH_ASSOC);

$nearExpiry = $pdo->query(
    "SELECT * FROM medicines
     WHERE expiry_date BETWEEN CURDATE()
     AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
     ORDER BY expiry_date ASC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Alerts | SmartCare Pharmacy</title>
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
            <a href="view_medicines.php">▤ Medicines</a>
            <a href="add_medicine.php">＋ Add Medicine</a>
            <a class="active" href="alerts.php">⚑ Alerts</a>
        </nav>

        <div class="sidebar-footer">
            <strong>SmartCare Pharmacy</strong>
            <small>Inventory Management</small>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Medicine Alerts</h1>
                <p>Monitor low stock and medicines nearing expiry.</p>
            </div>
            <div class="admin-label">Administrator</div>
        </header>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>Low Stock Alerts</h2>
                    <p>Medicines with 10 units or fewer</p>
                </div>
                <span class="status low">
                    <?= count($lowStock) ?> Alerts
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Medicine Name</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach ($lowStock as $medicine): ?>
                        <tr>
                            <td><?= htmlspecialchars($medicine['medicine_name']) ?></td>
                            <td><?= (int)$medicine['quantity'] ?> units</td>
                            <td><?= htmlspecialchars($medicine['expiry_date']) ?></td>
                            <td><span class="status low">Low Stock</span></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($lowStock)): ?>
                        <tr>
                            <td colspan="4">No low stock alerts.</td>
                        </tr>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

        <br>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>Near Expiry Alerts</h2>
                    <p>Medicines expiring within the next 30 days</p>
                </div>
                <span class="status expiring">
                    <?= count($nearExpiry) ?> Alerts
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Medicine Name</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach ($nearExpiry as $medicine): ?>
                        <tr>
                            <td><?= htmlspecialchars($medicine['medicine_name']) ?></td>
                            <td><?= (int)$medicine['quantity'] ?> units</td>
                            <td><?= htmlspecialchars($medicine['expiry_date']) ?></td>
                            <td><span class="status expiring">Expiring Soon</span></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($nearExpiry)): ?>
                        <tr>
                            <td colspan="4">No near expiry alerts.</td>
                        </tr>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

        <footer>
            SmartCare Pharmacy © 2026 · Medicine Inventory Management System
        </footer>

    </main>

</div>

</body>
</html>
