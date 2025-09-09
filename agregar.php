<?php

require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/database.php';

redirigirSiNoLogueado();

$database = new Database();
$db = $database->getConnection();

$mensaje = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo = $_POST['modelo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $tipo_prenda = $_POST['tipo_prenda'] ?? '';
    $precio_maquila = $_POST['precio_maquila'] ?? '';
    $consumo1 = $_POST['consumo1'] ?? '';
    $consumo2 = $_POST['consumo2'] ?? '';
    $imagen = '';

    // Procesar la imagen si se subió
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        // Validar tipo de archivo
        $extensiones_permitidas = ['jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        
        if (in_array($extension, $extensiones_permitidas)) {
            // Validar tamaño (máximo 2MB)
            if ($_FILES['imagen']['size'] <= 2 * 1024 * 1024) {
                $nombre_imagen = uniqid() . '_' . time() . '.' . $extension;
                $ruta_destino = 'uploads/' . $nombre_imagen;
                
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
                    $imagen = $nombre_imagen;
                } else {
                    $_SESSION['alert_type'] = 'error';
                    $_SESSION['alert_message'] = 'Error al subir la imagen.';
                    header("Location: agregar.php");
                    exit();
                }
            } else {
                $_SESSION['alert_type'] = 'error';
                $_SESSION['alert_message'] = 'La imagen es demasiado grande (máximo 2MB).';
                header("Location: agregar.php");
                exit();
            }
        } else {
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Formato de imagen no permitido. Use JPG, JPEG o PNG.';
            header("Location: agregar.php");
            exit();
        }
    }

    // Insertar en la base de datos
    $query = "INSERT INTO productos (modelo, descripcion, tipo_prenda, precio_maquila, consumo1, consumo2, imagen) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$modelo, $descripcion, $tipo_prenda, $precio_maquila, $consumo1, $consumo2, $imagen])) {
        $_SESSION['alert_type'] = 'success';
        $_SESSION['alert_message'] = 'Producto agregado correctamente.';
        
        // Limpiar el formulario después de éxito
        $_SESSION['form_data'] = [];
    } else {
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Error al agregar el producto.';
        
        // Mantener los datos del formulario en caso de error
        $_SESSION['form_data'] = [
            'modelo' => $modelo,
            'descripcion' => $descripcion,
            'tipo_prenda' => $tipo_prenda,
            'precio_maquila' => $precio_maquila,
            'consumo1' => $consumo1,
            'consumo2' => $consumo2
        ];
    }
    
    header("Location: agregar.php");
    exit();
}

// Obtener datos del formulario previo (si hay)
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto - Sistema de Productos</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="dashboard.php">Buscar</a></li>
                <li><a href="agregar.php" class="active">Agregar</a></li>
                <li><a href="buscador-lista.php">Editar</a></li>
                <li><a href="logout.php">Cerrar Sesión (<?php echo $_SESSION['usuario']; ?>)</a></li>
            </ul>
        </nav>
    </header>


    <div class="container">
        <h1>Agregar Nuevo Producto</h1>
        
        <form method="POST" action="" enctype="multipart/form-data" class="edit-form">
            <div class="form-row">
                <div class="form-field">
                    <label for="modelo">Modelo *</label>
                    <input type="text" id="modelo" name="modelo" value="<?php echo htmlspecialchars($form_data['modelo'] ?? ''); ?>" required minlength="6">
                </div>
                <div class="form-field">
                    <label for="descripcion">Descripción *</label>
                    <input type="text" id="descripcion" name="descripcion" value="<?php echo htmlspecialchars($form_data['descripcion'] ?? ''); ?>" required>
                </div>
                <div class="form-field">
                    <label for="tipo_prenda">Tipo de Prenda *</label>
                    <select id="tipo_prenda" name="tipo_prenda" required>
                        <option value="">Seleccionar...</option>
                        <option value="Blusa" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Blusa' ? 'selected' : ''; ?>>Blusa</option>
                        <option value="Saco" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Saco' ? 'selected' : ''; ?>>Saco</option>
                        <option value="Abrigo" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Abrigo' ? 'selected' : ''; ?>>Abrigo</option>
                        <option value="Chaleco" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Chaleco' ? 'selected' : ''; ?>>Chaleco</option>
                        <option value="Pantalón" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Pantalón' ? 'selected' : ''; ?>>Pantalón</option>
                        <option value="Maya" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Maya' ? 'selected' : ''; ?>>Maya</option>
                        <option value="Falda" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Falda' ? 'selected' : ''; ?>>Falda</option>
                        <option value="Short" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Short' ? 'selected' : ''; ?>>Short</option>
                        <option value="ShortSuite" <?php echo ($form_data['tipo_prenda'] ?? '') == 'ShortSuite' ? 'selected' : ''; ?>>ShortSuite</option>
                        <option value="Vestido" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Vestido' ? 'selected' : ''; ?>>Vestido</option>
                        <option value="Otro" <?php echo ($form_data['tipo_prenda'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                    </select>
                </div>

                <div class="form-field">
                    <label for="precio_maquila">Precio de Maquila *</label>
                    <input type="number" id="precio_maquila" name="precio_maquila" step="0.01" value="<?php echo $form_data['precio_maquila'] ?? ''; ?>" required min="0">
                </div>
                <div class="form-field">
                    <label for="consumo1">Consumo 1</label>
                    <input type="number" id="consumo1" name="consumo1" step="0.01" value="<?php echo $form_data['consumo1'] ?? ''; ?>" min="0">
                </div>
                <div class="form-field">
                    <label for="consumo2">Consumo 2</label>
                    <input type="number" id="consumo2" name="consumo2" step="0.01" value="<?php echo $form_data['consumo2'] ?? ''; ?>" min="0">
                </div>
                <div class="form-field full-width">
                    <label for="imagen">Imagen del Modelo</label>
                    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/jpg,image/png">
                    <small>Formatos permitidos: JPEG, JPG, PNG. Tamaño máximo: 2MB</small>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-save">Agregar Producto</button>
                <a href="dashboard.php" class="btn-cancel">Cancelar</a>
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
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            position: 'center',
            toast: true,
            background: '#fff',
            iconColor: '<?php echo $_SESSION['alert_type'] === 'success' ? '#28a745' : '#dc3545'; ?>',
            customClass: {
                popup: 'sweetalert-custom'
            }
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