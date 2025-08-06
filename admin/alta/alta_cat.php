<?php 
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}

// Verificar conexión a la base de datos
if($con == NULL) {
    header("Location: ../index.php?error=conexion");
    exit();
}

// Verificar que se envió el nombre de la categoría
if(!isset($_POST['categoria']) || empty(trim($_POST['categoria']))) {
    header("Location: ../index.php?error=categoria_vacia");
    exit();
}

// Limpiar y validar datos
$categoria = mysqli_real_escape_string($con, trim($_POST['categoria']));
$categoria = strtoupper($categoria); // Convertir a mayúsculas para consistencia

// Validar longitud
if(strlen($categoria) < 2 || strlen($categoria) > 45) {
    header("Location: ../index.php?error=categoria_longitud");
    exit();
}

// Verificar que la categoría no exista ya
$check_query = "SELECT COUNT(*) as total FROM categorias_vehiculos WHERE nombre = ?";
$check_stmt = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($check_stmt, "s", $categoria);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$check_data = mysqli_fetch_assoc($check_result);

if($check_data['total'] > 0) {
    header("Location: ../index.php?error=categoria_existe");
    exit();
}

// Insertar la nueva categoría
$insert_query = "INSERT INTO categorias_vehiculos (nombre) VALUES (?)";
$insert_stmt = mysqli_prepare($con, $insert_query);
mysqli_stmt_bind_param($insert_stmt, "s", $categoria);

if(mysqli_stmt_execute($insert_stmt)) {
    $categoria_id = mysqli_insert_id($con);
    
    // Registro de actividad (opcional)
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) 
                  VALUES (?, 'crear_categoria', ?, NOW())";
    // Comentar si no existe la tabla logs_actividad
    // $log_stmt = mysqli_prepare($con, $log_query);
    // $log_desc = "Creó categoría: " . $categoria . " (ID: " . $categoria_id . ")";
    // mysqli_stmt_bind_param($log_stmt, "is", $_SESSION['id_usuario'], $log_desc);
    // mysqli_stmt_execute($log_stmt);
    
    header("Location: ../index.php?success=categoria_creada&nombre=" . urlencode($categoria));
} else {
    header("Location: ../index.php?error=error_creacion");
}

mysqli_stmt_close($check_stmt);
mysqli_stmt_close($insert_stmt);
mysqli_close($con);
?>