<?php
/**
 * AgroStock PRO - Sistema de Gestión de Inventario y Ventas de Insumos Agrícolas
 * Formulario de Registro de Usuarios Profesional
 * 
 * Autor: Rubén Darío Delgado Cruz
 * Versión: 1.1
 * Stack: PHP 8.3 + Bootstrap 5.3
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cree una cuenta en AgroStock PRO - Control integral de inventario y ventas agrícolas.">
    <title>Crear Cuenta - AgroStock PRO</title>
    
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../public/css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    
    <style>
        :root {
            --primary-green: #0f5132;
            --accent-emerald: #198754;
            --soft-green: #e1eedd;
            --dark-navy: #090e16;
            --text-muted: #94a3b8;
            --transition-speed: 0.3s;
            --danger-red: #ef4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
        }

        /* Split-screen Layout styling */
        .register-container {
            min-height: 100vh;
        }

        .banner-side {
            background: linear-gradient(135deg, #091e13 0%, #030805 100%);
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 60px;
        }

        .banner-side::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(25, 135, 84, 0.2) 0%, rgba(0,0,0,0) 70%);
            pointer-events: none;
        }

        .banner-logo {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            color: white;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .banner-logo span {
            color: var(--accent-emerald);
        }

        /* Timeline Guide layout */
        .timeline-guide {
            position: relative;
            padding-left: 30px;
            border-left: 2px dashed rgba(255, 255, 255, 0.15);
            margin-left: 10px;
        }

        .timeline-step {
            position: relative;
            margin-bottom: 35px;
        }

        .timeline-step:last-child {
            margin-bottom: 0;
        }

        .timeline-bubble {
            position: absolute;
            left: -42px;
            top: 0;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: var(--accent-emerald);
            border: 4px solid #091e13;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            background-color: white;
        }

        .form-wrapper {
            width: 100%;
            max-width: 460px;
        }

        /* Input Controls custom design */
        .form-control-custom {
            border: 1px solid #cbd5e1;
            padding: 12px 16px 12px 45px;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all var(--transition-speed);
        }

        .form-control-custom:focus {
            border-color: var(--accent-emerald);
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
            outline: none;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.1rem;
            z-index: 10;
        }

        .password-toggle-btn {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            z-index: 10;
            padding: 0;
            transition: color 0.2s;
        }

        .password-toggle-btn:hover {
            color: var(--accent-emerald);
        }

        /* Custom buttons styling */
        .btn-premium-primary {
            background-color: var(--accent-emerald);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
            transition: all var(--transition-speed);
            width: 100%;
        }

        .btn-premium-primary:hover {
            background-color: #146c43;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(25, 135, 84, 0.4);
        }

        /* Warning error states */
        .validation-warning {
            font-size: 0.8rem;
            color: var(--danger-red);
            margin-top: -15px;
            margin-bottom: 15px;
            display: none;
            font-weight: 500;
            align-items: center;
            gap: 5px;
        }

        /* Back to Home Link */
        .back-link {
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--accent-emerald);
        }

        /* Responsive Breakpoints */
        @media (max-width: 991.98px) {
            .banner-side {
                display: none !important;
            }
            .form-side {
                min-height: 100vh;
                background-color: #f8fafc;
            }
            .form-wrapper {
                background: white;
                border-radius: 16px;
                padding: 40px 30px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.04);
                border: 1px solid rgba(0,0,0,0.05);
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 register-container">
            
            <!-- Left Branding Banner Side (Desktop only) -->
            <div class="col-lg-5 banner-side d-none d-lg-flex">
                <div>
                    <a class="banner-logo" href="index.php">
                        <i class="bi bi-shield-check-fill me-2 text-success"></i>Agro<span>Stock</span>
                    </a>
                </div>
                
                <div class="my-auto">
                    <h2 class="fs-1 fw-bold text-white mb-4" style="line-height: 1.25;">
                        Comience a optimizar sus existencias hoy
                    </h2>
                    <p class="text-white text-opacity-75 mb-5 fs-6">
                        Cree su cuenta y únase a las distribuidoras que ya manejan sus insumos agrícolas de forma eficiente y profesional.
                    </p>
                    
                    <!-- Form steps instructions guide -->
                    <div class="timeline-guide">
                        <div class="timeline-step">
                            <div class="timeline-bubble"></div>
                            <h5 class="h6 mb-1 text-white">1. Datos de Acceso Únicos</h5>
                            <p class="text-xs text-muted mb-0" style="font-size: 0.85rem;">Defina su nombre de usuario, correo institucional y contraseña de acceso.</p>
                        </div>
                        
                        <div class="timeline-step">
                            <div class="timeline-bubble"></div>
                            <h5 class="h6 mb-1 text-white">2. Catalogación de Insumos</h5>
                            <p class="text-xs text-muted mb-0" style="font-size: 0.85rem;">Organice fertilizantes, herramientas y semillas en sus respectivas categorías.</p>
                        </div>
                        
                        <div class="timeline-step">
                            <div class="timeline-bubble"></div>
                            <h5 class="h6 mb-1 text-white">3. Control Operativo Activo</h5>
                            <p class="text-xs text-muted mb-0" style="font-size: 0.85rem;">Facture, verifique el kárdex y reciba notificaciones inmediatas de vencimiento.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-xs text-muted" style="font-size: 0.8rem;">
                    © 2026 AgroStock PRO. Diseñado por Rubén Darío Delgado Cruz.
                </div>
            </div>
            
            <!-- Right Form Side -->
            <div class="col-lg-7 form-side">
                <div class="form-wrapper">
                    
                    <!-- Mobile View Logo -->
                    <div class="text-center d-lg-none mb-4">
                        <a class="banner-logo text-dark" href="index.php">
                            <i class="bi bi-shield-check-fill me-2 text-success"></i>Agro<span class="text-success">Stock</span>
                        </a>
                    </div>

                    <h3 class="fs-3 fw-bold text-dark mb-1">Crear nueva cuenta</h3>
                    <p class="text-muted small mb-4">Ingrese sus datos para registrarse en la distribuidora.</p>
                    
                    <form action="../../controllers/registerController.php" method="POST" id="registerForm">
                        
                        <!-- Username Input -->
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold text-muted">Nombre de Usuario</label>
                            <div class="input-group-custom">
                                <i class="bi bi-person input-icon-left"></i>
                                <input type="text" class="form-control form-control-custom" id="username" name="username" placeholder="juan_perez" required>
                            </div>
                        </div>

                        <!-- Email Input -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-muted">Correo Electrónico Institucional</label>
                            <div class="input-group-custom">
                                <i class="bi bi-envelope input-icon-left"></i>
                                <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="jperez@distribuidora.com" required>
                            </div>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold text-muted">Contraseña (Mínimo 6 caracteres)</label>
                            <div class="input-group-custom">
                                <i class="bi bi-key input-icon-left"></i>
                                <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="••••••••" required onkeyup="checkPasswordStrength()">
                                <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('password', 'pwd-icon-1')">
                                    <i class="bi bi-eye-fill" id="pwd-icon-1"></i>
                                </button>
                            </div>
                            <div class="progress mb-3 d-none" id="strength-progress" style="height: 6px;">
                                <div class="progress-bar bg-danger" role="progressbar" id="strength-bar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="small text-muted mb-3 d-none" id="strength-text" style="font-size:0.75rem;">Seguridad de contraseña</div>
                        </div>

                        <!-- Checkbox privacy policy -->
                        <div class="form-check mb-4 text-xs" style="font-size: 0.85rem;">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label text-muted" for="terms">
                                Acepto los <a href="#" class="text-success text-decoration-none fw-semibold">términos de servicio</a> y las <a href="#" class="text-success text-decoration-none fw-semibold">políticas de privacidad</a>.
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-premium-primary py-2.5 mb-3" id="submitBtn">
                            <i class="bi bi-person-plus-fill me-2"></i>Registrar Cuenta
                        </button>
                    </form>
                    
                    <div class="text-center mt-3 small text-muted">
                        ¿Ya tienes una cuenta? <a href="login.php" class="text-success text-decoration-none fw-semibold">Inicia sesión aquí</a>
                    </div>
                    
                    <div class="text-center mt-4">
                        <hr class="opacity-10 mb-4">
                        <a href="index.php" class="back-link">
                            <i class="bi bi-arrow-left me-2"></i>Volver a la página principal
                        </a>
                    </div>

                </div>
            </div>
            
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password visibility toggle
        function togglePasswordVisibility(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'bi bi-eye-slash-fill';
            } else {
                field.type = 'password';
                icon.className = 'bi bi-eye-fill';
            }
        }

        // Check password strength and display progress bar (RNF01 security requirements)
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const progress = document.getElementById('strength-progress');
            const bar = document.getElementById('strength-bar');
            const text = document.getElementById('strength-text');

            if (password.length === 0) {
                progress.classList.add('d-none');
                text.classList.add('d-none');
                return;
            }

            progress.classList.remove('d-none');
            text.classList.remove('d-none');

            let score = 0;
            if (password.length >= 6) score += 20; // RNF01 requirement
            if (password.length >= 8) score += 20;
            if (/[A-Z]/.test(password)) score += 20;
            if (/[0-9]/.test(password)) score += 20;
            if (/[^A-Za-z0-9]/.test(password)) score += 20;

            bar.style.width = score + '%';

            if (score <= 40) {
                bar.className = 'progress-bar bg-danger';
                text.innerHTML = '<span class="text-danger fw-semibold">Contraseña Débil</span> (Debe tener al menos 6 caracteres)';
            } else if (score <= 80) {
                bar.className = 'progress-bar bg-warning';
                text.innerHTML = '<span class="text-warning fw-semibold">Contraseña Media</span> (Agregue símbolos o mayúsculas)';
            } else {
                bar.className = 'progress-bar bg-success';
                text.innerHTML = '<span class="text-success fw-semibold">Contraseña Fuerte</span> (Excelente seguridad)';
            }
        }

        // Handle form registration redirection
        function handleRegisterSubmit(event) {
            event.preventDefault();
            
            const password = document.getElementById('password').value;

            if (password.length < 6) {
                alert("Error de seguridad (RNF01): La contraseña debe contener al menos 6 caracteres.");
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Registrando usuario...';

            setTimeout(() => {
                alert("¡Cuenta registrada con éxito! Redireccionando al portal de ingreso para iniciar sesión.");
                window.location.href = 'login.php';
            }, 1200);
        }
    </script>
</body>
</html>
