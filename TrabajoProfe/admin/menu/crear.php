<?php
require __DIR__ . '/../../include/auth.php';
require __DIR__ . '/../../include/config/database.php';
$db = conectarDB();

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recibir y sanitizar datos
    $nombre      = mysqli_real_escape_string($db, trim($_POST['nombre']));
    $descripcion = mysqli_real_escape_string($db, trim($_POST['descripcion']));
    $valor       = floatval($_POST['precio']);     // ← Aquí convertimos "precio" del form a "valor" para la BD

    $imagen = $_FILES['imagen'] ?? null;

    // Validaciones
    if (empty($nombre) || empty($descripcion) || $valor <= 0) {
        $mensaje = "Todos los campos son obligatorios y el precio debe ser mayor a 0";
    } 
    elseif (!$imagen || $imagen['error'] !== UPLOAD_ERR_OK) {
        $mensaje = "Debes subir una imagen válida";
    } 
    else {

        $carpetaImagenes = $_SERVER['DOCUMENT_ROOT'] . '/TrabajoProfe/assets/imagenes/platos/';

        if (!is_dir($carpetaImagenes)) {
            mkdir($carpetaImagenes, 0755, true);
        }

        $extension = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));
        $tiposPermitidos = ['jpg', 'jpeg', 'png', 'webp', 'avif'];

        if (!in_array($extension, $tiposPermitidos)) {
            $mensaje = "Formato de imagen no permitido";
        } else {

            // Nombre único para la imagen
            do {
                $nombreImagen = md5(uniqid(rand(), true)) . "." . $extension;
                $rutaCompleta = $carpetaImagenes . $nombreImagen;
            } while (file_exists($rutaCompleta));

            if (move_uploaded_file($imagen['tmp_name'], $rutaCompleta)) {

                $rutaDB = 'assets/imagenes/platos/' . $nombreImagen;

                // ✅ INSERT CORRECTO
                $query = "INSERT INTO platos 
                    (nombre, descripcion, valor, imagen, activo, orden)
                    VALUES ('$nombre', '$descripcion', $valor, '$rutaDB', 1, 0)";

                $resultado = mysqli_query($db, $query);

                if ($resultado) {
                    $mensaje = "✅ Plato creado correctamente";
                } else {
                    $mensaje = "Error al guardar: " . mysqli_error($db);
                }

            } else {
                $mensaje = "Error al subir la imagen al servidor";
            }
        }
    }
}

$scripts = ['app', 'crear'];
require '../../include/funciones.php';
incluirTemplates('header');
?>

<body>
    <section class="container container_admin">
    <div>
        <h1>CREAR MENÚ</h1>
        <a href="<?php echo BASE_URL;?>admin/index.php" class="admin-btn btn-salir">← Salir Admin</a>
        <a href="<?php echo BASE_URL;?>admin/menu/index.php" class="admin-btn btn-editar">📋 Listado</a>
    </div>

        <section class="admin-container admin-container-admin">
            <main class="admin-card">
                <h1>Crear Plato</h1>

                <?php if ($mensaje): ?>
                    <p style="padding:12px; background:#d4edda; color:#155724; border-radius:6px;">
                        <?= $mensaje ?>
                    </p>
                <?php endif; ?>

                <form class="admin-form" method="POST" enctype="multipart/form-data">
                    <label for="nombre">Nombre del Plato</label>
                    <input type="text" id="nombre" name="nombre" required>

                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" required></textarea>

                    <label for="precio">Precio ($)</label>
                    <input type="number" id="precio" name="precio" step="0.01" min="0" required>

                    <label for="imagen">Imagen del Plato</label>
                    <input type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/webp, image/avif" required>

                    <img id="preview" class="admin-preview" style="max-width:280px; margin:10px 0;">

                    <input type="submit" value="Crear Plato" class="admin-btn">
                </form>
            </main>
        </section>
    </section>

<?php include '../../include/templates/footer.php'; ?>