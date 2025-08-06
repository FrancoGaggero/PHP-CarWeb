<?php 
// Verificar si la sesión ya está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_destroy();

header("Location: ../../index.php");


?>