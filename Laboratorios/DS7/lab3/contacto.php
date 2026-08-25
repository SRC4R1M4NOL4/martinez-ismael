<?php
// Laboratorio #3 - Formulario de Contacto
// Procesamiento del formulario de registro (POST)

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Procesar formulario si se envió
$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['nombre']) && !empty($_POST['email']) && !empty($_POST['cedula']) && !empty($_POST['edad'])) {
        $resultado = [
            'nombre' => safe($_POST['nombre']),
            'email' => safe($_POST['email']),
            'cedula' => safe($_POST['cedula']),
            'edad' => intval($_POST['edad']),
            'metodo' => 'POST'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio #3 - Formulario de Contacto</title>
    <link rel="stylesheet" href="estilos.css">
    <script defer src="script.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laboratorio #3</h1>
            <p>Formulario 1: Registro de Contacto</p>
        </div>

        <a class="link-back" href="formularios.php">← Volver al menú principal</a>

        <h2>Registro de Contacto</h2>
        <p>Completa el formulario para registrar un nuevo contacto.</p>

        <?php if ($resultado !== null): ?>
            <div class="alert alert-success">
                ✓ Contacto registrado exitosamente
            </div>
            <div class="resultado">
                <h3>Datos Registrados</h3>
                <div class="resultado-item"><strong>Nombre:</strong><span><?php echo $resultado['nombre']; ?></span></div>
                <div class="resultado-item"><strong>Correo:</strong><span><?php echo $resultado['email']; ?></span></div>
                <div class="resultado-item"><strong>Cédula:</strong><span><?php echo $resultado['cedula']; ?></span></div>
                <div class="resultado-item"><strong>Edad:</strong><span><?php echo $resultado['edad']; ?> años</span></div>
                <div class="resultado-item"><strong>Método:</strong><span><?php echo $resultado['metodo']; ?></span></div>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label for="email">Correo Electrónico *</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="cedula">Cédula *</label>
                <input type="text" id="cedula" name="cedula" required>
            </div>
            <div class="form-group">
                <label for="edad">Edad *</label>
                <input type="number" id="edad" name="edad" required min="0">
            </div>
            <button type="submit">Enviar</button>
            <button type="reset">Limpiar</button>
        </form>

        <div class="info-servidor">
            <h4>Variables de servidor</h4>
            <p>PHP_SELF: <?php echo safe($_SERVER['PHP_SELF']); ?></p>
            <p>SERVER_NAME: <?php echo safe($_SERVER['SERVER_NAME']); ?></p>
            <p>HTTP_USER_AGENT: <?php echo safe($_SERVER['HTTP_USER_AGENT']); ?></p>
            <p>REQUEST_METHOD: <?php echo safe($_SERVER['REQUEST_METHOD']); ?></p>
            <p>REMOTE_ADDR: <?php echo safe($_SERVER['REMOTE_ADDR']); ?></p>
        </div>
    </div>
</body>
</html>