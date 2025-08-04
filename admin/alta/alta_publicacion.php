<?php 
$page_title = "Nueva Publicación - Admin - CarWeb";
require_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");
include_once("../../components/include/header.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Nueva Publicación - Panel Admin
                    </h3>
                </div>
                <div class="card-body p-4">
                    <!-- Mostrar errores si existen -->
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php
                            switch($_GET['error']) {
                                case 'datos_incompletos': echo 'Por favor completa todos los campos requeridos'; break;
                                case 'precio_invalido': echo 'El precio debe ser un número válido mayor a 0'; break;
                                case 'descripcion_corta': echo 'La descripción debe tener al menos 20 caracteres'; break;
                                case 'categoria_requerida': echo 'Debes seleccionar una categoría'; break;
                                case 'imagen_requerida': echo 'Debes subir una imagen del vehículo'; break;
                                case 'tipo_archivo_invalido': echo 'Solo se permiten archivos de imagen (JPG, PNG, GIF)'; break;
                                case 'archivo_muy_grande': echo 'El archivo es muy grande. Máximo 5MB'; break;
                                case 'error_subida': echo 'Error al subir la imagen. Intenta nuevamente'; break;
                                case 'error_base_datos': echo 'Error en la base de datos. Contacta al administrador'; break;
                                case 'error_insercion': echo 'Error al crear la publicación. Intenta nuevamente'; break;
                                default: echo 'Ha ocurrido un error. Intenta nuevamente';
                            }
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="procesar_alta_publicacion.php" method="post" enctype="multipart/form-data" id="publicacionForm">
                        <!-- Información básica -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-success mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Información Básica
                                </h5>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="precio" class="form-label">
                                    <i class="fas fa-dollar-sign me-2"></i>Precio (USD) *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio" name="precio" 
                                           required min="1" step="1" placeholder="50000" 
                                           value="<?php echo isset($_GET['precio']) ? htmlspecialchars($_GET['precio']) : ''; ?>">
                                </div>
                                <div class="form-text">Ingresa el precio en dólares estadounidenses</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="categoria" class="form-label">
                                    <i class="fas fa-tags me-2"></i>Categoría *
                                </label>
                                <select class="form-select" id="categoria" name="categoria" required>
                                    <option value="">Selecciona una categoría</option>
                                    <?php
                                    $consulta = "SELECT * FROM categorias_vehiculos ORDER BY nombre";
                                    $resultado = mysqli_query($con, $consulta);
                                    while($categoria = mysqli_fetch_array($resultado)) {
                                        $selected = (isset($_GET['categoria']) && $_GET['categoria'] == $categoria['id_categoria_vehiculo']) ? 'selected' : '';
                                        echo "<option value='{$categoria['id_categoria_vehiculo']}' {$selected}>{$categoria['nombre']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="descripcion" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Descripción del Vehículo *
                            </label>
                            <textarea class="form-control" id="descripcion" name="descripcion" 
                                      rows="5" required minlength="20" maxlength="1000"
                                      placeholder="Describe detalladamente el vehículo: marca, modelo, año, color, estado, características especiales, etc."><?php echo isset($_GET['descripcion']) ? htmlspecialchars($_GET['descripcion']) : ''; ?></textarea>
                            <div class="form-text">
                                Mínimo 20 caracteres, máximo 1000. 
                                <span id="charCount">0</span>/1000 caracteres
                            </div>
                        </div>
                        
                        <!-- Usuario propietario (Admin puede asignar a cualquier usuario) -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="usuario" class="form-label">
                                    <i class="fas fa-user me-2"></i>Asignar a Usuario *
                                </label>
                                <select class="form-select" id="usuario" name="usuario" required>
                                    <option value="">Selecciona un usuario</option>
                                    <?php
                                    $consulta_usuarios = "SELECT id_usuario, nombre, mail FROM usuarios WHERE fk_tipo_usuario = 2 ORDER BY nombre";
                                    $resultado_usuarios = mysqli_query($con, $consulta_usuarios);
                                    while($usuario = mysqli_fetch_array($resultado_usuarios)) {
                                        $selected = (isset($_GET['usuario']) && $_GET['usuario'] == $usuario['id_usuario']) ? 'selected' : '';
                                        echo "<option value='{$usuario['id_usuario']}' {$selected}>{$usuario['nombre']} ({$usuario['mail']})</option>";
                                    }
                                    ?>
                                </select>
                                <div class="form-text">Como admin, puedes crear publicaciones para cualquier usuario</div>
                            </div>
                        </div>
                        
                        <!-- Imagen del vehículo -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-success mb-3">
                                    <i class="fas fa-camera me-2"></i>Imagen del Vehículo
                                </h5>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="media" class="form-label">
                                <i class="fas fa-upload me-2"></i>Subir Imagen *
                            </label>
                            <input type="file" class="form-control" id="media" name="media" 
                                   accept="image/jpeg,image/jpg,image/png,image/gif" required>
                            <div class="form-text">
                                Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 5MB
                            </div>
                            
                            <!-- Preview de la imagen -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" 
                                             style="max-height: 300px;">
                                        <p class="mt-2 text-muted">Vista previa de la imagen</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Botones de acción -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="../index.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Volver al Panel
                                    </a>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save me-2"></i>Crear Publicación
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Contador de caracteres para la descripción
document.getElementById('descripcion').addEventListener('input', function() {
    const count = this.value.length;
    document.getElementById('charCount').textContent = count;
    
    if(count < 20) {
        document.getElementById('charCount').style.color = 'red';
    } else if(count > 950) {
        document.getElementById('charCount').style.color = 'orange';
    } else {
        document.getElementById('charCount').style.color = 'green';
    }
});

// Preview de imagen
document.getElementById('media').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
        
        // Validar tamaño del archivo
        if (file.size > 5 * 1024 * 1024) {
            alert('El archivo es muy grande. Máximo 5MB permitido.');
            this.value = '';
            document.getElementById('imagePreview').style.display = 'none';
        }
    }
});

// Inicializar contador
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('descripcion');
    if(textarea.value) {
        const count = textarea.value.length;
        document.getElementById('charCount').textContent = count;
    }
});
</script>

<?php include_once("../../components/include/footer.php"); ?>
