<?php
declare(strict_types=1);
// Creates the sample table. Run once: php db/init.php   (SQLite by default; see README for MySQL)
require __DIR__ . '/../src/Db.php';

@mkdir(dirname(__DIR__) . '/data', 0755, true);
$pdo = Db::connect();
$pdo->exec(
    "CREATE TABLE IF NOT EXISTS person (
        person_id     INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name    TEXT NOT NULL,
        last_name     TEXT NOT NULL,
        name_key      TEXT NOT NULL,
        sex           TEXT NOT NULL CHECK (sex IN ('F', 'M')),
        date_of_birth TEXT NOT NULL,
        phone         TEXT,
        community     TEXT,
        created_at    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )"
);
$pdo->exec('CREATE INDEX IF NOT EXISTS ix_person_dupe ON person (name_key, date_of_birth)');
echo "Database ready.\n";
