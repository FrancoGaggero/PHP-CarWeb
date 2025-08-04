<?php 
session_start();
$page_title = "Nueva Publicación - CarWeb";
require_once("../../components/conf/conf.php");

// Verificar que el usuario esté logueado
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../../pages/registro.php?reg=required");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'CarWeb - Venta de Vehículos'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../asset/css/bootstrap.css">
    <link rel="stylesheet" href="../../asset/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="../../index.php">
                    <i class="fas fa-car me-2"></i>
                    <strong>CarWeb</strong>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="../../pages/inicio.php">
                                <i class="fas fa-home me-1"></i>Inicio
                            </a>
                        </li>
                        
                        <?php
                        // Mostrar categorías dinámicamente
                        $consulta = "SELECT * FROM categorias_vehiculos";
                        $resultado = mysqli_query($con, $consulta);
                        
                        while($categoria = mysqli_fetch_array($resultado)) {
                            echo "
                                <li class='nav-item'>
                                    <a class='nav-link' href='../../pages/categoria.php?id={$categoria['id_categoria_vehiculo']}'>
                                        <i class='fas fa-tag me-1'></i>{$categoria['nombre']}
                                    </a>
                                </li>
                            ";
                        }
                        ?>
                    </ul>
                    
                    <ul class="navbar-nav">
                        <?php if(!isset($_SESSION['id_usuario'])): ?>
                            <li class="nav-item">
                                <a href="../../pages/registro.php" class="nav-link">
                                    <i class="fas fa-user-plus me-1"></i>Registro
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../../components/security/login.php" class="nav-link">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                        <?php else: ?>
                            <!-- Usuario logueado -->
                            <li class="nav-item">
                                <a href="../panel.php" class="nav-link">
                                    <i class="fas fa-user me-1"></i> <?php echo $_SESSION['nombre']; ?>
                                    <?php if($_SESSION['fk_tipo_usuario'] == 1): ?>
                                        <span class="badge bg-primary ms-1">Admin</span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            
                            <?php if($_SESSION['fk_tipo_usuario'] == 1): ?>
                                <li class="nav-item">
                                    <a href="../../admin/index.php" class="nav-link">
                                        <i class="fas fa-cog me-1"></i>Admin
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <li class="nav-item">
                                <a href="../../components/security/logout.php" class="nav-link text-danger">
                                    <i class="fas fa-sign-out-alt me-1"></i>Salir
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="fade-in-up">
        <div class="container mt-4">
            <div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Nueva Publicación de Vehículo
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
                            case 'conexion': echo 'Error de conexión a la base de datos'; break;
                            default: echo 'Ha ocurrido un error. Intenta nuevamente';
                        }
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="alta.php" method="post" enctype="multipart/form-data" id="publicacionForm">
                    <!-- Información básica -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Información Básica
                            </h5>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="precio" class="form-label">
                                <i class="fas fa-dollar-sign me-2"></i>Precio (USD)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="precio" name="precio" 
                                       required min="1" step="1" placeholder="50000">
                            </div>
                            <div class="form-text">Ingresa el precio en dólares estadounidenses</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="categoria" class="form-label">
                                <i class="fas fa-tags me-2"></i>Categoría
                            </label>
                            <select class="form-select" id="categoria" name="categoria" required>
                                <option value="">Selecciona una categoría</option>
                                <?php
                                $consulta = "SELECT * FROM categorias_vehiculos ORDER BY nombre";
                                $resultado = mysqli_query($con, $consulta);
                                while($categoria = mysqli_fetch_array($resultado)) {
                                    echo "<option value='{$categoria['id_categoria_vehiculo']}'>{$categoria['nombre']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="descripcion" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Descripción del Vehículo
                        </label>
                        <textarea class="form-control" id="descripcion" name="descripcion" 
                                  rows="5" required minlength="20" maxlength="1000"
                                  placeholder="Describe detalladamente tu vehículo: marca, modelo, año, color, estado, características especiales, etc."></textarea>
                        <div class="form-text">
                            Mínimo 20 caracteres, máximo 1000. 
                            <span id="charCount">0</span>/1000 caracteres
                        </div>
                    </div>
                    
                    <!-- Imagen del vehículo -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-camera me-2"></i>Imagen del Vehículo
                            </h5>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="media" class="form-label">
                            <i class="fas fa-upload me-2"></i>Subir Imagen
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
                                    <p class="mt-2 text-muted">Vista previa de tu imagen</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información adicional -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-cog me-2"></i>Información Adicional
                            </h5>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="año" class="form-label">Año</label>
                            <input type="number" class="form-control" id="año" name="año" 
                                   min="1900" max="<?php echo date('Y') + 1; ?>" 
                                   placeholder="2020">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="kilometraje" class="form-label">Kilometraje</label>
                            <input type="number" class="form-control" id="kilometraje" name="kilometraje" 
                                   min="0" placeholder="50000">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="combustible" class="form-label">Combustible</label>
                            <select class="form-select" id="combustible" name="combustible">
                                <option value="">Seleccionar</option>
                                <option value="gasolina">Gasolina</option>
                                <option value="diesel">Diésel</option>
                                <option value="hibrido">Híbrido</option>
                                <option value="electrico">Eléctrico</option>
                                <option value="gas">Gas</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="transmision" class="form-label">Transmisión</label>
                            <select class="form-select" id="transmision" name="transmision">
                                <option value="">Seleccionar</option>
                                <option value="manual">Manual</option>
                                <option value="automatica">Automática</option>
                                <option value="cvt">CVT</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="color" class="form-label">Color</label>
                            <input type="text" class="form-control" id="color" name="color" 
                                   placeholder="Ej: Blanco, Negro, Azul">
                        </div>
                    </div>
                    
                    <!-- Términos y condiciones -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terminos" required>
                            <label class="form-check-label" for="terminos">
                                Acepto los <a href="#" class="text-decoration-none">términos y condiciones</a>
                                y confirmo que la información proporcionada es veraz
                            </label>
                        </div>
                    </div>
                    
                    <!-- Campo oculto para el usuario -->
                    <input type="hidden" name="usuario" value="<?php echo $_SESSION['id_usuario']; ?>">
                    
                    <!-- Botones -->
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <a href="../panel.php" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-arrow-left me-2"></i>Volver al Panel
                            </a>
                        </div>
                        <div class="col-md-6 mb-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-car me-2"></i>Publicar Vehículo
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tips para una buena publicación -->
    <div class="col-12 mt-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-lightbulb me-2 text-warning"></i>Tips para una publicación exitosa
                </h6>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <i class="fas fa-camera text-primary"></i>
                        <strong> Foto de calidad:</strong> Una imagen clara y bien iluminada atrae más compradores
                    </div>
                    <div class="col-md-4">
                        <i class="fas fa-edit text-success"></i>
                        <strong> Descripción completa:</strong> Incluye marca, modelo, año y características
                    </div>
                    <div class="col-md-4">
                        <i class="fas fa-dollar-sign text-info"></i>
                        <strong> Precio justo:</strong> Investiga precios similares en el mercado
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        </div>

<script>
// Contador de caracteres para la descripción
document.getElementById('descripcion').addEventListener('input', function() {
    const charCount = this.value.length;
    document.getElementById('charCount').textContent = charCount;
    
    if (charCount < 20) {
        document.getElementById('charCount').className = 'text-danger';
    } else if (charCount > 900) {
        document.getElementById('charCount').className = 'text-warning';
    } else {
        document.getElementById('charCount').className = 'text-success';
    }
});

// Preview de imagen
document.getElementById('media').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validar tamaño (5MB máximo)
        if (file.size > 5 * 1024 * 1024) {
            alert('El archivo es demasiado grande. Máximo 5MB permitido.');
            this.value = '';
            return;
        }
        
        // Validar tipo de archivo
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Tipo de archivo no permitido. Solo JPG, PNG y GIF.');
            this.value = '';
            return;
        }
        
        // Mostrar preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
    }
});

