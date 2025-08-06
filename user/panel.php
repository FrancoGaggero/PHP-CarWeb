<?php 
$page_title = "Panel de Usuario - CarWeb";
require_once("../components/conf/conf.php");
include_once("../components/include/header.php");

// Verificar que el usuario esté logueado
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../pages/registro.php?reg=required");
    exit();
}

// Si es administrador, redirigir al panel de admin
if(isset($_SESSION['fk_tipo_usuario']) && $_SESSION['fk_tipo_usuario'] == 1) {
    header("Location: ../admin/index.php");
    exit();
}

// Obtener información del usuario
$user_id = $_SESSION['id_usuario'];
$user_query = "SELECT u.*, t.rol FROM usuarios u 
               JOIN tipos_usuarios t ON u.fk_tipo_usuario = t.id_tipo_usuario 
               WHERE u.id_usuario = ?";
$stmt = mysqli_prepare($con, $user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user_data = mysqli_fetch_assoc($user_result);

// Obtener estadísticas del usuario
$stats_query = "SELECT COUNT(*) as total_publicaciones FROM publicaciones WHERE fk_usuario = ?";
$stmt_stats = mysqli_prepare($con, $stats_query);
mysqli_stmt_bind_param($stmt_stats, "i", $user_id);
mysqli_stmt_execute($stmt_stats);
$stats_result = mysqli_stmt_get_result($stmt_stats);
$user_stats = mysqli_fetch_assoc($stats_result);
?>

<!-- Mensajes de bienvenida y alertas -->
<?php if(isset($_GET['login'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        ¡Bienvenido de vuelta, <?php echo $user_data['nombre']; ?>!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['publicacion'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        ¡Publicación creada exitosamente!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['editado'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        ¡Publicación editada exitosamente!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['eliminado'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        ¡Publicación eliminada exitosamente!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?php 
        switch($_GET['error']) {
            case 'noautorizado':
                echo "No tienes permisos para realizar esta acción.";
                break;
            case 'eliminar':
                echo "Error al eliminar la publicación.";
                break;
            default:
                echo "Ha ocurrido un error.";
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Header del panel -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="card-title mb-1">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Panel de Usuario
                        </h2>
                        <p class="card-text mb-0">
                            Bienvenido, <strong><?php echo $user_data['nombre']; ?></strong>
                            <span class="badge bg-light text-primary ms-2"><?php echo $user_data['rol']; ?></span>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="text-white-50">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo date('d/m/Y H:i'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas del usuario -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-car fa-2x text-primary mb-3"></i>
                <h4 class="text-primary"><?php echo $user_stats['total_publicaciones']; ?></h4>
                <p class="card-text">Publicaciones Activas</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-eye fa-2x text-success mb-3"></i>
                <h4 class="text-success">0</h4>
                <p class="card-text">Visualizaciones</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-heart fa-2x text-danger mb-3"></i>
                <h4 class="text-danger">0</h4>
                <p class="card-text">Favoritos</p>
            </div>
        </div>
    </div>
</div>

<!-- Acciones rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="alta/nueva_publicacion.php" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-plus me-2"></i>Nueva Publicación
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="#mis-publicaciones" class="btn btn-outline-secondary btn-lg w-100">
                            <i class="fas fa-list me-2"></i>Ver Mis Publicaciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mis publicaciones -->
<div class="row" id="mis-publicaciones">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-car me-2"></i>Mis Publicaciones
                </h5>
                <a href="alta/nueva_publicacion.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Nueva
                </a>
            </div>
            <div class="card-body">
                <?php
                $publicaciones_query = "SELECT p.*, c.nombre as categoria_nombre 
                                       FROM publicaciones p 
                                       LEFT JOIN categorias_vehiculos c ON p.fk_categoria_vehiculo = c.id_categoria_vehiculo 
                                       WHERE p.fk_usuario = ? 
                                       ORDER BY p.fecha DESC";
                $stmt_pub = mysqli_prepare($con, $publicaciones_query);
                mysqli_stmt_bind_param($stmt_pub, "i", $user_id);
                mysqli_stmt_execute($stmt_pub);
                $publicaciones_result = mysqli_stmt_get_result($stmt_pub);
                
                if(mysqli_num_rows($publicaciones_result) > 0):
                ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Imagen</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                                    <th>Categoría</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($pub = mysqli_fetch_assoc($publicaciones_result)): ?>
                                <tr>
                                    <td>
                                        <img src="../imgs/<?php echo $pub['media']; ?>" 
                                             alt="Vehículo" class="img-thumbnail" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div style="max-width: 200px;">
                                            <?php echo strlen($pub['descripcion']) > 50 ? 
                                                substr($pub['descripcion'], 0, 50) . "..." : 
                                                $pub['descripcion']; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            $<?php echo number_format($pub['precio']); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo $pub['categoria_nombre']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($pub['fecha'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="../pages/noticia.php?id=<?php echo $pub['id_publicacion']; ?>" 
                                               class="btn btn-outline-primary" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="editar.php?id=<?php echo $pub['id_publicacion']; ?>" 
                                               class="btn btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="eliminar.php?id=<?php echo $pub['id_publicacion']; ?>" 
                                               class="btn btn-outline-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-car fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No tienes publicaciones aún</h5>
                        <p class="text-muted">¡Crea tu primera publicación y comienza a vender!</p>
                        <a href="alta/nueva_publicacion.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Crear Primera Publicación
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include_once("../components/include/footer.php");
?>



