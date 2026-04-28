<?php
    // Declaramos las variables.
    $empresa_nombre = "THE RIOT";
    $empresa_desc = "Tu underworld de camisetas personalizadas.";
    $color_principal = "#B91C1C";
    $fuente_parrafos = "Arial, sans-serif";
    $favicon_url = "/TheRiot/img/esqueleto.png"; //variable para el favicon imagen.
    $modo_oscuro = true; //un checkbox para indicar si queremos el modo oscuro o claro.

    // Variables de los checkbox para darle visibilidad o no a las secciones.
    $ver_hero = true;
    $ver_productos = true;
    $ver_contacto = true;

    // Procesa el formulario con los datos enviados.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $empresa_nombre = htmlspecialchars($_POST['nombre'] ?? $empresa_nombre);
        $empresa_desc = htmlspecialchars($_POST['descripcion'] ?? $empresa_desc);
        $color_principal = $_POST['color_web'] ?? $color_principal;
        $fuente_parrafos = $_POST['fuente'] ?? $fuente_parrafos;
        $favicon_url = htmlspecialchars($_POST['favicon'] ?? $favicon_url);
        $modo_oscuro = isset($_POST['modo_oscuro']);

        $ver_hero = isset($_POST['ver_hero']);
        $ver_productos = isset($_POST['ver_productos']);
        $ver_contacto = isset($_POST['ver_contacto']);
    }
?>

