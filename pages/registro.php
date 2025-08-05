:<?php  
$page_title = "Registro e Inicio de Sesión - CarWeb";
include_once("../components/include/header.php");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="row">
                <!-- Formulario de Registro -->
                <div class="col-md-6 mb-4" id="registro-section">
                    <div class="content-wrapper">
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-user-plus fa-3x text-primary"></i>
                            </div>
                            <h3 class="mb-1">Crear Cuenta</h3>
                            <p class="text-muted">Únete a nuestra comunidad</p>
                        </div>
                        
                        <?php
                        if(isset($_GET['pass'])) {
                            echo "<div class='alert alert-danger' role='alert'>
                                    <i class='fas fa-exclamation-triangle me-2'></i>
                                    Las contraseñas no coinciden
                                  </div>";
                        }
                        if(isset($_GET['mail'])) {
                            echo "<div class='alert alert-danger' role='alert'>
                                    <i class='fas fa-exclamation-triangle me-2'></i>
                                    El correo ya está registrado
                                  </div>";
                        }
                        if(isset($_GET['log'])) {
                            echo "<div class='alert alert-success' role='alert'>
                                    <i class='fas fa-check-circle me-2'></i>
                                    ¡Cuenta creada exitosamente! Ya puedes iniciar sesión
                                  </div>";
                        }
                        ?>
                        
                        <form action="../components/security/alta_usr.php" method="post" id="registroForm">
                            <div class="form-group mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input id="nombre" name="nombre" type="text" required class="form-control" 
                                           placeholder="Tu nombre completo">
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="correo" name="correo" type="email" required class="form-control" 
                                           placeholder="tu@email.com">
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="contra_uno" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="contra_uno" name="contra_uno" type="password" required class="form-control" 
                                           placeholder="Mínimo 6 caracteres" minlength="6">
                                </div>
                                <div class="form-text">La contraseña debe tener al menos 6 caracteres</div>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label for="contra_dos" class="form-label">Confirmar Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="contra_dos" name="contra_dos" type="password" required class="form-control" 
                                           placeholder="Repite tu contraseña">
                                </div>
                                <div id="passwordMatch" class="form-text"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-user-plus me-2"></i>Crear Mi Cuenta
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    ¿Ya tienes cuenta? 
                                    <a href="#login-section" class="text-primary text-decoration-none">Inicia sesión aquí</a>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Formulario de Inicio de Sesión -->
                <div class="col-md-6 mb-4" id="login-section">
                    <div class="content-wrapper">
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-sign-in-alt fa-3x text-success"></i>
                            </div>
                            <h3 class="mb-1">Iniciar Sesión</h3>
                            <p class="text-muted">Accede a tu cuenta</p>
                        </div>

                        <?php
                        if(isset($_GET['reg'])) {
                            echo "<div class='alert alert-warning' role='alert'>
                                    <i class='fas fa-info-circle me-2'></i>
                                    Debes registrarte para acceder
                                  </div>";
                        }
                        if(isset($_GET['usr'])) {
                            echo "<div class='alert alert-danger' role='alert'>
                                    <i class='fas fa-exclamation-triangle me-2'></i>
                                    Usuario y/o contraseña incorrectos
                                  </div>";
                        }
                        ?>
                        
                        <form action="../components/security/login.php" method="post" id="loginForm">
                            <div class="form-group mb-3">
                                <label for="usuario" class="form-label">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="usuario" name="usuario" type="email" required class="form-control" 
                                           placeholder="tu@email.com">
                                </div>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label for="clave" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="clave" name="clave" type="password" required class="form-control" 
                                           placeholder="Tu contraseña">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 py-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    ¿No tienes cuenta? 
                                    <a href="#registro-section" class="text-success text-decoration-none">Regístrate aquí</a>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("../components/include/footer.php");
?>
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        ¿Olvidaste tu contraseña? 
                        <a href="#" class="text-decoration-none">Recuperar</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Información adicional -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body text-center">
                <h5 class="card-title">
                    <i class="fas fa-info-circle me-2"></i>¿Por qué registrarse en CarWeb?
                </h5>
                <div class="row mt-4">
                    <div class="col-md-4">
                        <i class="fas fa-shield-alt fa-2x text-primary mb-3"></i>
                        <h6>Seguridad</h6>
                        <p class="text-muted">Transacciones seguras y verificadas</p>
                    </div>
                    <div class="col-md-4">
                        <i class="fas fa-users fa-2x text-success mb-3"></i>
                        <h6>Comunidad</h6>
                        <p class="text-muted">Conecta con compradores y vendedores</p>
                    </div>
                    <div class="col-md-4">
                        <i class="fas fa-chart-line fa-2x text-info mb-3"></i>
                        <h6>Gestión</h6>
                        <p class="text-muted">Administra tus publicaciones fácilmente</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("../components/include/footer.php");
?>