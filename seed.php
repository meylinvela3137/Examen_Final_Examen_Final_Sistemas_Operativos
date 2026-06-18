<?php
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/ProductoManager.php';

$manager = new ProductoManager();

$db = Database::getConnection();
$db->exec("TRUNCATE TABLE productos");

$datos = [
    "Laptop Dell",
    "Mouse inalámbrico",
    "Teclado mecánico",
    "Monitor 24 pulgadas",
    "Audífonos Bluetooth"
];

foreach ($datos as $texto) {
    $manager->guardar($texto);
}

echo "Base de datos sembrada con " . count($datos) . " productos.\n";
