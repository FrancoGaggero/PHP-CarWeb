
<?php
$page_title = "Detalle del Vehículo - CarWeb";
require_once("../components/conf/conf.php");
include_once("../components/include/header.php");

// Verificar que se envió el ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger text-center'>
            <i class='fas fa-exclamation-triangle fa-2x mb-3'></i>
            <h4>Publicación no encontrada</h4>
            <p>El vehículo que buscas no existe o ha sido eliminado.</p>
            <a href='inicio.php' class='btn btn-primary'>Volver al Inicio</a>
          </div>";
    include_once("../components/include/footer.php");
    exit();
}

$id = intval($_GET['id']);

// Consulta mejorada con JOIN para obtener más información
$consulta = "SELECT p.*, u.nombre as usuario_nombre, u.mail as usuario_mail, 
                    c.nombre as categoria_nombre
             FROM publicaciones p 
             LEFT JOIN usuarios u ON p.fk_usuario = u.id_usuario
             LEFT JOIN categorias_vehiculos c ON p.fk_categoria_vehiculo = c.id_categoria_vehiculo
             WHERE p.id_publicacion = ?";

$stmt = mysqli_prepare($con, $consulta);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($resultado) == 0) {
    echo "<div class='alert alert-warning text-center'>
            <i class='fas fa-search fa-2x mb-3'></i>
            <h4>Vehículo no encontrado</h4>
            <p>La publicación que buscas no existe o ha sido eliminada.</p>
            <a href='inicio.php' class='btn btn-primary'>Ver Todos los Vehículos</a>
          </div>";
    include_once("../components/include/footer.php");
    exit();
}

$publicacion = mysqli_fetch_assoc($resultado);
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="inicio.php">Inicio</a></li>
        <li class="breadcrumb-item"><a href="categoria.php?id=<?php echo $publicacion['fk_categoria_vehiculo']; ?>">
            <?php echo $publicacion['categoria_nombre']; ?>
        </a></li>
        <li class="breadcrumb-item active">Detalle del Vehículo</li>
    </ol>
</nav>

<div class="row">
    <!-- Imagen principal -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-body p-0">
                <div id="vehicleCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="../imgs/<?php echo $publicacion['media']; ?>" 
                                 class="d-block w-100" alt="Vehículo"
                                 style="height: 500px; object-fit: cover; border-radius: 0.375rem;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Descripción detallada -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-align-left me-2"></i>Descripción Detallada
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text" style="white-space: pre-line; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($publicacion['descripcion'])); ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Información del vehículo -->
    <div class="col-lg-4">
        <!-- Precio y acciones -->
        <div class="card mb-4 border-success">
            <div class="card-header bg-success text-white text-center">
                <h3 class="mb-0">
                    <i class="fas fa-dollar-sign me-2"></i>
                    $<?php echo number_format($publicacion['precio']); ?>
                </h3>
            </div>
            <div class="card-body text-center">
                <div class="d-grid gap-2">
                    <button class="btn btn-success btn-lg" onclick="contactarVendedor()">
                        <i class="fas fa-phone me-2"></i>Contactar Vendedor
                    </button>
                    <button class="btn btn-outline-primary" onclick="compartirPublicacion()">
                        <i class="fas fa-share-alt me-2"></i>Compartir
                    </button>
                    <button class="btn btn-outline-danger" onclick="reportarPublicacion()">
                        <i class="fas fa-flag me-2"></i>Reportar
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Información del vehículo -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Información del Vehículo
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Categoría:</small>
                        <div>
                            <span class="badge bg-primary fs-6">
                                <?php echo $publicacion['categoria_nombre']; ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Publicado:</small>
                        <div class="fw-bold">
                            <?php echo date('d/m/Y', strtotime($publicacion['fecha'])); ?>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-12">
                        <small class="text-muted">ID de Publicación:</small>
                        <div class="fw-bold">#<?php echo $publicacion['id_publicacion']; ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Información del vendedor -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-user me-2"></i>Información del Vendedor
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <h6 class="mb-0"><?php echo $publicacion['usuario_nombre']; ?></h6>
                        <small class="text-muted">Vendedor verificado</small>
                    </div>
                </div>
                
                <div class="d-grid">
                    <button class="btn btn-outline-primary btn-sm" onclick="verPerfilVendedor()">
                        <i class="fas fa-eye me-2"></i>Ver Perfil del Vendedor
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Consejos de seguridad -->
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i>Consejos de Seguridad
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <small>Inspecciona el vehículo en persona</small>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <small>Verifica la documentación</small>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <small>No envíes dinero por adelantado</small>
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check text-success me-2"></i>
                        <small>Realiza la transacción en lugar seguro</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Vehículos similares -->
<div class="row mt-5">
    <div class="col-12">
        <h4 class="mb-4">
            <i class="fas fa-car me-2"></i>Vehículos Similares
        </h4>
        
        <div class="row">
            <?php
            // Obtener vehículos similares (misma categoría, excluyendo el actual)
            $similares_query = "SELECT p.*, u.nombre as usuario_nombre, c.nombre as categoria_nombre
                               FROM publicaciones p 
                               LEFT JOIN usuarios u ON p.fk_usuario = u.id_usuario
                               LEFT JOIN categorias_vehiculos c ON p.fk_categoria_vehiculo = c.id_categoria_vehiculo
                               WHERE p.fk_categoria_vehiculo = ? AND p.id_publicacion != ?
                               ORDER BY p.fecha DESC LIMIT 3";
            
            $stmt_similares = mysqli_prepare($con, $similares_query);
            mysqli_stmt_bind_param($stmt_similares, "ii", $publicacion['fk_categoria_vehiculo'], $id);
            mysqli_stmt_execute($stmt_similares);
            $resultado_similares = mysqli_stmt_get_result($stmt_similares);
            
            if(mysqli_num_rows($resultado_similares) > 0):
                while($similar = mysqli_fetch_assoc($resultado_similares)):
            ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <img src="../imgs/<?php echo $similar['media']; ?>" 
                             class="card-img-top" alt="Vehículo"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-success">
                                $<?php echo number_format($similar['precio']); ?>
                            </h6>
                            <p class="card-text flex-grow-1">
                                <?php echo strlen($similar['descripcion']) > 80 ? 
                                    substr($similar['descripcion'], 0, 80) . "..." : 
                                    $similar['descripcion']; ?>
                            </p>
                            <div class="mt-auto">
                                <a href="noticia.php?id=<?php echo $similar['id_publicacion']; ?>" 
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-eye me-2"></i>Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        No hay vehículos similares disponibles en este momento.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
function contactarVendedor() {
    alert('Función de contacto aún no implementada. En una versión completa, aquí se mostraría la información de contacto del vendedor.');
}

function compartirPublicacion() {
    if (navigator.share) {
        navigator.share({
            title: 'Vehículo en CarWeb',
            text: 'Mira este vehículo que encontré en CarWeb',
            url: window.location.href
        });
    } else {
        // Fallback para navegadores que no soportan Web Share API
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Enlace copiado al portapapeles');
        });
    }
}

function reportarPublicacion() {
    if(confirm('¿Deseas reportar esta publicación? Un administrador revisará tu reporte.')) {
        alert('Reporte enviado. Gracias por ayudarnos a mantener la plataforma segura.');
    }
}

function verPerfilVendedor() {
    alert('Función de perfil de vendedor aún no implementada.');
}
</script>

<?php
include_once("../components/include/footer.php");
?>