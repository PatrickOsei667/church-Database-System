<?php
/**
 * donations/view.php
 * Shows one donation's details plus its DONATION_ITEM breakdown.
 */

require_once __DIR__ . '/../config/db.php';

$donationId = $_GET['id'] ?? null;
if (!$donationId) {
    die('No donation ID provided.');
}

$stmt = $pdo->prepare(
    "SELECT don.Donation_ID, don.Donation_Date, don.Total_Amount,
            b.Branch_Name, m.Member_Name
     FROM DONATION don
     JOIN BRANCH b ON don.Branch_ID = b.Branch_ID
     LEFT JOIN MEMBER m ON don.Member_ID = m.Member_ID
     WHERE don.Donation_ID = :id"
);
$stmt->execute([':id' => $donationId]);
$donation = $stmt->fetch();

if (!$donation) {
    die('Donation not found.');
}

$itemsStmt = $pdo->prepare(
    "SELECT DonationItem_ID, Donation_Type, Amount
     FROM DONATION_ITEM
     WHERE Donation_ID = :id
     ORDER BY DonationItem_ID"
);
$itemsStmt->execute([':id' => $donationId]);
$items = $itemsStmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Donation #<?= htmlspecialchars($donation['Donation_ID']) ?> — Church Hub Suite</title>
    <style>
        body{font-family:Arial, sans-serif;padding:24px;background:#f4f4f4;}
        h1{color:#1F3D2B;}
        .card{background:#fff;padding:20px 24px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,.1);
              max-width:520px;}
        .meta{margin-bottom:18px;line-height:1.7;}
        .meta strong{color:#1F3D2B;}
        table{width:100%;border-collapse:collapse;margin-top:10px;}
        th,td{padding:8px 10px;text-align:left;border-bottom:1px solid #eee;}
        th{background:#1F3D2B;color:#fff;font-size:13px;}
        tfoot td{font-weight:bold;border-top:2px solid #1F3D2B;}
        .amount{font-family:'Courier New', monospace;}
        a{color:#1F3D2B;}
    </style>
</head>
<body>
    <h1>Donation #<?= htmlspecialchars($donation['Donation_ID']) ?></h1>
    <div class="card">
        <div class="meta">
            <strong>Date:</strong> <?= htmlspecialchars($donation['Donation_Date']) ?><br>
            <strong>Branch:</strong> <?= htmlspecialchars($donation['Branch_Name']) ?><br>
            <strong>Member:</strong>
            <?= $donation['Member_Name'] ? htmlspecialchars($donation['Member_Name']) : '<em>Anonymous</em>' ?>
        </div>

        <table>
            <thead>
                <tr><th>Type</th><th>Amount</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['Donation_Type']) ?></td>
                    <td class="amount">GH₵ <?= number_format($item['Amount'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="amount">GH₵ <?= number_format($donation['Total_Amount'], 2) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <p style="margin-top:16px;"><a href="list.php">← Back to Donations List</a></p>
</body>
</html>
