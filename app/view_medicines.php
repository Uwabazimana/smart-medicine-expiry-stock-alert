
<?php
require_once __DIR__ . '/../config/db.local.php';

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM medicines WHERE medicine_name LIKE :search";

if ($status === 'low') {
    $sql .= " AND quantity <= 10";
} elseif ($status === 'normal') {
    $sql .= " AND quantity > 10";
}

$sql .= " ORDER BY medicine_name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($medicines);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>All Medicines - SmartCare Pharmacy</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 230px;
    height: 100vh;
    background: #172554;
    padding: 25px 15px;
    color: white;
}

.sidebar h2 {
    font-size: 21px;
    margin-bottom: 35px;
    text-align: center;
}

.sidebar a {
    display: block;
    color: #dbeafe;
    text-decoration: none;
    padding: 13px;
    margin-bottom: 8px;
    border-radius: 6px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: white;
}

.main {
    margin-left: 230px;
    padding: 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 12px;
}

.topbar h1 {
    margin: 0;
    font-size: 27px;
}

.admin {
    color: #64748b;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.card-heading h2 {
    margin: 0;
    font-size: 20px;
}

.total {
    color: #64748b;
    margin-top: 7px;
    font-size: 14px;
}

.add-btn {
    background: #2563eb;
    color: white;
    padding: 12px 17px;
    border-radius: 6px;
    text-decoration: none;
}

