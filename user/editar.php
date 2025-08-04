<?php 
$page_title = "Editar Publicación - CarWeb";
require_once("../components/conf/conf.php");
include_once("../components/include/header.php");

// Verificar que el usuario esté logueado
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../pages/registro.php?reg=required");
    exit();
}

// Verificar que se haya enviado un ID
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: panel.php");
    exit();
}

$publicacion_id = $_GET['id'];
$user_id = $_SESSION['id_usuario'];

// Verificar que la publicación pertenezca al usuario
$check_query = "SELECT * FROM publicaciones WHERE id_publicacion = ? AND fk_usuario = ?";
$stmt_check = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($stmt_check, "ii", $publicacion_id, $user_id);
mysqli_stmt_execute($stmt_check);
$check_result = mysqli_stmt_get_result($stmt_check);

if(mysqli_num_rows($check_result) == 0) {
    header("Location: panel.php?error=noautorizado");
    exit();
}

$publicacion = mysqli_fetch_assoc($check_result);

// Procesar formulario si se envió
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descripcion = trim($_POST['descripcion']);
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $imagen_actual = $publicacion['media'];
    $nueva_imagen = $imagen_actual; // Por defecto mantener la imagen actual
    
    // Validaciones
    if(empty($descripcion) || empty($precio) || empty($categoria)) {
        $error = "Todos los campos son obligatorios";
    } else {
        // Procesar nueva imagen si se subió
        if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = $_FILES['imagen']['type'];
            
            if(in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                $nueva_imagen = time() . '.' . $file_extension;
                $upload_path = '../imgs/' . $nueva_imagen;
                
                if(move_uploaded_file($_FILES['imagen']['tmp_name'], $upload_path)) {
                    // Eliminar imagen anterior si es diferente
                    if($imagen_actual != $nueva_imagen && file_exists('../imgs/' . $imagen_actual)) {
                        unlink('../imgs/' . $imagen_actual);
                    }
                } else {
                    $error = "Error al subir la nueva imagen";
                }
            } else {
                $error = "Tipo de archivo no permitido. Use JPG, PNG o GIF";
            }
        }
        
        // Actualizar en base de datos si no hay errores
        if(!isset($error)) {
            $update_query = "UPDATE publicaciones SET descripcion = ?, precio = ?, media = ?, fk_categoria_vehiculo = ? WHERE id_publicacion = ?";
            $stmt_update = mysqli_prepare($con, $update_query);
            mysqli_stmt_bind_param($stmt_update, "sdisi", $descripcion, $precio, $nueva_imagen, $categoria, $publicacion_id);
            
            if(mysqli_stmt_execute($stmt_update)) {
                header("Location: panel.php?editado=ok");
                exit();
            } else {
                $error = "Error al actualizar la publicación";
            }
        }
    }
}

// Obtener categorías
$categorias_query = "SELECT * FROM categorias_vehiculos ORDER BY nombre";
$categorias_result = mysqli_query($con, $categorias_query);
?>

<!-- Mostrar errores -->
<?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Editar Publicación
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Imagen actual -->
                    <div class="mb-3">
                        <label class="form-label">Imagen Actual</label>
                        <div class="mb-2">
                            <img src="../imgs/<?php echo $publicacion['media']; ?>" 
                                 alt="Imagen actual" class="img-thumbnail" 
                                 style="max-width: 200px; max-height: 200px;">
                        </div>
                    </div>
                    
                    <!-- Nueva imagen (opcional) -->
                    <div class="mb-3">
                        <label for="imagen" class="form-label">
                            <i class="fas fa-image me-2"></i>Nueva Imagen (opcional)
                        </label>
                        <input type="file" class="form-control" id="imagen" name="imagen" 
                               accept="image/*">
                        <small class="form-text text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 5MB.</small>
                    </div>
                    
                    <!-- Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Descripción *
                        </label>
                        <textarea class="form-control" id="descripcion" name="descripcion" 
                                  rows="4" required><?php echo htmlspecialchars($publicacion['descripcion']); ?></textarea>
                    </div>
                    
                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">
                            <i class="fas fa-dollar-sign me-2"></i>Precio *
                        </label>
                        <input type="number" class="form-control" id="precio" name="precio" 
                               min="0" step="0.01" value="<?php echo $publicacion['precio']; ?>" required>
                    </div>
                    
                    <!-- Categoría -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">
                            <i class="fas fa-tags me-2"></i>Categoría *
                        </label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="">Seleccionar categoría...</option>
                            <?php while($cat = mysqli_fetch_assoc($categorias_result)): ?>
                                <option value="<?php echo $cat['id_categoria_vehiculo']; ?>"
                                        <?php echo ($cat['id_categoria_vehiculo'] == $publicacion['fk_categoria_vehiculo']) ? 'selected' : ''; ?>>
                                    <?php echo $cat['nombre']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <!-- Botones -->
                    <div class="d-flex justify-content-between">
                        <a href="panel.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include_once("../components/include/footer.php");
?>
