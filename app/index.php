<?php
require_once __DIR__ . '/../config/db.local.php';

$totalMedicines = $pdo->query(
    "SELECT COUNT(*) FROM medicines"
)->fetchColumn();

$lowStock = $pdo->query(
    "SELECT COUNT(*) FROM medicines WHERE quantity <= 10"
)->fetchColumn();

$nearExpiry = $pdo->query(
    "SELECT COUNT(*) FROM medicines
    WHERE expiry_date BETWEEN CURDATE()
    AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)"
)->fetchColumn();

$medicines = $pdo->query(
    "SELECT * FROM medicines ORDER BY expiry_date ASC LIMIT 5"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCare Pharmacy Dashboard</title>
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
            <a class="active" href="index.php">▦ Dashboard</a>
            <a href="view_medicines.php">▤ Medicines</a>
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
                <h1>Dashboard</h1>
                <p>Welcome to your medicine inventory overview.</p>
            </div>
            <div class="admin-label">Administrator</div>
        </header>

        <section class="welcome">
            <div>
                <h2>Medicine Inventory Overview</h2>
                <p>Monitor medicine stock and expiry dates in one place.</p>
            </div>
            <a href="add_medicine.php" class="primary-btn">+ Add Medicine</a>
        </section>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue">▤</div>
                <p>Total Medicines</p>
                <h2><?= (int)$totalMedicines ?></h2>
                <small>Registered medicines</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">!</div>
                <p>Low Stock</p>
                <h2><?= (int)$lowStock ?></h2>
                <small>Quantity of 10 or less</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon red">◷</div>
                <p>Near Expiry</p>
                <h2><?= (int)$nearExpiry ?></h2>
                <small>Expiring within 30 days</small>
            </div>

        </section>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>Recent Medicines</h2>
                    <p>Your latest medicine inventory records</p>
                </div>
                <a href="view_medicines.php">View all →</a>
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
                    <?php foreach ($medicines as $medicine): ?>
                        <?php
                        $isLow = $medicine['quantity'] <= 10;
                        $isNear = $medicine['expiry_date'] >= date('Y-m-d')
                            && $medicine['expiry_date'] <= date('Y-m-d', strtotime('+30 days'));
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($medicine['medicine_name']) ?></td>
                            <td><?= (int)$medicine['quantity'] ?> units</td>
                            <td><?= htmlspecialchars($medicine['expiry_date']) ?></td>
                            <td>
                                <?php if ($isLow): ?>
                                    <span class="status low">Low Stock</span>
                                <?php elseif ($isNear): ?>
                                    <span class="status expiring">Expiring Soon</span>
                                <?php else: ?>
                                    <span class="status normal">Normal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($medicines)): ?>
                        <tr>
                            <td colspan="4">No medicines registered yet.</td>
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
