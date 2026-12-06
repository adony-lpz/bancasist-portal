<?php
/*
 * BancAsist Honduras S.A. - Portal de consultas de clientes
 * consulta.php  ->  VERSION VULNERABLE (reconstruccion del hallazgo, Incidente D)
 *
 * Esta es la forma en que el caso describe el codigo encontrado: las variables
 * del formulario se CONCATENAN directamente dentro de la sentencia SQL.
 * Solo existe para reproducir la inyeccion en el laboratorio. NO USAR EN PRODUCCION.
 *
 * Fallas que contiene (cada una se corrige en app_segura/):
 *   [1] Concatenacion directa de $_GET en el SQL  -> Inyeccion SQL (CWE-89)
 *   [2] Credenciales escritas en el codigo fuente  (CWE-798)
 *   [3] Errores de la base mostrados al usuario    (CWE-209)
 *   [4] Salida sin codificar                       -> XSS reflejado (CWE-79)
 */
ini_set('display_errors', '1');                                        // [3]

$db = new PDO('pgsql:host=127.0.0.1;dbname=bancasist',
              'app_web', 'Lab_App_2026!');                             // [2]
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$cuenta = $_GET['cuenta'];
$dni    = $_GET['dni'];

// [1] La entrada del usuario pasa a formar parte del codigo SQL
$sql = "SELECT c.numero_cuenta, c.tipo, c.saldo, cl.nombre_completo
          FROM core.cuentas c
          JOIN core.clientes cl ON cl.cliente_id = c.cliente_id
         WHERE c.numero_cuenta = '" . $cuenta . "' AND cl.dni = '" . $dni . "'";

$resultado = $db->query($sql);

echo "<h2>BancAsist - Resultado de la consulta</h2>";
echo "<table border='1'><tr><th>Cuenta</th><th>Tipo</th><th>Saldo (L)</th><th>Titular</th></tr>";
foreach ($resultado as $fila) {                                         // [4]
    echo "<tr><td>{$fila['numero_cuenta']}</td><td>{$fila['tipo']}</td>"
       . "<td>{$fila['saldo']}</td><td>{$fila['nombre_completo']}</td></tr>";
}
echo "</table>";
