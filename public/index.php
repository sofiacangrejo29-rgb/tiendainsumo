<?php
/**
 * AgroStock PRO - Sistema de Gestión de Inventario y Ventas de Insumos Agrícolas
 * Página de Presentación e Interfaz Profesional Portal
 * 
 * Autor: Rubén Darío Delgado Cruz
 * Versión: 1.1 (Optimizada y Expandida)
 * Stack: PHP 8.3 + MySQL 8.0 + Bootstrap 5.3
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AgroStock PRO - Sistema profesional de control de inventarios, stock y punto de venta para insumos agrícolas. Diseñado con PHP 8.3 y MySQL 8.0.">
    <title>AgroStock PRO - Sistema de Inventario y Ventas Agrícolas</title>
    
    <!-- Google Fonts: Outfit (Headings) & Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom CSS Styles System -->
    <style>
        :root {
            --primary-green: #0f5132;
            --primary-green-rgb: 15, 81, 50;
            --accent-emerald: #198754;
            --accent-emerald-rgb: 25, 135, 84;
            --soft-green: #e1eedd;
            --dark-navy: #090e16;
            --dark-card: #111823;
            --dark-border: #1e293b;
            --dark-text: #f8fafc;
            --text-muted: #94a3b8;
            --warning-amber: #f59e0b;
            --danger-red: #ef4444;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
        }

        /* Navbar Styling */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all var(--transition-speed) ease;
        }

        .navbar-custom.scrolled {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand-custom {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-green);
            letter-spacing: -0.5px;
        }

        .navbar-brand-custom span {
            color: var(--accent-emerald);
        }

        .nav-link-custom {
            font-weight: 500;
            color: #475569;
            margin: 0 10px;
            transition: color var(--transition-speed);
        }

        .nav-link-custom:hover {
            color: var(--accent-emerald);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #091e13 0%, #030805 100%);
            position: relative;
            padding: 140px 0 100px 0;
            color: white;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(25, 135, 84, 0.15) 0%, rgba(0,0,0,0) 70%);
            z-index: 1;
            pointer-events: none;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(15, 81, 50, 0.2) 0%, rgba(0,0,0,0) 70%);
            z-index: 1;
            pointer-events: none;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1px;
            background: linear-gradient(to right, #ffffff 50%, #86efac 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: #cbd5e1;
            font-weight: 300;
        }

        /* Floating elements animation */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .floating-badge {
            animation: float 4s ease-in-out infinite;
        }

        /* Premium Buttons */
        .btn-premium-primary {
            background-color: var(--accent-emerald);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(25, 135, 84, 0.4);
            transition: all var(--transition-speed);
        }

        .btn-premium-primary:hover {
            background-color: #146c43;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 135, 84, 0.5);
            color: white;
        }

        .btn-premium-secondary {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            backdrop-filter: blur(10px);
            transition: all var(--transition-speed);
        }

        .btn-premium-secondary:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        /* Stats Bar */
        .stats-bar {
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .stats-card {
            background: white;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 24px;
            transition: transform var(--transition-speed) ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-value {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--primary-green);
            line-height: 1;
        }

        .stats-label {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Features Cards Grid */
        .section-header {
            max-width: 650px;
            margin: 0 auto 60px auto;
        }

        .section-tag {
            text-transform: uppercase;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--accent-emerald);
            letter-spacing: 1.5px;
            display: inline-block;
            margin-bottom: 12px;
            background-color: var(--soft-green);
            padding: 4px 12px;
            border-radius: 30px;
        }

        .feature-card {
            background: white;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 30px;
            height: 100%;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15, 81, 50, 0.08);
            border-color: rgba(25, 135, 84, 0.2);
        }

        .feature-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background-color: var(--soft-green);
            color: var(--primary-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 24px;
            transition: all var(--transition-speed);
        }

        .feature-card:hover .feature-icon-wrapper {
            background-color: var(--primary-green);
            color: white;
        }

        /* Interactive Showcase & POS Section */
        .showcase-section {
            background-color: #f1f5f9;
            padding: 80px 0;
        }

        .showcase-nav-btn {
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid transparent;
            background-color: transparent;
            color: #64748b;
            transition: all 0.3s;
        }

        .showcase-nav-btn.active {
            background-color: var(--primary-green);
            color: white;
            box-shadow: 0 4px 12px rgba(15, 81, 50, 0.3);
        }

        .product-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            transition: all 0.3s;
            position: relative;
        }

        .product-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transform: translateY(-3px);
            border-color: rgba(25, 135, 84, 0.3);
        }

        .category-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background-color: rgba(255,255,255,0.95);
            color: var(--primary-green);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border: 1px solid rgba(15, 81, 50, 0.1);
        }

        .product-icon-box {
            height: 120px;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-green);
        }

        .stock-indicator {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stock-safe {
            color: var(--accent-emerald);
        }

        .stock-warning {
            color: var(--warning-amber);
        }

        .stock-critical {
            color: var(--danger-red);
        }

        /* POS Cart Drawer */
        .cart-panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            position: sticky;
            top: 100px;
        }

        .cart-items-container {
            max-height: 280px;
            overflow-y: auto;
        }

        .cart-item-row {
            border-bottom: 1px solid #f1f5f9;
            padding: 12px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-item-row:last-child {
            border-bottom: none;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            width: fit-content;
        }

        .quantity-btn {
            background-color: #f1f5f9;
            border: none;
            width: 28px;
            height: 28px;
            font-size: 0.9rem;
            font-weight: bold;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .quantity-btn:hover {
            background-color: #e2e8f0;
        }

        .quantity-input {
            width: 32px;
            text-align: center;
            border: none;
            font-size: 0.85rem;
            font-weight: 600;
            background: white;
        }

        /* Dashboard Preview - Dark Theme Mode */
        .dashboard-mockup {
            background-color: var(--dark-navy);
            color: var(--dark-text);
            border-radius: 20px;
            border: 1px solid var(--dark-border);
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            position: relative;
        }

        .dashboard-header {
            border-bottom: 1px solid var(--dark-border);
            padding-bottom: 16px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .db-badge {
            background-color: rgba(25, 135, 84, 0.15);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.3);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 30px;
        }

        .db-indicator-card {
            background-color: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s;
        }

        .db-indicator-card:hover {
            border-color: rgba(74, 222, 128, 0.4);
            box-shadow: 0 4px 20px rgba(74, 222, 128, 0.1);
        }

        .db-kpi-value {
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: white;
        }

        .db-table {
            color: var(--dark-text);
            font-size: 0.85rem;
        }

        .db-table th {
            color: var(--text-muted);
            border-bottom-color: var(--dark-border);
            font-weight: 600;
        }

        .db-table td {
            border-bottom-color: rgba(255, 255, 255, 0.05);
            padding: 10px 8px;
            vertical-align: middle;
        }

        /* Glassmorphic Login Card */
        .login-card-container {
            background: linear-gradient(135deg, #0f2216 0%, #060d09 100%);
            padding: 80px 0;
            color: white;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
        }

        .login-role-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 12px;
            border-radius: 10px;
            text-align: left;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .login-role-btn:hover {
            background: rgba(25, 135, 84, 0.2);
            border-color: var(--accent-emerald);
            transform: translateX(5px);
        }

        .login-role-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background-color: rgba(25, 135, 84, 0.2);
            color: #4ade80;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-right: 15px;
        }

        /* Tech architecture diagram styling */
        .arch-box {
            border: 1px solid var(--dark-border);
            background-color: var(--dark-card);
            border-radius: 12px;
            padding: 24px;
            height: 100%;
            transition: all 0.3s;
        }

        .arch-box:hover {
            border-color: var(--accent-emerald);
        }

        /* Printable Invoice Styling */
        .invoice-print {
            padding: 30px;
            background-color: white;
            color: #333;
            font-family: 'Courier New', Courier, monospace;
            border: 1px dashed #ccc;
        }

        .invoice-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        /* Footer */
        .footer {
            background-color: #030712;
            color: #94a3b8;
            padding: 80px 0 30px 0;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-logo {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            color: white;
        }

        .footer-logo span {
            color: var(--accent-emerald);
        }

        .footer h5 {
            color: white;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s;
            display: block;
            margin-bottom: 12px;
        }

        .footer-link:hover {
            color: white;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--text-muted);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-emerald);
        }
    </style>
</head>
<body>

    <!-- Header / Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="#">
                <i class="bi bi-shield-check-fill me-2"></i>Agro<span>Stock</span> <small class="text-uppercase text-xs" style="font-size: 0.65rem; background: var(--primary-green); color: white; padding: 2px 8px; border-radius: 4px; vertical-align: middle;">Pro</small>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#caracteristicas">Características</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#catalogo">Simulador POS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#dashboard">Dashboard en Vivo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#arquitectura">Arquitectura</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-premium-primary" href="#ingresar">
                            <i class="bi bi-person-fill me-2"></i>Acceso Sistema
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="inicio" class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 text-center text-lg-start">
                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-3 py-2 rounded-pill mb-4 floating-badge d-inline-flex align-items-center">
                        <i class="bi bi-star-fill text-warning me-2 animate-pulse"></i> Tecnología Base: PHP 8.3 & MySQL 8.0
                    </span>
                    <h1 class="hero-title mb-4">
                        Control Inteligente de Inventario y Ventas del Agro
                    </h1>
                    <p class="hero-subtitle mb-5 px-3 px-lg-0">
                        Optimice el control de existencias, gestione trazabilidad de lotes, alertas críticas de stock mínimo y administre la facturación del mostrador en tiempo real. Construido específicamente para el sector agrícola.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <a href="#catalogo" class="btn btn-premium-primary btn-lg">
                            <i class="bi bi-cart-dash me-2"></i>Probar Simulador POS
                        </a>
                        <a href="#dashboard" class="btn btn-premium-secondary btn-lg">
                            <i class="bi bi-speedometer2 me-2"></i>Ver Dashboard Demo
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <!-- Dynamic floating card showcase -->
                    <div class="position-relative d-inline-block p-4">
                        <div class="floating-badge bg-white text-dark rounded-4 shadow-lg p-4 text-start border border-light" style="max-width: 380px; transform: rotate(-2deg); position: relative; z-index: 2;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5 py-1">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Alerta de Stock Crítico
                                </span>
                                <small class="text-muted">SKU: INS-302</small>
                            </div>
                            <h5 class="mb-1 text-dark">Fungicida Amistar Opti</h5>
                            <p class="text-muted small mb-3">Categoría: Fungicidas</p>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <small class="text-muted d-block">Stock Actual</small>
                                    <strong class="text-danger fs-3">4 Baldes</strong>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Mínimo Parametrizado</small>
                                    <span class="badge bg-secondary">6 Baldes</span>
                                </div>
                            </div>
                            <hr class="my-3 opacity-50">
                            <div class="d-flex justify-content-between align-items-center text-xs text-muted">
                                <span><i class="bi bi-clock me-1"></i> Vence Lote: 15-Oct-2026</span>
                            </div>
                        </div>
                        
                        <div class="floating-badge bg-dark text-white rounded-4 shadow-lg p-4 text-start border border-secondary border-opacity-25" style="max-width: 360px; transform: rotate(3deg); position: absolute; top: 120px; left: -30px; z-index: 1; opacity: 0.95;">
                            <div class="d-flex justify-content-between mb-3 align-items-center">
                                <span class="db-badge">Venta POS Reciente</span>
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            </div>
                            <div class="mb-3">
                                <h6 class="mb-0 text-white">Factura Secuencial: #FAC-01456</h6>
                                <small class="text-success text-opacity-75">Método: Efectivo Caja 01</small>
                            </div>
                            <div class="d-flex justify-content-between text-sm">
                                <span class="text-secondary">Total Venta con IVA</span>
                                <strong class="text-white">$145.50 USD</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Quick Stats Bar -->
    <section class="stats-bar container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="stats-card text-center text-sm-start d-flex flex-column flex-sm-row align-items-center gap-3">
                    <div class="feature-icon-wrapper m-0">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="stats-value">450+</div>
                        <div class="stats-label">Insumos Registrados</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stats-card text-center text-sm-start d-flex flex-column flex-sm-row align-items-center gap-3">
                    <div class="feature-icon-wrapper m-0" style="background-color: rgba(25, 135, 84, 0.1); color: var(--accent-emerald);">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="stats-value">99.8%</div>
                        <div class="stats-label">Trazabilidad de Lotes</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stats-card text-center text-sm-start d-flex flex-column flex-sm-row align-items-center gap-3">
                    <div class="feature-icon-wrapper m-0" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning-amber);">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div>
                        <div class="stats-value">15k+</div>
                        <div class="stats-label">Ventas Procesadas</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stats-card text-center text-sm-start d-flex flex-column flex-sm-row align-items-center gap-3">
                    <div class="feature-icon-wrapper m-0" style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger-red);">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <div>
                        <div class="stats-value">0%</div>
                        <div class="stats-label">Inventario Negativo (RN01)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="caracteristicas" class="py-5" style="margin-top: 60px;">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag">Especificaciones SRS</span>
                <h2 class="fs-1 fw-bold text-dark mb-3">Diseño Funcional de Alto Rendimiento</h2>
                <p class="text-muted">Cumple estrictamente con las normativas contables y requerimientos de almacenamiento del agro descritos en la ficha técnica.</p>
            </div>
            <div class="row g-4">
                <!-- RF05: Ficha técnica y catálogo -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-journals"></i>
                        </div>
                        <h4 class="h5 text-dark mb-3">Ficha Técnica & Catálogos</h4>
                        <p class="text-muted small mb-0">
                            Indexación detallada de productos químicos con códigos SKU, precios validados de compra contra precios de venta (RN06) y clasificaciones multidimensionales jerárquicas obligatorias.
                        </p>
                    </div>
                </div>
                <!-- RF06: Monitoreo automático alertas -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning-amber);">
                            <i class="bi bi-bell"></i>
                        </div>
                        <h4 class="h5 text-dark mb-3">Alertas Críticas de Stock</h4>
                        <p class="text-muted small mb-0">
                            Algoritmo síncrono que evalúa el stock disponible contra el umbral mínimo definido. Dispara advertencias visuales y notificaciones automáticas previniendo roturas de stock.
                        </p>
                    </div>
                </div>
                <!-- RF10: POS Venta -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper" style="background-color: rgba(25, 135, 84, 0.1); color: var(--accent-emerald);">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <h4 class="h5 text-dark mb-3">Procesamiento POS Atómico</h4>
                        <p class="text-muted small mb-0">
                            Módulo de mostrador bajo modelo atómico transaccional. En caso de fallas de red, revierte la operación garantizando consistencia. Validado en caliente contra existencias físicas reales (RN01).
                        </p>
                    </div>
                </div>
                <!-- RF11: Facturas legales -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper" style="background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0;">
                            <i class="bi bi-receipt-cutoff"></i>
                        </div>
                        <h4 class="h5 text-dark mb-3">Facturación e Impuestos</h4>
                        <p class="text-muted small mb-0">
                            Estructuración de facturas con desgloses fiscales (IVA contable), generación en formato secuencial legal, descargas PDF para despacho de camiones e impresión POS de tickets.
                        </p>
                    </div>
                </div>
                <!-- RF07/RF08: Logística Kardex -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper" style="background-color: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <h4 class="h5 text-dark mb-3">Trazabilidad de Kardex</h4>
                        <p class="text-muted small mb-0">
                            Log totalizador para registrar ingresos por abastecimiento a proveedores y egresos especiales justificados (daños, mermas físicas, vencimientos químicos y auditorías de inventario).
                        </p>
                    </div>
                </div>
                <!-- RF15/RF16: BI & Utilidad -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper" style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger-red);">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h4 class="h5 text-dark mb-3">Márgenes y Utilidad Real</h4>
                        <p class="text-muted small mb-0">
                            Cálculo automatizado de utilidades netas en base al costo de adquisición directo. Análisis financieros filtrables por periodos, reservados para la toma de decisiones del Administrador.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Showcase: Product Catalog & POS Simulator -->
    <section id="catalogo" class="showcase-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-tag" style="background-color: #dbeafe; color: #1e40af;">Simulador Interactivo</span>
                <h2 class="fs-1 fw-bold text-dark mb-3">Entorno de Venta & Catálogo</h2>
                <p class="text-muted">Agregue productos al carrito de mostrador, simule una compra con reglas de negocio del sistema y genere una factura fiscal legal.</p>
            </div>
            
            <div class="row g-4">
                <!-- Products Catalog (Left column) -->
                <div class="col-lg-8">
                    <!-- Filter bar -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <button class="showcase-nav-btn active" onclick="filterCatalog('todos')">Todos</button>
                        <button class="showcase-nav-btn" onclick="filterCatalog('fertilizantes')">Fertilizantes</button>
                        <button class="showcase-nav-btn" onclick="filterCatalog('semillas')">Semillas</button>
                        <button class="showcase-nav-btn" onclick="filterCatalog('herbicidas')">Herbicidas</button>
                        <button class="showcase-nav-btn" onclick="filterCatalog('fungicidas')">Fungicidas</button>
                        <button class="showcase-nav-btn" onclick="filterCatalog('insecticidas')">Insecticidas</button>
                        <button class="showcase-nav-btn" onclick="filterCatalog('herramientas')">Herramientas</button>
                    </div>
                    
                    <!-- Products Grid -->
                    <div class="row g-3" id="products-catalog-grid">
                        <!-- Dynamic JS injection of products -->
                    </div>
                </div>
                
                <!-- POS Cart Drawer (Right column) -->
                <div class="col-lg-4">
                    <div class="cart-panel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="h5 text-dark mb-0"><i class="bi bi-cart3 me-2"></i>Caja POS Mostrador</h4>
                            <span class="badge bg-success" id="cart-item-count">0 Ítems</span>
                        </div>
                        
                        <!-- Client selector -->
                        <div class="mb-3">
                            <label for="client-select" class="form-label small fw-semibold text-muted">Cliente Registrado (RF09)</label>
                            <select class="form-select form-select-sm" id="client-select">
                                <option value="1">Consumidor Final (111111111)</option>
                                <option value="2">Hacienda El Porvenir (NIT: 890.302.112-4)</option>
                                <option value="3">Cooperativa Agraria Cafetera (NIT: 900.540.321-1)</option>
                                <option value="4">María Elena Gómez (RUT: 42.102.394)</option>
                            </select>
                        </div>
                        
                        <hr class="my-3 opacity-25">
                        
                        <!-- Cart items list -->
                        <div class="cart-items-container mb-3" id="cart-items-container">
                            <div class="text-center py-5 text-muted small">
                                <i class="bi bi-basket fs-2 d-block mb-2 text-opacity-50"></i>
                                Carrito vacío. Agregue insumos del catálogo de la izquierda.
                            </div>
                        </div>
                        
                        <div class="bg-light p-3 rounded-3 mb-4">
                            <div class="d-flex justify-content-between mb-2 small text-muted">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">$0.00 USD</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small text-muted">
                                <span>Impuesto IVA (19%)</span>
                                <span id="summary-tax">$0.00 USD</span>
                            </div>
                            <hr class="my-2 opacity-50">
                            <div class="d-flex justify-content-between align-items-center mb-0">
                                <span class="fw-bold text-dark">Total Transacción</span>
                                <strong class="fs-5 text-success" id="summary-total">$0.00 USD</strong>
                            </div>
                            <!-- Profit Margin (Visible for POS Demo transparency/Admin feature preview) -->
                            <div class="d-flex justify-content-between mt-2 pt-2 border-top border-secondary border-opacity-10 text-xs text-muted" id="margin-view">
                                <span><i class="bi bi-graph-up text-success me-1"></i> Margen Ganancia Neto (RF15)</span>
                                <span id="summary-margin" class="fw-semibold text-success">$0.00 USD</span>
                            </div>
                        </div>
                        
                        <button class="btn btn-premium-primary w-100 btn-lg py-2.5" onclick="processPOSCheckout()">
                            <i class="bi bi-patch-check-fill me-2"></i>Emitir Factura Legal (RN03)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Simulated Live Dashboard (Admin KPIs & Graphics Showcase) -->
    <section id="dashboard" class="py-5" style="background-color: #0b0f19;">
        <div class="container">
            <div class="section-header text-center mb-5">
                <span class="section-tag" style="background-color: rgba(74, 222, 128, 0.15); color: #4ade80;">Módulo de Gerencia</span>
                <h2 class="fs-1 fw-bold text-white mb-3">Dashboard de Analítica & KPIs</h2>
                <p class="text-secondary">Visualice las ventas totales, alertas críticas de abastecimiento y la rentabilidad neta diaria/mensual (RF16) actualizada dinámicamente.</p>
            </div>
            
            <div class="dashboard-mockup">
                <div class="dashboard-header">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 12px; height: 12px; border-radius: 50%; background-color: #4ade80; box-shadow: 0 0 10px #4ade80;"></div>
                        <span class="fw-bold text-white">Panel Administrativo Central</span>
                        <span class="db-badge ms-2"><i class="bi bi-clock-history me-1"></i> Sincronizado</span>
                    </div>
                    <div class="text-secondary small">
                        Rol Activo: <strong class="text-white">Administrador</strong>
                    </div>
                </div>
                
                <!-- KPI Indicators Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="db-indicator-card">
                            <div class="text-secondary small mb-1">Total Ventas (Hoy)</div>
                            <div class="db-kpi-value mb-1" id="kpi-today-sales">$12,450.00</div>
                            <span class="text-success small"><i class="bi bi-arrow-up-right me-1"></i>+12.5% vs ayer</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="db-indicator-card">
                            <div class="text-secondary small mb-1">Transacciones POS</div>
                            <div class="db-kpi-value mb-1" id="kpi-pos-count">142</div>
                            <span class="text-success small"><i class="bi bi-people me-1"></i>Cajas activas</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="db-indicator-card">
                            <div class="text-secondary small mb-1">Alertas Stock Mínimo</div>
                            <div class="db-kpi-value mb-1 text-warning" id="kpi-stock-alerts">3</div>
                            <span class="text-warning small" id="kpi-stock-alerts-sub">Faltan insumos en bodega</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="db-indicator-card">
                            <div class="text-secondary small mb-1">Utilidad Neta Estimada (RF15)</div>
                            <div class="db-kpi-value mb-1 text-success" id="kpi-net-profit">$4,980.00</div>
                            <span class="text-success small"><i class="bi bi-pie-chart me-1"></i>Margen prom: ~40%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Analytics Chart & Critical stock inventory -->
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="db-indicator-card h-100">
                            <h5 class="text-white mb-4"><i class="bi bi-bar-chart-line me-2 text-success"></i>Tendencia Financiera del Periodo (6 Meses)</h5>
                            <!-- Chart.js Container -->
                            <div style="position: relative; height:280px; width:100%">
                                <canvas id="financialTrendChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-5">
                        <div class="db-indicator-card h-100">
                            <h5 class="text-white mb-4"><i class="bi bi-exclamation-octagon me-2 text-danger"></i>Alertas de Abastecimiento Crítico (RF06/RF13)</h5>
                            <div class="table-responsive">
                                <table class="table db-table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Stock</th>
                                            <th>Mínimo</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="db-alerts-table-body">
                                        <!-- Dynamic JS Injection of stock warnings -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <small class="text-secondary"><i class="bi bi-info-circle me-1"></i> Comprar a proveedores logísticos (RF03) para abastecer stock.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technical Architecture & Specifications Section -->
    <section id="arquitectura" class="py-5" style="background-color: #0d121e; border-top: 1px solid #1e293b; color: white;">
        <div class="container py-4">
            <div class="section-header text-center">
                <span class="section-tag" style="background-color: rgba(99, 102, 241, 0.15); color: #818cf8;">Planos Técnicos</span>
                <h2 class="fs-1 fw-bold text-white mb-3">Arquitectura MVC & Ecosistema RBAC</h2>
                <p class="text-secondary">Estructuración modular de la lógica del sistema dividida estrictamente según la ingeniería de requerimientos.</p>
            </div>
            
            <!-- MVC Blueprint Grid -->
            <h3 class="h5 text-center text-secondary mb-4 text-uppercase tracking-wider">Patrón Arquitectónico Modelo-Vista-Controlador</h3>
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="arch-box text-center">
                        <div class="feature-icon-wrapper mx-auto mb-3" style="background-color: rgba(239, 68, 68, 0.15); color: #f87171;">
                            <i class="bi bi-database-fill-gear"></i>
                        </div>
                        <h4 class="h5 text-white">MODELO (Model)</h4>
                        <p class="text-secondary small mb-3">Persistencia de datos y conexión PDO segura a MySQL 8.0. Representa los insumos, clientes, ventas y trazabilidad contable.</p>
                        <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-25 px-2.5 py-1">Carpeta: /modelos</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="arch-box text-center">
                        <div class="feature-icon-wrapper mx-auto mb-3" style="background-color: rgba(99, 102, 241, 0.15); color: #818cf8;">
                            <i class="bi bi-window-fullscreen"></i>
                        </div>
                        <h4 class="h5 text-white">VISTA (View)</h4>
                        <p class="text-secondary small mb-3">Interfaces de usuario e interacciones HTML5 fluidas enriquecidas con componentes interactivos y rejilla responsive de Bootstrap 5.3.</p>
                        <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-25 px-2.5 py-1">Carpeta: /vistas</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="arch-box text-center">
                        <div class="feature-icon-wrapper mx-auto mb-3" style="background-color: rgba(74, 222, 128, 0.15); color: #4ade80;">
                            <i class="bi bi-shuffle"></i>
                        </div>
                        <h4 class="h5 text-white">CONTROLADOR (Controller)</h4>
                        <p class="text-secondary small mb-3">Intermediario lógico de peticiones HTTP en PHP 8.3. Ejecuta validaciones críticas de reglas de negocio antes de modificar la BD.</p>
                        <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-25 px-2.5 py-1">Carpeta: /controladores</span>
                    </div>
                </div>
            </div>
            
            <hr class="my-5 opacity-25">
            
            <!-- RBAC Simulator Section -->
            <div class="row align-items-center gy-5" id="ingresar">
                <div class="col-lg-6">
                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-shield-lock-fill me-1"></i> Control de Acceso RBAC (RF02)
                    </span>
                    <h2 class="fw-bold mb-4">Acceso Unificado al Software</h2>
                    <p class="text-secondary mb-4">
                        El sistema restringe de manera estricta el acceso a los módulos basándose en el perfil de sesión asignado al usuario. Seleccione un rol de prueba a la derecha para experimentar la simulación de acceso.
                    </p>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-3">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <div>
                                <h6 class="mb-0 text-white">Seguridad de Encriptado (RNF01)</h6>
                                <p class="text-secondary small mb-0">Contraseñas encriptadas mediante hashes irreversibles BCRYPT.</p>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <div>
                                <h6 class="mb-0 text-white">Destrucción de Sesión por Inactividad</h6>
                                <p class="text-secondary small mb-0">Protección del terminal POS tras 20 minutos de inactividad.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Role Picker Portal Mockup -->
                <div class="col-lg-6">
                    <div class="login-card">
                        <h4 class="text-white mb-3 text-center">Portal de Acceso Rápido</h4>
                        <p class="text-secondary small text-center mb-4">Seleccione el rol de usuario para ingresar a la simulación del panel operativo.</p>
                        
                        <div class="d-flex flex-column gap-3">
                            <button class="login-role-btn" onclick="simulateLogin('admin')">
                                <div class="login-role-icon"><i class="bi bi-key-fill"></i></div>
                                <div>
                                    <strong class="d-block text-white">Administrador de Bodega / Dueño</strong>
                                    <span class="text-secondary small" style="font-size:0.75rem;">Control total, márgenes de ganancia, CRUD usuarios y auditorías.</span>
                                </div>
                            </button>
                            
                            <button class="login-role-btn" onclick="simulateLogin('vendedor')">
                                <div class="login-role-icon" style="background-color:rgba(13,202,240,0.15); color:#22d3ee;"><i class="bi bi-cart4"></i></div>
                                <div>
                                    <strong class="d-block text-white">Vendedor / Cajero Mostrador</strong>
                                    <span class="text-secondary small" style="font-size:0.75rem;">Apertura de clientes, procesamiento de ventas (POS) y emisión de facturas.</span>
                                </div>
                            </button>
                            
                            <button class="login-role-btn" onclick="simulateLogin('cliente')">
                                <div class="login-role-icon" style="background-color:rgba(245,158,11,0.15); color:#fbbf24;"><i class="bi bi-person-badge"></i></div>
                                <div>
                                    <strong class="d-block text-white">Cliente de la Distribuidora</strong>
                                    <span class="text-secondary small" style="font-size:0.75rem;">Visualización de catálogo de insumos en tiempo real y descarga de facturas.</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Invoice Generated Modal (RF11 Printable Invoice) -->
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="invoiceModalLabel"><i class="bi bi-check-circle-fill me-2"></i>¡Transacción Exitosa! Factura Emitida</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4" style="background-color: #f8fafc;">
                    <div class="alert alert-success d-flex align-items-center mb-3" role="alert">
                        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                        <div class="small">
                            El stock se ha descontado correctamente del inventario. La factura ha sido registrada bajo la norma tributaria fiscal.
                        </div>
                    </div>
                    
                    <!-- Printable Receipt -->
                    <div class="invoice-print shadow-sm" id="invoice-receipt">
                        <div class="invoice-header">
                            <h4 class="fw-bold mb-1 text-uppercase text-dark">DISTRIBUIDORA AGROSTOCK</h4>
                            <small class="d-block text-muted">NIT: 900.540.321-1 | Calle 10 Nro 20-30</small>
                            <small class="d-block text-muted">Tel: (601) 320-1456 | Agronegocios del País</small>
                            <div class="mt-2 text-xs">
                                <strong class="text-dark">FACTURA DE VENTA: <span id="inv-serial">#FAC-0001</span></strong><br>
                                <span id="inv-date">Fecha: 05-Jun-2026</span>
                            </div>
                        </div>
                        
                        <div class="mb-3 text-xs" style="font-size: 0.8rem;">
                            <strong class="text-dark">Cliente:</strong> <span id="inv-client-name">Consumidor Final</span><br>
                            <strong class="text-dark">RUT/NIT/CC:</strong> <span id="inv-client-doc">111111111</span><br>
                            <strong class="text-dark">Vendedor:</strong> Caja 01 - Rubén Darío
                        </div>
                        
                        <table class="table table-sm text-xs border-top" style="font-size: 0.8rem; font-family: monospace;">
                            <thead>
                                <tr>
                                    <th>Item/Cant</th>
                                    <th class="text-end">Valor Un</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody id="inv-items-body">
                                <!-- Dynamic receipt items -->
                            </tbody>
                        </table>
                        
                        <div class="border-top pt-2 text-end text-xs" style="font-size: 0.8rem; font-family: monospace;">
                            <div>SUBTOTAL: <span id="inv-subtotal">$0.00</span></div>
                            <div>IVA CONTABLE (19%): <span id="inv-tax">$0.00</span></div>
                            <div class="fw-bold fs-6 mt-1 text-dark">TOTAL NETO: <span id="inv-total">$0.00</span></div>
                        </div>
                        
                        <div class="text-center mt-3 pt-3 border-top border-secondary border-opacity-10 text-xs text-muted" style="font-size: 0.75rem;">
                            <p class="mb-1">¡Gracias por apoyar el agro del país!</p>
                            <div class="mx-auto bg-dark text-white p-1 my-2" style="letter-spacing: 5px; width: fit-content; font-size: 0.7rem;">
                                *FAC0001*
                            </div>
                            <small>Soporte de Inventario Digital - AgroStock PRO</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-success" onclick="window.print()">
                        <i class="bi bi-printer-fill me-2"></i>Imprimir Ticket POS
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Simulator Result Toast / Modal -->
    <div class="modal fade" id="roleSimModal" tabindex="-1" aria-labelledby="roleSimModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="roleSimModalLabel"><i class="bi bi-shield-check text-success me-2"></i>Simulador de Roles (RBAC)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="feature-icon-wrapper mx-auto mb-3" id="role-sim-icon-box" style="width: 72px; height: 72px; font-size: 2.25rem;">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h4 class="fw-bold mb-2 text-dark" id="role-sim-title">Rol Simulado</h4>
                    <p class="text-muted small mb-4" id="role-sim-description">Detalles del acceso.</p>
                    
                    <div class="alert alert-secondary text-start small mb-0" id="role-sim-details">
                        Permisos asignados.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <a class="footer-logo mb-3 d-inline-block" href="#">
                        <i class="bi bi-shield-check-fill me-2 text-success"></i>Agro<span>Stock</span>
                    </a>
                    <p class="small text-secondary mb-4" style="max-width: 300px;">
                        Sistema integrado de stock, control logístico y punto de venta para comercializadoras de insumos agrícolas del país.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-secondary hover:text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-secondary hover:text-white"><i class="bi bi-twitter-x fs-5"></i></a>
                        <a href="#" class="text-secondary hover:text-white"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                
                <div class="col-sm-6 col-lg-2">
                    <h5>Módulos</h5>
                    <a href="#catalogo" class="footer-link">Punto de Venta POS</a>
                    <a href="#dashboard" class="footer-link">Dashboard Gerencial</a>
                    <a href="#caracteristicas" class="footer-link">Alertas de Stock</a>
                    <a href="#arquitectura" class="footer-link">Control de Lotes</a>
                </div>
                
                <div class="col-sm-6 col-lg-3">
                    <h5>Categorías Soportadas</h5>
                    <div class="row text-secondary small">
                        <div class="col-6">
                            <span class="d-block mb-2"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i> Fertilizantes</span>
                            <span class="d-block mb-2"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i> Semillas</span>
                            <span class="d-block mb-2"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i> Fungicidas</span>
                        </div>
                        <div class="col-6">
                            <span class="d-block mb-2"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i> Herbicidas</span>
                            <span class="d-block mb-2"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i> Insecticidas</span>
                            <span class="d-block mb-2"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i> Herramientas</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3">
                    <h5>Datos del Desarrollador</h5>
                    <p class="small text-secondary mb-2">
                        Desarrollado para el control tecnológico y de gestión de insumos agrarios.
                    </p>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2"><i class="bi bi-person-fill text-success me-2"></i> Rubén Darío Delgado Cruz</li>
                        <li class="mb-2"><i class="bi bi-code-slash text-success me-2"></i> PHP 8.3 & MySQL 8.0 MVC</li>
                        <li class="mb-2"><i class="bi bi-geo-alt-fill text-success me-2"></i> Laragon Local Server</li>
                    </ul>
                </div>
            </div>
            
            <hr class="opacity-10 my-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary">
                <p class="mb-0">© 2026 AgroStock PRO. Todos los derechos reservados.</p>
                <div class="d-flex gap-3 mt-3 mt-md-0">
                    <a href="#" class="text-secondary text-decoration-none">Políticas de Privacidad</a>
                    <span>•</span>
                    <a href="#" class="text-secondary text-decoration-none">Términos de Licencia</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js for beautiful graphs -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Application Simulation Engine (Vanilla JS) -->
    <script>
        // --- 1. MOCK DATABASE STATE ---
        const categories = {
            'fertilizantes': 'Fertilizantes',
            'semillas': 'Semillas',
            'herbicidas': 'Herbicidas',
            'fungicidas': 'Fungicidas',
            'insecticidas': 'Insecticidas',
            'herramientas': 'Herramientas'
        };

        const products = [
            { id: 1, name: 'Urea Granulada 46%', sku: 'INS-001', category: 'fertilizantes', buyPrice: 28.00, sellPrice: 45.00, stock: 15, minStock: 10, icon: '🌱' },
            { id: 2, name: 'Semilla de Maíz DEKALB', sku: 'INS-002', category: 'semillas', buyPrice: 75.00, sellPrice: 120.00, stock: 8, minStock: 5, icon: '🌽' },
            { id: 3, name: 'Glifosato Roundup Activo', sku: 'INS-003', category: 'herbicidas', buyPrice: 20.00, sellPrice: 35.00, stock: 25, minStock: 12, icon: '💧' },
            { id: 4, name: 'Fungicida Amistar Opti 5L', sku: 'INS-004', category: 'fungicidas', buyPrice: 40.00, sellPrice: 65.00, stock: 4, minStock: 6, icon: '🍄' },
            { id: 5, name: 'Insecticida Cipermetrina', sku: 'INS-005', category: 'insecticidas', buyPrice: 10.00, sellPrice: 18.00, stock: 12, minStock: 8, icon: '🦟' },
            { id: 6, name: 'Tijera de Podar Tramontina', sku: 'INS-006', category: 'herramientas', buyPrice: 14.00, sellPrice: 22.00, stock: 3, minStock: 4, icon: '✂️' },
            { id: 7, name: 'Fertilizante NPK 15-15-15', sku: 'INS-007', category: 'fertilizantes', buyPrice: 32.00, sellPrice: 50.00, stock: 30, minStock: 15, icon: '🍂' },
            { id: 8, name: 'Semilla Hortaliza Variada', sku: 'INS-008', category: 'semillas', buyPrice: 8.00, sellPrice: 15.00, stock: 0, minStock: 5, icon: '🥬' }
        ];

        const clients = {
            '1': { name: 'Consumidor Final', doc: '111111111' },
            '2': { name: 'Hacienda El Porvenir', doc: 'NIT: 890.302.112-4' },
            '3': { name: 'Cooperativa Agraria Cafetera', doc: 'NIT: 900.540.321-1' },
            '4': { name: 'María Elena Gómez', doc: 'RUT: 42.102.394' }
        };

        // Simulated transacted values
        let currentSalesSum = 12450.00;
        let currentSalesCount = 142;
        let currentNetProfit = 4980.00;
        let serialCounter = 1457;

        // Shopping Cart State
        let cart = [];

        // --- 2. INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', () => {
            renderCatalog('todos');
            updateCartUI();
            updateDashboardKPIs();
            renderDashboardAlerts();
            initChart();
            
            // Navbar scroll listener
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('.navbar-custom');
                if (window.scrollY > 50) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            });
        });

        // --- 3. CATALOG RENDER & FILTER ---
        function renderCatalog(filter = 'todos') {
            const grid = document.getElementById('products-catalog-grid');
            grid.innerHTML = '';
            
            const filteredProducts = filter === 'todos' 
                ? products 
                : products.filter(p => p.category === filter);
                
            if (filteredProducts.length === 0) {
                grid.innerHTML = `<div class="col-12 text-center text-muted py-5">No se encontraron productos en esta categoría.</div>`;
                return;
            }

            filteredProducts.forEach(product => {
                const isOutOfStock = product.stock === 0;
                const isLowStock = product.stock > 0 && product.stock <= product.minStock;
                
                let stockClass = 'stock-safe';
                let stockLabel = 'Stock Seguro';
                
                if (isOutOfStock) {
                    stockClass = 'stock-critical';
                    stockLabel = 'AGOTADO';
                } else if (isLowStock) {
                    stockClass = 'stock-warning';
                    stockLabel = 'Stock Crítico';
                }
                
                const cardHtml = `
                    <div class="col-md-6 col-xxl-4">
                        <div class="product-card h-100">
                            <span class="category-badge">${categories[product.category]}</span>
                            <div class="product-icon-box">
                                ${product.icon}
                            </div>
                            <div class="p-3">
                                <small class="text-muted d-block mb-1">SKU: ${product.sku}</small>
                                <h5 class="fs-6 text-dark mb-2">${product.name}</h5>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <small class="text-muted d-block" style="font-size:0.75rem;">Existencias</small>
                                        <span class="stock-indicator ${stockClass}">${product.stock} Unids (${stockLabel})</span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block" style="font-size:0.75rem;">Precio</small>
                                        <strong class="text-dark">$${product.sellPrice.toFixed(2)}</strong>
                                    </div>
                                </div>
                                
                                <button class="btn btn-outline-success btn-sm w-100" 
                                    onclick="addProductToCart(${product.id})" 
                                    ${isOutOfStock ? 'disabled' : ''}>
                                    <i class="bi bi-plus-circle me-1"></i> ${isOutOfStock ? 'Sin Existencias' : 'Agregar a Caja'}
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.insertAdjacentHTML('beforeend', cardHtml);
            });
        }

        function filterCatalog(category) {
            // Update button active state
            const buttons = document.querySelectorAll('.showcase-nav-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Find clicked button
            const clickedBtn = Array.from(buttons).find(btn => btn.textContent.toLowerCase() === category || (category === 'todos' && btn.textContent === 'Todos'));
            if (clickedBtn) clickedBtn.classList.add('active');
            
            renderCatalog(category);
        }

        // --- 4. CART & POS OPERATIONS ---
        function addProductToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            // Business Rule: Check Stock Availability
            if (product.stock <= 0) {
                alert(`Error (RN01): El insumo "${product.name}" se encuentra agotado.`);
                return;
            }

            const existingCartItem = cart.find(item => item.product.id === productId);

            if (existingCartItem) {
                if (existingCartItem.quantity + 1 > product.stock) {
                    alert(`Restricción de Inventario (RN01): No puedes vender más de ${product.stock} unidades de este producto. Stock actual insuficiente.`);
                    return;
                }
                existingCartItem.quantity += 1;
            } else {
                cart.push({ product: product, quantity: 1 });
            }

            updateCartUI();
        }

        function updateCartQty(productId, delta) {
            const item = cart.find(item => item.product.id === productId);
            if (!item) return;

            const newQty = item.quantity + delta;
            
            if (newQty <= 0) {
                cart = cart.filter(item => item.product.id !== productId);
            } else {
                // Rule validation on manual quantity increment
                if (newQty > item.product.stock) {
                    alert(`Restricción de Inventario (RN01): Solicitud excede las existencias físicas en bodega (${item.product.stock} unidades).`);
                    return;
                }
                item.quantity = newQty;
            }

            updateCartUI();
        }

        function updateCartUI() {
            const container = document.getElementById('cart-items-container');
            const itemCountBadge = document.getElementById('cart-item-count');
            
            container.innerHTML = '';
            itemCountBadge.textContent = `${cart.length} Ítems`;

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-basket fs-2 d-block mb-2 text-opacity-50"></i>
                        Carrito vacío. Agregue insumos del catálogo de la izquierda.
                    </div>
                `;
                document.getElementById('summary-subtotal').textContent = '$0.00 USD';
                document.getElementById('summary-tax').textContent = '$0.00 USD';
                document.getElementById('summary-total').textContent = '$0.00 USD';
                document.getElementById('summary-margin').textContent = '$0.00 USD';
                return;
            }

            let subtotal = 0;
            let totalMargin = 0;

            cart.forEach(item => {
                const itemTotal = item.product.sellPrice * item.quantity;
                subtotal += itemTotal;
                
                // Profit = (Sell Price - Acquisition cost) * Qty
                const itemMargin = (item.product.sellPrice - item.product.buyPrice) * item.quantity;
                totalMargin += itemMargin;

                const itemHtml = `
                    <div class="cart-item-row">
                        <div style="flex:1; padding-right:10px;">
                            <h6 class="mb-0 small text-dark fw-semibold text-truncate" style="max-width: 140px;">${item.product.name}</h6>
                            <span class="text-xs text-muted" style="font-size:0.75rem;">$${item.product.sellPrice.toFixed(2)} x Uni</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="updateCartQty(${item.product.id}, -1)">-</button>
                                <input type="text" class="quantity-input" readonly value="${item.quantity}">
                                <button class="quantity-btn" onclick="updateCartQty(${item.product.id}, 1)">+</button>
                            </div>
                            <strong class="text-dark small" style="min-width: 60px; text-align: right;">$${itemTotal.toFixed(2)}</strong>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', itemHtml);
            });

            // Standard tax rate for chemical goods is 19% (IVA)
            const tax = subtotal * 0.19;
            const total = subtotal + tax;

            document.getElementById('summary-subtotal').textContent = `$${subtotal.toFixed(2)} USD`;
            document.getElementById('summary-tax').textContent = `$${tax.toFixed(2)} USD`;
            document.getElementById('summary-total').textContent = `$${total.toFixed(2)} USD`;
            document.getElementById('summary-margin').textContent = `$${totalMargin.toFixed(2)} USD`;
        }

        // POS Checkout Simulation (Atomic Transaction)
        function processPOSCheckout() {
            if (cart.length === 0) {
                alert("La caja está vacía. Agregue insumos agrícolas para procesar una venta.");
                return;
            }

            // Client info
            const clientVal = document.getElementById('client-select').value;
            const selectedClient = clients[clientVal];

            // 1. Transaction Atomic check (check if all quantities are available)
            let checkFailed = false;
            cart.forEach(item => {
                const prod = products.find(p => p.id === item.product.id);
                if (!prod || prod.stock < item.quantity) {
                    alert(`Error de validación (RN01): Stock insuficiente para "${item.product.name}". Disponible: ${prod ? prod.stock : 0} unidades.`);
                    checkFailed = true;
                }
            });

            if (checkFailed) return;

            // 2. Process transaction (Atomic state update)
            let subtotal = 0;
            let totalMargin = 0;
            const itemsReceiptBody = document.getElementById('inv-items-body');
            itemsReceiptBody.innerHTML = '';

            cart.forEach(item => {
                const prod = products.find(p => p.id === item.product.id);
                
                // Decrement stock in database (RN04)
                prod.stock -= item.quantity;

                const itemTotal = item.product.sellPrice * item.quantity;
                subtotal += itemTotal;
                
                const itemMargin = (item.product.sellPrice - item.product.buyPrice) * item.quantity;
                totalMargin += itemMargin;

                // Add item rows to ticket invoice
                const tr = `
                    <tr>
                        <td>${prod.name}<br><small>${item.quantity} x $${prod.sellPrice.toFixed(2)}</small></td>
                        <td class="text-end" style="vertical-align: bottom;">$${prod.sellPrice.toFixed(2)}</td>
                        <td class="text-end" style="vertical-align: bottom;">$${itemTotal.toFixed(2)}</td>
                    </tr>
                `;
                itemsReceiptBody.insertAdjacentHTML('beforeend', tr);
            });

            const tax = subtotal * 0.19;
            const total = subtotal + tax;

            // 3. Update dashboard state
            currentSalesSum += total;
            currentSalesCount += 1;
            currentNetProfit += totalMargin;
            serialCounter += 1;

            // 4. Fill Modal Invoice fields (RF11)
            document.getElementById('inv-serial').textContent = `#FAC-0${serialCounter}`;
            document.getElementById('inv-date').textContent = `Fecha: ${new Date().toLocaleDateString('es-ES', { day: '2-digit', month: 'short', year: 'numeric' })} ${new Date().toLocaleTimeString()}`;
            document.getElementById('inv-client-name').textContent = selectedClient.name;
            document.getElementById('inv-client-doc').textContent = selectedClient.doc;
            
            document.getElementById('inv-subtotal').textContent = `$${subtotal.toFixed(2)} USD`;
            document.getElementById('inv-tax').textContent = `$${tax.toFixed(2)} USD`;
            document.getElementById('inv-total').textContent = `$${total.toFixed(2)} USD`;

            // Reset cart
            cart = [];

            // 5. Sync UI states
            updateCartUI();
            renderCatalog('todos'); // Refresh catalog stock quantities
            updateDashboardKPIs();
            renderDashboardAlerts();
            updateChartData(total);

            // 6. Show printable receipt modal
            const invModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
            invModal.show();
        }

        // --- 5. DASHBOARD CONTROLLER ACTIONS ---
        function updateDashboardKPIs() {
            document.getElementById('kpi-today-sales').textContent = `$${currentSalesSum.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            document.getElementById('kpi-pos-count').textContent = currentSalesCount;
            document.getElementById('kpi-net-profit').textContent = `$${currentNetProfit.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            
            // Count warning stock levels
            const lowStockProductsCount = products.filter(p => p.stock <= p.minStock).length;
            const kpiAlertsElement = document.getElementById('kpi-stock-alerts');
            kpiAlertsElement.textContent = lowStockProductsCount;

            const alertSub = document.getElementById('kpi-stock-alerts-sub');
            if (lowStockProductsCount > 0) {
                kpiAlertsElement.className = 'db-kpi-value text-warning';
                alertSub.textContent = `${lowStockProductsCount} insumos críticos o agotados.`;
                alertSub.className = 'text-warning small';
            } else {
                kpiAlertsElement.className = 'db-kpi-value text-success';
                alertSub.textContent = 'Stock óptimo en todos los insumos.';
                alertSub.className = 'text-success small';
            }
        }

        function renderDashboardAlerts() {
            const tableBody = document.getElementById('db-alerts-table-body');
            tableBody.innerHTML = '';

            const criticalProducts = products.filter(p => p.stock <= p.minStock);

            if (criticalProducts.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">No hay alertas. Inventario en niveles seguros.</td>
                    </tr>
                `;
                return;
            }

            criticalProducts.forEach(p => {
                const isOutOfStock = p.stock === 0;
                
                const statusBadge = isOutOfStock
                    ? `<span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 px-2 py-1">Agotado</span>`
                    : `<span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 px-2 py-1">Stock Crítico</span>`;

                const tr = `
                    <tr>
                        <td class="text-white">${p.icon} ${p.name}</td>
                        <td class="${isOutOfStock ? 'text-danger fw-bold' : 'text-warning'}">${p.stock} Unids</td>
                        <td class="text-secondary">${p.minStock} Unids</td>
                        <td>${statusBadge}</td>
                    </tr>
                `;
                tableBody.insertAdjacentHTML('beforeend', tr);
            });
        }

        // --- 6. CHART.JS CONFIGURATION ---
        let trendChart;
        function initChart() {
            const ctx = document.getElementById('financialTrendChart').getContext('2d');
            
            // Custom emerald/dark green gradient
            const primaryGradient = ctx.createLinearGradient(0, 0, 0, 250);
            primaryGradient.addColorStop(0, 'rgba(74, 222, 128, 0.4)');
            primaryGradient.addColorStop(1, 'rgba(74, 222, 128, 0.0)');

            const orangeGradient = ctx.createLinearGradient(0, 0, 0, 250);
            orangeGradient.addColorStop(0, 'rgba(245, 158, 11, 0.3)');
            orangeGradient.addColorStop(1, 'rgba(245, 158, 11, 0.0)');

            trendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                    datasets: [
                        {
                            label: 'Ingresos por Ventas',
                            data: [8200, 9400, 11200, 10500, 11800, 12450],
                            borderColor: '#4ade80',
                            borderWidth: 3,
                            backgroundColor: primaryGradient,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Egresos (Compras/Logística)',
                            data: [5100, 5800, 6900, 6200, 7100, 7470],
                            borderColor: '#f59e0b',
                            borderWidth: 2,
                            backgroundColor: orangeGradient,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#94a3b8',
                                font: {
                                    family: 'Inter',
                                    size: 11
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: '#1e293b'
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: {
                                    size: 10
                                },
                                callback: function(value) { return '$' + value; }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: {
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        }

        function updateChartData(newSaleValue) {
            if (!trendChart) return;
            // Add sale value to the current month (Jun)
            const currentMonthIndex = 5;
            trendChart.data.datasets[0].data[currentMonthIndex] = currentSalesSum;
            
            // Add purchase cost to the egresos dataset
            // Calculate acquisition cost of recently purchased items
            let acquisitionCost = 0;
            // Since cart is already cleared in checkout, we approximate or can track it.
            // Let's increment egresos slightly representing buying costs to keep graph realistic.
            trendChart.data.datasets[1].data[currentMonthIndex] = (currentSalesSum - currentNetProfit);
            
            trendChart.update();
        }

        // --- 7. ROLE SIMULATOR (RBAC) PORTAL ---
        function simulateLogin(role) {
            const simModal = new bootstrap.Modal(document.getElementById('roleSimModal'));
            const title = document.getElementById('role-sim-title');
            const desc = document.getElementById('role-sim-description');
            const details = document.getElementById('role-sim-details');
            const iconBox = document.getElementById('role-sim-icon-box');

            if (role === 'admin') {
                iconBox.className = 'feature-icon-wrapper mx-auto mb-3 text-success';
                iconBox.style.backgroundColor = 'rgba(74, 222, 128, 0.15)';
                iconBox.innerHTML = '<i class="bi bi-key-fill text-success"></i>';
                
                title.textContent = 'Perfil Simulado: ADMINISTRADOR';
                desc.textContent = 'Nivel superior de acceso operacional e inteligencia comercial.';
                details.innerHTML = `
                    <strong class="d-block mb-2 text-dark">Módulos Habilitados:</strong>
                    <ul class="mb-0 ps-3">
                        <li>Control y edición de catálogos maestros y precios (RN06).</li>
                        <li>Configuración del umbral de stock mínimo y alertas.</li>
                        <li>Análisis de rentabilidad neta real (RF15).</li>
                        <li>CRUD completo de usuarios y asignación de privilegios (RF01).</li>
                        <li>Ajustes de auditoría en bitácoras de inventario (egresos por mermas).</li>
                    </ul>
                `;
            } else if (role === 'vendedor') {
                iconBox.className = 'feature-icon-wrapper mx-auto mb-3 text-info';
                iconBox.style.backgroundColor = 'rgba(13, 202, 240, 0.15)';
                iconBox.innerHTML = '<i class="bi bi-cart4 text-info"></i>';
                
                title.textContent = 'Perfil Simulado: VENDEDOR';
                desc.textContent = 'Personal logístico enfocado en mostrador y facturación rápida.';
                details.innerHTML = `
                    <strong class="d-block mb-2 text-dark">Módulos Habilitados:</strong>
                    <ul class="mb-0 ps-3">
                        <li>Apertura de caja y facturación POS (RF10).</li>
                        <li>Registro rápido de clientes en la base de datos (RF09).</li>
                        <li>Consulta visual de disponibilidad de stock.</li>
                        <li>Impresión de facturas digitales y tickets térmicos (RF11).</li>
                        <li class="text-muted"><i class="bi bi-slash-circle me-1"></i> Bloqueado: Ajustes de costo de adquisición.</li>
                        <li class="text-muted"><i class="bi bi-slash-circle me-1"></i> Bloqueado: Reportes financieros de utilidad gerencial.</li>
                    </ul>
                `;
            } else if (role === 'cliente') {
                iconBox.className = 'feature-icon-wrapper mx-auto mb-3 text-warning';
                iconBox.style.backgroundColor = 'rgba(245, 158, 11, 0.15)';
                iconBox.innerHTML = '<i class="bi bi-person-badge text-warning"></i>';
                
                title.textContent = 'Perfil Simulado: CLIENTE';
                desc.textContent = 'Portal de consulta autónomo para agricultores registrados.';
                details.innerHTML = `
                    <strong class="d-block mb-2 text-dark">Módulos Habilitados:</strong>
                    <ul class="mb-0 ps-3">
                        <li>Consulta de catálogo y precios vigentes en tiempo real.</li>
                        <li>Verificación de stock de insumos por bodega.</li>
                        <li>Descarga en formato PDF de facturas comerciales e historial de compras.</li>
                        <li class="text-muted"><i class="bi bi-slash-circle me-1"></i> Bloqueado: Acceso a la base de datos de proveedores.</li>
                        <li class="text-muted"><i class="bi bi-slash-circle me-1"></i> Bloqueado: Ejecución de transacciones en caja POS.</li>
                    </ul>
                `;
            }

            simModal.show();
        }
    </script>
</body>
</html>
