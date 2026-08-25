<?php

// Evitar notice de variables no definidas
error_reporting(E_ALL);
ini_set('display_errors', 1);

class ProcesadorFormularios {
    
   
    public function procesarRegistroContacto($datos) {
        if (!empty($datos['nombre']) && !empty($datos['email']) && !empty($datos['cedula']) && !empty($datos['edad'])) {
            $resultado = [
                'nombre' => htmlspecialchars($datos['nombre'], ENT_QUOTES, 'UTF-8'),
                'email' => htmlspecialchars($datos['email'], ENT_QUOTES, 'UTF-8'),
                'cedula' => htmlspecialchars($datos['cedula'], ENT_QUOTES, 'UTF-8'),
                'edad' => intval($datos['edad']),
                'metodo' => 'POST'
            ];
            return ['exitoso' => true, 'datos' => $resultado];
        }
        return ['exitoso' => false, 'datos' => null];
    }
    
   
    public function procesarCalculoIMC($datos) {
        $peso = floatval($datos['peso'] ?? 0);
        $altura = floatval($datos['altura'] ?? 0);
        
        if (!empty($datos['nombre']) && $peso > 0 && $altura > 0) {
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
                'nombre' => htmlspecialchars($datos['nombre'], ENT_QUOTES, 'UTF-8'),
                'peso' => $peso,
                'altura' => $altura,
                'imc' => number_format($imc, 2),
                'categoria' => $categoria,
                'metodo' => 'GET'
            ];
            return ['exitoso' => true, 'datos' => $resultado];
        }
        return ['exitoso' => false, 'datos' => null];
    }
}

// Inicializar variables
$procesador = new ProcesadorFormularios();
$resultado_contacto = null;
$resultado_imc = null;
$tab_activo = 'contacto';

// Procesar formulario de registro (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_tipo']) && $_POST['form_tipo'] === 'contacto') {
    $resultado_contacto = $procesador->procesarRegistroContacto($_POST);
    $tab_activo = 'contacto';
}

