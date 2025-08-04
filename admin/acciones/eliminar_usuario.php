<?php
session_start();
require_once("../../components/conf/conf.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}

// Verificar que se envió el ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php?error=usuario_no_encontrado");
    exit();
}

$usuario_id = intval($_GET['id']);

// Verificar que no sea el propio admin
if($usuario_id == $_SESSION['id_usuario']) {
    header("Location: ../index.php?error=no_puede_eliminarse");
    exit();
}

// Obtener información del usuario antes de eliminarlo
$user_query = "SELECT * FROM usuarios WHERE id_usuario = ?";
$user_stmt = mysqli_prepare($con, $user_query);
mysqli_stmt_bind_param($user_stmt, "i", $usuario_id);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);

if(mysqli_num_rows($user_result) == 0) {
    header("Location: ../index.php?error=usuario_no_encontrado");
    exit();
}

$usuario = mysqli_fetch_assoc($user_result);

// Obtener todas las publicaciones del usuario para eliminar las imágenes
$pub_query = "SELECT media FROM publicaciones WHERE fk_usuario = ?";
$pub_stmt = mysqli_prepare($con, $pub_query);
mysqli_stmt_bind_param($pub_stmt, "i", $usuario_id);
mysqli_stmt_execute($pub_stmt);
$pub_result = mysqli_stmt_get_result($pub_stmt);

// Eliminar imágenes de las publicaciones
while($publicacion = mysqli_fetch_assoc($pub_result)) {
    $imagen_path = "../../imgs/" . $publicacion['media'];
    if(file_exists($imagen_path)) {
        unlink($imagen_path);
    }
}

// Eliminar publicaciones del usuario
$delete_pub_query = "DELETE FROM publicaciones WHERE fk_usuario = ?";
$delete_pub_stmt = mysqli_prepare($con, $delete_pub_query);
mysqli_stmt_bind_param($delete_pub_stmt, "i", $usuario_id);
mysqli_stmt_execute($delete_pub_stmt);

// Eliminar el usuario
$delete_user_query = "DELETE FROM usuarios WHERE id_usuario = ?";
$delete_user_stmt = mysqli_prepare($con, $delete_user_query);
mysqli_stmt_bind_param($delete_user_stmt, "i", $usuario_id);

if(mysqli_stmt_execute($delete_user_stmt)) {
    // Registro de actividad (opcional)
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) 
                  VALUES (?, 'eliminar_usuario', ?, NOW())";
    // Comentar si no existe la tabla logs_actividad
    // $log_stmt = mysqli_prepare($con, $log_query);
    // $log_desc = "Eliminó usuario: " . $usuario['nombre'] . " (ID: " . $usuario_id . ")";
    // mysqli_stmt_bind_param($log_stmt, "is", $_SESSION['id_usuario'], $log_desc);
    // mysqli_stmt_execute($log_stmt);
    
    header("Location: ../index.php?success=usuario_eliminado");
} else {
    header("Location: ../index.php?error=error_eliminacion_usuario");
}

mysqli_stmt_close($user_stmt);
mysqli_stmt_close($pub_stmt);
mysqli_stmt_close($delete_pub_stmt);
mysqli_stmt_close($delete_user_stmt);
mysqli_close($con);
?>
