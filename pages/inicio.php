<?php 
$page_title = "Inicio - CarWeb";
require_once("../components/conf/conf.php");
include_once("../components/include/header.php");
?>

<div class="container">
    <!-- Hero Section Moderno -->
    <div class="hero-section">
        <h1 class="hero-title">
            <i class="fas fa-car"></i> CarWeb
        </h1>
        <p class="hero-subtitle">
            La plataforma más confiable para comprar y vender vehículos. 
            Conectamos compradores y vendedores de forma segura y eficiente.
        </p>
        <?php if(!isset($_SESSION['id_usuario'])): ?>
            <a href="registro.php" class="btn btn-primary btn-lg me-3">
                <i class="fas fa-user-plus"></i>Crear Cuenta
            </a>
            <a href="../components/security/login.php" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-sign-in-alt"></i>Iniciar Sesión
            </a>
        <?php else: ?>
            <a href="../user/alta/nueva_publicacion.php" class="btn btn-success btn-lg me-3">
                <i class="fas fa-plus"></i>Publicar Vehículo
            </a>
            <a href="#publicaciones" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-search"></i>Ver Vehículos
            </a>
        <?php endif; ?>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-5">
        <?php
        $stats_queries = [
            ['icon' => 'fas fa-car', 'label' => 'Vehículos Disponibles', 'query' => 'SELECT COUNT(*) as total FROM publicaciones'],
            ['icon' => 'fas fa-users', 'label' => 'Usuarios Registrados', 'query' => 'SELECT COUNT(*) as total FROM usuarios'],
            ['icon' => 'fas fa-tags', 'label' => 'Categorías', 'query' => 'SELECT COUNT(*) as total FROM categorias_vehiculos']
        ];
        
        foreach($stats_queries as $stat) {
            $result = mysqli_query($con, $stat['query']);
            $count = mysqli_fetch_assoc($result)['total'];
            echo "
                <div class='col-md-4 mb-3'>
                    <div class='stats-card'>
                        <i class='{$stat['icon']} fa-2x text-primary mb-3'></i>
                        <div class='stats-number'>{$count}</div>
                        <div class='stats-label'>{$stat['label']}</div>
                    </div>
                </div>
            ";
        }
        ?>
    </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="content-wrapper">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0">
                <i class="fas fa-car me-2 text-primary"></i>Vehículos Disponibles
            </h2>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-outline-primary active" data-filter="all">
                    <i class="fas fa-th me-1"></i>Todos
                </button>
                <?php
                $cat_query = "SELECT * FROM categorias_vehiculos";
                $cat_result = mysqli_query($con, $cat_query);
                while($categoria = mysqli_fetch_array($cat_result)) {
                    echo "
                        <button class='btn btn-outline-primary' data-filter='cat_{$categoria['id_categoria_vehiculo']}'>
                            <i class='fas fa-tag me-1'></i>{$categoria['nombre']}
                        </button>
                    ";
                }
                ?>
            </div>
        </div>

        <div class="row" id="publicaciones-container">
            <?php
            $consulta = "SELECT p.*, c.nombre as categoria_nombre, u.nombre as usuario_nombre 
                        FROM publicaciones p 
                        LEFT JOIN categorias_vehiculos c ON p.fk_categoria_vehiculo = c.id_categoria_vehiculo 
                        LEFT JOIN usuarios u ON p.fk_usuario = u.id_usuario 
                        ORDER BY p.fecha DESC 
                        LIMIT 12";
            
            $resultado = mysqli_query($con, $consulta);
            
            if($resultado && mysqli_num_rows($resultado) > 0) {
                while($publicacion = mysqli_fetch_array($resultado)) {
                    // Usar 'media' en lugar de 'imagen' basado en la estructura de la BD
                    $imagen = !empty($publicacion['media']) ? "../imgs/{$publicacion['media']}" : "https://via.placeholder.com/400x300?text=Sin+Imagen";
                    $precio_formateado = number_format($publicacion['precio'], 0, ',', '.');
                    
                    // Extraer título de la descripción (primeras palabras)
                    $descripcion_completa = $publicacion['descripcion'] ?? 'Sin descripción';
                    $titulo = substr($descripcion_completa, 0, 50) . '...';
                    if(strpos($descripcion_completa, ' - ') !== false) {
                        $titulo = explode(' - ', $descripcion_completa)[0];
                    }
                    
                    $descripcion = htmlspecialchars(substr($descripcion_completa, 0, 100)) . '...';
                    $categoria = htmlspecialchars($publicacion['categoria_nombre'] ?? 'Sin categoría');
                    $usuario = htmlspecialchars($publicacion['usuario_nombre'] ?? 'Usuario');
                    
                    echo "
                        <div class='col-lg-4 col-md-6 mb-4' data-category='cat_{$publicacion['fk_categoria_vehiculo']}'>
                            <div class='card h-100'>
                                <div class='position-relative'>
                                    <img src='{$imagen}' class='card-img-top' alt='" . htmlspecialchars($titulo) . "'>
                                    <span class='badge bg-primary position-absolute top-0 start-0 m-2'>
                                        {$categoria}
                                    </span>
                                </div>
                                <div class='card-body d-flex flex-column'>
                                    <h5 class='card-title'>" . htmlspecialchars($titulo) . "</h5>
                                    <p class='card-text text-muted flex-grow-1'>{$descripcion}</p>
                                    <div class='mt-auto'>
                                        <div class='d-flex justify-content-between align-items-center mb-3'>
                                            <span class='h4 text-success mb-0'>\${$precio_formateado}</span>
                                            <small class='text-muted'>
                                                <i class='fas fa-user me-1'></i>{$usuario}
                                            </small>
                                        </div>
                                        <a href='noticia.php?id={$publicacion['id_publicacion']}' 
                                           class='btn btn-primary w-100'>
                                            <i class='fas fa-eye me-1'></i>Ver Detalles
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ";
                }
            } else {
                // Mostrar mensaje de error si hay problemas con la consulta
                if(!$resultado) {
                    echo "
                        <div class='col-12'>
                            <div class='alert alert-danger text-center'>
                                <i class='fas fa-exclamation-triangle fa-2x mb-3'></i>
                                <h4>Error al cargar vehículos</h4>
                                <p>Hubo un problema al conectar con la base de datos.</p>
                            </div>
                        </div>
                    ";
                } else {
                    echo "
                        <div class='col-12'>
                            <div class='text-center py-5'>
                                <i class='fas fa-car fa-3x text-muted mb-3'></i>
                                <h3 class='text-muted'>No hay vehículos disponibles</h3>
                                <p class='text-muted'>Sé el primero en publicar un vehículo</p>
                            </div>
                        </div>
                    ";
                }
            }
            ?>
        </div>
    </div>
