<?php 
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../conf/conf.php");

// Verificar conexión a la base de datos
if($con == NULL) {
    header("Location: ../../pages/registro.php?error=conexion");
    exit();
}

// Verificar que se enviaron los datos del formulario
if(!isset($_POST['usuario']) || !isset($_POST['clave'])) {
    header("Location: ../../pages/registro.php?error=datos");
    exit();
}

// Limpiar y validar datos de entrada
$usuario = mysqli_real_escape_string($con, trim($_POST['usuario']));
$clave = mysqli_real_escape_string($con, trim($_POST['clave']));

// Validar que los campos no estén vacíos
if(empty($usuario) || empty($clave)) {
    header("Location: ../../pages/registro.php?error=vacios");
    exit();
}

// Verificar si el usuario existe (usando la estructura real de la BD)
$consulta = "SELECT * FROM usuarios WHERE mail = ?";

$stmt = mysqli_prepare($con, $consulta);
mysqli_stmt_bind_param($stmt, "s", $usuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($resultado) > 0) {
    $datos_usuario = mysqli_fetch_assoc($resultado);
    
    // Verificar contraseña
    if(md5($clave) === $datos_usuario['contrasena']) {
        // Login exitoso - crear sesión
        $_SESSION['id_usuario'] = $datos_usuario['id_usuario'];
        $_SESSION['nombre'] = $datos_usuario['nombre'];
        $_SESSION['mail'] = $datos_usuario['mail'];
        $_SESSION['fk_tipo_usuario'] = $datos_usuario['fk_tipo_usuario'];
        $_SESSION['login_time'] = time();
        
        // Redireccionar según el tipo de usuario
        if($datos_usuario['fk_tipo_usuario'] == 1) {
            // Usuario administrador
            header("Location: ../../admin/index.php?login=success");
        } else {
            // Usuario normal
            header("Location: ../../user/panel.php?login=success");
        }
        exit();
        
    } else {
        // Contraseña incorrecta
        header("Location: ../../pages/registro.php?usr=incorrect");
        exit();
    }
} else {
    // Usuario no encontrado
    header("Location: ../../pages/registro.php?reg=required");
    exit();
}

// Cerrar statement y conexión
mysqli_stmt_close($stmt);
mysqli_close($con);
?>