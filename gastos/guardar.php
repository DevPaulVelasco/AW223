<?php
require "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $concepto = trim($_POST["concepto"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $monto = (float) ($_POST["monto"] ?? 0);
    $fecha = date("Y-m-d");

    if ($concepto != "" && $categoria != "" && $monto > 0) {
        $stmt = $conn->prepare("INSERT INTO gastos (concepto, monto, categoria, pagado, fecha) VALUES (?, ?, ?, 0, ?)");
        $stmt->bind_param("sdss", $concepto, $monto, $categoria, $fecha);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
header("Location: index.php");
exit;
?>
