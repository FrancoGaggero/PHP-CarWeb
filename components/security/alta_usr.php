<?php 
require_once("../conf/conf.php");

if($con!=NULL){
    $nombre;
    $correo;
    $contra_uno;
    $contra_dos;

    if(isset($_POST['nombre']) and isset($_POST['correo']) and isset($_POST['contra_uno']) and isset($_POST['contra_dos'])  ){
        $nombre = mysqli_real_escape_string($con,$_POST['nombre']) ;
        $correo = mysqli_real_escape_string($con,$_POST['correo']) ;
        $contra_uno = mysqli_real_escape_string($con,$_POST['contra_uno']) ;
        $contra_dos = mysqli_real_escape_string($con,$_POST['contra_dos']) ;

        if($contra_uno == $contra_dos ){

            $consulta = "SELECT * FROM `usuarios` WHERE `mail`='$correo'";

            $resultado = mysqli_query($con,$consulta);

            if(mysqli_num_rows($resultado) > 0){
                header("Location: ../../pages/registro.php?mail=no ");
            }else{
                $insertar ="INSERT INTO `usuarios`( `nombre`, `mail`, `contrasena`, `fk_tipo_usuario`) VALUES ('$nombre','$correo',MD5('$contra_uno'),'2')";

                mysqli_query($con,$insertar);
                header("Location: ../../pages/registro.php?log=si ");

            }

        }else{
            header("Location: ../../pages/registro.php?pass=no ");
        }

    }

}

?>