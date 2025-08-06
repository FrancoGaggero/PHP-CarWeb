
<?php
$page_title = "Categoría - CarWeb";
require_once("../components/conf/conf.php");
include_once("../components/include/header.php");

if(isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitizar entrada
    
    $consulta = "SELECT * FROM publicaciones WHERE fk_categoria_vehiculo = ?";
    $stmt = mysqli_prepare($con, $consulta);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    ?>
    
    <div class="container">
        <section class="row">
            <?php while($fila = mysqli_fetch_array($resultado)): ?>
                <article class="col-md-4 mb-4">
                    <div class="card" style="width: 18rem;">
                        <figure>
                            <img src="../imgs/<?php echo $fila['media']; ?>" class="card-img-top" alt="Vehículo">
                        </figure>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $fila['descripcion']; ?></h5>
                            <a href="noticia.php?id=<?php echo $fila['id_publicacion']; ?>" class="btn btn-primary">Ver Más</a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </section>
    </div>
    
    <?php
}

include_once("../components/include/footer.php");
?>