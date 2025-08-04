<?php 
//datos de conexión
include_once("../../components/conf/conf.php");
require_once("../../components/security/admin.php");

$categoria;
$id;
if(isset($_GET['categoria']) && isset($_GET['id']) ){
    $categoria = $_GET['categoria'];
    $id = $_GET['id'];


    //insertar ese dato en mi base de datos
    $consulta = "UPDATE categorias_vehiculos SET nombre='$categoria' WHERE id_categoria_vehiculo='$id'";

    //consulta a la base de datos
    mysqli_query($con,$consulta);
    header("Location: ../index.php ");

}


?>