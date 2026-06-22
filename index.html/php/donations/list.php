<?php
/**
 * donations/list.php
 * Shows all donations with branch, member (or "Anonymous" if Member_ID is NULL),
 * date, and total amount. Click a row to see the line-item breakdown.
 */

require_once __DIR__ . '/../config/db.php';

$sql = "SELECT don.Donation_ID, don.Donation_Date, don.Total_Amount,
               b.Branch_Name,
               m.Member_Name
        FROM DONATION don
        JOIN BRANCH b ON don.Branch_ID = b.Branch_ID
        LEFT JOIN MEMBER m ON don.Member_ID = m.Member_ID
        ORDER BY don.Donation_Date DESC, don.Donation_ID DESC";

$donations = $pdo->query($sql)->fetchAll();

// Quick summary stats
$grandTotal = array_sum(array_column($donations, 'Total_Amount'));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Donations — Church Hub Suite</title>
    <style>
        body{font-family:Arial, sans-serif;padding:24px;background:#f4f4f4;}
        h1{color:#1F3D2B;}
        .summary{background:#1F3D2B;color:#fff;padding:14px 20px;border-radius:6px;
                  display:inline-block;margin-bottom:16px;font-weight:bold;}
        table{width:100%;border-collapse:collapse;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.1);}
        th,td{padding:10px 12px;text-align:left;border-bottom:1px solid #ddd;}
        th{background:#1F3D2B;color:#fff;}
        tr:hover{background:#f9f9f9;}
        a.btn{display:inline-block;margin-bottom:16px;margin-right:10px;background:#D9612B;color:#fff;
              padding:8px 16px;border-radius:4px;text-decoration:none;font-weight:bold;}
        a.row-link{color:#1F3D2B;text-decoration:none;font-weight:bold;}
        .anon{color:#999;font-style:italic;}
        .amount{font-family:'Courier New', monospace;font-weight:bold;}
    </style>
</head>
<body>
    <h1>Donations</h1>
    <div class="summary">Total recorded: GH₵ <?= number_format($grandTotal, 2) ?></div><br>
    <a class="btn" href="add.php">+ Record New Donation</a>

    <table>
        <tr>
            <th>ID</th><th>Date</th><th>Branch</th><th>Member</th><th>Total Amount</th><th></th>
        </tr>
        <?php foreach ($donations as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['Donation_ID']) ?></td>
            <td><?= htmlspecialchars($d['Donation_Date']) ?></td>
            <td><?= htmlspecialchars($d['Branch_Name']) ?></td>
            <td>
                <?php if ($d['Member_Name']): ?>
                    <?= htmlspecialchars($d['Member_Name']) ?>
                <?php else: ?>
                    <span class="anon">Anonymous</span>
                <?php endif; ?>
            </td>
            <td class="amount">GH₵ <?= number_format($d['Total_Amount'], 2) ?></td>
            <td><a class="row-link" href="view.php?id=<?= $d['Donation_ID'] ?>">View items →</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
