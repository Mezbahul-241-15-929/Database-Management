<?php

define('DB_HOST',    'localhost');
define('DB_NAME',    'pharmacy_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            $pdo->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
        } catch (PDOException $e) {
            http_response_code(503);
            die('<div style="font-family:sans-serif;padding:40px;max-width:520px;margin:60px auto;border:1px solid #e0e0e0;border-radius:8px;">
                    <h2 style="color:#d93025;margin-bottom:12px;">Database Unavailable</h2>
                    <p>Unable to connect to <strong>pharmacy_db</strong>. Make sure MySQL is running in XAMPP and the database has been imported.</p>
                    <p style="margin-top:12px;font-size:13px;color:#666;">' . htmlspecialchars($e->getMessage()) . '</p>
                 </div>');
        }
    }
    return $pdo;
}

function dbSelect(string $sql, array $params = []): array {
    $stmt = getPDO()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function dbSelectOne(string $sql, array $params = []): array|false {
    $stmt = getPDO()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch();
}

function dbExecute(string $sql, array $params = []): int {
    $stmt = getPDO()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function dbLastId(): string {
    return getPDO()->lastInsertId();
}

function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
