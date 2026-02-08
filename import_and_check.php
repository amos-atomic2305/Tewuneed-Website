<?php
require_once 'config/database.php';

function logMsg($msg) {
    file_put_contents('import_log.txt', $msg, FILE_APPEND);
}

// Clear log
file_put_contents('import_log.txt', "Starting import...\n");

try {
    $db = getDB();
    logMsg("Database connection successful.\n");

    // Read SQL file
    $sqlFile = 'database/seed_products.sql';
    if (!file_exists($sqlFile)) {
        logMsg("SQL file not found at $sqlFile\n");
        die();
    }
    
    $sql = file_get_contents($sqlFile);
    
    logMsg("Importing products...\n");
    $db->exec($sql);
    logMsg("Import completed.\n");
    
    // Verify count
    $stmt = $db->query("SELECT COUNT(*) as total FROM products");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    logMsg("Total products in database: " . $result['total'] . "\n");
    
    // Check distribution
    logMsg("\nDistribution per Category:\n");
    $stmt = $db->query("SELECT c.name, COUNT(p.id) as count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        logMsg(str_pad($row['name'], 20) . ": " . $row['count'] . "\n");
    }

} catch (PDOException $e) {
    logMsg("PDO Error: " . $e->getMessage() . "\n");
} catch (Exception $e) {
    logMsg("Error: " . $e->getMessage() . "\n");
}
?>
