<?php
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../../components/conf/conf.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}

// Verificar que se envió el ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php?error=publicacion_no_encontrada");
    exit();
}

$publicacion_id = intval($_GET['id']);

// Obtener información de la publicación antes de eliminarla
$query = "SELECT * FROM publicaciones WHERE id_publicacion = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "i", $publicacion_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0) {
    header("Location: ../index.php?error=publicacion_no_encontrada");
    exit();
}

$publicacion = mysqli_fetch_assoc($result);

// Eliminar la imagen del servidor
$imagen_path = "../../imgs/" . $publicacion['media'];
if(file_exists($imagen_path)) {
    unlink($imagen_path);
}

// Eliminar la publicación de la base de datos
$delete_query = "DELETE FROM publicaciones WHERE id_publicacion = ?";
$delete_stmt = mysqli_prepare($con, $delete_query);
mysqli_stmt_bind_param($delete_stmt, "i", $publicacion_id);

if(mysqli_stmt_execute($delete_stmt)) {
    // Registro de actividad (opcional)
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) 
                  VALUES (?, 'eliminar_publicacion', ?, NOW())";
    // Comentar si no existe la tabla logs_actividad
    // $log_stmt = mysqli_prepare($con, $log_query);
    // $log_desc = "Eliminó publicación ID: " . $publicacion_id . " del usuario ID: " . $publicacion['fk_usuario'];
    // mysqli_stmt_bind_param($log_stmt, "is", $_SESSION['id_usuario'], $log_desc);
    // mysqli_stmt_execute($log_stmt);
    
    header("Location: ../index.php?success=publicacion_eliminada");
} else {
    header("Location: ../index.php?error=error_eliminacion");
}

mysqli_stmt_close($stmt);
mysqli_stmt_close($delete_stmt);
mysqli_close($con);
?>
