<?php
declare(strict_types=1);

/** Database connection. Defaults to a local SQLite file; set DB_DSN/DB_USER/DB_PASS for MySQL. */
final class Db
{
    public static function connect(): PDO
    {
        $dsn  = getenv('DB_DSN') ?: 'sqlite:' . dirname(__DIR__) . '/data/registry.sqlite';
        $user = getenv('DB_USER') ?: null;
        $pass = getenv('DB_PASS') ?: null;

        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
}
