<?php 
$page_title = "Editar Categoría - Admin - CarWeb";
require_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");
include_once("../../components/include/header.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}

// Verificar que se envió el ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php?error=categoria_no_encontrada");
    exit();
}

$id_categoria = intval($_GET['id']);

// Obtener datos de la categoría
$consulta = "SELECT * FROM categorias_vehiculos WHERE id_categoria_vehiculo = ?";
$stmt = mysqli_prepare($con, $consulta);
mysqli_stmt_bind_param($stmt, "i", $id_categoria);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($resultado) == 0) {
    header("Location: ../index.php?error=categoria_no_encontrada");
    exit();
}

$categoria = mysqli_fetch_assoc($resultado);
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark text-center">
                    <h3 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Editar Categoría
                    </h3>
                </div>
                <div class="card-body p-4">
                    <!-- Mostrar errores si existen -->
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php
                            switch($_GET['error']) {
                                case 'categoria_vacia': echo 'El nombre de la categoría no puede estar vacío'; break;
                                case 'categoria_existe': echo 'Ya existe una categoría con ese nombre'; break;
                                case 'categoria_longitud': echo 'El nombre debe tener entre 2 y 45 caracteres'; break;
                                default: echo 'Ha ocurrido un error. Intenta nuevamente';
                            }
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="mod_cat_ok.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $categoria['id_categoria_vehiculo']; ?>">
                        
                        <div class="mb-4">
                            <label for="categoria" class="form-label">
                                <i class="fas fa-tag me-2"></i>Nombre de la Categoría *
                            </label>
                            <input type="text" class="form-control" id="categoria" name="categoria" 
                                   required maxlength="45" minlength="2"
                                   value="<?php echo htmlspecialchars($categoria['nombre']); ?>"
                                   placeholder="Ej: AUTOS DEPORTIVOS">
                            <div class="form-text">Entre 2 y 45 caracteres. Se convertirá automáticamente a mayúsculas.</div>
                        </div>
                        
                        <!-- Información adicional -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>ID de Categoría:</strong> <?php echo $categoria['id_categoria_vehiculo']; ?>
                        </div>
                        
                        <!-- Botones de acción -->
                        <div class="d-flex justify-content-between">
                            <a href="../index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Volver al Panel
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once("../../components/include/footer.php"); ?>