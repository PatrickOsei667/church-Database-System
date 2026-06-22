<?php
/**
 * members/list.php
 * Displays all members with their branch and department names.
 */

require_once __DIR__ . '/../config/db.php';

$sql = "SELECT m.Member_ID, m.Member_Name, m.Phone, m.Address,
               b.Branch_Name, d.Department_Name
        FROM MEMBER m
        JOIN BRANCH b ON m.Branch_ID = b.Branch_ID
        LEFT JOIN DEPARTMENT d ON m.Department_ID = d.Department_ID
        ORDER BY m.Member_Name";

$stmt = $pdo->query($sql);
$members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Members — Church Hub Suite</title>
    <style>
        body{font-family:Arial, sans-serif;padding:24px;background:#f4f4f4;}
        h1{color:#1F3D2B;}
        table{width:100%;border-collapse:collapse;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.1);}
        th,td{padding:10px 12px;text-align:left;border-bottom:1px solid #ddd;}
        th{background:#1F3D2B;color:#fff;}
        a.btn{display:inline-block;margin-bottom:16px;background:#D9612B;color:#fff;
              padding:8px 16px;border-radius:4px;text-decoration:none;font-weight:bold;}
    </style>
</head>
<body>
    <h1>Members</h1>
    <a class="btn" href="add.php">+ Add New Member</a>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Phone</th><th>Address</th><th>Branch</th><th>Department</th>
        </tr>
        <?php foreach ($members as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['Member_ID']) ?></td>
            <td><?= htmlspecialchars($m['Member_Name']) ?></td>
            <td><?= htmlspecialchars($m['Phone']) ?></td>
            <td><?= htmlspecialchars($m['Address']) ?></td>
            <td><?= htmlspecialchars($m['Branch_Name']) ?></td>
            <td><?= htmlspecialchars($m['Department_Name'] ?? '—') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
