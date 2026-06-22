<?php
/**
 * members/add.php
 * Form to add a new member. Handles both displaying the form (GET)
 * and processing the submission (POST) in one file.
 */

require_once __DIR__ . '/../config/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['member_name'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $branchId    = $_POST['branch_id'] ?? '';
    $departmentId = $_POST['department_id'] ?? '';

    // Basic validation
    if ($name === '') $errors[] = 'Member name is required.';
    if ($branchId === '') $errors[] = 'Branch is required.';

    if (empty($errors)) {
        $sql = "INSERT INTO MEMBER (Member_Name, Phone, Address, Branch_ID, Department_ID)
                VALUES (:name, :phone, :address, :branch_id, :department_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'          => $name,
            ':phone'         => $phone ?: null,
            ':address'       => $address ?: null,
            ':branch_id'     => $branchId,
            ':department_id' => $departmentId ?: null,
        ]);
        $success = true;
    }
}

// For the dropdowns
$branches = $pdo->query("SELECT Branch_ID, Branch_Name FROM BRANCH ORDER BY Branch_Name")->fetchAll();
$departments = $pdo->query("SELECT Department_ID, Department_Name FROM DEPARTMENT ORDER BY Department_Name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Member — Church Hub Suite</title>
    <style>
        body{font-family:Arial, sans-serif;padding:24px;background:#f4f4f4;}
        h1{color:#1F3D2B;}
        form{background:#fff;padding:20px 24px;max-width:420px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,.1);}
        label{display:block;font-weight:bold;margin:14px 0 4px;font-size:13px;}
        input,select{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;}
        button{margin-top:18px;background:#D9612B;color:#fff;border:none;padding:10px 18px;
               border-radius:4px;font-weight:bold;cursor:pointer;}
        .error{color:#B5402F;background:#fdeceb;padding:10px;border-radius:4px;margin-bottom:10px;}
        .success{color:#2E7D4F;background:#eaf6ee;padding:10px;border-radius:4px;margin-bottom:10px;}
        a{color:#1F3D2B;}
    </style>
</head>
<body>
    <h1>Add New Member</h1>

    <?php if ($success): ?>
        <p class="success">✅ Member added successfully. <a href="list.php">View all members</a></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="add.php">
        <label>Member Name *</label>
        <input type="text" name="member_name" required>

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Address</label>
        <input type="text" name="address">

        <label>Branch *</label>
        <select name="branch_id" required>
            <option value="">-- Select Branch --</option>
            <?php foreach ($branches as $b): ?>
                <option value="<?= $b['Branch_ID'] ?>"><?= htmlspecialchars($b['Branch_Name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Department (optional)</label>
        <select name="department_id">
            <option value="">-- None --</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?= $d['Department_ID'] ?>"><?= htmlspecialchars($d['Department_Name']) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Save Member</button>
    </form>

    <p style="margin-top:16px;"><a href="list.php">← Back to Members List</a></p>
</body>
</html>
