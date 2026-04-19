<?php
require_once 'dbconfig.php';

// Fetch all records
$sql = "SELECT * FROM network_admin_applications ORDER BY date_added DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$applicants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Applicant Dashboard</title>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>

<body>
    <h2>Network Administrator Applicants</h2>
    <a href="create.php">Add New Applicant</a><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Certifications</th>
            <th>Experience (Yrs)</th>
            <th>Vendor</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($applicants as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['app_id']) ?></td>
                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['certifications']) ?></td>
                <td><?= htmlspecialchars($row['years_experience']) ?></td>
                <td><?= htmlspecialchars($row['preferred_vendor']) ?></td>
                <td>
                    <a href="updating.php?id=<?= $row['app_id'] ?>">Edit</a> |
                    <a href="deletion.php?id=<?= $row['app_id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>