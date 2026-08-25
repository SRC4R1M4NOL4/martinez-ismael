<?php
// Laboratorio #3 - Calculadora de IMC
// Procesamiento del formulario de IMC (GET)

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Procesar formulario si se envió
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['nombre'])) {
    $peso = floatval($_GET['peso'] ?? 0);
    $altura = floatval($_GET['altura'] ?? 0);

    if (!empty($_GET['nombre']) && $peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);
        if ($imc < 18.5) {
            $categoria = 'Bajo peso';
        } elseif ($imc < 25) {
            $categoria = 'Peso normal';
        } elseif ($imc < 30) {
            $categoria = 'Sobrepeso';
        } else {
            $categoria = 'Obesidad';
        }

        $resultado = [
            'nombre' => safe($_GET['nombre']),
            'peso' => $peso,
            'altura' => $altura,
            'imc' => number_format($imc, 2),
            'categoria' => $categoria,
            'metodo' => 'GET'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio #3 - Calculadora de IMC</title>
    <link rel="stylesheet" href="estilos.css">
    <script defer src="script.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laboratorio #3</h1>
            <p>Formulario 2: Calculadora de IMC</p>
        </div>

        <a class="link-back" href="formularios.php">← Volver al menú principal</a>

        <h2>Calculadora de IMC</h2>
        <p>Calcula tu Índice de Masa Corporal (IMC) ingresando tu peso y altura.</p>

        <?php if ($resultado !== null): ?>
            <div class="alert alert-success">
                ✓ Cálculo realizado exitosamente
            </div>
            <div class="resultado">
                <h3>Resultado del IMC</h3>
                <div class="resultado-item"><strong>Nombre:</strong><span><?php echo $resultado['nombre']; ?></span></div>
                <div class="resultado-item"><strong>Peso:</strong><span><?php echo $resultado['peso']; ?> kg</span></div>
                <div class="resultado-item"><strong>Altura:</strong><span><?php echo $resultado['altura']; ?> m</span></div>
                <div class="resultado-item"><strong>IMC:</strong><span><?php echo $resultado['imc']; ?></span></div>
                <div class="resultado-item"><strong>Categoría:</strong><span><?php echo $resultado['categoria']; ?></span></div>
                <div class="resultado-item"><strong>Método:</strong><span><?php echo $resultado['metodo']; ?></span></div>
            </div>
        <?php endif; ?>

        <form method="GET" action="">
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label for="peso">Peso (kg) *</label>
                <input type="number" id="peso" name="peso" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label for="altura">Altura (metros) *</label>
                <input type="number" id="altura" name="altura" step="0.01" min="0" required>
            </div>
            <button type="submit">Calcular</button>
            <button type="reset">Limpiar</button>
        </form>

        <div class="info-servidor">
            <h4>Variables de servidor</h4>
            <p>PHP_SELF: <?php echo safe($_SERVER['PHP_SELF']); ?></p>
            <p>SERVER_NAME: <?php echo safe($_SERVER['SERVER_NAME']); ?></p>
            <p>HTTP_USER_AGENT: <?php echo safe($_SERVER['HTTP_USER_AGENT']); ?></p>
            <p>REQUEST_METHOD: <?php echo safe($_SERVER['REQUEST_METHOD']); ?></p>
            <p>REMOTE_ADDR: <?php echo safe($_SERVER['REMOTE_ADDR']); ?></p>
            <p>QUERY_STRING: <?php echo safe($_SERVER['QUERY_STRING']); ?></p>
        </div>
    </div>
</body>
</html>