<?php
require_once("../components/conf/conf.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'CarWeb - Venta de Vehículos'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../asset/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="../index.php">
                    <i class="fas fa-car me-2"></i>
                    <strong>CarWeb</strong>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/inicio.php">
                                <i class="fas fa-home me-1"></i>Inicio
                            </a>
                        </li>
                        
                        <?php
                        // Mostrar categorías dinámicamente
                        $consulta = "SELECT * FROM categorias_vehiculos";
                        $resultado = mysqli_query($con, $consulta);
                        
                        while($categoria = mysqli_fetch_array($resultado)) {
                            echo "
                                <li class='nav-item'>
                                    <a class='nav-link' href='../pages/categoria.php?id={$categoria['id_categoria_vehiculo']}'>
                                        <i class='fas fa-tag me-1'></i>{$categoria['nombre']}
                                    </a>
                                </li>
                            ";
                        }
                        ?>
                    </ul>
                    
                    <ul class="navbar-nav">
                        <?php if(!isset($_SESSION['id_usuario'])): ?>
                            <li class="nav-item">
                                <a href="../pages/registro.php" class="nav-link">
                                    <i class="fas fa-user-plus me-1"></i>Registro
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="../components/security/login.php" class="nav-link">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                        <?php else: ?>
                            <!-- Usuario logueado -->
                            <?php if($_SESSION['fk_tipo_usuario'] == 1): ?>
                                <!-- Administrador -->
                                <li class="nav-item">
                                    <a href="../admin/index.php" class="nav-link">
                                        <i class="fas fa-user-shield me-1"></i> <?php echo $_SESSION['nombre']; ?>
                                        <span class="badge bg-primary ms-1">Admin</span>
                                    </a>
                                </li>
                            <?php else: ?>
                                <!-- Usuario normal -->
                                <li class="nav-item">
                                    <a href="../user/panel.php" class="nav-link">
                                        <i class="fas fa-user me-1"></i> <?php echo $_SESSION['nombre']; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <li class="nav-item">
                                <a href="../components/security/logout.php" class="nav-link text-danger">
                                    <i class="fas fa-sign-out-alt me-1"></i>Salir
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="fade-in-up">
