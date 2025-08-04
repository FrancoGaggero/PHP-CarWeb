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
    header("Location: ../index.php?error=no_puede_modificarse");
    exit();
}

// Obtener información del usuario
$user_query = "SELECT u.*, t.rol FROM usuarios u 
               JOIN tipos_usuarios t ON u.fk_tipo_usuario = t.id_tipo_usuario 
               WHERE u.id_usuario = ?";
$user_stmt = mysqli_prepare($con, $user_query);
mysqli_stmt_bind_param($user_stmt, "i", $usuario_id);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);

if(mysqli_num_rows($user_result) == 0) {
    header("Location: ../index.php?error=usuario_no_encontrado");
    exit();
}

$usuario = mysqli_fetch_assoc($user_result);

// Cambiar el rol (si es admin a usuario, si es usuario a admin)
$nuevo_rol = ($usuario['fk_tipo_usuario'] == 1) ? 2 : 1;

// Actualizar el rol del usuario
$update_query = "UPDATE usuarios SET fk_tipo_usuario = ? WHERE id_usuario = ?";
$update_stmt = mysqli_prepare($con, $update_query);
mysqli_stmt_bind_param($update_stmt, "ii", $nuevo_rol, $usuario_id);

if(mysqli_stmt_execute($update_stmt)) {
    $rol_texto = ($nuevo_rol == 1) ? 'administrador' : 'usuario';
    
    // Registro de actividad (opcional)
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) 
                  VALUES (?, 'cambiar_rol', ?, NOW())";
    // Comentar si no existe la tabla logs_actividad
    // $log_stmt = mysqli_prepare($con, $log_query);
    // $log_desc = "Cambió rol de " . $usuario['nombre'] . " a " . $rol_texto;
    // mysqli_stmt_bind_param($log_stmt, "is", $_SESSION['id_usuario'], $log_desc);
    // mysqli_stmt_execute($log_stmt);
    
    header("Location: ../index.php?success=rol_cambiado&usuario=" . urlencode($usuario['nombre']) . "&nuevo_rol=" . $rol_texto);
} else {
    header("Location: ../index.php?error=error_cambio_rol");
}

mysqli_stmt_close($user_stmt);
mysqli_stmt_close($update_stmt);
mysqli_close($con);
?>
