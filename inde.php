<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablas de Multiplicar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Practicar Tablas de Multiplicar</h1>

    <form method="post" action="evaluar.php">
        <div class="mb-3">
            <label class="form-label">Selecciona una tabla</label>
            <select name="tabla" class="form-select" required>
                <option value="">-- Selecciona --</option>
                <?php
                for ($i = 1; $i <= 10; $i++) {
                    echo "<option value='$i'>Tabla del $i</option>";
                }
                ?>
            </select>
        </div>

        <hr>

        <h4>Resuelve las multiplicaciones</h4>

        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "
            <div class='row mb-2'>
                <div class='col-6'>
                    <strong>x $i =</strong>
                </div>
                <div class='col-6'>
                    <input type='number' name='respuestas[$i]' class='form-control' required>
                </div>
            </div>";
        }
        ?>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">Evaluar</button>
        </div>
    </form>
</div>

</body>
</html>
