<?php
/*
 * BancAsist Honduras S.A. - Portal de consultas de clientes
 * consulta.php  ->  VERSION REFACTORIZADA (contramedida del Incidente D)
 *
 * Correcciones respecto de app_vulnerable/consulta.php:
 *   [1] Sentencia preparada con PDO (lib/CuentaRepositorio.php)  -> elimina CWE-89
 *   [2] Credenciales en variables de entorno (lib/conexion.php)  -> elimina CWE-798
 *   [3] Errores registrados en el log, mensaje generico al usuario -> CWE-209
 *   [4] Salida codificada con htmlspecialchars                     -> CWE-79
 *   [+] Validacion de formato por lista blanca (defensa en profundidad)
 */
declare(strict_types=1);

require __DIR__ . '/lib/conexion.php';
require __DIR__ . '/lib/CuentaRepositorio.php';

ini_set('display_errors', '0');                                              // [3]
header('Content-Type: text/html; charset=utf-8');
header("Content-Security-Policy: default-src 'self'");
header('X-Content-Type-Options: nosniff');

function e(mixed $valor): string                                             // [4]
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$cuenta = trim((string) ($_GET['cuenta'] ?? ''));
$dni    = trim((string) ($_GET['dni'] ?? ''));

// [+] Lista blanca: cuenta de 12 digitos y DNI con formato 0000-0000-00000
if (!preg_match('/^\d{12}$/D', $cuenta) || !preg_match('/^\d{4}-\d{4}-\d{5}$/D', $dni)) {
    http_response_code(400);
    exit('Datos de consulta no validos.');
}

try {
    $filas = buscarCuenta(conexion(), $cuenta, $dni);                       // [1]
} catch (PDOException $ex) {
    error_log('[consulta.php] ' . $ex->getMessage());                        // [3]
    http_response_code(500);
    exit('No fue posible procesar la consulta. Intente mas tarde.');
}

echo '<h2>BancAsist - Resultado de la consulta</h2>';
if (!$filas) {
    echo '<p>No se encontro una cuenta con esos datos.</p>';
    exit;
}
echo "<table border='1'><tr><th>Cuenta</th><th>Tipo</th><th>Saldo (L)</th><th>Titular</th></tr>";
foreach ($filas as $fila) {
    echo '<tr><td>' . e($fila['numero_cuenta']) . '</td><td>' . e($fila['tipo']) . '</td>'
       . '<td>' . e(number_format((float) $fila['saldo'], 2)) . '</td><td>' . e($fila['nombre_completo']) . '</td></tr>';
}
echo '</table>';
