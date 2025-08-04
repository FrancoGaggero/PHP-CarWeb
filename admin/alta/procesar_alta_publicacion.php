<?php 
session_start();
require_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}

// Verificar conexión a la base de datos
if($con == NULL) {
    header("Location: alta_publicacion.php?error=conexion");
    exit();
}

// Verificar que se enviaron todos los datos requeridos
if(!isset($_POST['precio']) || !isset($_POST['descripcion']) || 
   !isset($_FILES['media']) || !isset($_POST['categoria']) || !isset($_POST['usuario'])) {
    header("Location: alta_publicacion.php?error=datos_incompletos");
    exit();
}

// Limpiar y validar datos
$precio = mysqli_real_escape_string($con, str_replace(',', '', trim($_POST['precio'])));
$descripcion = mysqli_real_escape_string($con, trim($_POST['descripcion']));
$categoria = mysqli_real_escape_string($con, trim($_POST['categoria']));
$usuario_propietario = mysqli_real_escape_string($con, trim($_POST['usuario']));

// Validaciones básicas
if(empty($precio) || $precio <= 0) {
    header("Location: alta_publicacion.php?error=precio_invalido&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
    exit();
}

if(empty($descripcion) || strlen($descripcion) < 20) {
    header("Location: alta_publicacion.php?error=descripcion_corta&precio=" . urlencode($_POST['precio']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
    exit();
}

if(empty($categoria)) {
    header("Location: alta_publicacion.php?error=categoria_requerida&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&usuario=" . urlencode($_POST['usuario']));
    exit();
}

if(empty($usuario_propietario)) {
    header("Location: alta_publicacion.php?error=usuario_requerido&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']));
    exit();
}

// Verificar que el usuario propietario existe
$check_user_query = "SELECT id_usuario FROM usuarios WHERE id_usuario = ? AND fk_tipo_usuario = 2";
$check_stmt = mysqli_prepare($con, $check_user_query);
mysqli_stmt_bind_param($check_stmt, "i", $usuario_propietario);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);

if(mysqli_num_rows($check_result) == 0) {
    header("Location: alta_publicacion.php?error=usuario_invalido");
    exit();
}

// Validar archivo de imagen
if(!isset($_FILES['media']['tmp_name']) || empty($_FILES['media']['tmp_name'])) {
    header("Location: alta_publicacion.php?error=imagen_requerida&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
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
    header("Location: alta_publicacion.php?error=tipo_archivo_invalido&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
    exit();
}

// Validar tamaño (5MB máximo)
if($tamaño > 5 * 1024 * 1024) {
    header("Location: alta_publicacion.php?error=archivo_muy_grande&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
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
    header("Location: alta_publicacion.php?error=error_subida&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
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
                // Código para redimensionar la imagen si es necesario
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
    header("Location: alta_publicacion.php?error=error_base_datos");
    exit();
}

mysqli_stmt_bind_param($stmt, "ssiii", $descripcion, $nombre_imagen, $precio, $categoria, $usuario_propietario);

if(mysqli_stmt_execute($stmt)) {
    $publicacion_id = mysqli_insert_id($con);
    
    // Registro de actividad del admin
    $admin_id = $_SESSION['id_usuario'];
    $log_descripcion = "Admin creó publicación ID: {$publicacion_id} para usuario ID: {$usuario_propietario}";
    
    // Log de actividad (opcional, comentar si no existe la tabla)
    /*
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) VALUES (?, 'admin_crear_publicacion', ?, NOW())";
    $log_stmt = mysqli_prepare($con, $log_query);
    mysqli_stmt_bind_param($log_stmt, "is", $admin_id, $log_descripcion);
    mysqli_stmt_execute($log_stmt);
    */
    
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    
    // Redirigir con éxito al panel admin
    header("Location: ../index.php?success=publicacion_creada&id=" . $publicacion_id);
    exit();
    
} else {
    // Error al insertar en la base de datos
    // Eliminar imagen subida ya que falló la inserción
    if(file_exists($ruta_destino)) {
        unlink($ruta_destino);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    
    header("Location: alta_publicacion.php?error=error_insercion&precio=" . urlencode($_POST['precio']) . "&descripcion=" . urlencode($_POST['descripcion']) . "&categoria=" . urlencode($_POST['categoria']) . "&usuario=" . urlencode($_POST['usuario']));
    exit();
}
?>
