<?php
require_once 'Database.php';
$pdo = Database::getConnection();

// 1. Si se envió el formulario de edición (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $stmt = $pdo->prepare("UPDATE productos SET texto = :texto WHERE id = :id");
    $stmt->execute([
        'texto' => $_POST['texto'],
        'id'    => $_POST['id']
    ]);
    header("Location: index.php");
    exit();
}

// 2. Si recibimos el ID por URL (GET), cargamos el producto actual
$producto = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Si no se encuentra el producto, regresamos al inicio
if (!$producto) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
    <h1>Editar Producto</h1>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
        <input type="text" name="texto" value="<?= htmlspecialchars($producto['texto']) ?>" required>
        <button type="submit">Guardar Cambios</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>
