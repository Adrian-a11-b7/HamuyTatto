<?php
$dataDir = __DIR__ . '/data';
$dbFile = $dataDir . '/database.sqlite';
if (!file_exists($dataDir)) mkdir($dataDir, 0755, true);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("DROP TABLE IF EXISTS appointments;");
$pdo->exec("DROP TABLE IF EXISTS users;");

$pdo->exec("CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    phone TEXT,
    created_at TEXT DEFAULT (datetime('now'))
);");

$pdo->exec("CREATE TABLE appointments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date TEXT NOT NULL,
    time TEXT NOT NULL,
    artist TEXT,
    design_type TEXT,
    notes TEXT,
    status TEXT DEFAULT 'pending',
    created_at TEXT DEFAULT (datetime('now')),
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);");

echo "✓ Base de datos inicializada correctamente en: " . $dbFile . "\n";
?>
