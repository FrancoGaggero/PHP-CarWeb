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
    header("Location: mod_cat.php?error=conexion");
    exit();
}

// Verificar que se enviaron los datos requeridos
if(!isset($_POST['categoria']) || !isset($_POST['id'])) {
    header("Location: ../index.php?error=datos_incompletos");
    exit();
}

// Limpiar y validar datos
$categoria = mysqli_real_escape_string($con, trim($_POST['categoria']));
$id_categoria = intval($_POST['id']);
$categoria = strtoupper($categoria); // Convertir a mayúsculas para consistencia

// Validar longitud
if(strlen($categoria) < 2 || strlen($categoria) > 45) {
    header("Location: mod_cat.php?id={$id_categoria}&error=categoria_longitud");
    exit();
}

// Verificar que la categoría no exista ya (excepto la actual)
$check_query = "SELECT COUNT(*) as total FROM categorias_vehiculos WHERE nombre = ? AND id_categoria_vehiculo != ?";
$check_stmt = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($check_stmt, "si", $categoria, $id_categoria);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$check_data = mysqli_fetch_assoc($check_result);

if($check_data['total'] > 0) {
    header("Location: mod_cat.php?id={$id_categoria}&error=categoria_existe");
    exit();
}

// Actualizar la categoría usando prepared statement
$update_query = "UPDATE categorias_vehiculos SET nombre = ? WHERE id_categoria_vehiculo = ?";
$update_stmt = mysqli_prepare($con, $update_query);
mysqli_stmt_bind_param($update_stmt, "si", $categoria, $id_categoria);

if(mysqli_stmt_execute($update_stmt)) {
    // Registro de actividad (opcional)
    $admin_id = $_SESSION['id_usuario'];
    $log_descripcion = "Admin modificó categoría ID: {$id_categoria} a: {$categoria}";
    
    // Log de actividad (opcional, comentar si no existe la tabla)
    /*
    $log_query = "INSERT INTO logs_actividad (id_usuario, accion, descripcion, fecha) 
                  VALUES (?, 'modificar_categoria', ?, NOW())";
    $log_stmt = mysqli_prepare($con, $log_query);
    mysqli_stmt_bind_param($log_stmt, "is", $admin_id, $log_descripcion);
    mysqli_stmt_execute($log_stmt);
    */
    
    header("Location: ../index.php?success=categoria_modificada&nombre=" . urlencode($categoria));
} else {
    header("Location: mod_cat.php?id={$id_categoria}&error=error_modificacion");
}

mysqli_stmt_close($check_stmt);
mysqli_stmt_close($update_stmt);
mysqli_close($con);
?>