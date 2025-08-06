<?php 
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../../components/conf/conf.php");

// Habilitar reporte de errores para debug (comentado para producción)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Verificar que el usuario esté logueado
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../../pages/registro.php?reg=required");
    exit();
}

// Verificar que el usuario NO sea administrador
if(isset($_SESSION['fk_tipo_usuario']) && $_SESSION['fk_tipo_usuario'] == 1) {
    header("Location: ../../admin/index.php?error=acceso_denegado");
    exit();
}

// Verificar conexión a la base de datos
if($con == NULL) {
    header("Location: nueva_publicacion.php?error=conexion");
    exit();
}

// Verificar que se enviaron todos los datos requeridos
if(!isset($_POST['precio']) || !isset($_POST['descripcion']) || 
   !isset($_FILES['media']) || !isset($_POST['categoria'])) {
    header("Location: nueva_publicacion.php?error=datos_incompletos");
    exit();
}

// Limpiar y validar datos
$precio = mysqli_real_escape_string($con, str_replace(',', '', trim($_POST['precio'])));
$descripcion = mysqli_real_escape_string($con, trim($_POST['descripcion']));
$categoria = mysqli_real_escape_string($con, trim($_POST['categoria']));
$usuario = $_SESSION['id_usuario'];

// Datos adicionales opcionales
$año = isset($_POST['año']) ? mysqli_real_escape_string($con, $_POST['año']) : null;
$kilometraje = isset($_POST['kilometraje']) ? mysqli_real_escape_string($con, $_POST['kilometraje']) : null;
$combustible = isset($_POST['combustible']) ? mysqli_real_escape_string($con, $_POST['combustible']) : null;
$transmision = isset($_POST['transmision']) ? mysqli_real_escape_string($con, $_POST['transmision']) : null;
$color = isset($_POST['color']) ? mysqli_real_escape_string($con, $_POST['color']) : null;

// Validaciones básicas
if(empty($precio) || $precio <= 0) {
    header("Location: nueva_publicacion.php?error=precio_invalido");
    exit();
}

if(empty($descripcion) || strlen($descripcion) < 20) {
    header("Location: nueva_publicacion.php?error=descripcion_corta");
    exit();
}

if(empty($categoria)) {
    header("Location: nueva_publicacion.php?error=categoria_requerida");
    exit();
}

// Validar archivo de imagen
if(!isset($_FILES['media']['tmp_name']) || empty($_FILES['media']['tmp_name'])) {
    header("Location: nueva_publicacion.php?error=imagen_requerida");
    exit();
}

$archivo = $_FILES['media'];
$temporal = $archivo['tmp_name'];
$nombre_original = $archivo['name'];
$tamaño = $archivo['size'];
$tipo = $archivo['type'];

// Validar tipo de archivo
$tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
if(!in_array($tipo, $tipos_permitidos)) {
    header("Location: nueva_publicacion.php?error=tipo_archivo_invalido");
    exit();
}

// Validar tamaño (5MB máximo)
if($tamaño > 5 * 1024 * 1024) {
    header("Location: nueva_publicacion.php?error=archivo_muy_grande");
    exit();
}

// Generar nombre único para la imagen
$extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
$nombre_imagen = time() . '_' . uniqid() . '.' . strtolower($extension);
$ruta_destino = "../../imgs/" . $nombre_imagen;

// Crear directorio si no existe
if(!is_dir("../../imgs/")) {
    mkdir("../../imgs/", 0755, true);
}

// Mover archivo subido
if(!move_uploaded_file($temporal, $ruta_destino)) {
    header("Location: nueva_publicacion.php?error=error_subida");
    exit();
}

// Optimizar imagen (opcional - requiere GD)
if(extension_loaded('gd')) {
    try {
        $info_imagen = getimagesize($ruta_destino);
        if($info_imagen) {
            // Redimensionar si es muy grande
            $ancho_max = 1200;
            $alto_max = 800;
            
            if($info_imagen[0] > $ancho_max || $info_imagen[1] > $alto_max) {
                // Código para redimensionar la imagen
                // (se puede implementar una función de redimensionamiento)
            }
        }
    } catch(Exception $e) {
        // Log del error pero continuar con la publicación
        error_log("Error al procesar imagen: " . $e->getMessage());
    }
}

// Preparar consulta SQL usando prepared statements
$consulta = "INSERT INTO publicaciones (descripcion, media, fecha, precio, fk_categoria_vehiculo, fk_usuario) 
             VALUES (?, ?, NOW(), ?, ?, ?)";

$stmt = mysqli_prepare($con, $consulta);
if(!$stmt) {
    header("Location: nueva_publicacion.php?error=error_base_datos");
    exit();
}

mysqli_stmt_bind_param($stmt, "ssiii", $descripcion, $nombre_imagen, $precio, $categoria, $usuario);

if(mysqli_stmt_execute($stmt)) {
    $publicacion_id = mysqli_insert_id($con);
    
    // Si hay datos adicionales, insertar en tabla de detalles (opcional)
    if($año || $kilometraje || $combustible || $transmision || $color) {
        // Crear tabla de detalles si no existe o insertar datos adicionales
        // (esto es opcional y requeriría una tabla adicional)
    }
    
    // Registro de actividad (opcional)
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) 
                  VALUES (?, 'crear_publicacion', ?, NOW())";
    // Comentar si no existe la tabla logs_actividad
    // $log_stmt = mysqli_prepare($con, $log_query);
    // mysqli_stmt_bind_param($log_stmt, "is", $usuario, "Nueva publicación ID: " . $publicacion_id);
    // mysqli_stmt_execute($log_stmt);
    
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    
    // Redirigir con éxito
    header("Location: ../panel.php?publicacion=success&id=" . $publicacion_id);
    exit();
    
} else {
    // Error al insertar en la base de datos
    // Eliminar imagen subida ya que falló la inserción
    if(file_exists($ruta_destino)) {
        unlink($ruta_destino);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    
    header("Location: nueva_publicacion.php?error=error_insercion");
    exit();
}
?>