<?php
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['id_usuario']) or $_SESSION['fk_tipo_usuario'] !=1 ){
    die("Error 404");
}


?>