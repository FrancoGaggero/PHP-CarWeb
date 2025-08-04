<?php 
require_once("../components/conf/conf.php");

// Verificar que el usuario esté logueado
if(!isset($_SESSION['id_usuario'])) {
    header("Location: ../pages/registro.php?reg=required");
    exit();
}

// Verifica que se halla enviado un ID
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: panel.php");
    exit();
}

$publicacion_id = $_GET['id'];
$user_id = $_SESSION['id_usuario'];

// Verificar que la publicación pertenezca al usuario
$check_query = "SELECT * FROM publicaciones WHERE id_publicacion = ? AND fk_usuario = ?";
$stmt_check = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($stmt_check, "ii", $publicacion_id, $user_id);
mysqli_stmt_execute($stmt_check);
$check_result = mysqli_stmt_get_result($stmt_check);

if(mysqli_num_rows($check_result) == 0) {
    header("Location: panel.php?error=noautorizado");
    exit();
}

$publicacion = mysqli_fetch_assoc($check_result);

// Eliminar la publicación
$delete_query = "DELETE FROM publicaciones WHERE id_publicacion = ?";
$stmt_delete = mysqli_prepare($con, $delete_query);
mysqli_stmt_bind_param($stmt_delete, "i", $publicacion_id);

if(mysqli_stmt_execute($stmt_delete)) {
    // Eliminar la imagen del servidor
    $imagen_path = '../imgs/' . $publicacion['media'];
    if(file_exists($imagen_path)) {
        unlink($imagen_path);
    }
    
    header("Location: panel.php?eliminado=ok");
} else {
    header("Location: panel.php?error=eliminar");
}

exit();
?>