<!DOCTYPE html>
<html lang="es">

    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $empresa_nombre; ?>: Tus camisetas personalizadas</title>
        <link rel="icon" type="image/png" href="<?php echo $favicon_url; ?>"> <!-- llamamos a la variable para el cambio de la favicon -->
        <link rel="stylesheet" type="text/css" href="/TheRiot-copia/css/style.css">
        
        <style>
            :root { 
                /* Declaramos el estilo del modo oscuro. */
                --color-principal: <?php echo $color_principal; ?>;
                --fuente-parrafos: <?php echo $fuente_parrafos; ?>;
                --bg-body: <?php echo $modo_oscuro ? '#121212' : '#f4f4f4'; ?>;
                --text-body: <?php echo $modo_oscuro ? 'white' : '#121212'; ?>;
            }

            .admin-panel {
                background: <?php echo $modo_oscuro ? '#1e1e1e' : '#ffffff'; ?>;
                color: <?php echo $modo_oscuro ? '#e0e0e0' : '#333333'; ?>;
                border: 1px solid <?php echo $modo_oscuro ? '#333' : '#ddd'; ?>;
                padding: 30px;
            }
        </style>

    </head>

    <body>

        <header>
            <div class="right">
                <a href="#" class="logoThe">THE<span class="logoRiot"><?php echo str_replace("THE ", "", strtoupper($empresa_nombre)); ?></span></a>
                <nav class="navbar">
                    <ul class="menu">
                        <?php if($ver_hero): ?><li><a href="#inicio" class="link">INICIO</a></li><?php endif; ?>
                        <?php if($ver_productos): ?><li><a href="#productos" class="link">PRODUCTOS</a></li><?php endif; ?>
                        <li><a href="#config" class="link">CONFIGURAR</a></li>
                    </ul>
                </nav>
                <div class="botones">
                    <button class="login">LOGIN</button>
                    <a href="#cart-modal" class="cesta">
                        <span>🛒</span><span class="bin-count">0</span>
                    </a>
                </div>
            </div>
        </header>

        <main>
            <section id="config" class="productos-secccion">
                <div class="secccion-header">
                    <h3 class="secccion-title">PANEL DE CONTROL</h3>
                </div>
                
                <div class="admin-panel">
                    <!-- EL FORMULARIO ENVIA LOS DATOS RECOGIDOS A LAS VARAIBLES PHP. -->
                    <form method="POST" action="index.php" enctype="multipart/form-data">
                        <label>Nombre de la marca</label>
                        <input type="text" name="nombre" value="<?php echo $empresa_nombre; ?>">

                        <label>Descripción del Hero</label>
                        <textarea name="descripcion" rows="3"><?php echo $empresa_desc; ?></textarea>

                        <label>Sube una imagen</label>
                        <input type="file" name="favicon" value="<?php echo $favicon_url; ?>" placeholder="Ej: /img/mi-logo.png">

                        <label>Secciones Activas</label>
                        <div class="checkbox-group">
                            <!-- Los checkbox que hacen visible las secciones de la pagina. -->
                            <span><input type="checkbox" name="ver_hero" <?php echo $ver_hero ? 'checked' : ''; ?>> Inicio</span>
                            <span><input type="checkbox" name="ver_productos" <?php echo $ver_productos ? 'checked' : ''; ?>> Galería</span>
                            <span><input type="checkbox" name="ver_contacto" <?php echo $ver_contacto ? 'checked' : ''; ?>> Contacto</span>
                        </div>

                        <div style="display: flex; gap: 20px; align-items: center; margin-top: 20px;">
                            <div style="flex: 1;">
                                <label>Color de acento</label>
                                <input type="color" name="color_web" value="<?php echo $color_principal; ?>" style="height: 45px;">
                            </div>
                            <div style="flex: 1;">
                                <label>Tipografía párrafos</label>
                                <select name="fuente">
                                    <!-- Aqui se indica que tipo de fuente queremos en la pagina. -->
                                    <option value="Arial, sans-serif" <?php if($fuente_parrafos=="Arial, sans-serif") echo 'selected'; ?>>Arial</option>
                                    <option value="'Georgia', serif" <?php if($fuente_parrafos=="'Georgia', serif") echo 'selected'; ?>>Georgia</option>
                                    <option value="'Courier New', monospace" <?php if($fuente_parrafos=="'Courier New', monospace") echo 'selected'; ?>>Courier</option>
                                </select>
                            </div>
                        </div>

                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="modo_oscuro" <?php echo $modo_oscuro ? 'checked' : ''; ?>> 
                            Modo Oscuro
                        </label>
                        <button type="submit" class="btn-admin">GUARDAR CAMBIOS</button>
                    </form>
                </div>
            </section>

            <!-- se oculta si el checkbox correpondiente no esta seleccionado. -->
            <?php if ($ver_hero): ?>
            <section class="hero" id="inicio">
                <h1>STAY CREATIVE</h1>
                <p><?php echo $empresa_desc; ?></p>
                <a href="#productos" class="shop">HAZTE CON LA TUYA</a>
            </section>
            <?php endif; ?>

            <?php if ($ver_productos): ?>
            <section id="productos" class="productos-secccion">
                <div class="secccion-header">
                    <h3 class="secccion-title">NUESTROS PRODUCTOS</h3>
                </div>
                <div class="grid">
                    <article class="grid-card">
                        <div class="contenedor-imagen"><img src="img/rojo.png" alt="NEO"></div>
                        <div class="produInfo">
                            <h3 class="produName">NEO STYLE</h3>
                            <div class="produMeta">
                                <span class="produPrice">28.99€</span>
                                <button class="punk-btn">AÑADIR</button>
                            </div>
                        </div>
                    </article>
                    <article class="grid-card">
                        <div class="contenedor-imagen"><img src="img/rojo.png" alt="NEO"></div>
                        <div class="produInfo">
                            <h3 class="produName">NEO STYLE</h3>
                            <div class="produMeta">
                                <span class="produPrice">28.99€</span>
                                <button class="punk-btn">AÑADIR</button>
                            </div>
                        </div>
                    </article>
                </div>
            </section>
            <?php endif; ?>
        </main>

        <?php if ($ver_contacto): ?>
        <footer class="main-footer">
            <div class="footer-container">
                <div class="footer-column brand-info">
                    <a href="#" class="logoThe">THE<span class="logoRiot"><?php echo str_replace("THE ", "", strtoupper($empresa_nombre)); ?></span></a>
                    <p class="footer-tagline">STAY CREATIVE.</p>
                </div>
                <div class="footer-column contact-info">
                    <h4 class="footer-title" <?php echo $color_principal; ?>>CONTACTO</h4>
                    <p>📍 Comercio Online</p>
                    <p>✉️ info@<?php echo strtolower(str_replace(" ", "", $empresa_nombre)); ?>.com</p>
                </div>
            </div>
        </footer>
        <?php endif; ?>

    </body>

</html>