<?php
// Incluir los archivos necesarios
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';

// Verificar si el usuario está logueado
redirigirSiNoLogueado();

$database = new Database();
$db = $database->getConnection();

// Obtener parámetros de filtro
$filtro_tipo = $_GET['tipo_prenda'] ?? '';
$filtro_orden = $_GET['orden'] ?? 'id_desc';
$filtro_busqueda = $_GET['busqueda'] ?? '';

// Construir la consulta base
$query = "SELECT * FROM productos WHERE 1=1";
$params = [];

// Filtro por tipo de prenda
if (!empty($filtro_tipo)) {
    $query .= " AND tipo_prenda = ?";
    $params[] = $filtro_tipo;
}

// Filtro por búsqueda de texto
if (!empty($filtro_busqueda)) {
    $query .= " AND (modelo LIKE ? OR descripcion LIKE ?)";
    $searchTerm = "%$filtro_busqueda%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Ordenamiento
switch ($filtro_orden) {
    case 'modelo_asc':
        $query .= " ORDER BY modelo ASC";
        break;
    case 'modelo_desc':
        $query .= " ORDER BY modelo DESC";
        break;
    case 'precio_asc':
        $query .= " ORDER BY precio_maquila ASC";
        break;
    case 'precio_desc':
        $query .= " ORDER BY precio_maquila DESC";
        break;
    default:
        $query .= " ORDER BY id DESC";
        break;
}

// Ejecutar consulta
$stmt = $db->prepare($query);
$stmt->execute($params);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener tipos de prenda únicos para el filtro
$query_tipos = "SELECT DISTINCT tipo_prenda FROM productos ORDER BY tipo_prenda";
$stmt_tipos = $db->prepare($query_tipos);
$stmt_tipos->execute();
$tipos_prenda = $stmt_tipos->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador Lista - Sistema de Productos</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="dashboard.php">Buscar</a></li>
                <li><a href="buscador-lista.php" class="active">Editar</a></li>
                <li><a href="agregar.php">Agregar</a></li>
                <li><a href="logout.php">Cerrar Sesión (<?php echo $_SESSION['usuario']; ?>)</a></li>
            </ul>
        </nav>
    </header>


    
    <div class="container">
        <h1>Lista de Prendas</h1>
        
        <!-- Filtros -->
        <div class="filters-container">
            <form method="GET" action="" class="filters-form">
                <div class="filter-group">
                    <label for="busqueda">Búsqueda:</label>
                    <input type="text" id="busqueda" name="busqueda" value="<?php echo htmlspecialchars($filtro_busqueda); ?>" placeholder="Buscar por modelo o descripción">
                </div>
                
                <div class="filter-group">
                    <label for="tipo_prenda">Tipo de Prenda:</label>
                    <select id="tipo_prenda" name="tipo_prenda">
                        <option value="">Todos los tipos</option>
                        <?php foreach ($tipos_prenda as $tipo): ?>
                            <option value="<?php echo htmlspecialchars($tipo); ?>" <?php echo $filtro_tipo == $tipo ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tipo); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="orden">Ordenar por:</label>
                    <select id="orden" name="orden">
                        <option value="id_desc" <?php echo $filtro_orden == 'id_desc' ? 'selected' : ''; ?>>Más recientes primero</option>
                        <option value="modelo_asc" <?php echo $filtro_orden == 'modelo_asc' ? 'selected' : ''; ?>>Modelo A-Z</option>
                        <option value="modelo_desc" <?php echo $filtro_orden == 'modelo_desc' ? 'selected' : ''; ?>>Modelo Z-A</option>
                        <option value="precio_asc" <?php echo $filtro_orden == 'precio_asc' ? 'selected' : ''; ?>>Precio: Menor a Mayor</option>
                        <option value="precio_desc" <?php echo $filtro_orden == 'precio_desc' ? 'selected' : ''; ?>>Precio: Mayor a Menor</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">Aplicar Filtros</button>
                    <a href="buscador-lista.php" class="btn-clear">Limpiar</a>
                </div>
            </form>
        </div>
        
        <div class="search-results">
            <div class="results-info">
                <p>Mostrando <?php echo count($productos); ?> producto(s)</p>
            </div>
            
            <div class="table-container">
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Modelo</th>
                            <th>Descripción</th>
                            <th>Tipo de Prenda</th>
                            <th>Precio de Maquila</th>
                            <th>Consumo 1</th>
                            <th>Consumo 2</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($productos) > 0): ?>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($producto['imagen'])): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                                 alt="<?php echo htmlspecialchars($producto['modelo']); ?>" 
                                                 class="product-image">
                                        <?php else: ?>
                                            <div class="no-image">Sin imagen</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($producto['modelo']); ?></td>
                                    <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                                    <td>
                                        <span class="badge-tipo"><?php echo htmlspecialchars($producto['tipo_prenda']); ?></span>
                                    </td>
                                    <td class="text-right">$<?php echo number_format($producto['precio_maquila'], 2); ?></td>
                                    <td class="text-right"><?php echo number_format($producto['consumo1'], 2); ?></td>
                                    <td class="text-right"><?php echo number_format($producto['consumo2'], 2); ?></td>
                                    <td>
                                        <a href="editar.php?id=<?php echo $producto['id']; ?>" class="btn-edit">Editar</a>
                                        <a href="#" onclick="confirmarEliminacion(<?php echo $producto['id']; ?>)" class="btn-delete">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="no-data">
                                    No se encontraron productos con los filtros aplicados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function confirmarEliminacion(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#fff',
                iconColor: '#e3342f'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'eliminar.php?id=' + id;
                }
            });
        }

        // Auto-submit al cambiar algunos filtros
        document.getElementById('orden').addEventListener('change', function() {
            this.form.submit();
        });

        document.getElementById('tipo_prenda').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
</body>
</html>