<?php 
session_start();
require_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");

// Verificar que el usuario sea administrador
if(!isset($_SESSION['fk_tipo_usuario']) || $_SESSION['fk_tipo_usuario'] != 1) {
    header("Location: ../../pages/registro.php?error=acceso_denegado");
    exit();
}

// Verificar que se envió el ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php?error=categoria_no_encontrada");
    exit();
}

$id_categoria = intval($_GET['id']);

// Verificar que la categoría no tenga publicaciones asociadas
$check_query = "SELECT COUNT(*) as total FROM publicaciones WHERE fk_categoria_vehiculo = ?";
$check_stmt = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($check_stmt, "i", $id_categoria);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$check_data = mysqli_fetch_assoc($check_result);

if($check_data['total'] > 0) {
    header("Location: ../index.php?error=categoria_en_uso");
    exit();
}

// Eliminar la categoría usando prepared statement
$delete_query = "DELETE FROM categorias_vehiculos WHERE id_categoria_vehiculo = ?";
$delete_stmt = mysqli_prepare($con, $delete_query);
mysqli_stmt_bind_param($delete_stmt, "i", $id_categoria);

if(mysqli_stmt_execute($delete_stmt)) {
    header("Location: ../index.php?success=categoria_eliminada");
} else {
    header("Location: ../index.php?error=error_eliminacion");
}

mysqli_stmt_close($check_stmt);
mysqli_stmt_close($delete_stmt);
mysqli_close($con);
?>