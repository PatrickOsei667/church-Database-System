<?php
/**
 * test_connection.php
 * Open this in your browser to confirm PHP can talk to MySQL.
 * Delete or move this file once you've confirmed it works.
 */

require_once __DIR__ . '/config/db.php';

try {
    $stmt = $pdo->query('SELECT COUNT(*) AS total FROM BRANCH');
    $row = $stmt->fetch();
    echo "<h2>✅ Connection successful!</h2>";
    echo "<p>Found {$row['total']} branch(es) in church_db.</p>";
} catch (PDOException $e) {
    echo "<h2>❌ Query failed</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
