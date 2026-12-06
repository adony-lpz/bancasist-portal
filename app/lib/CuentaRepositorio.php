<?php
declare(strict_types=1);

/**
 * Consulta de saldo con SENTENCIA PREPARADA.
 *
 * La estructura del SQL queda fija al prepararla; :cuenta y :dni son
 * marcadores de posicion. Lo que el usuario escriba se envia despues como
 * DATO y nunca se interpreta como codigo SQL. Un texto como
 *     ' OR '1'='1' --
 * se busca literalmente como numero de cuenta y simplemente no existe.
 *
 * @return array<int, array<string, mixed>>
 */
function buscarCuenta(PDO $pdo, string $cuenta, string $dni): array
{
    $stmt = $pdo->prepare(
        'SELECT c.numero_cuenta, c.tipo, c.saldo, cl.nombre_completo
           FROM core.cuentas c
           JOIN core.clientes cl ON cl.cliente_id = c.cliente_id
          WHERE c.numero_cuenta = :cuenta
            AND cl.dni = :dni'
    );
    $stmt->bindValue(':cuenta', $cuenta, PDO::PARAM_STR);
    $stmt->bindValue(':dni', $dni, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll();
}
