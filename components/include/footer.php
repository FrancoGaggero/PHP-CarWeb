    
    <footer class="footer mt-5 py-5" style="background: var(--primary-color); color: white;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-car me-2 text-primary"></i>CarWeb
                    </h5>
                    <p class="mb-0 opacity-75">
                        Tu plataforma confiable para comprar y vender vehículos. 
                        Conectamos compradores y vendedores de manera segura y eficiente.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="mb-3">Enlaces Rápidos</h6>
                    <ul class="list-unstyled">
                        <li><a href="../pages/inicio.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">Inicio</a></li>
                        <li><a href="../pages/registro.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">Registro</a></li>
                        <li><a href="../components/security/login.php" class="text-light text-decoration-none opacity-75 hover-opacity-100">Iniciar Sesión</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="mb-3">Síguenos</h6>
                    <div class="d-flex gap-3 mb-3">
                        <a href="#" class="text-light fs-4" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-light fs-4" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-light fs-4" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-light fs-4" title="LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                    <p class="mb-0 opacity-75">
                        <small>&copy; <?php echo date('Y'); ?> CarWeb Team. Todos los derechos reservados.</small>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script>
        // Animación de entrada para las cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.6s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
        
        // Efecto de hover para botones
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
