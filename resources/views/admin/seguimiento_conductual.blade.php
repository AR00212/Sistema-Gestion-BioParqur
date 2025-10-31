<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento Conductual | BIOPARQUE MUNICIPAL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --emerald: #10b981;
            --forest: #047857;
            --sage: #a7f3d0;
            --ivory: #fefefe;
            --charcoal: #1f2937;
            --gold: #f59e0b;
            --coral: #f97316;
            --blue: #3b82f6;
            --purple: #8b5cf6;
            --pink: #ec4899;
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f8fafc;
            color: var(--charcoal);
            overflow-x: hidden;
        }
        
        /* Layout Principal */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--forest) 0%, var(--emerald) 100%);
            color: white;
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }
        
        .logo-section {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo i {
            color: var(--gold);
        }
        
        .nav-section {
            padding: 20px 0;
        }
        
        .nav-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 20px 10px;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .nav-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
            cursor: pointer;
            border-left: 3px solid transparent;
        }
        
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .nav-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 3px solid var(--gold);
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
        }
        
        /* Contenido Principal */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 0;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-title h1 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--charcoal);
        }
        
        .header-title p {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 10px;
            transition: var(--transition);
        }
        
        .user-menu:hover {
            background: #f3f4f6;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Contenido de Seguimiento Conductual */
        .behavior-content {
            padding: 30px;
        }
        
        /* Panel de Resumen */
        .summary-panel {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Alertas de Comportamiento */
        .behavior-alerts {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .alert-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .alert-item:last-child {
            border-bottom: none;
        }
        
        .alert-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        .alert-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--gold);
        }
        
        .alert-icon.danger {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .alert-icon.info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .alert-content {
            flex: 1;
        }
        
        .alert-title {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .alert-message {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        /* Estadísticas Rápidas */
        .quick-stats {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-card .stat-icon {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .stat-card.warning .stat-icon {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .stat-card.danger .stat-icon {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        /* Panel Principal */
        .behavior-panel {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Reportes de Conducta */
        .behavior-reports {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .section-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--emerald);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--forest);
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #d1d5db;
            color: #374151;
        }
        
        .btn-outline:hover {
            background: #f9fafb;
        }
        
        /* Lista de Reportes */
        .reports-list {
            padding: 0;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .report-item {
            padding: 20px 25px;
            border-bottom: 1px solid #f3f4f6;
            transition: var(--transition);
        }
        
        .report-item:hover {
            background: #f9fafb;
        }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .report-animal {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .animal-avatar {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .animal-info {
            display: flex;
            flex-direction: column;
        }
        
        .animal-name {
            font-weight: 500;
        }
        
        .animal-species {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .report-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }
        
        .report-date {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .report-staff {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .staff-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .report-content {
            margin-bottom: 15px;
        }
        
        .behavior-type {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .behavior-normal {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .behavior-anomalous {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .behavior-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .report-description {
            font-size: 0.9rem;
            color: #4b5563;
            line-height: 1.5;
        }
        
        .report-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .behavior-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .behavior-tag {
            padding: 4px 10px;
            background: #f3f4f6;
            border-radius: 15px;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .report-actions {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            background: #f3f4f6;
            border: none;
            color: #6b7280;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .action-btn.view:hover {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .action-btn.edit:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .action-btn.delete:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        /* Análisis Comparativo */
        .comparative-analysis {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .analysis-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .analysis-tab {
            padding: 10px 20px;
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            color: #6b7280;
        }
        
        .analysis-tab.active {
            color: var(--emerald);
            border-bottom-color: var(--emerald);
        }
        
        .comparison-chart {
            height: 300px;
            position: relative;
            margin-bottom: 25px;
        }
        
        .behavior-indicators {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .indicator-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: #f9fafb;
            border-radius: 8px;
        }
        
        .indicator-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        
        .indicator-dot.normal {
            background: var(--emerald);
        }
        
        .indicator-dot.anomalous {
            background: #ef4444;
        }
        
        .indicator-dot.warning {
            background: var(--gold);
        }
        
        .indicator-info {
            flex: 1;
        }
        
        .indicator-value {
            font-weight: 600;
        }
        
        /* Patrones de Conducta */
        .behavior-patterns {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .patterns-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .pattern-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            transition: var(--transition);
            border-left: 4px solid var(--emerald);
        }
        
        .pattern-card.anomalous {
            border-left-color: #ef4444;
        }
        
        .pattern-card.warning {
            border-left-color: var(--gold);
        }
        
        .pattern-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .pattern-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .pattern-name {
            font-weight: 500;
        }
        
        .pattern-frequency {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .pattern-description {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 10px;
        }
        
        .pattern-trend {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
        }
        
        .trend-up {
            color: #ef4444;
        }
        
        .trend-down {
            color: var(--emerald);
        }
        
        .trend-stable {
            color: #6b7280;
        }
        
        /* Gráfico de Tendencias */
        .trends-chart {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .chart-container {
            height: 300px;
            position: relative;
            margin-top: 20px;
        }
        
        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }
        
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal {
            background: white;
            border-radius: 12px;
            width: 700px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            transform: translateY(20px);
            transition: var(--transition);
        }
        
        .modal-overlay.active .modal {
            transform: translateY(0);
        }
        
        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: #6b7280;
            transition: var(--transition);
        }
        
        .modal-close:hover {
            color: #374151;
        }
        
        .modal-body {
            padding: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #374151;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .behavior-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        
        .behavior-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .behavior-option:hover {
            border-color: var(--emerald);
        }
        
        .behavior-option.selected {
            border-color: var(--emerald);
            background: rgba(16, 185, 129, 0.05);
        }
        
        .option-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        
        .option-dot.normal {
            background: var(--emerald);
        }
        
        .option-dot.anomalous {
            background: #ef4444;
        }
        
        .option-dot.warning {
            background: var(--gold);
        }
        
        .tags-input {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            min-height: 50px;
        }
        
        .behavior-tag-input {
            background: #f3f4f6;
            border: none;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .tag-input {
            border: none;
            outline: none;
            flex: 1;
            min-width: 100px;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .summary-panel {
                grid-template-columns: 1fr;
            }
            
            .behavior-panel {
                grid-template-columns: 1fr;
            }
            
            .patterns-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar .logo-text, .nav-title, .nav-item span {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .patterns-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .behavior-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
      <div class="sidebar">
    <div class="logo-section">
        <div class="logo">
            <i class="fas fa-paw"></i>
            <span class="logo-text">BIOPARQUE</span>
        </div>
    </div>
    
    <div class="nav-section">
        <div class="nav-title">Principal</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item active">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.gestion_animals') }}" class="nav-item">
            <i class="fas fa-paw"></i>
            <span>Gestión de Animales</span>
        </a>
        <a href="{{ route('admin.gestion_usuarios') }}" class="nav-item">
            <i class="fas fa-users"></i>
            <span>Gestión de Usuarios</span>
        </a>
    </div>
    
    <div class="nav-section">
        <div class="nav-title">Gestión Animal</div>
        <a href="{{ route('admin.gestion_alimentacion') }}" class="nav-item">
            <i class="fas fa-utensils"></i>
            <span>Gestión Alimentación</span>
        </a>
        <a href="{{ route('admin.gestion_salud') }}" class="nav-item">
            <i class="fas fa-stethoscope"></i>
            <span>Gestión Salud</span>
        </a>
        <a href="{{ route('admin.seguimiento_conductual') }}" class="nav-item">
            <i class="fas fa-binoculars"></i>
            <span>Seguimiento Conductual</span>
        </a>
    </div>
    
    <div class="nav-section">
        <div class="nav-title">Reportes</div>
        <a href="{{ route('admin.reportes') }}" class="nav-item">
            <i class="fas fa-chart-bar"></i>
            <span>Reportes y Estadísticas</span>
        </a>
        <a href="{{ route('logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>
        
        <!-- Contenido Principal -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title">
                    <h1>Seguimiento Conductual</h1>
                    <p>Monitoreo y análisis de comportamientos animales</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">EC</div>
                        <div class="user-info">
                            <div class="user-name">Etólogo Chief</div>
                            <div class="user-role">Especialista en Conducta</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de Seguimiento Conductual -->
            <div class="behavior-content">
                <!-- Panel de Resumen -->
                <div class="summary-panel">
                    <!-- Alertas de Comportamiento -->
                    <div class="behavior-alerts">
                        <div class="section-header">
                            <div class="section-title">Alertas de Conducta</div>
                        </div>
                        
                        <div class="alerts-list">
                            <div class="alert-item">
                                <div class="alert-icon danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Conducta Anómala Detectada</div>
                                    <div class="alert-message">León Simba muestra signos de estrés agudo</div>
                                </div>
                                <button class="btn btn-primary">Investigar</button>
                            </div>
                            
                            <div class="alert-item">
                                <div class="alert-icon warning">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Reportes Pendientes</div>
                                    <div class="alert-message">5 observaciones requieren revisión</div>
                                </div>
                                <button class="btn btn-outline">Revisar</button>
                            </div>
                            
                            <div class="alert-item">
                                <div class="alert-icon info">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Patrón Cambiante</div>
                                    <div class="alert-message">Conducta alimentaria de primates en variación</div>
                                </div>
                                <button class="btn btn-outline">Analizar</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Estadísticas Rápidas -->
                    <div class="quick-stats">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">87%</div>
                                    <div class="stat-label">Conductas Normales</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card warning">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">8%</div>
                                    <div class="stat-label">Conductas Anómalas</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card danger">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">5%</div>
                                    <div class="stat-label">Requiere Intervención</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-first-aid"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel Principal -->
                <div class="behavior-panel">
                    <!-- Reportes de Conducta -->
                    <div class="behavior-reports">
                        <div class="section-header">
                            <div class="section-title">Reportes de Conducta</div>
                            <button class="btn btn-primary" id="newReportBtn">
                                <i class="fas fa-plus"></i>
                                Nuevo Reporte
                            </button>
                        </div>
                        
                        <div class="reports-list" id="reportsList">
                            <!-- Los reportes se cargarán dinámicamente con JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Análisis Comparativo -->
                    <div class="comparative-analysis">
                        <div class="section-header">
                            <div class="section-title">Análisis Comparativo</div>
                        </div>
                        
                        <div class="analysis-tabs">
                            <button class="analysis-tab active" data-tab="daily">Diario</button>
                            <button class="analysis-tab" data-tab="weekly">Semanal</button>
                            <button class="analysis-tab" data-tab="monthly">Mensual</button>
                        </div>
                        
                        <div class="comparison-chart">
                            <canvas id="comparisonChart"></canvas>
                        </div>
                        
                        <div class="behavior-indicators">
                            <div class="indicator-item">
                                <div class="indicator-dot normal"></div>
                                <div class="indicator-info">
                                    <div class="indicator-label">Conducta Normal</div>
                                    <div class="indicator-value">74%</div>
                                </div>
                            </div>
                            
                            <div class="indicator-item">
                                <div class="indicator-dot anomalous"></div>
                                <div class="indicator-info">
                                    <div class="indicator-label">Conducta Anómala</div>
                                    <div class="indicator-value">18%</div>
                                </div>
                            </div>
                            
                            <div class="indicator-item">
                                <div class="indicator-dot warning"></div>
                                <div class="indicator-info">
                                    <div class="indicator-label">En Observación</div>
                                    <div class="indicator-value">8%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Patrones de Conducta -->
                <div class="behavior-patterns">
                    <div class="section-header">
                        <div class="section-title">Patrones de Conducta Identificados</div>
                        <button class="btn btn-outline">
                            <i class="fas fa-sync"></i>
                            Actualizar
                        </button>
                    </div>
                    
                    <div class="patterns-grid" id="patternsGrid">
                        <!-- Los patrones se cargarán dinámicamente con JavaScript -->
                    </div>
                </div>
                
                <!-- Gráfico de Tendencias -->
                <div class="trends-chart">
                    <div class="section-header">
                        <div class="section-title">Tendencias de Conducta</div>
                        <div class="chart-actions">
                            <button class="btn btn-outline">
                                <i class="fas fa-download"></i>
                                Exportar
                            </button>
                        </div>
                    </div>
                    
                    <div class="chart-container">
                        <canvas id="trendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Nuevo Reporte -->
    <div class="modal-overlay" id="reportModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Nuevo Reporte de Conducta</div>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="reportForm">
                    <div class="form-group">
                        <label class="form-label">Animal</label>
                        <select class="form-control" id="reportAnimal" required>
                            <option value="">Seleccionar animal</option>
                            <option value="1">León Simba</option>
                            <option value="2">Elefante Dumbo</option>
                            <option value="3">Panda Po</option>
                            <option value="4">Águila Thor</option>
                            <option value="5">Chimpancé César</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Fecha de Observación</label>
                            <input type="date" class="form-control" id="observationDate" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Hora de Observación</label>
                            <input type="time" class="form-control" id="observationTime" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tipo de Conducta</label>
                        <div class="behavior-options" id="behaviorOptions">
                            <div class="behavior-option selected" data-type="normal">
                                <div class="option-dot normal"></div>
                                <span>Normal</span>
                            </div>
                            <div class="behavior-option" data-type="anomalous">
                                <div class="option-dot anomalous"></div>
                                <span>Anómala</span>
                            </div>
                            <div class="behavior-option" data-type="warning">
                                <div class="option-dot warning"></div>
                                <span>Advertencia</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Descripción de la Conducta</label>
                        <textarea class="form-control" id="behaviorDescription" rows="4" required placeholder="Describa detalladamente la conducta observada..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Etiquetas de Conducta</label>
                        <div class="tags-input" id="tagsInput">
                            <span class="behavior-tag-input">Alimentación <i class="fas fa-times"></i></span>
                            <span class="behavior-tag-input">Social <i class="fas fa-times"></i></span>
                            <input type="text" class="tag-input" placeholder="Agregar etiqueta...">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Acciones Tomadas</label>
                        <textarea class="form-control" id="actionsTaken" rows="3" placeholder="Describa las acciones realizadas en respuesta a la observación..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Recomendaciones</label>
                        <textarea class="form-control" id="recommendations" rows="2" placeholder="Recomendaciones para seguimiento..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelBtn">Cancelar</button>
                <button class="btn btn-primary" id="saveReportBtn">Guardar Reporte</button>
            </div>
        </div>
    </div>

    <script>
        // Datos de ejemplo
        const behaviorReportsData = [
            {
                id: 1,
                animal: { name: "León Simba", species: "Panthera leo", initial: "L" },
                date: "2023-10-15",
                time: "14:30",
                staff: { name: "María González", initial: "MG" },
                type: "anomalous",
                description: "Movimientos repetitivos en el perímetro del hábitat. Ritmo acelerado de caminata sin propósito aparente. Evita contacto con otros miembros de la manada.",
                tags: ["Estereotipia", "Ansiedad", "Aislamiento"],
                actions: "Se aumentó el enriquecimiento ambiental. Programada observación continua.",
                severity: "high"
            },
            {
                id: 2,
                animal: { name: "Panda Po", species: "Ailuropoda melanoleuca", initial: "P" },
                date: "2023-10-14",
                time: "10:15",
                staff: { name: "Carlos Rodríguez", initial: "CR" },
                type: "normal",
                description: "Alimentación normal. Interacción positiva con el entorno. Juega con elementos de enriquecimiento ambiental. Descansa en posición relajada.",
                tags: ["Alimentación", "Juego", "Descanso"],
                actions: "Ninguna acción requerida.",
                severity: "low"
            },
            {
                id: 3,
                animal: { name: "Chimpancé César", species: "Pan troglodytes", initial: "C" },
                date: "2023-10-13",
                time: "16:45",
                staff: { name: "Ana Martínez", initial: "AM" },
                type: "warning",
                description: "Disminución en la interacción social. Pasa más tiempo solo. Respuesta lenta a estímulos de enriquecimiento.",
                tags: ["Aislamiento", "Letargo", "Social"],
                actions: "Monitoreo intensivo. Revisión médica programada.",
                severity: "medium"
            }
        ];

        const behaviorPatternsData = [
            {
                id: 1,
                name: "Alimentación Nocturna",
                frequency: "78%",
                description: "Aumento en la actividad alimentaria durante horas nocturnas",
                trend: "up",
                type: "normal"
            },
            {
                id: 2,
                name: "Conducta Estereotipada",
                frequency: "15%",
                description: "Movimientos repetitivos sin propósito aparente",
                trend: "up",
                type: "anomalous"
            },
            {
                id: 3,
                name: "Juego Social",
                frequency: "62%",
                description: "Interacción lúdica entre miembros del grupo",
                trend: "stable",
                type: "normal"
            },
            {
                id: 4,
                name: "Aislamiento",
                frequency: "12%",
                description: "Evitación de contacto con otros individuos",
                trend: "down",
                type: "warning"
            },
            {
                id: 5,
                name: "Exploración Ambiental",
                frequency: "45%",
                description: "Interacción activa con elementos del hábitat",
                trend: "stable",
                type: "normal"
            },
            {
                id: 6,
                name: "Agresión Intra-específica",
                frequency: "8%",
                description: "Comportamientos agresivos hacia congéneres",
                trend: "up",
                type: "anomalous"
            }
        ];

        // Elementos del DOM
        const reportsList = document.getElementById('reportsList');
        const patternsGrid = document.getElementById('patternsGrid');
        const newReportBtn = document.getElementById('newReportBtn');
        const reportModal = document.getElementById('reportModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const saveReportBtn = document.getElementById('saveReportBtn');
        const reportForm = document.getElementById('reportForm');
        const behaviorOptions = document.getElementById('behaviorOptions');
        const tagsInput = document.getElementById('tagsInput');

        // Estado de la aplicación
        let selectedBehaviorType = 'normal';

        // Función para formatear fecha
        function formatDate(dateString) {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('es-ES', options);
        }

        // Función para renderizar reportes
        function renderBehaviorReports(reports) {
            reportsList.innerHTML = '';
            
            reports.forEach(report => {
                const reportItem = document.createElement('div');
                reportItem.className = 'report-item';
                
                const behaviorClass = `behavior-${report.type}`;
                const behaviorText = {
                    normal: 'Normal',
                    anomalous: 'Anómala',
                    warning: 'Advertencia'
                }[report.type];
                
                reportItem.innerHTML = `
                    <div class="report-header">
                        <div class="report-animal">
                            <div class="animal-avatar">${report.animal.initial}</div>
                            <div class="animal-info">
                                <div class="animal-name">${report.animal.name}</div>
                                <div class="animal-species">${report.animal.species}</div>
                            </div>
                        </div>
                        <div class="report-meta">
                            <div class="report-date">${formatDate(report.date)} • ${report.time}</div>
                            <div class="report-staff">
                                <div class="staff-avatar">${report.staff.initial}</div>
                                <span>${report.staff.name}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="report-content">
                        <div class="behavior-type ${behaviorClass}">${behaviorText}</div>
                        <div class="report-description">${report.description}</div>
                    </div>
                    
                    <div class="report-footer">
                        <div class="behavior-tags">
                            ${report.tags.map(tag => `<span class="behavior-tag">${tag}</span>`).join('')}
                        </div>
                        <div class="report-actions">
                            <button class="action-btn view" data-id="${report.id}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit" data-id="${report.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn delete" data-id="${report.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                
                reportsList.appendChild(reportItem);
            });
            
            // Agregar event listeners a los botones de acción
            addReportActionListeners();
        }

        // Función para renderizar patrones
        function renderBehaviorPatterns(patterns) {
            patternsGrid.innerHTML = '';
            
            patterns.forEach(pattern => {
                const patternCard = document.createElement('div');
                patternCard.className = `pattern-card ${pattern.type}`;
                
                const trendIcon = pattern.trend === 'up' ? 'fas fa-arrow-up' : 
                                pattern.trend === 'down' ? 'fas fa-arrow-down' : 'fas fa-minus';
                const trendClass = `trend-${pattern.trend}`;
                
                patternCard.innerHTML = `
                    <div class="pattern-header">
                        <div class="pattern-name">${pattern.name}</div>
                        <div class="pattern-frequency">${pattern.frequency}</div>
                    </div>
                    
                    <div class="pattern-description">${pattern.description}</div>
                    
                    <div class="pattern-trend ${trendClass}">
                        <i class="${trendIcon}"></i>
                        <span>Tendencia ${pattern.trend === 'up' ? 'ascendente' : pattern.trend === 'down' ? 'descendente' : 'estable'}</span>
                    </div>
                `;
                
                patternsGrid.appendChild(patternCard);
            });
        }

        // Función para agregar event listeners a los botones de reportes
        function addReportActionListeners() {
            // Botón Ver
            document.querySelectorAll('.action-btn.view').forEach(btn => {
                btn.addEventListener('click', function() {
                    const reportId = this.getAttribute('data-id');
                    const report = behaviorReportsData.find(r => r.id == reportId);
                    alert(`Viendo detalles del reporte de: ${report.animal.name}`);
                });
            });
            
            // Botón Editar
            document.querySelectorAll('.action-btn.edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const reportId = this.getAttribute('data-id');
                    openReportModal(reportId);
                });
            });
            
            // Botón Eliminar
            document.querySelectorAll('.action-btn.delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const reportId = this.getAttribute('data-id');
                    const report = behaviorReportsData.find(r => r.id == reportId);
                    
                    if (confirm(`¿Está seguro de eliminar el reporte de ${report.animal.name}?`)) {
                        alert(`Reporte de ${report.animal.name} eliminado`);
                        // En una implementación real, aquí se eliminaría de la base de datos
                    }
                });
            });
        }

        // Función para abrir modal de reporte
        function openReportModal(reportId = null) {
            if (reportId) {
                // Editar reporte existente
                const report = behaviorReportsData.find(r => r.id == reportId);
                // Llenar formulario con datos existentes
                document.getElementById('reportAnimal').value = report.animal.name;
                document.getElementById('observationDate').value = report.date;
                document.getElementById('observationTime').value = report.time;
                document.getElementById('behaviorDescription').value = report.description;
                document.getElementById('actionsTaken').value = report.actions;
                
                // Seleccionar tipo de conducta
                document.querySelectorAll('.behavior-option').forEach(option => {
                    option.classList.remove('selected');
                    if (option.getAttribute('data-type') === report.type) {
                        option.classList.add('selected');
                        selectedBehaviorType = report.type;
                    }
                });
            } else {
                // Nuevo reporte - limpiar formulario
                reportForm.reset();
                selectedBehaviorType = 'normal';
                document.querySelectorAll('.behavior-option').forEach(option => {
                    option.classList.remove('selected');
                    if (option.getAttribute('data-type') === 'normal') {
                        option.classList.add('selected');
                    }
                });
            }
            
            reportModal.classList.add('active');
        }

        // Función para guardar reporte
        function saveReport() {
            const animal = document.getElementById('reportAnimal').value;
            const date = document.getElementById('observationDate').value;
            const time = document.getElementById('observationTime').value;
            const description = document.getElementById('behaviorDescription').value;
            const actions = document.getElementById('actionsTaken').value;
            const recommendations = document.getElementById('recommendations').value;
            
            if (!animal || !date || !time || !description) {
                alert('Por favor, complete todos los campos obligatorios');
                return;
            }
            
            // Aquí iría la lógica para guardar en base de datos
            alert('Reporte de conducta guardado correctamente');
            reportModal.classList.remove('active');
            
            // Recargar la lista de reportes (en una implementación real)
            // renderBehaviorReports(behaviorReportsData);
        }

        // Inicializar gráficos
        function initCharts() {
            // Gráfico de comparación
            const comparisonCtx = document.getElementById('comparisonChart').getContext('2d');
            const comparisonChart = new Chart(comparisonCtx, {
                type: 'bar',
                data: {
                    labels: ['León', 'Panda', 'Chimpancé', 'Elefante', 'Águila'],
                    datasets: [
                        {
                            label: 'Conducta Normal',
                            data: [65, 85, 70, 90, 80],
                            backgroundColor: '#10b981'
                        },
                        {
                            label: 'Conducta Anómala',
                            data: [25, 10, 20, 5, 15],
                            backgroundColor: '#ef4444'
                        },
                        {
                            label: 'En Observación',
                            data: [10, 5, 10, 5, 5],
                            backgroundColor: '#f59e0b'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
            
            // Gráfico de tendencias
            const trendsCtx = document.getElementById('trendsChart').getContext('2d');
            const trendsChart = new Chart(trendsCtx, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct'],
                    datasets: [
                        {
                            label: 'Conducta Normal',
                            data: [75, 78, 82, 80, 85, 83, 87, 85, 82, 87],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Conducta Anómala',
                            data: [15, 12, 8, 10, 8, 10, 7, 9, 12, 8],
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar datos iniciales
            renderBehaviorReports(behaviorReportsData);
            renderBehaviorPatterns(behaviorPatternsData);
            initCharts();
            
            // Modal de reporte
            newReportBtn.addEventListener('click', () => openReportModal());
            closeModal.addEventListener('click', () => reportModal.classList.remove('active'));
            cancelBtn.addEventListener('click', () => reportModal.classList.remove('active'));
            saveReportBtn.addEventListener('click', saveReport);
            
            // Selección de tipo de conducta
            document.querySelectorAll('.behavior-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.behavior-option').forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    selectedBehaviorType = this.getAttribute('data-type');
                });
            });
            
            // Navegación de pestañas
            document.querySelectorAll('.analysis-tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    document.querySelectorAll('.analysis-tab').forEach(t => {
                        t.classList.remove('active');
                    });
                    this.classList.add('active');
                    // Aquí se actualizaría el gráfico según la pestaña seleccionada
                });
            });
            
            // Cerrar modal al hacer clic fuera
            reportModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    reportModal.classList.remove('active');
                }
            });
            
            // Manejo de etiquetas
            tagsInput.addEventListener('click', function(e) {
                if (e.target.classList.contains('fa-times')) {
                    e.target.parentElement.remove();
                }
            });
            
            tagsInput.querySelector('.tag-input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const tagText = this.value.trim();
                    if (tagText) {
                        const tagElement = document.createElement('span');
                        tagElement.className = 'behavior-tag-input';
                        tagElement.innerHTML = `${tagText} <i class="fas fa-times"></i>`;
                        tagsInput.insertBefore(tagElement, this);
                        this.value = '';
                    }
                }
            });
        });
    </script>
</body>
</html>