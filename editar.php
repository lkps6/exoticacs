<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';

redirigirSiNoLogueado();

$database = new Database();
$db = $database->getConnection();

$producto = null;

// Obtener el ID del producto a editar
$id = $_GET['id'] ?? 0;

// Obtener información del producto
$query = "SELECT * FROM productos WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo = $_POST['modelo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $tipo_prenda = $_POST['tipo_prenda'] ?? '';
    $precio_maquila = $_POST['precio_maquila'] ?? '';
    $consumo1 = $_POST['consumo1'] ?? '';
    $consumo2 = $_POST['consumo2'] ?? '';
    
    // Procesar la imagen si se subió una nueva
    $imagen = $producto['imagen'];
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        // Eliminar la imagen anterior si existe
        if (!empty($imagen) && file_exists('uploads/' . $imagen)) {
            unlink('uploads/' . $imagen);
        }
        
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_imagen = uniqid() . '_' . time() . '.' . $extension;
        $ruta_destino = 'uploads/' . $nombre_imagen;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            $imagen = $nombre_imagen;
        }
    }
    
    $query = "UPDATE productos SET modelo = ?, descripcion = ?, tipo_prenda = ?, 
              precio_maquila = ?, consumo1 = ?, consumo2 = ?, imagen = ? WHERE id = ?";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$modelo, $descripcion, $tipo_prenda, $precio_maquila, $consumo1, $consumo2, $imagen, $id])) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Producto actualizado correctamente.';
        $_SESSION['redirect_to'] = 'buscador-lista.php'; // Nueva variable para redirección
        
        // Actualizar la información del producto
        $producto = [
            'modelo' => $modelo,
            'descripcion' => $descripcion,
            'tipo_prenda' => $tipo_prenda,
            'precio_maquila' => $precio_maquila,
            'consumo1' => $consumo1,
            'consumo2' => $consumo2,
            'imagen' => $imagen
        ];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al actualizar el producto.';
    }
    
    header("Location: editar.php?id=" . $id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Sistema de Productos</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="dashboard.php">Buscar</a></li>
                <li><a href="agregar.php">Agregar</a></li>
                <li><a href="editar.php?id=<?php echo $id; ?>" class="active">Editar</a></li>
                <li><a href="logout.php">Cerrar Sesión (<?php echo $_SESSION['usuario']; ?>)</a></li>
            </ul>
        </nav>
    </header>

    

    <div class="container">
        <h1>Editar Producto</h1>
        
        <form method="POST" action="" enctype="multipart/form-data" class="edit-form">
            <div class="form-row">
                <div class="form-field">
                    <label for="modelo">Modelo</label>
                    <input type="text" id="modelo" name="modelo" value="<?php echo htmlspecialchars($producto['modelo']); ?>" required minlength="6" readonly>
                </div>
                <div class="form-field">
                    <label for="descripcion">Descripción</label>
                    <input type="text" id="descripcion" name="descripcion" value="<?php echo htmlspecialchars($producto['descripcion']); ?>" required>
                </div>
                <div class="form-field">
                    <label for="tipo_prenda">Tipo de Prenda</label>
                    <select id="tipo_prenda" name="tipo_prenda" required>
                        <option value="">Seleccionar...</option>
                        <option value="Blusa" <?php echo $producto['tipo_prenda'] == 'Blusa' ? 'selected' : ''; ?>>Blusa</option>
                        <option value="Saco" <?php echo $producto['tipo_prenda'] == 'Saco' ? 'selected' : ''; ?>>Saco</option>
                        <option value="Abrigo" <?php echo $producto['tipo_prenda'] == 'Abrigo' ? 'selected' : ''; ?>>Abrigo</option>
                        <option value="Chaleco" <?php echo $producto['tipo_prenda'] == 'Chaleco' ? 'selected' : ''; ?>>Chaleco</option>
                        <option value="Pantalón" <?php echo $producto['tipo_prenda'] == 'Pantalón' ? 'selected' : ''; ?>>Pantalón</option>
                        <option value="Maya" <?php echo $producto['tipo_prenda'] == 'Maya' ? 'selected' : ''; ?>>Maya</option>
                        <option value="Falda" <?php echo $producto['tipo_prenda'] == 'Falda' ? 'selected' : ''; ?>>Falda</option>
                        <option value="Short" <?php echo $producto['tipo_prenda'] == 'Short' ? 'selected' : ''; ?>>Short</option>
                        <option value="ShortSuite" <?php echo $producto['tipo_prenda'] == 'ShortSuite' ? 'selected' : ''; ?>>ShortSuite</option>
                        <option value="Vestido" <?php echo $producto['tipo_prenda'] == 'Vestido' ? 'selected' : ''; ?>>Vestido</option>
                        <option value="Otro" <?php echo $producto['tipo_prenda'] == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="precio_maquila">Precio de Maquila</label>
                    <input type="number" id="precio_maquila" name="precio_maquila" step="0.01" value="<?php echo $producto['precio_maquila']; ?>" required>
                </div>
                <div class="form-field">
                    <label for="consumo1">Consumo 1</label>
                    <input type="number" id="consumo1" name="consumo1" step="0.01" value="<?php echo $producto['consumo1']; ?>" >
                </div>
                <div class="form-field">
                    <label for="consumo2">Consumo 2</label>
                    <input type="number" id="consumo2" name="consumo2" step="0.01" value="<?php echo $producto['consumo2']; ?>" >
                </div>
                <div class="form-field">
                    <label for="imagen">Imagen del Modelo</label>
                    <input type="file" id="imagen" name="imagen" accept="image/*">
                    <small>Formatos permitidos: JPEG, JPG, PNG. Tamaño máximo: 2MB</small>
                    <?php if (!empty($producto['imagen'])): ?>
                        <div class="current-image">
                            <p>Imagen actual:</p>
                            <img src="uploads/<?php echo htmlspecialchars($producto['imagen']); ?>" alt="Imagen actual" style="max-width: 200px; margin-top: 10px;">
                        </div>
    <?php endif; ?>
</div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-save">Actualizar Producto</button>
                <a href="buscador-lista.php" class="btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    
    <?php if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: '<?php echo $_SESSION['alert_type']; ?>',
            title: '<?php echo $_SESSION['alert_message']; ?>',
            confirmButtonColor: '#d32f2f',
            confirmButtonText: 'Aceptar'
        }).then((result) => {
            // Redirigir a buscador-lista.php después de hacer clic en Aceptar
            <?php if (isset($_SESSION['redirect_to'])): ?>
                window.location.href = '<?php echo $_SESSION['redirect_to']; ?>';
                <?php 
                // Limpiar la variable de redirección después de usarla
                unset($_SESSION['redirect_to']);
                ?>
            <?php endif; ?>
        });

        // Limpiar la sesión después de mostrar
        <?php
        unset($_SESSION['alert_type']);
        unset($_SESSION['alert_message']);
        ?>
    });
    </script>
    <?php endif; ?>
</body>
</html>