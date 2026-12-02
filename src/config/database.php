<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

/**
 * Conexión PDO preparada para MariaDB. No se abre hasta que una parte real de la app la solicite.
 * En VM 100 la configuración prevista es localhost:3306, según la decisión documentada.
 */
function sv_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (SV_DB_USER === '' || SV_DB_PASSWORD === '') {
        throw new RuntimeException('Falta configurar DB_USERNAME y DB_PASSWORD en el .env privado.');
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', SV_DB_HOST, SV_DB_PORT, SV_DB_NAME);
    $pdo = new PDO($dsn, SV_DB_USER, SV_DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ]);
    return $pdo;
}
