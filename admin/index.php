<?php 
$page_title = "Panel de Administración - CarWeb";
require_once("../components/conf/conf.php");
require_once("../components/security/admin.php");
include_once("../components/include/header.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../pages/registro.php?error=acceso_denegado");
    exit();
}

// Obtener estadísticas para el dashboard
$stats_queries = [
    'total_publicaciones' => 'SELECT COUNT(*) as total FROM publicaciones',
    'total_usuarios' => 'SELECT COUNT(*) as total FROM usuarios WHERE fk_tipo_usuario = 2',
    'total_categorias' => 'SELECT COUNT(*) as total FROM categorias_vehiculos',
    'publicaciones_hoy' => 'SELECT COUNT(*) as total FROM publicaciones WHERE DATE(fecha) = CURDATE()'
];

$stats = [];
foreach($stats_queries as $key => $query) {
    $result = mysqli_query($con, $query);
    $stats[$key] = mysqli_fetch_assoc($result)['total'];
}
?>

<!-- Mensajes de éxito/error -->
<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <?php
        switch($_GET['success']) {
            case 'categoria_creada': echo 'Categoría creada exitosamente'; break;
            case 'categoria_eliminada': echo 'Categoría eliminada exitosamente'; break;
            case 'publicacion_eliminada': echo 'Publicación eliminada exitosamente'; break;
            case 'publicacion_creada': echo 'Publicación creada exitosamente'; break;
            case 'usuario_eliminado': echo 'Usuario eliminado exitosamente'; break;
            default: echo 'Operación completada exitosamente';
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?php
        switch($_GET['error']) {
            case 'categoria_en_uso': echo 'No se puede eliminar la categoría porque tiene publicaciones asociadas'; break;
            case 'publicacion_no_encontrada': echo 'Publicación no encontrada'; break;
            case 'acceso_denegado': echo 'Acceso denegado'; break;
            default: echo 'Ha ocurrido un error';
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Header del panel de administración -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="card-title mb-1">
                            <i class="fas fa-cogs me-2"></i>Panel de Administración
                        </h2>
                        <p class="card-text mb-0">
                            Gestión completa del sistema CarWeb
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="text-white-50">
                            <i class="fas fa-user-shield me-1"></i>
                            Administrador: <?php echo $_SESSION['nombre']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas del sistema -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body text-center">
                <i class="fas fa-car fa-2x mb-3"></i>
                <h3><?php echo $stats['total_publicaciones']; ?></h3>
                <p class="mb-0">Total Publicaciones</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-3"></i>
                <h3><?php echo $stats['total_usuarios']; ?></h3>
                <p class="mb-0">Usuarios Activos</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body text-center">
                <i class="fas fa-tags fa-2x mb-3"></i>
                <h3><?php echo $stats['total_categorias']; ?></h3>
                <p class="mb-0">Categorías</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body text-center">
                <i class="fas fa-calendar-day fa-2x mb-3"></i>
                <h3><?php echo $stats['publicaciones_hoy']; ?></h3>
                <p class="mb-0">Publicaciones Hoy</p>
            </div>
        </div>
    </div>
</div>

<!-- Navegación por pestañas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="adminTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="publicaciones-tab" data-bs-toggle="tab" 
                                data-bs-target="#publicaciones" type="button" role="tab">
                            <i class="fas fa-car me-2"></i>Gestionar Publicaciones
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="categorias-tab" data-bs-toggle="tab" 
                                data-bs-target="#categorias" type="button" role="tab">
                            <i class="fas fa-tags me-2"></i>Gestionar Categorías
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="usuarios-tab" data-bs-toggle="tab" 
                                data-bs-target="#usuarios" type="button" role="tab">
                            <i class="fas fa-users me-2"></i>Gestionar Usuarios
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="adminTabsContent">
                    
                    <!-- Tab: Gestionar Publicaciones -->
                    <div class="tab-pane fade show active" id="publicaciones" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">
                                <i class="fas fa-car me-2"></i>Gestión de Publicaciones
                            </h5>
                            <a href="alta/alta_publicacion.php" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i>Nueva Publicación
                            </a>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Imagen</th>
                                        <th>Descripción</th>
                                        <th>Precio</th>
                                        <th>Usuario</th>
                                        <th>Categoría</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $pub_query = "SELECT p.*, u.nombre as usuario_nombre, u.mail, 
                                                         c.nombre as categoria_nombre
                                                  FROM publicaciones p 
                                                  LEFT JOIN usuarios u ON p.fk_usuario = u.id_usuario
                                                  LEFT JOIN categorias_vehiculos c ON p.fk_categoria_vehiculo = c.id_categoria_vehiculo
                                                  ORDER BY p.fecha DESC";
                                    $pub_result = mysqli_query($con, $pub_query);
                                    
                                    while($pub = mysqli_fetch_assoc($pub_result)):
                                    ?>
                                    <tr>
                                        <td><?php echo $pub['id_publicacion']; ?></td>
                                        <td>
                                            <img src="../imgs/<?php echo $pub['media']; ?>" 
                                                 alt="Vehículo" class="img-thumbnail" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <div style="max-width: 200px;">
                                                <?php echo strlen($pub['descripcion']) > 60 ? 
                                                    substr($pub['descripcion'], 0, 60) . "..." : 
                                                    $pub['descripcion']; ?>
                                            </div>
                                        </td>
                                        <td class="text-success fw-bold">
                                            $<?php echo number_format($pub['precio']); ?>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo $pub['usuario_nombre']; ?></strong><br>
                                                <small class="text-muted"><?php echo $pub['mail']; ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo $pub['categoria_nombre']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small><?php echo date('d/m/Y', strtotime($pub['fecha'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="../pages/noticia.php?id=<?php echo $pub['id_publicacion']; ?>" 
                                                   class="btn btn-outline-info" title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="eliminarPublicacion(<?php echo $pub['id_publicacion']; ?>)" 
                                                        title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Tab: Gestionar Categorías -->
                    <div class="tab-pane fade" id="categorias" role="tabpanel">
                        <h5 class="mb-4">
                            <i class="fas fa-tags me-2"></i>Gestión de Categorías
                        </h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-plus me-2"></i>Crear Nueva Categoría
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <form action="alta/alta_cat.php" method="post">
                                            <div class="mb-3">
                                                <label for="categoria" class="form-label">Nombre de la Categoría</label>
                                                <input type="text" class="form-control" id="categoria" 
                                                       name="categoria" required maxlength="45"
                                                       placeholder="Ej: CAMIONES, MOTOS DEPORTIVAS">
                                            </div>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-plus me-2"></i>Crear Categoría
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="fas fa-list me-2"></i>Categorías Existentes
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Categoría</th>
                                                        <th>Publicaciones</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $cat_query = "SELECT c.*, COUNT(p.id_publicacion) as total_publicaciones
                                                                  FROM categorias_vehiculos c
                                                                  LEFT JOIN publicaciones p ON c.id_categoria_vehiculo = p.fk_categoria_vehiculo
                                                                  GROUP BY c.id_categoria_vehiculo
                                                                  ORDER BY c.nombre";
                                                    $cat_result = mysqli_query($con, $cat_query);
                                                    
                                                    while($cat = mysqli_fetch_assoc($cat_result)):
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $cat['nombre']; ?></td>
                                                        <td>
                                                            <span class="badge bg-info">
                                                                <?php echo $cat['total_publicaciones']; ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <a href="modi/mod_cat.php?id=<?php echo $cat['id_categoria_vehiculo']; ?>" 
                                                                   class="btn btn-outline-warning" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <?php if($cat['total_publicaciones'] == 0): ?>
                                                                <button type="button" class="btn btn-outline-danger" 
                                                                        onclick="eliminarCategoria(<?php echo $cat['id_categoria_vehiculo']; ?>)" 
                                                                        title="Eliminar">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                                <?php else: ?>
                                                                <button type="button" class="btn btn-outline-secondary" 
                                                                        disabled title="No se puede eliminar (tiene publicaciones)">
                                                                    <i class="fas fa-ban"></i>
                                                                </button>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tab: Gestionar Usuarios -->
                    <div class="tab-pane fade" id="usuarios" role="tabpanel">
                        <h5 class="mb-4">
                            <i class="fas fa-users me-2"></i>Gestión de Usuarios
                        </h5>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th>Publicaciones</th>
                                        <th>Registro</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $users_query = "SELECT u.*, t.rol, COUNT(p.id_publicacion) as total_publicaciones
                                                   FROM usuarios u 
                                                   LEFT JOIN tipos_usuarios t ON u.fk_tipo_usuario = t.id_tipo_usuario
                                                   LEFT JOIN publicaciones p ON u.id_usuario = p.fk_usuario
                                                   GROUP BY u.id_usuario
                                                   ORDER BY u.id_usuario DESC";
                                    $users_result = mysqli_query($con, $users_query);
                                    
                                    while($user = mysqli_fetch_assoc($users_result)):
                                    ?>
                                    <tr>
                                        <td><?php echo $user['id_usuario']; ?></td>
                                        <td><?php echo $user['nombre']; ?></td>
                                        <td><?php echo $user['mail']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $user['rol'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                                <?php echo $user['rol']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo $user['total_publicaciones']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">Usuario #<?php echo $user['id_usuario']; ?></small>
                                        </td>
                                        <td>
                                            <?php if($user['id_usuario'] != $_SESSION['id_usuario']): ?>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-warning" 
                                                            onclick="cambiarRol(<?php echo $user['id_usuario']; ?>)" 
                                                            title="Cambiar Rol">
                                                        <i class="fas fa-user-cog"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="eliminarUsuario(<?php echo $user['id_usuario']; ?>)" 
                                                            title="Eliminar Usuario">
                                                        <i class="fas fa-user-minus"></i>
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-success">Tu cuenta</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
function eliminarPublicacion(id) {
    if(confirm('¿Estás seguro de que deseas eliminar esta publicación? Esta acción no se puede deshacer.')) {
        window.location.href = 'acciones/eliminar_publicacion.php?id=' + id;
    }
}

function eliminarCategoria(id) {
    if(confirm('¿Estás seguro de que deseas eliminar esta categoría?')) {
        window.location.href = 'baja/eliminar_cat.php?id=' + id;
    }
}

function eliminarUsuario(id) {
    if(confirm('¿Estás seguro de que deseas eliminar este usuario? Se eliminarán también todas sus publicaciones.')) {
        window.location.href = 'acciones/eliminar_usuario.php?id=' + id;
    }
}

function cambiarRol(id) {
    if(confirm('¿Deseas cambiar el rol de este usuario?')) {
        window.location.href = 'acciones/cambiar_rol.php?id=' + id;
    }
}
</script>

<?php
include_once("../components/include/footer.php");
?>