// Procesar formulario de cálculo IMC (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['form_tipo']) && $_GET['form_tipo'] === 'imc') {
    $resultado_imc = $procesador->procesarCalculoIMC($_GET);
    $tab_activo = 'imc';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio #3 - Formularios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laboratorio #3</h1>
            <p>formulario</p>
        </div>
        
        <div class="tabs">
            <button class="tab-button <?php echo $tab_activo === 'contacto' ? 'active' : ''; ?>" onclick="cambiarTab('contacto')">
                Registro de Contacto
            </button>
            <button class="tab-button <?php echo $tab_activo === 'imc' ? 'active' : ''; ?>" onclick="cambiarTab('imc')">
                Calculadora de IMC
            </button>
        </div>
        
        <!-- TAB 1: REGISTRO DE CONTACTO (POST) -->
        <div class="tab-content <?php echo $tab_activo === 'contacto' ? 'active' : ''; ?>" id="tab-contacto">
            <h2>Formulario 1: Registro de Contacto</h2>
            <p>Completa el formulario para registrar un nuevo contacto.</p>
            
            <?php if ($resultado_contacto !== null): ?>
                <?php if ($resultado_contacto['exitoso']): ?>
                    <div class="alert alert-success">
                        ✓ Contacto registrado exitosamente
                    </div>
                    <div class="resultado">
                        <h3>Datos Registrados:</h3>
                        <div class="resultado-item">
                            <strong>Nombre:</strong>
                            <span><?php echo $resultado_contacto['datos']['nombre']; ?></span>
                        </div>
                        <div class="resultado-item">
                            <strong>Correo Electrónico:</strong>
                            <span><?php echo $resultado_contacto['datos']['email']; ?></span>
                        </div>
                        <div class="resultado-item">
                            <strong>Cédula:</strong>
                            <span><?php echo $resultado_contacto['datos']['cedula']; ?></span>
                        </div>
                        <div class="resultado-item">
                            <strong>Edad:</strong>
                            <span><?php echo $resultado_contacto['datos']['edad']; ?> años</span>
                        </div>
                        <div class="resultado-item">
                            <strong>Método de envío:</strong>
                            <span><?php echo $resultado_contacto['datos']['metodo']; ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error">
                        ✗ Por favor completa todos los campos correctamente
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="form_tipo" value="contacto">
                
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required placeholder="Ingrese su nombre completo">
                </div>
                
                <div class="form-group">
                    <label for="email">Correo Electrónico *</label>
                    <input type="email" id="email" name="email" required placeholder="ejemplo@correo.com">
                </div>
                
                <div class="form-group">
                    <label for="cedula">Cédula *</label>
                    <input type="text" id="cedula" name="cedula" required placeholder="Ej: 1234567890">
                </div>
                
                <div class="form-group">
                    <label for="edad">Edad *</label>
                    <input type="number" id="edad" name="edad" required min="18" max="120" placeholder="Ej: 25">
                </div>
                
                <div>
                    <button type="submit">Enviar Registro</button>
                    <button type="reset">Limpiar Formulario</button>
                </div>
            </form>
            
            <div class="info-servidor">
                <h4>Información del Servidor:</h4>
                <p><code>$_SERVER['PHP_SELF']:</code> <?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?></p>
                <p><code>$_SERVER['SERVER_NAME']:</code> <?php echo $_SERVER['SERVER_NAME']; ?></p>
                <p><code>$_SERVER['HTTP_USER_AGENT']:</code> <?php echo htmlspecialchars(substr($_SERVER['HTTP_USER_AGENT'], 0, 60)); ?>...</p>
                <p><code>$_SERVER['REQUEST_METHOD']:</code> <?php echo $_SERVER['REQUEST_METHOD']; ?></p>
                <p><code>$_SERVER['REMOTE_ADDR']:</code> <?php echo $_SERVER['REMOTE_ADDR']; ?></p>
            </div>
        </div>
        
        <!-- TAB 2: CALCULADORA DE IMC (GET) -->
        <div class="tab-content <?php echo $tab_activo === 'imc' ? 'active' : ''; ?>" id="tab-imc">
            <h2>Formulario 2: Calculadora de IMC</h2>
            <p>Calcula tu Índice de Masa Corporal (IMC) ingresando tu peso y altura.</p>
            
            <?php if ($resultado_imc !== null): ?>
                <?php if ($resultado_imc['exitoso']): ?>
                    <div class="alert alert-success">
                        ✓ Cálculo realizado exitosamente
                    </div>
                    <div class="resultado">
                        <h3>Resultado del IMC:</h3>
                        <div class="resultado-item">
                            <strong>Nombre:</strong>
                            <span><?php echo $resultado_imc['datos']['nombre']; ?></span>
                        </div>
                        <div class="resultado-item">
                            <strong>Peso:</strong>
                            <span><?php echo $resultado_imc['datos']['peso']; ?> kg</span>
                        </div>
                        <div class="resultado-item">
                            <strong>Altura:</strong>
                            <span><?php echo $resultado_imc['datos']['altura']; ?> m</span>
                        </div>
                        <div class="resultado-item">
                            <strong>IMC:</strong>
                            <span><?php echo $resultado_imc['datos']['imc']; ?></span>
                        </div>
                        <div class="resultado-item">
                            <strong>Categoría:</strong>
                            <span><?php echo $resultado_imc['datos']['categoria']; ?></span>
                        </div>
                        <div class="resultado-item">
                            <strong>Método de envío:</strong>
                            <span><?php echo $resultado_imc['datos']['metodo']; ?></span>
                        </div>
                    </div>
                    
                    <div class="imc-clasificacion">
                        <h4>Clasificación de IMC:</h4>
                        <p>Bajo peso: IMC &lt; 18.5</p>
                        <p>Peso normal: 18.5 ≤ IMC &lt; 25</p>
                        <p>Sobrepeso: 25 ≤ IMC &lt; 30</p>
                        <p>Obesidad: IMC ≥ 30</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error">
                        ✗ Por favor completa todos los campos correctamente
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <form method="GET" action="">
                <input type="hidden" name="form_tipo" value="imc">
                
                <div class="form-group">
                    <label for="nombre_imc">Nombre *</label>
                    <input type="text" id="nombre_imc" name="nombre" required placeholder="Ingrese su nombre completo">
                </div>
                
                <div class="form-group">
                    <label for="peso">Peso (kg) *</label>
                    <input type="number" id="peso" name="peso" step="0.01" min="0" required placeholder="Ej: 75.5">
                </div>
                
                <div class="form-group">
                    <label for="altura">Altura (metros) *</label>
                    <input type="number" id="altura" name="altura" step="0.01" min="0" required placeholder="Ej: 1.75">
                </div>
                
                <div>
                    <button type="submit">Calcular IMC</button>
                    <button type="reset">Limpiar Formulario</button>
                </div>
            </form>
            
            <div class="info-servidor">
                <h4>Información del Servidor:</h4>
                <p><code>$_SERVER['PHP_SELF']:</code> <?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?></p>
                <p><code>$_SERVER['SERVER_NAME']:</code> <?php echo $_SERVER['SERVER_NAME']; ?></p>
                <p><code>$_SERVER['HTTP_USER_AGENT']:</code> <?php echo htmlspecialchars(substr($_SERVER['HTTP_USER_AGENT'], 0, 60)); ?>...</p>
                <p><code>$_SERVER['REQUEST_METHOD']:</code> <?php echo $_SERVER['REQUEST_METHOD']; ?></p>
                <p><code>$_SERVER['REMOTE_ADDR']:</code> <?php echo $_SERVER['REMOTE_ADDR']; ?></p>
                <p><code>$_SERVER['QUERY_STRING']:</code> <?php echo htmlspecialchars($_SERVER['QUERY_STRING'] ?? ''); ?></p>
            </div>
        </div>
    </div>
    
    <script>
        function cambiarTab(tab) {
            // Ocultar todos los tabs
            const contenidos = document.querySelectorAll('.tab-content');
            contenidos.forEach(contenido => {
                contenido.classList.remove('active');
            });
            
            // Desactivar todos los botones
            const botones = document.querySelectorAll('.tab-button');
            botones.forEach(boton => {
                boton.classList.remove('active');
            });
            
            // Mostrar el tab seleccionado
            document.getElementById('tab-' + tab).classList.add('active');
            
            // Activar el botón seleccionado
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
