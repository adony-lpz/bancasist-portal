<?php
declare(strict_types=1);

/**
 * Conexion PDO endurecida.
 * - Credenciales fuera del codigo: variables de entorno (SetEnv en Apache o
 *   archivo .env que NO se sube a Git).
 * - ATTR_EMULATE_PREPARES = false: la sentencia se prepara en el servidor
 *   PostgreSQL; el SQL y los datos viajan por separado (protocolo extendido).
 * - sslmode=require: la conexion app -> BD va cifrada.
 */
function conexion(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
        getenv('DB_HOST') ?: '127.0.0.1',
        getenv('DB_PORT') ?: '5432',
        getenv('DB_NAME') ?: 'bancasist',
        getenv('DB_SSLMODE') ?: 'require'
    );

    $pdo = new PDO($dsn, getenv('DB_USER') ?: 'app_web', getenv('DB_PASS') ?: '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
