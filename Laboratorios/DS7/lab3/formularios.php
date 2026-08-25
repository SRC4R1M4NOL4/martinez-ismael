<?php
// Laboratorio #3 - Menú Principal
// Archivo de navegación que permite elegir entre los formularios

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio #3 - Menú Principal</title>
    <link rel="stylesheet" href="estilos.css">
    <script defer src="script.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laboratorio #3</h1>
            <p>Formularios Unificados</p>
        </div>

        <div class="menu-principal">
            <h2>Seleccione un formulario:</h2>
            <div class="menu-opciones">
                <a class="menu-button" href="contacto.php">Formulario 1 - Registro de Contacto</a>
                <a class="menu-button" href="imc.php">Formulario 2 - Calculadora de IMC</a>
            </div>
        </div>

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
