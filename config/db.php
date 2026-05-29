<?php

/**
 * Returns a PDO database connection using credentials from phinx.php.
 * phinx.php is the single source of truth for DB config — both migrations
 * and the application use it.
 */
function getPDOConnection(): PDO
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../phinx.php';
    }

    $env_name = $config['environments']['default_environment'];
    $env      = $config['environments'][$env_name];

    $host    = $env['host'];
    $db      = $env['name'];
    $user    = $env['user'];
    $pass    = $env['pass'];
    $charset = $env['charset'] ?? 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int) $e->getCode());
    }
}

// Useful path constants available throughout the app
define('ROOT_PATH',       dirname(__DIR__));
define('UPLOADS_DIR',     ROOT_PATH . '/uploads');
define('THUMBNAILS_DIR',  ROOT_PATH . '/uploads/small');
