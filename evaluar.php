<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Resultados</h1>

<?php
$tabla = $_POST['tabla'];
$respuestas = $_POST['respuestas'];

$correctos = 0;

echo "<table class='table table-bordered text-center'>
        <thead class='table-dark'>
            <tr>
                <th>Operación</th>
                <th>Tu respuesta</th>
                <th>Correcto</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>";

foreach ($respuestas as $i => $valor) {
    $correcto = $tabla * $i;
    if ($valor == $correcto) {
        $correctos++;
        $clase = "table-success";
        $estado = "Correcto";
    } else {
        $clase = "table-danger";
        $estado = "Incorrecto";
    }

    echo "<tr class='$clase'>
            <td>$tabla x $i</td>
            <td>$valor</td>
            <td>$correcto</td>
            <td>$estado</td>
          </tr>";
}

echo "</tbody></table>";

$porcentaje = ($correctos / 10) * 100;

if ($porcentaje >= 90) {
    $mensaje = "¡Excelente trabajo!";
    $alerta = "alert-success";
} elseif ($porcentaje >= 60) {
    $mensaje = "Buen intento, sigue practicando";
    $alerta = "alert-warning";
} else {
    $mensaje = "Necesitas practicar más";
    $alerta = "alert-danger";
}

echo "<div class='alert $alerta text-center'>
        <h4>$mensaje</h4>
        <p>Aciertos: $correctos / 10 ($porcentaje%)</p>
      </div>";
?>

<div class="text-center">
    <a href="inde.php" class="btn btn-secondary">Intentar otra tabla</a>
</div>

</div>
</body>
</html>
