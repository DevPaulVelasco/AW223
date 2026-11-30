<?php
require "conexion.php";

$resultado = $conn->query("SELECT id, concepto, monto, categoria, pagado, fecha FROM gastos ORDER BY id DESC");

$gastos = [];
$total = 0;
$pendientes = 0;

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $total += $fila["monto"];
        if ($fila["pagado"] == 0) {
            $pendientes++;
        }
        $gastos[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Gastos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Control de Gastos</h1>

    <p>
        <strong>Total gastado:</strong> $<?php echo number_format($total, 2); ?> |
        <strong>Pendientes:</strong> <?php echo $pendientes; ?>
    </p>

    <h2>Nuevo gasto</h2>
    <form action="guardar.php" method="POST">
        <label>Concepto:</label>
        <input type="text" name="concepto" required>

        <label>Categoría:</label>
        <input type="text" name="categoria" required>

        <label>Monto:</label>
        <input type="number" name="monto" step="0.01" min="0.01" required>

        <button type="submit">Guardar</button>
    </form>

    <h2>Listado de gastos</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Concepto</th>
            <th>Categoría</th>
            <th>Fecha</th>
            <th>Monto</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        <?php if (count($gastos) == 0): ?>
            <tr>
                <td colspan="7">No hay gastos registrados.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($gastos as $gasto): ?>
                <tr>
                    <td><?php echo $gasto["id"]; ?></td>
                    <td><?php echo htmlspecialchars($gasto["concepto"]); ?></td>
                    <td><?php echo htmlspecialchars($gasto["categoria"]); ?></td>
                    <td><?php echo htmlspecialchars($gasto["fecha"] ?? ""); ?></td>
                    <td>$<?php echo number_format($gasto["monto"], 2); ?></td>
                    <td><?php echo $gasto["pagado"] == 0 ? "Pendiente" : "Pagado"; ?></td>
                    <td>
                        <?php if ($gasto["pagado"] == 0): ?>
                            <form action="marcar_pagado.php" method="POST" class="inline">
                                <input type="hidden" name="id" value="<?php echo $gasto["id"]; ?>">
                                <button type="submit">Marcar pagado</button>
                            </form>
                        <?php else: ?>
                            Pagado
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>
<?php
$conn->close();
?>
