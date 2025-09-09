<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';

redirigirSiNoLogueado();

$database = new Database();
$db = $database->getConnection();

// Obtener el ID del producto a eliminar
$id = $_GET['id'] ?? 0;

if ($id) {
    // Obtener información de la imagen para eliminarla
    $query = "SELECT imagen FROM productos WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Eliminar la imagen si existe
    if (!empty($producto['imagen']) && file_exists('uploads/' . $producto['imagen'])) {
        unlink('uploads/' . $producto['imagen']);
    }
    
    // Eliminar el producto de la base de datos
    $query = "DELETE FROM productos WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$id]);
}

header("Location: dashboard.php");
exit;
?>