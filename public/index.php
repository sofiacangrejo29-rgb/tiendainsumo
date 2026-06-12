<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AgroStock - Sistema avanzado de inventario y ventas de insumos agrícolas.">
    <title>AgroStock | Sistema de Inventario y Ventas</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top py-3">
        <div class="container">
            <a class="navbar-brand text-emerald" href="#">
                <i class="bi bi-box-seam me-2"></i>AgroStock
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#caracteristicas">Características</a></li>
                    <li class="nav-item"><a class="nav-link" href="#categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="#simulador">Plataforma</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="btn btn-emerald px-4" href="../views/auth/login.php">
                            <i class="bi bi-person-circle me-2"></i>Ingresar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-glass text-emerald mb-3 py-2 px-3 border-emerald">Versión 1.1 Optimizado</span>
                    <h1 class="display-4 fw-bold mb-4">Revoluciona tu comercio <span class="text-emerald">Agrícola</span></h1>
                    <p class="lead text-muted-custom mb-5">El software definitivo para controlar existencias, trazar lotes, automatizar facturación y potenciar tus utilidades. Construido sobre arquitectura MVC robusta.</p>
                    <div class="d-flex gap-3">
                        <a href="#simulador" class="btn btn-emerald btn-lg">Explorar Sistema</a>
                        <a href="#caracteristicas" class="btn btn-outline-glass btn-lg">Ver Funciones</a>
                    </div>
                    <div class="mt-5 d-flex align-items-center text-muted-custom small">
                        <div class="me-4"><i class="bi bi-check-circle-fill text-emerald me-2"></i>PHP 8.3</div>
                        <div class="me-4"><i class="bi bi-check-circle-fill text-emerald me-2"></i>MySQL 8.0</div>
                        <div><i class="bi bi-check-circle-fill text-emerald me-2"></i>Soporte 24/7</div>
                    </div>
                </div>
                <div class="col-lg-6 relative">
                    <!-- Hero Visual Card -->
                    <div class="card-glass p-4 position-relative z-3">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
                            <h5 class="mb-0 fw-semibold"><i class="bi bi-activity text-emerald me-2"></i>Monitor en Vivo</h5>
                            <span class="badge text-bg-success">Conectado</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 bg-glass rounded">
                                    <div class="text-muted-custom small mb-1">Ventas del Día</div>
                                    <h3 class="mb-0 text-emerald">$4.250.000</h3>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-glass rounded">
                                    <div class="text-muted-custom small mb-1">Alertas de Stock</div>
                                    <h3 class="mb-0 text-warning">12 Items</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categorias" class="py-5 bg-dark">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Clasificación Multidimensional</h2>
                <p class="text-muted-custom">Organización estructurada para el sector del agro</p>
            </div>
            <div class="row g-4">
                <!-- Cat 1 -->
                <div class="col-md-4 col-sm-6">
                    <div class="card-glass p-4 text-center h-100">
                        <div class="cat-icon-wrapper mx-auto"><i class="bi bi-flower1"></i></div>
                        <h5 class="fw-semibold">Fertilizantes</h5>
                        <p class="text-muted-custom small mb-0">Nutrición vegetal, urea y compuestos NPK.</p>
                    </div>
                </div>
                <!-- Cat 2 -->
                <div class="col-md-4 col-sm-6">
                    <div class="card-glass p-4 text-center h-100">
                        <div class="cat-icon-wrapper mx-auto"><i class="bi bi-droplet"></i></div>
                        <h5 class="fw-semibold">Herbicidas</h5>
                        <p class="text-muted-custom small mb-0">Control de maleza y soluciones pre-emergentes.</p>
                    </div>
                </div>
                <!-- Cat 3 -->
                <div class="col-md-4 col-sm-6">
                    <div class="card-glass p-4 text-center h-100">
                        <div class="cat-icon-wrapper mx-auto"><i class="bi bi-bug"></i></div>
                        <h5 class="fw-semibold">Fungicidas</h5>
                        <p class="text-muted-custom small mb-0">Protección contra hongos y enfermedades radiculares.</p>
                    </div>
                </div>
                <!-- Cat 4 -->
                <div class="col-md-4 col-sm-6">
                    <div class="card-glass p-4 text-center h-100">
                        <div class="cat-icon-wrapper mx-auto"><i class="bi bi-shield-x"></i></div>
                        <h5 class="fw-semibold">Insecticidas</h5>
                        <p class="text-muted-custom small mb-0">Control de plagas foliares y del suelo.</p>
                    </div>
                </div>
                <!-- Cat 5 -->
                <div class="col-md-4 col-sm-6">
                    <div class="card-glass p-4 text-center h-100">
                        <div class="cat-icon-wrapper mx-auto"><i class="bi bi-tree"></i></div>
                        <h5 class="fw-semibold">Semillas</h5>
                        <p class="text-muted-custom small mb-0">Granos, pastos y genética certificada.</p>
                    </div>
                </div>
                <!-- Cat 6 -->
                <div class="col-md-4 col-sm-6">
                    <div class="card-glass p-4 text-center h-100">
                        <div class="cat-icon-wrapper mx-auto"><i class="bi bi-tools"></i></div>
                        <h5 class="fw-semibold">Herramientas</h5>
                        <p class="text-muted-custom small mb-0">Equipos de fumigación y labores de campo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Showcase Section -->
    <section id="simulador" class="py-5" style="background-color: var(--color-darker);">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="text-emerald text-uppercase fw-bold tracking-wide small">Experiencia Integrada</span>
                <h2 class="fw-bold mt-2">Prueba el Ecosistema AgroStock</h2>
                <p class="text-muted-custom">Explora las interfaces según el perfil de usuario</p>
            </div>

            <div class="card-glass overflow-hidden">
                <ul class="nav nav-tabs showcase-tabs" id="systemTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#admin-tab"><i class="bi bi-graph-up-arrow me-2"></i>Admin Dashboard</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pos-tab"><i class="bi bi-cart-check me-2"></i>Punto de Venta</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#client-tab"><i class="bi bi-search me-2"></i>Portal Cliente</button>
                    </li>
                </ul>
                
                <div class="tab-content p-4 p-md-5 bg-glass border-0 rounded-0" id="systemTabsContent">
                    
                    <!-- Admin Tab -->
                    <div class="tab-pane fade show active" id="admin-tab">
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <h4 class="fw-bold"><i class="bi bi-bar-chart-fill text-emerald me-2"></i>Utilidad Mensual</h4>
                                <canvas id="profitChart" height="100"></canvas>
                            </div>
                            <div class="col-md-4 mt-4 mt-md-0">
                                <div class="bg-dark rounded p-3 mb-3 border border-secondary border-opacity-25">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted-custom small">Margen Neto (Mes)</span>
                                        <i class="bi bi-arrow-up-right text-success"></i>
                                    </div>
                                    <h4 class="text-emerald mb-0 mt-1">32.4%</h4>
                                </div>
                                <div class="bg-dark rounded p-3 border border-secondary border-opacity-25">
                                    <h6 class="text-warning border-bottom border-secondary border-opacity-25 pb-2 mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Alertas Críticas</h6>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="small">Urea Granulada 50kg</span>
                                        <span class="badge bg-danger rounded-pill">0 kg</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small">Glifosato 4L</span>
                                        <span class="badge bg-warning text-dark rounded-pill">4 un</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- POS Tab -->
                    <div class="tab-pane fade" id="pos-tab">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="d-flex mb-3">
                                    <input type="text" class="form-control bg-dark text-light border-secondary" placeholder="Escanear o buscar insumo agrícola..." disabled value="Urea">
                                    <button class="btn btn-emerald ms-2" onclick="simulatePOSAdd()"><i class="bi bi-plus-lg"></i></button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-dark-custom mb-0">
                                        <thead>
                                            <tr>
                                                <th>Producto</th>
                                                <th>Cant.</th>
                                                <th>V.Unit</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pos-tbody">
                                            <tr>
                                                <td>Semilla Maíz Dk-7088<br><small class="text-muted">Stock: 15 Bultos</small></td>
                                                <td>2</td>
                                                <td>$250.000</td>
                                                <td>$500.000</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-4 mt-4 mt-md-0">
                                <div class="bg-dark rounded p-4 border border-secondary border-opacity-25 h-100 d-flex flex-column justify-content-end">
                                    <div class="d-flex justify-content-between mb-2 text-muted-custom">
                                        <span>Subtotal:</span>
                                        <span id="pos-subtotal">$500.000</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 text-muted-custom">
                                        <span>IVA (19%):</span>
                                        <span id="pos-tax">$95.000</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-4 border-top border-secondary pt-3">
                                        <span class="h5 mb-0">Total Neto:</span>
                                        <span class="h4 text-emerald mb-0" id="pos-total">$595.000</span>
                                    </div>
                                    <button class="btn btn-emerald w-100 py-3 fw-bold" onclick="alert('Simulación: Venta registrada con éxito. Inventario actualizado en tiempo real. (RN04)')">Facturar Venta</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Client Tab -->
                    <div class="tab-pane fade" id="client-tab">
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-secondary border-opacity-25">
                            <h5 class="mb-0">Portal del Agricultor</h5>
                            <span class="badge bg-emerald text-dark">Sesión Iniciada</span>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="list-group list-group-flush rounded bg-dark border border-secondary border-opacity-25">
                                    <a href="#" class="list-group-item list-group-item-action bg-transparent text-emerald border-secondary border-opacity-25"><i class="bi bi-box me-2"></i>Catálogo Insumos</a>
                                    <a href="#" class="list-group-item list-group-item-action bg-transparent text-light border-secondary border-opacity-25"><i class="bi bi-receipt me-2"></i>Mis Facturas</a>
                                    <a href="#" class="list-group-item list-group-item-action bg-transparent text-light border-0"><i class="bi bi-clock-history me-2"></i>Historial de Compras</a>
                                </div>
                            </div>
                            <div class="col-md-9 mt-4 mt-md-0">
                                <div class="input-group mb-4">
                                    <input type="text" class="form-control bg-dark text-light border-secondary" placeholder="Buscar por compuesto activo o marca comercial...">
                                    <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="card-glass p-3">
                                            <span class="badge bg-success mb-2">Disponible</span>
                                            <h6 class="fw-bold">Fungicida Amistar Top 1L</h6>
                                            <p class="text-muted-custom small mb-2">Azoxystrobin + Difenoconazole</p>
                                            <div class="text-emerald fw-bold">$125.000</div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="card-glass p-3 opacity-50">
                                            <span class="badge bg-danger mb-2">Agotado</span>
                                            <h6 class="fw-bold">Fertilizante DAP 18-46-0</h6>
                                            <p class="text-muted-custom small mb-2">Fosfato Diamónico - Bulto 50kg</p>
                                            <div class="text-emerald fw-bold">$160.000</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Footer -->
    <footer class="bg-dark text-center py-4 border-top border-secondary border-opacity-25">
        <div class="container">
            <p class="text-muted-custom small mb-0">&copy; 2026 AgroStock - Sistema de Gestión de Inventario Agrícola. Desarrollado con PHP 8.3 y MySQL.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js for Admin Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Interactive Scripts -->
    <script>
        // Init Admin Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('profitChart');
            if(ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Utilidad Neta (Millones COP)',
                            data: [12, 19, 15, 25, 22, 30],
                            borderColor: '#52b788',
                            backgroundColor: 'rgba(82, 183, 136, 0.2)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { grid: { color: 'rgba(255, 255, 255, 0.1)' } },
                            x: { grid: { color: 'rgba(255, 255, 255, 0.1)' } }
                        }
                    }
                });
            }
        });

        // Simulate POS Add
        let added = false;
        function simulatePOSAdd() {
            if(added) {
                alert("Simulación: Regla de Negocio RN01 - Stock insuficiente para esta operación.");
                return;
            }
            const tbody = document.getElementById('pos-tbody');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>Urea Granulada 50kg<br><small class="text-muted">Stock: 40 Bultos</small></td>
                <td>1</td>
                <td>$120.000</td>
                <td>$120.000</td>
            `;
            tbody.appendChild(tr);
            
            document.getElementById('pos-subtotal').innerText = "$620.000";
            document.getElementById('pos-tax').innerText = "$117.800";
            document.getElementById('pos-total').innerText = "$737.800";
            added = true;
        }


    </script>
</body>
</html>