// Formatear precio mientras se escribe
document.getElementById('precio').addEventListener('input', function() {
    let value = this.value.replace(/\D/g, '');
    if (value) {
        // Solo mostrar formato con comas para display, pero mantener valor numérico
        let displayValue = parseInt(value).toLocaleString();
        this.setAttribute('data-raw-value', value);
        // No cambiar el valor del input para evitar problemas en el submit
    }
});

// Antes de enviar el formulario, asegurar que el precio esté en formato numérico
document.getElementById('publicacionForm').addEventListener('submit', function(e) {
    const precioInput = document.getElementById('precio');
    const precio = precioInput.value.replace(/[^\d]/g, ''); // Remover todo excepto dígitos
    
    // Actualizar el valor a solo números antes del envío
    precioInput.value = precio;
    
    const descripcion = document.getElementById('descripcion').value;
    const media = document.getElementById('media').files[0];
    const categoria = document.getElementById('categoria').value;
    const terminos = document.getElementById('terminos').checked;
    
    if (!terminos) {
        e.preventDefault();
        alert('Debes aceptar los términos y condiciones');
        return;
    }
    
    if (precio < 1 || precio === '') {
        e.preventDefault();
        alert('El precio debe ser mayor a 0');
        return;
    }
    
    if (descripcion.length < 20) {
        e.preventDefault();
        alert('La descripción debe tener al menos 20 caracteres');
        return;
    }
    
    if (!media) {
        e.preventDefault();
        alert('Debes subir una imagen del vehículo');
        return;
    }
    
    if (!categoria) {
        e.preventDefault();
        alert('Debes seleccionar una categoría');
        return;
    }
    
    // Mostrar loading
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Publicando...';
    submitBtn.disabled = true;
    
    // Si todo está bien, permitir el envío
    return true;
});
</script>

    </main>
    
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white mb-3">
                        <i class="fas fa-car me-2"></i>CarWeb
                    </h5>
                    <p class="text-light-gray">
                        Tu plataforma confiable para la compra y venta de vehículos. 
                        Conectamos compradores y vendedores de manera segura y eficiente.
                    </p>
                    <div class="social-links">
                        <a href="#" class="text-light-gray me-3">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-light-gray me-3">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-light-gray me-3">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-light-gray">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-white mb-3">Enlaces</h6>
                    <ul class="list-unstyled">
                        <li><a href="../../pages/inicio.php" class="text-light-gray">Inicio</a></li>
                        <li><a href="../../pages/registro.php" class="text-light-gray">Registro</a></li>
                        <li><a href="#" class="text-light-gray">Ayuda</a></li>
                        <li><a href="#" class="text-light-gray">Contacto</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="text-white mb-3">Categorías</h6>
                    <ul class="list-unstyled">
                        <?php
                        $footer_query = "SELECT * FROM categorias_vehiculos LIMIT 5";
                        $footer_result = mysqli_query($con, $footer_query);
                        while($cat = mysqli_fetch_array($footer_result)) {
                            echo "<li><a href='../../pages/categoria.php?id={$cat['id_categoria_vehiculo']}' class='text-light-gray'>{$cat['nombre']}</a></li>";
                        }
                        ?>
                    </ul>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h6 class="text-white mb-3">Contacto</h6>
                    <p class="text-light-gray">
                        <i class="fas fa-envelope me-2"></i>info@carweb.com
                    </p>
                    <p class="text-light-gray">
                        <i class="fas fa-phone me-2"></i>+1 234 567 8900
                    </p>
                    <p class="text-light-gray">
                        <i class="fas fa-map-marker-alt me-2"></i>Ciudad, País
                    </p>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: #495057;">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light-gray mb-0">
                        &copy; <?php echo date('Y'); ?> CarWeb. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-light-gray mb-0">
                        Hecho con <i class="fas fa-heart text-danger"></i> para conectar personas
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
