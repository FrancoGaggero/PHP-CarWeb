<?php  
$page_title = "Registro e Inicio de Sesión - CarWeb";
include_once("../components/include/header.php");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="row">
                <!-- Formulario de Registro -->
                <div class="col-md-6 mb-4">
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
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword1">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">La contraseña debe tener al menos 6 caracteres</div>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label for="contra_dos" class="form-label">Confirmar Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="contra_dos" name="contra_dos" type="password" required class="form-control" 
                                           placeholder="Repite tu contraseña">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div id="passwordMatch" class="form-text"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-user-plus me-2"></i>Crear Mi Cuenta
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    ¿Ya tienes cuenta? 
                                    <a href="#" onclick="showLogin()" class="text-primary text-decoration-none">Inicia sesión aquí</a>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Formulario de Inicio de Sesión -->
                <div class="col-md-6 mb-4">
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
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword3">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 py-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    ¿No tienes cuenta? 
                                    <a href="#" onclick="showRegister()" class="text-success text-decoration-none">Regístrate aquí</a>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePasswordVisibility(inputId, buttonId) {
    const input = document.getElementById(inputId);
    const button = document.getElementById(buttonId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Event listeners for password toggles
document.getElementById('togglePassword1')?.addEventListener('click', () => {
    togglePasswordVisibility('contra_uno', 'togglePassword1');
});

document.getElementById('togglePassword2')?.addEventListener('click', () => {
    togglePasswordVisibility('contra_dos', 'togglePassword2');
});

document.getElementById('togglePassword3')?.addEventListener('click', () => {
    togglePasswordVisibility('clave', 'togglePassword3');
});

// Password match validation
document.getElementById('contra_dos')?.addEventListener('input', function() {
    const password1 = document.getElementById('contra_uno').value;
    const password2 = this.value;
    const matchDiv = document.getElementById('passwordMatch');
    
    if (password2 === '') {
        matchDiv.textContent = '';
        matchDiv.className = 'form-text';
    } else if (password1 === password2) {
        matchDiv.textContent = '✓ Las contraseñas coinciden';
        matchDiv.className = 'form-text text-success';
    } else {
        matchDiv.textContent = '✗ Las contraseñas no coinciden';
        matchDiv.className = 'form-text text-danger';
    }
});

// Form validation
document.getElementById('registroForm')?.addEventListener('submit', function(e) {
    const password1 = document.getElementById('contra_uno').value;
    const password2 = document.getElementById('contra_dos').value;
    
    if (password1 !== password2) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
    }
});

// Smooth scroll and responsive behavior
function showLogin() {
    document.querySelector('.col-md-6:nth-child(2)').scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}

function showRegister() {
    document.querySelector('.col-md-6:first-child').scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}
</script>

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

<script>
// Mostrar/ocultar contraseñas
document.querySelectorAll('[id^="togglePassword"]').forEach(button => {
    button.addEventListener('click', function() {
        const input = this.closest('.input-group').querySelector('input');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    });
});

// Validación de contraseñas coincidentes
document.getElementById('contra_dos').addEventListener('input', function() {
    const password1 = document.getElementById('contra_uno').value;
    const password2 = this.value;
    const matchDiv = document.getElementById('passwordMatch');
    
    if (password2.length > 0) {
        if (password1 === password2) {
            matchDiv.innerHTML = '<i class="fas fa-check-circle text-success"></i> Las contraseñas coinciden';
            matchDiv.className = 'form-text text-success';
        } else {
            matchDiv.innerHTML = '<i class="fas fa-times-circle text-danger"></i> Las contraseñas no coinciden';
            matchDiv.className = 'form-text text-danger';
        }
    } else {
        matchDiv.innerHTML = '';
    }
});

// Validación del formulario de registro
document.getElementById('registroForm').addEventListener('submit', function(e) {
    const password1 = document.getElementById('contra_uno').value;
    const password2 = document.getElementById('contra_dos').value;
    
    if (password1 !== password2) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        return false;
    }
    
    if (password1.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres');
        return false;
    }
});
</script>

<?php
include_once("../components/include/footer.php");
?>