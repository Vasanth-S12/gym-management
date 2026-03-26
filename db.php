<?php
$db_file = __DIR__ . '/gym.sqlite';

try {
    // Create or connect to SQLite database
    $pdo = new PDO("sqlite:" . $db_file);
    // Set error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create members table if it doesn't exist
    $createTableQuery = "
    CREATE TABLE IF NOT EXISTS members (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        full_name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        phone TEXT NOT NULL,
        plan_type TEXT NOT NULL,
        registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($createTableQuery);

} catch(PDOException $e) {
    die("ERROR: Could not connect to database. " . $e->getMessage());
}
?>
