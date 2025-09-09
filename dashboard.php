<?php
// Incluir los archivos necesarios
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';

// Verificar si el usuario está logueado
redirigirSiNoLogueado();

// Obtener todos los productos para mostrar inicialmente
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM productos ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Productos</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/imagen-popup.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="dashboard.php" class="active">Buscar</a></li>
                <li><a href="agregar.php">Agregar</a></li>
                <li><a href="buscador-lista.php">Editar</a></li>
                <li><a href="logout.php">Cerrar Sesión (<?php echo $_SESSION['usuario']; ?>)</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="container">
        <h1>Buscador de Prendas</h1>
        
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="Buscar productos...">
        </div>
        
        <div id="searchResults" class="products-grid">
            <?php if (count($productos) > 0): ?>
                <?php foreach ($productos as $producto): ?>
                    <div class="product-card">
                        <div class="card-image">
                            <?php if (!empty($producto['imagen'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                     alt="<?php echo htmlspecialchars($producto['modelo']); ?>"
                                     onclick="mostrarImagenEnPopup('<?php echo htmlspecialchars($producto['imagen']); ?>')">
                            <?php else: ?>
                                <div class="no-image">Sin imagen</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-content">
                            <h3 class="card-modelo"><?php echo htmlspecialchars($producto['modelo']); ?></h3>
                            <p class="card-descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            
                            <div class="card-details">
                                <p><strong>Tipo:</strong> <?php echo htmlspecialchars($producto['tipo_prenda']); ?></p>
                                <p><strong>Precio:</strong> $<?php echo number_format($producto['precio_maquila'], 2); ?></p>
                                <p><strong>Consumo 1:</strong> <?php echo number_format($producto['consumo1'], 2); ?></p>
                                <p><strong>Consumo 2:</strong> <?php echo number_format($producto['consumo2'], 2); ?></p>
                            </div>
                            
                            <div class="card-actions">
                                <a href="editar.php?id=<?php echo $producto['id']; ?>" class="btn-edit">Editar</a>
                                <a href="#" onclick="confirmarEliminacion(<?php echo $producto['id']; ?>)" class="btn-delete">Eliminar</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data">No hay productos registrados.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ventana emergente para imagen -->
    <div id="imagenPopup" class="popup">
        <div class="popup-content">
            <span class="close-btn" onclick="cerrarPopup()">&times;</span>
            <img id="imagenAmpliada" src="" alt="Imagen ampliada">
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Búsqueda en tiempo real
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchText = this.value.toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(searchText)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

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

        // Funciones para la ventana emergente de imagen
        function mostrarImagenEnPopup(nombreImagen) {
            const popup = document.getElementById("imagenPopup");
            const imagenAmpliada = document.getElementById("imagenAmpliada");
            
            // Establecer la ruta completa de la imagen
            imagenAmpliada.src = "uploads/" + nombreImagen;
            
            // Mostrar la ventana emergente
            popup.style.display = "flex";
            
            // Prevenir el desplazamiento del cuerpo
            document.body.style.overflow = "hidden";
        }

        function cerrarPopup() {
            const popup = document.getElementById("imagenPopup");
            popup.style.display = "none";
            
            // Restaurar el desplazamiento del cuerpo
            document.body.style.overflow = "auto";
        }

        // Cerrar la ventana emergente al hacer clic fuera de la imagen
        window.onclick = function(event) {
            const popup = document.getElementById("imagenPopup");
            if (event.target == popup) {
                cerrarPopup();
            }
        }

        // Cerrar la ventana emergente con la tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                cerrarPopup();
            }
        });
    </script>
</body>
</html>