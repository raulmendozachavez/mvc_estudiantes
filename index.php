<?php
require_once __DIR__ . '/controller/EstudianteController.php';

$controller = new EstudianteController();

if (isset($_GET['id'])) {
    $controller->mostrar($_GET['id']);
} else {
    echo "<h3>Ingresa un ID en la URL, por ejemplo: ?id=1</h3>";
    echo "<a href='?id=1'>Ver estudiante 1</a><br>";
    echo "<a href='?id=2'>Ver estudiante 2</a><br>";
}
?>
