<?php
require_once 'ProductoManager.php';
$manager = new ProductoManager();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['productos'])) {
    $manager->guardar($_POST['productos']);
    header("Location: index.php");
    exit();
}

$busqueda = $_GET['buscar'] ?? '';
$productos = $manager->obtenerTodos($busqueda);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestor de Productos</title>
</head>
<body>
    <h1>Mis Productos</h1>

    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="buscar" value="<?= htmlspecialchars($busqueda) ?>" placeholder="Buscar...">
        <button type="submit">Buscar</button>
        <a href="index.php">Limpiar</a>
    </form>

    <form method="POST">
        <input type="text" name="productos" placeholder="Escribe un producto" required>
        <button type="submit">Enviar</button>
    </form>

    <hr>

    <ul>
        <?php foreach ($productos as $p): ?>
            <li>
                <?= htmlspecialchars($p['texto']) ?>
                <a href="editar.php?id=<?= $p['id'] ?>">[Editar]</a>
                <a href="borrar.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Seguro?');" style="color:red;">[Borrar]</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
