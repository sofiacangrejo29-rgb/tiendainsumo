<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inicia sesión en AgroStock - Sistema de Gestión de Inventario y Ventas.">
    <title>AgroStock | Iniciar Sesión</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS (Relative to public root in MVC) -->
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body class="bg-dark">

    <div class="auth-wrapper">
        <!-- Decorative blobs -->
        <div class="blob blob-1"></div>
        <div class="blob blob-2" style="bottom: -10%; left: -5%;"></div>
        
        <div class="container relative z-3">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    
                    <!-- Back to Home -->
                    <div class="text-center mb-4">
                        <a href="../../public/index.php" class="text-decoration-none text-emerald auth-logo">
                            <i class="bi bi-box-seam me-2"></i>AgroStock
                        </a>
                        <p class="text-muted-custom mt-2">Gestión Integral de Insumos del Agro</p>
                    </div>
                    
                    <!-- Glassmorphic Form Card -->
                    <div class="card-glass p-4 p-md-5">
                        <h3 class="text-center fw-bold mb-4">Acceso al Sistema</h3>
                        
                        <form id="loginForm" method="POST" action="">
                            
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label text-muted-custom small fw-semibold">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-envelope"></i></span>
                                    <input type="email" id="email" name="email" class="form-control form-control-custom" placeholder="usuario@agrostock.com" required>
                                </div>
                            </div>
                            
                            <!-- Password -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label text-muted-custom small fw-semibold mb-0">Contraseña</label>
                                    <a href="#" class="text-emerald text-decoration-none small" onclick="alert('Recuperación de contraseña en desarrollo.')">¿Olvidaste tu contraseña?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-custom"><i class="bi bi-lock"></i></span>
                                    <input type="password" id="password" name="password" class="form-control form-control-custom" placeholder="••••••••" required>
                                    <button type="button" class="btn btn-outline-secondary border-start-0 bg-glass text-muted-custom border-secondary border-opacity-25" style="border-radius: 0 0.5rem 0.5rem 0;" onclick="togglePasswordVisibility()">
                                        <i id="toggleIcon" class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-emerald w-100 py-3 fw-bold mb-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar al Portal
                            </button>
                            

                            
                        </form>
                        
                        <!-- Register Link -->
                        <div class="text-center mt-4">
                            <span class="text-muted-custom small">¿Eres un productor y no tienes cuenta?</span>
                            <a href="register.php" class="text-emerald text-decoration-none small fw-bold d-block mt-1">Registrarse como Cliente</a>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password view
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
        

    </script>
</body>
</html>