<?php
/**
 * donations/add.php
 * Records a new donation with one or more line items (DONATION_ITEM).
 * Total_Amount on the DONATION row is calculated automatically from the
 * sum of its items — you never type the total directly.
 *
 * Uses a database transaction: the DONATION row and all its DONATION_ITEM
 * rows are saved together, or not at all if something fails.
 */

require_once __DIR__ . '/../config/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branchId = $_POST['branch_id'] ?? '';
    $memberId = $_POST['member_id'] ?? '';       // optional — blank means anonymous
    $date     = $_POST['donation_date'] ?? '';
    $types    = $_POST['item_type'] ?? [];
    $amounts  = $_POST['item_amount'] ?? [];

    if ($branchId === '') $errors[] = 'Branch is required.';
    if ($date === '') $errors[] = 'Donation date is required.';

    // Build a clean list of valid line items (skip empty rows)
    $items = [];
    foreach ($types as $i => $type) {
        $type = trim($type);
        $amount = $amounts[$i] ?? '';
        if ($type !== '' && $amount !== '' && is_numeric($amount) && $amount > 0) {
            $items[] = ['type' => $type, 'amount' => (float)$amount];
        }
    }
    if (empty($items)) $errors[] = 'Add at least one valid donation item (type + amount).';

    if (empty($errors)) {
        $total = array_sum(array_column($items, 'amount'));

        try {
            $pdo->beginTransaction();

            // 1. Insert the DONATION header row
            $stmt = $pdo->prepare(
                "INSERT INTO DONATION (Donation_Date, Total_Amount, Member_ID, Branch_ID)
                 VALUES (:date, :total, :member_id, :branch_id)"
            );
            $stmt->execute([
                ':date'      => $date,
                ':total'     => $total,
                ':member_id' => $memberId ?: null,
                ':branch_id' => $branchId,
            ]);
            $donationId = $pdo->lastInsertId();

            // 2. Insert each DONATION_ITEM row
            $itemStmt = $pdo->prepare(
                "INSERT INTO DONATION_ITEM (Donation_ID, Donation_Type, Amount)
                 VALUES (:donation_id, :type, :amount)"
            );
            foreach ($items as $item) {
                $itemStmt->execute([
                    ':donation_id' => $donationId,
                    ':type'        => $item['type'],
                    ':amount'      => $item['amount'],
                ]);
            }

            $pdo->commit();
            $success = true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Could not save donation: ' . $e->getMessage();
        }
    }
}

$branches = $pdo->query("SELECT Branch_ID, Branch_Name FROM BRANCH ORDER BY Branch_Name")->fetchAll();
$members  = $pdo->query("SELECT Member_ID, Member_Name FROM MEMBER ORDER BY Member_Name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Record Donation — Church Hub Suite</title>
    <style>
        body{font-family:Arial, sans-serif;padding:24px;background:#f4f4f4;}
        h1{color:#1F3D2B;}
        form{background:#fff;padding:20px 24px;max-width:540px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,.1);}
        label{display:block;font-weight:bold;margin:14px 0 4px;font-size:13px;}
        input,select{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;}
        .item-row{display:flex;gap:10px;margin-top:8px;align-items:center;}
        .item-row input{flex:1;}
        .item-row button{background:#B5402F;color:#fff;border:none;border-radius:4px;
                          padding:8px 10px;cursor:pointer;}
        #addItemBtn{margin-top:10px;background:#1F3D2B;color:#fff;border:none;
                    padding:8px 14px;border-radius:4px;cursor:pointer;font-size:13px;}
        button[type=submit]{margin-top:20px;background:#D9612B;color:#fff;border:none;
               padding:10px 18px;border-radius:4px;font-weight:bold;cursor:pointer;}
        .error{color:#B5402F;background:#fdeceb;padding:10px;border-radius:4px;margin-bottom:10px;}
        .success{color:#2E7D4F;background:#eaf6ee;padding:10px;border-radius:4px;margin-bottom:10px;}
        .items-label{font-size:13px;font-weight:bold;margin-top:18px;display:block;color:#1F3D2B;}
        a{color:#1F3D2B;}
    </style>
</head>
<body>
    <h1>Record New Donation</h1>

    <?php if ($success): ?>
        <p class="success">✅ Donation recorded successfully. <a href="list.php">View all donations</a></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="add.php" id="donationForm">
        <label>Donation Date *</label>
        <input type="date" name="donation_date" required value="<?= date('Y-m-d') ?>">

        <label>Branch *</label>
        <select name="branch_id" required>
            <option value="">-- Select Branch --</option>
            <?php foreach ($branches as $b): ?>
                <option value="<?= $b['Branch_ID'] ?>"><?= htmlspecialchars($b['Branch_Name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Member (leave blank for anonymous)</label>
        <select name="member_id">
            <option value="">-- Anonymous --</option>
            <?php foreach ($members as $m): ?>
                <option value="<?= $m['Member_ID'] ?>"><?= htmlspecialchars($m['Member_Name']) ?></option>
            <?php endforeach; ?>
        </select>

        <span class="items-label">Donation Items (type + amount)</span>
        <div id="itemsContainer">
            <div class="item-row">
                <input type="text" name="item_type[]" placeholder="e.g. Tithe">
                <input type="number" name="item_amount[]" placeholder="Amount" step="0.01" min="0">
                <button type="button" onclick="removeRow(this)">✕</button>
            </div>
        </div>
        <button type="button" id="addItemBtn" onclick="addRow()">+ Add another item</button>

        <br>
        <button type="submit">Save Donation</button>
    </form>

    <p style="margin-top:16px;"><a href="list.php">← Back to Donations List</a></p>

    <script>
        function addRow(){
            const container = document.getElementById('itemsContainer');
            const row = document.createElement('div');
            row.className = 'item-row';
            row.innerHTML = `
                <input type="text" name="item_type[]" placeholder="e.g. Offering">
                <input type="number" name="item_amount[]" placeholder="Amount" step="0.01" min="0">
                <button type="button" onclick="removeRow(this)">✕</button>
            `;
            container.appendChild(row);
        }
        function removeRow(btn){
            const container = document.getElementById('itemsContainer');
            if(container.children.length > 1){
                btn.closest('.item-row').remove();
            }
        }
    </script>
</body>
</html>