.filters {
    display: flex;
    gap: 12px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.filters input,
.filters select {
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
}

.filters input {
    flex: 1;
    min-width: 180px;
}

.filters button {
    background: #172554;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    cursor: pointer;
}

.reset {
    color: #2563eb;
    text-decoration: none;
    padding: 12px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #f8fafc;
    color: #475569;
    text-align: left;
    padding: 15px 12px;
    font-size: 13px;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
}

tr:hover {
    background: #f8fafc;
}

.badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.low {
    background: #fee2e2;
    color: #b91c1c;
}

.normal {
    background: #dcfce7;
    color: #166534;
}

.edit {
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
    margin-right: 10px;
}

.delete {
    color: #dc2626;
    text-decoration: none;
    font-weight: bold;
}

.empty {
    text-align: center;
    color: #64748b;
    padding: 30px;
}

@media(max-width: 750px) {
    .sidebar {
        position: static;
        width: 100%;
        height: auto;
    }

    .sidebar a {
        display: inline-block;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <h2>SmartCare Pharmacy</h2>

    <a href="index.php">Dashboard</a>
    <a href="view_medicines.php" class="active">All Medicines</a>
    <a href="add_medicine.php">Add Medicine</a>
    <a href="alerts.php">Medicine Alerts</a>
</aside>

<main class="main">

    <div class="topbar">
        <h1>All Medicines</h1>
        <span class="admin">Administrator</span>
    </div>

    <div class="card">

        <div class="card-heading">
            <div>
                <h2>Medicine Inventory</h2>
                <div class="total">
                    Total records: <?= $total ?>
                </div>
            </div>

            <a class="add-btn" href="add_medicine.php">
                + Add Medicine
            </a>
        </div>

        <form method="GET" class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search medicine name..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="status">
                <option value="">All Status</option>
                <option value="low"
                    <?= $status === 'low' ? 'selected' : '' ?>>
                    Low Stock
                </option>
                <option value="normal"
                    <?= $status === 'normal' ? 'selected' : '' ?>>
                    Normal
                </option>
            </select>

            <button type="submit">Search / Filter</button>

            <a class="reset" href="view_medicines.php">Reset</a>

        </form>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medicine Name</th>
                        <th>Quantity</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($medicines): ?>

                    <?php foreach ($medicines as $medicine): ?>

                    <tr>
                        <td><?= (int)$medicine['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($medicine['medicine_name']) ?>
                        </td>

                        <td>
                            <?= (int)$medicine['quantity'] ?> units
                        </td>

                        <td>
                            <?= htmlspecialchars($medicine['expiry_date']) ?>
                        </td>

                        <td>
                            <?php if ($medicine['quantity'] <= 10): ?>
                                <span class="badge low">Low Stock</span>
                            <?php else: ?>
                                <span class="badge normal">Normal</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a class="edit"
                               href="update_medicine.php?id=<?= (int)$medicine['id'] ?>">
                               Edit
                            </a>

                            <a class="delete"
                               href="delete_medicine.php?id=<?= (int)$medicine['id'] ?>">
                               Delete
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No medicines found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</main>

</body>
</html>

<?php
require_once __DIR__ . '/../config/db.local.php';

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM medicines WHERE medicine_name LIKE :search";

if ($status === 'low') {
    $sql .= " AND quantity <= 10";
} elseif ($status === 'normal') {
    $sql .= " AND quantity > 10";
}

$sql .= " ORDER BY medicine_name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($medicines);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>All Medicines - SmartCare Pharmacy</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 230px;
    height: 100vh;
    background: #172554;
    padding: 25px 15px;
    color: white;
}

.sidebar h2 {
    font-size: 21px;
    margin-bottom: 35px;
    text-align: center;
}

.sidebar a {
    display: block;
    color: #dbeafe;
    text-decoration: none;
    padding: 13px;
    margin-bottom: 8px;
    border-radius: 6px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: white;
}

.main {
    margin-left: 230px;
    padding: 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 12px;
}

.topbar h1 {
    margin: 0;
    font-size: 27px;
}

.admin {
    color: #64748b;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.card-heading h2 {
    margin: 0;
    font-size: 20px;
}

.total {
    color: #64748b;
    margin-top: 7px;
    font-size: 14px;
}

.add-btn {
    background: #2563eb;
    color: white;
    padding: 12px 17px;
    border-radius: 6px;
    text-decoration: none;
}

.filters {
    display: flex;
    gap: 12px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.filters input,
.filters select {
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
}

.filters input {
    flex: 1;
    min-width: 180px;
}

.filters button {
    background: #172554;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    cursor: pointer;
}

.reset {
    color: #2563eb;
    text-decoration: none;
    padding: 12px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #f8fafc;
    color: #475569;
    text-align: left;
    padding: 15px 12px;
    font-size: 13px;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
}

tr:hover {
    background: #f8fafc;
}

.badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.low {
    background: #fee2e2;
    color: #b91c1c;
}

.normal {
    background: #dcfce7;
    color: #166534;
}

.edit {
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
    margin-right: 10px;
}

.delete {
    color: #dc2626;
    text-decoration: none;
    font-weight: bold;
}

.empty {
    text-align: center;
    color: #64748b;
    padding: 30px;
}

@media(max-width: 750px) {
    .sidebar {
        position: static;
        width: 100%;
        height: auto;
    }

    .sidebar a {
        display: inline-block;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <h2>SmartCare Pharmacy</h2>

    <a href="index.php">Dashboard</a>
    <a href="view_medicines.php" class="active">All Medicines</a>
    <a href="add_medicine.php">Add Medicine</a>
    <a href="alerts.php">Medicine Alerts</a>
</aside>

<main class="main">

    <div class="topbar">
        <h1>All Medicines</h1>
        <span class="admin">Administrator</span>
    </div>

    <div class="card">

        <div class="card-heading">
            <div>
                <h2>Medicine Inventory</h2>
                <div class="total">
                    Total records: <?= $total ?>
                </div>
            </div>

            <a class="add-btn" href="add_medicine.php">
                + Add Medicine
            </a>
        </div>

        <form method="GET" class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search medicine name..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="status">
                <option value="">All Status</option>
                <option value="low"
                    <?= $status === 'low' ? 'selected' : '' ?>>
                    Low Stock
                </option>
                <option value="normal"
                    <?= $status === 'normal' ? 'selected' : '' ?>>
                    Normal
                </option>
            </select>

            <button type="submit">Search / Filter</button>

            <a class="reset" href="view_medicines.php">Reset</a>

        </form>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medicine Name</th>
                        <th>Quantity</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($medicines): ?>

                    <?php foreach ($medicines as $medicine): ?>

                    <tr>
                        <td><?= (int)$medicine['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($medicine['medicine_name']) ?>
                        </td>

                        <td>
                            <?= (int)$medicine['quantity'] ?> units
                        </td>

                        <td>
                            <?= htmlspecialchars($medicine['expiry_date']) ?>
                        </td>

                        <td>
                            <?php if ($medicine['quantity'] <= 10): ?>
                                <span class="badge low">Low Stock</span>
                            <?php else: ?>
                                <span class="badge normal">Normal</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a class="edit"
                               href="update_medicine.php?id=<?= (int)$medicine['id'] ?>">
                               Edit
                            </a>

                            <a class="delete"
                               href="delete_medicine.php?id=<?= (int)$medicine['id'] ?>">
                               Delete
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No medicines found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</main>

</body>
</html>
