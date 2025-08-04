<?php 
//datos de conexión
include_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");

$id;
if(isset($_GET['id'])){
    $id = $_GET['id'];

    //print "$categoria";

    //insertar ese dato en mi base de datos
    $consulta = "DELETE FROM categorias WHERE id_categoria='$id' ";

    //consulta a la base de datos
    mysqli_query($con,$consulta);
    header("Location: ../index.php ");

}s



?>