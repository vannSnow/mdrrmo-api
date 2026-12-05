
<?php
declare(strict_types=1);

function getDatabaseConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $databaseUrl = getenv('DATABASE_URL');

    if (!$databaseUrl) {
        throw new RuntimeException(
            'DATABASE_URL is not configured.'
        );
    }

    $db = parse_url($databaseUrl);

    if ($db === false || !isset(
        $db['host'],
        $db['user'],
        $db['pass'],
        $db['path']
    )) {
        throw new RuntimeException(
            'Invalid DATABASE_URL configuration.'
        );
    }

    $host = $db['host'];
    $port = $db['port'] ?? 5432;
    $dbname = ltrim($db['path'], '/');
    $username = rawurldecode($db['user']);
    $password = rawurldecode($db['pass']);

    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require";

    $pdo = new PDO(
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    return $pdo;
}
