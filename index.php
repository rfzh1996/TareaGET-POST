<?php
// Procesar datos del formulario POST
$datosContacto = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['nombre']) && isset($_POST['correo'])) {
        $datosContacto = array(
            'nombre' => $_POST['nombre'],
            'correo' => $_POST['correo']
        );
    }
}

// Procesar navegación GET
$seccionActual = 'Inicio';
if (isset($_GET['seccion'])) {
    $seccionActual = $_GET['seccion'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institución Educativa - Navegación GET y Formulario POST</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="contenedor">
        <!-- ENCABEZADO -->
        <header>
            <h1>🎓 Institución Educativa</h1>
            <p>Portal web con navegación GET y formulario POST</p>
        </header>

        <!-- NAVEGACIÓN (MÉTODO GET) -->
        <nav>
            <a href="index.php?seccion=Inicio">🏠 Inicio</a>
            <a href="index.php?seccion=Unidades">📚 Unidades</a>
            <a href="index.php?seccion=Docentes">👨‍🏫 Docentes</a>
            <a href="index.php?seccion=Contacto">✉️ Contacto</a>
        </nav>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="contenido">
            <!-- SECCIÓN: Mostrar sección seleccionada con GET -->
            <div class="seccion">
                <h2>Sección Actual</h2>
                <div class="mensaje-seccion">
                    <p>
                        <?php 
                        echo "✅ Ha seleccionado la sección: <strong>" . htmlspecialchars($seccionActual) . "</strong>";
                        ?>
                    </p>
                </div>

                <!-- Mensaje descriptivo según la sección -->
                <?php
                switch ($seccionActual) {
                    case 'Unidades':
                        echo "<p style='color: #555; line-height: 1.6;'>Aquí encontrarás información sobre todas las unidades académicas disponibles. Cada unidad contiene programas educativos especializados en diferentes áreas de estudio.</p>";
                        break;
                    case 'Docentes':
                        echo "<p style='color: #555; line-height: 1.6;'>Conoce nuestro equipo de docentes altamente calificados. Contamos con profesionales con amplia experiencia en el sector educativo.</p>";
                        break;
                    case 'Contacto':
                        echo "<p style='color: #555; line-height: 1.6;'>¡Nos gustaría saber de ti! Completa el formulario de contacto para enviarnos un mensaje.</p>";
                        break;
                    default:
                        echo "<p style='color: #555; line-height: 1.6;'>Bienvenido a nuestro portal web. Utiliza la barra de navegación para explorar las diferentes secciones disponibles.</p>";
                }
                ?>
            </div>

            <!-- SECCIÓN: Formulario de Contacto (MÉTODO POST) -->
            <div class="seccion">
                <h2>Formulario de Contacto</h2>
                <form method="POST" class="formulario-contacto">
                    <h3>Envíanos tu información</h3>
                    <div class="form-grupo">
                        <label for="nombre">Nombre Completo:</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre" required>
                    </div>
                    <div class="form-grupo">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" placeholder="Ingresa tu correo electrónico" required>
                    </div>
                    <button type="submit" class="btn-enviar">📤 Enviar Información</button>
                </form>

                <!-- Mostrar datos del formulario si fue enviado -->
                <?php
                if ($datosContacto) {
                    echo "<div class='resultado-contacto'>";
                    echo "<h3>✅ ¡Datos recibidos correctamente!</h3>";
                    echo "<p><span class='etiqueta'>Nombre:</span> " . htmlspecialchars($datosContacto['nombre']) . "</p>";
                    echo "<p><span class='etiqueta'>Correo:</span> " . htmlspecialchars($datosContacto['correo']) . "</p>";
                    echo "<p style='margin-top: 15px; color: #666;'><em>Gracias por tu mensaje. Nos pondremos en contacto pronto.</em></p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>