</div>

<!-- Call to Action -->
<?php if(!isset($_SESSION['id_usuario'])): ?>
<div class="container">
    <div class="content-wrapper bg-primary text-white text-center">
        <h3 class="mb-4">
            <i class="fas fa-handshake me-2"></i>¿Listo para comenzar?
        </h3>
        <p class="mb-4">
            Únete a nuestra comunidad y comienza a comprar o vender vehículos hoy mismo
        </p>
        <a href="registro.php" class="btn btn-light btn-lg me-3">
            <i class="fas fa-user-plus me-1"></i>Registrarse
        </a>
        <a href="../components/security/login.php" class="btn btn-outline-light btn-lg">
            <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
        </a>
    </div>
</div>
<?php endif; ?>

<script>
// Filtro de categorías moderno
document.querySelectorAll('[data-filter]').forEach(button => {
    button.addEventListener('click', function() {
        // Remover clase active de todos los botones
        document.querySelectorAll('[data-filter]').forEach(btn => btn.classList.remove('active'));
        // Agregar clase active al botón clickeado
        this.classList.add('active');
        
        const category = this.dataset.filter;
        const publications = document.querySelectorAll('[data-category]');
        
        publications.forEach(pub => {
            const pubCategory = pub.dataset.category;
            if (category === 'all' || category === pubCategory) {
                pub.style.display = 'block';
                pub.classList.add('fade-in-up');
            } else {
                pub.style.display = 'none';
            }
        });
    });
});

// Animación de entrada
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in-up');
        }, index * 100);
    });
});
</script>

<?php
include_once("../components/include/footer.php");
?>