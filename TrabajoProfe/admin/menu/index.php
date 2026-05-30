<?php
require __DIR__ . '/../../include/auth.php';
require __DIR__ . '/../../include/config/database.php';
require __DIR__ . "/../../include/config/database.php";
$db = conectarDB();

$mensaje = '';

// Eliminar plato
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    $query = "SELECT imagen FROM platos WHERE id = $id";
    $resultado = mysqli_query($db, $query);
    $plato = mysqli_fetch_assoc($resultado);

    if ($plato) {
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/TrabajoProfe/' . $plato['imagen'])) {
            unlink($_SERVER['DOCUMENT_ROOT'] . '/TrabajoProfe/' . $plato['imagen']);
        }

        $query = "DELETE FROM platos WHERE id = $id";
        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            $mensaje = "✅ Plato eliminado correctamente";
        }
    }
}

// Consultar todos los platos
$query = "SELECT * FROM platos ORDER BY orden ASC, id DESC";
$resultado = mysqli_query($db, $query);
?>

<?php
$scripts = ['app', 'admin', 'datable'];
require '../../include/funciones.php';
incluirTemplates('header');
?>

<section class="container container_admin">

    <div class="admin-header">
        <h1>Lista de Platos</h1>
        <div style="display:flex; gap:10px;">
            <a href="<?php echo BASE_URL; ?>admin/index.php" class="admin-btn btn-salir">← Volver</a>
            <a href="<?php echo BASE_URL; ?>admin/menu/crear.php" class="admin-btn btn-crear">+ Nuevo Plato</a>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <p style="padding:12px; background:#d4edda; color:#155724; border-radius:6px; margin-bottom:20px;">
            <?= $mensaje ?>
        </p>
    <?php endif; ?>

    <table id="tablaPlatos" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($plato = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td>
                    <img src="<?php echo BASE_URL . $plato['imagen']; ?>"
                         class="menu-img" alt="<?= htmlspecialchars($plato['nombre']); ?>">
                </td>
                <td><?= htmlspecialchars($plato['nombre']); ?></td>
                <td><?= htmlspecialchars(substr($plato['descripcion'], 0, 80)) . '...'; ?></td>
                <td>$<?= number_format($plato['valor'], 0); ?></td>
                <td>
                    <span style="color: <?= $plato['activo'] ? 'green' : 'red'; ?>">
                        <?= $plato['activo'] ? 'Activo' : 'Inactivo'; ?>
                    </span>
                </td>
                <td class="menu-acciones">
                    <a href="editar.php?id=<?= $plato['id']; ?>" class="menu-btn-editar">Editar</a>
                    <form method="GET" style="display:inline; margin:0;">
                        <input type="hidden" name="eliminar" value="<?= $plato['id']; ?>">
                        <button type="submit" class="menu-btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</section>

<?php include '../../include/templates/footer.php'; ?>