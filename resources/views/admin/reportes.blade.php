<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Estadísticas | BIOPARQUE MUNICIPAL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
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
        
        /* Contenido de Reportes */
        .reports-content {
            padding: 30px;
        }
        
        /* Panel de Creación de Reportes */
        .report-creator {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .creator-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 1.3rem;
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
        
        .creator-filters {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .filter-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #374151;
        }
        
        .filter-select, .filter-input {
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            transition: var(--transition);
        }
        
        .filter-select:focus, .filter-input:focus {
            outline: none;
            border-color: var(--emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        .chart-selection {
            margin-bottom: 25px;
        }
        
        .chart-options {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        
        .chart-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }
        
        .chart-option:hover {
            border-color: var(--emerald);
            transform: translateY(-2px);
        }
        
        .chart-option.selected {
            border-color: var(--emerald);
            background: rgba(16, 185, 129, 0.05);
        }
        
        .chart-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--emerald);
            background: rgba(16, 185, 129, 0.1);
        }
        
        .chart-name {
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .creator-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        /* Panel de Visualización */
        .report-viewer {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Gráficos Principales */
        .charts-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 20px;
        }
        
        .chart-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            transition: var(--transition);
        }
        
        .chart-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .chart-title {
            font-size: 1rem;
            font-weight: 600;
        }
        
        .chart-actions {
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
            background: white;
            border: 1px solid #e5e7eb;
            color: #6b7280;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .action-btn.download:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .action-btn.expand:hover {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .chart-wrapper {
            height: 250px;
            position: relative;
        }
        
        /* Panel de Configuración */
        .settings-panel {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .settings-section {
            margin-bottom: 25px;
        }
        
        .settings-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--charcoal);
        }
        
        .format-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .format-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .format-option:hover {
            border-color: var(--emerald);
        }
        
        .format-option.selected {
            border-color: var(--emerald);
            background: rgba(16, 185, 129, 0.05);
        }
        
        .format-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald);
        }
        
        .export-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }
        
        .export-btn {
            width: 100%;
            justify-content: center;
        }
        
        /* Reportes Guardados */
        .saved-reports {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .report-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            transition: var(--transition);
            border-left: 4px solid var(--emerald);
        }
        
        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .report-name {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .report-date {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .report-description {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .report-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .report-actions {
            display: flex;
            gap: 8px;
        }
        
        /* KPI Dashboard */
        .kpi-dashboard {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .kpi-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            transition: var(--transition);
            text-align: center;
        }
        
        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .kpi-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .kpi-label {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 10px;
        }
        
        .kpi-trend {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.8rem;
        }
        
        .trend-up {
            color: var(--emerald);
        }
        
        .trend-down {
            color: #ef4444;
        }
        
        /* Modal de Exportación */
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
            width: 500px;
            max-width: 90%;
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
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .creator-filters {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .chart-options {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .report-viewer {
                grid-template-columns: 1fr;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .kpi-grid {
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
            
            .creator-filters {
                grid-template-columns: 1fr;
            }
            
            .chart-options {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .kpi-grid {
                grid-template-columns: 1fr;
            }
            
            .reports-grid {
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
                    <h1>Reportes y Estadísticas</h1>
                    <p>Generación de informes personalizados y análisis de datos</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">AM</div>
                        <div class="user-info">
                            <div class="user-name">Analista Master</div>
                            <div class="user-role">Especialista en Datos</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de Reportes -->
            <div class="reports-content">
                <!-- KPI Dashboard -->
                <div class="kpi-dashboard">
                    <div class="section-title">Métricas Principales</div>
                    <div class="kpi-grid">
                        <div class="kpi-card">
                            <div class="kpi-value">142</div>
                            <div class="kpi-label">Total Animales</div>
                            <div class="kpi-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>5% vs mes anterior</span>
                            </div>
                        </div>
                        
                        <div class="kpi-card">
                            <div class="kpi-value">87%</div>
                            <div class="kpi-label">Salud General</div>
                            <div class="kpi-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>2% vs mes anterior</span>
                            </div>
                        </div>
                        
                        <div class="kpi-card">
                            <div class="kpi-value">94%</div>
                            <div class="kpi-label">Conductas Normales</div>
                            <div class="kpi-trend trend-stable">
                                <i class="fas fa-minus"></i>
                                <span>Sin cambios</span>
                            </div>
                        </div>
                        
                        <div class="kpi-card">
                            <div class="kpi-value">1,248</div>
                            <div class="kpi-label">Visitantes Mensuales</div>
                            <div class="kpi-trend trend-up">
                                <i class="fas fa-arrow-up"></i>
                                <span>12% vs mes anterior</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel de Creación de Reportes -->
                <div class="report-creator">
                    <div class="creator-header">
                        <div class="section-title">Generador de Reportes</div>
                        <button class="btn btn-primary" id="generateReportBtn">
                            <i class="fas fa-magic"></i>
                            Generar Reporte Automático
                        </button>
                    </div>
                    
                    <div class="creator-filters">
                        <div class="filter-group">
                            <label class="filter-label">Tipo de Reporte</label>
                            <select class="filter-select" id="reportType">
                                <option value="general">General</option>
                                <option value="health">Salud Animal</option>
                                <option value="behavior">Conducta Animal</option>
                                <option value="feeding">Alimentación</option>
                                <option value="visitors">Visitantes</option>
                                <option value="financial">Financiero</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Rango de Fechas</label>
                            <select class="filter-select" id="dateRange">
                                <option value="7d">Últimos 7 días</option>
                                <option value="30d" selected>Últimos 30 días</option>
                                <option value="90d">Últimos 90 días</option>
                                <option value="1y">Último año</option>
                                <option value="custom">Personalizado</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Especie/Grupo</label>
                            <select class="filter-select" id="animalGroup">
                                <option value="all">Todos los animales</option>
                                <option value="felinos">Felinos</option>
                                <option value="primates">Primates</option>
                                <option value="aves">Aves</option>
                                <option value="reptiles">Reptiles</option>
                                <option value="acuaticos">Acuáticos</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Métrica Principal</label>
                            <select class="filter-select" id="primaryMetric">
                                <option value="count">Conteo</option>
                                <option value="percentage">Porcentaje</option>
                                <option value="average">Promedio</option>
                                <option value="trend">Tendencia</option>
                                <option value="comparison">Comparación</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="chart-selection">
                        <div class="filter-label">Tipos de Gráficos</div>
                        <div class="chart-options" id="chartOptions">
                            <div class="chart-option selected" data-chart="bar">
                                <div class="chart-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <div class="chart-name">Barras</div>
                            </div>
                            
                            <div class="chart-option" data-chart="line">
                                <div class="chart-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="chart-name">Líneas</div>
                            </div>
                            
                            <div class="chart-option" data-chart="pie">
                                <div class="chart-icon">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                                <div class="chart-name">Torta</div>
                            </div>
                            
                            <div class="chart-option" data-chart="doughnut">
                                <div class="chart-icon">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                                <div class="chart-name">Dona</div>
                            </div>
                            
                            <div class="chart-option" data-chart="radar">
                                <div class="chart-icon">
                                    <i class="fas fa-bullseye"></i>
                                </div>
                                <div class="chart-name">Radar</div>
                            </div>
                            
                            <div class="chart-option" data-chart="polar">
                                <div class="chart-icon">
                                    <i class="fas fa-snowflake"></i>
                                </div>
                                <div class="chart-name">Polar</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="creator-actions">
                        <button class="btn btn-outline" id="resetFiltersBtn">
                            <i class="fas fa-redo"></i>
                            Restablecer Filtros
                        </button>
                        <button class="btn btn-primary" id="applyFiltersBtn">
                            <i class="fas fa-play"></i>
                            Aplicar Filtros
                        </button>
                    </div>
                </div>
                
                <!-- Panel de Visualización -->
                <div class="report-viewer">
                    <!-- Gráficos Principales -->
                    <div class="charts-container">
                        <div class="section-title">Vista Previa del Reporte</div>
                        
                        <div class="charts-grid">
                            <div class="chart-card">
                                <div class="chart-header">
                                    <div class="chart-title">Distribución por Especie</div>
                                    <div class="chart-actions">
                                        <button class="action-btn download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button class="action-btn expand">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="chart-wrapper">
                                    <canvas id="speciesChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="chart-card">
                                <div class="chart-header">
                                    <div class="chart-title">Estado de Salud</div>
                                    <div class="chart-actions">
                                        <button class="action-btn download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button class="action-btn expand">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="chart-wrapper">
                                    <canvas id="healthChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="chart-card">
                                <div class="chart-header">
                                    <div class="chart-title">Tendencias Mensuales</div>
                                    <div class="chart-actions">
                                        <button class="action-btn download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button class="action-btn expand">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="chart-wrapper">
                                    <canvas id="trendsChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="chart-card">
                                <div class="chart-header">
                                    <div class="chart-title">Comparación por Hábitat</div>
                                    <div class="chart-actions">
                                        <button class="action-btn download">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        <button class="action-btn expand">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="chart-wrapper">
                                    <canvas id="habitatChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Panel de Configuración -->
                    <div class="settings-panel">
                        <div class="settings-section">
                            <div class="settings-title">Opciones de Exportación</div>
                            <div class="format-options">
                                <div class="format-option selected">
                                    <div class="format-icon">
                                        <i class="far fa-file-pdf"></i>
                                    </div>
                                    <div class="format-info">
                                        <div class="format-name">PDF Document</div>
                                        <div class="format-desc">Alta calidad, ideal para imprimir</div>
                                    </div>
                                </div>
                                
                                <div class="format-option">
                                    <div class="format-icon">
                                        <i class="far fa-file-excel"></i>
                                    </div>
                                    <div class="format-info">
                                        <div class="format-name">Excel Spreadsheet</div>
                                        <div class="format-desc">Datos crudos para análisis</div>
                                    </div>
                                </div>
                                
                                <div class="format-option">
                                    <div class="format-icon">
                                        <i class="far fa-file-image"></i>
                                    </div>
                                    <div class="format-info">
                                        <div class="format-name">PNG Image</div>
                                        <div class="format-desc">Solo gráficos, alta resolución</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="settings-section">
                            <div class="settings-title">Configuración del Reporte</div>
                            <div class="form-group">
                                <label class="form-label">Incluir Datos</label>
                                <select class="form-control" id="includeData">
                                    <option value="all">Todos los datos</option>
                                    <option value="summary">Solo resumen</option>
                                    <option value="charts">Solo gráficos</option>
                                    <option value="raw">Solo datos crudos</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Nivel de Detalle</label>
                                <select class="form-control" id="detailLevel">
                                    <option value="high">Alto detalle</option>
                                    <option value="medium" selected>Detalle medio</option>
                                    <option value="low">Bajo detalle</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="export-actions">
                            <button class="btn btn-primary export-btn" id="exportReportBtn">
                                <i class="fas fa-download"></i>
                                Exportar Reporte Completo
                            </button>
                            <button class="btn btn-outline export-btn" id="saveTemplateBtn">
                                <i class="fas fa-save"></i>
                                Guardar como Plantilla
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Reportes Guardados -->
                <div class="saved-reports">
                    <div class="section-title">Reportes Guardados</div>
                    
                    <div class="reports-grid" id="savedReportsGrid">
                        <!-- Los reportes guardados se cargarán dinámicamente con JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Exportación -->
    <div class="modal-overlay" id="exportModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Exportar Reporte</div>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="exportForm">
                    <div class="form-group">
                        <label class="form-label">Nombre del Reporte</label>
                        <input type="text" class="form-control" id="reportName" value="Reporte Bioparque - Octubre 2023" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="reportDescription" rows="3">Reporte mensual de estadísticas y métricas del bioparque</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Configuración de Exportación</label>
                        <div class="format-options">
                            <div class="format-option selected">
                                <div class="format-icon">
                                    <i class="far fa-file-pdf"></i>
                                </div>
                                <div class="format-info">
                                    <div class="format-name">PDF Document</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelExportBtn">Cancelar</button>
                <button class="btn btn-primary" id="confirmExportBtn">
                    <i class="fas fa-download"></i>
                    Descargar Reporte
                </button>
            </div>
        </div>
    </div>

    <script>
        // Datos de ejemplo
        const savedReportsData = [
            {
                id: 1,
                name: "Reporte Mensual Salud Animal",
                date: "2023-10-01",
                type: "health",
                description: "Análisis completo del estado de salud de todas las especies durante el mes de septiembre",
                charts: 4,
                pages: 12,
                downloads: 8
            },
            {
                id: 2,
                name: "Análisis Conductual Primates",
                date: "2023-09-25",
                type: "behavior",
                description: "Estudio detallado de patrones conductuales en primates del bioparque",
                charts: 6,
                pages: 18,
                downloads: 12
            },
            {
                id: 3,
                name: "Reporte Financiero Q3 2023",
                date: "2023-09-30",
                type: "financial",
                description: "Estado financiero y métricas de rendimiento del tercer trimestre",
                charts: 8,
                pages: 24,
                downloads: 15
            }
        ];

        // Elementos del DOM
        const savedReportsGrid = document.getElementById('savedReportsGrid');
        const generateReportBtn = document.getElementById('generateReportBtn');
        const resetFiltersBtn = document.getElementById('resetFiltersBtn');
        const applyFiltersBtn = document.getElementById('applyFiltersBtn');
        const exportReportBtn = document.getElementById('exportReportBtn');
        const saveTemplateBtn = document.getElementById('saveTemplateBtn');
        const chartOptions = document.getElementById('chartOptions');
        const exportModal = document.getElementById('exportModal');
        const closeModal = document.getElementById('closeModal');
        const cancelExportBtn = document.getElementById('cancelExportBtn');
        const confirmExportBtn = document.getElementById('confirmExportBtn');

        // Estado de la aplicación
        let selectedCharts = ['bar'];
        let currentFilters = {};

        // Función para renderizar reportes guardados
        function renderSavedReports(reports) {
            savedReportsGrid.innerHTML = '';
            
            reports.forEach(report => {
                const reportCard = document.createElement('div');
                reportCard.className = 'report-card';
                
                const reportTypeIcon = {
                    health: 'fas fa-heartbeat',
                    behavior: 'fas fa-brain',
                    financial: 'fas fa-dollar-sign',
                    general: 'fas fa-chart-bar'
                }[report.type] || 'fas fa-file-alt';
                
                const reportTypeColor = {
                    health: '#ef4444',
                    behavior: '#8b5cf6',
                    financial: '#10b981',
                    general: '#3b82f6'
                }[report.type] || '#6b7280';
                
                reportCard.innerHTML = `
                    <div class="report-header">
                        <div class="report-name">${report.name}</div>
                        <div class="report-date">${formatDate(report.date)}</div>
                    </div>
                    
                    <div class="report-description">${report.description}</div>
                    
                    <div class="report-meta">
                        <div class="meta-item">
                            <i class="fas fa-chart-bar"></i>
                            <span>${report.charts} gráficos</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-file"></i>
                            <span>${report.pages} páginas</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-download"></i>
                            <span>${report.downloads} descargas</span>
                        </div>
                    </div>
                    
                    <div class="report-actions">
                        <button class="btn btn-outline" data-id="${report.id}">
                            <i class="fas fa-eye"></i>
                            Ver
                        </button>
                        <button class="btn btn-outline" data-id="${report.id}">
                            <i class="fas fa-download"></i>
                            Descargar
                        </button>
                        <button class="btn btn-outline" data-id="${report.id}">
                            <i class="fas fa-chart-bar"></i>
                            Reutilizar
                        </button>
                    </div>
                `;
                
                // Aplicar color del tipo de reporte
                reportCard.style.borderLeftColor = reportTypeColor;
                
                savedReportsGrid.appendChild(reportCard);
            });
            
            // Agregar event listeners a los botones
            addReportActionListeners();
        }

        // Función para formatear fecha
        function formatDate(dateString) {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('es-ES', options);
        }

        // Función para agregar event listeners a los botones de reportes
        function addReportActionListeners() {
            // Botones de reportes guardados
            document.querySelectorAll('.report-actions .btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const reportId = this.getAttribute('data-id');
                    const action = this.querySelector('i').className;
                    
                    if (action.includes('fa-eye')) {
                        alert(`Viendo reporte ID: ${reportId}`);
                    } else if (action.includes('fa-download')) {
                        alert(`Descargando reporte ID: ${reportId}`);
                    } else if (action.includes('fa-chart-bar')) {
                        alert(`Reutilizando plantilla del reporte ID: ${reportId}`);
                    }
                });
            });
        }

        // Función para inicializar gráficos
        function initCharts() {
            // Gráfico de especies
            const speciesCtx = document.getElementById('speciesChart').getContext('2d');
            new Chart(speciesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Felinos', 'Primates', 'Aves', 'Reptiles', 'Acuáticos', 'Otros'],
                    datasets: [{
                        data: [25, 18, 22, 12, 15, 8],
                        backgroundColor: [
                            '#ef4444', '#f59e0b', '#10b981', 
                            '#3b82f6', '#8b5cf6', '#6b7280'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.label}: ${context.parsed}%`;
                                }
                            }
                        }
                    }
                }
            });

            // Gráfico de salud
            const healthCtx = document.getElementById('healthChart').getContext('2d');
            new Chart(healthCtx, {
                type: 'bar',
                data: {
                    labels: ['León', 'Panda', 'Elefante', 'Águila', 'Cocodrilo', 'Chimpancé'],
                    datasets: [{
                        label: 'Salud General (%)',
                        data: [85, 92, 88, 95, 82, 90],
                        backgroundColor: '#10b981',
                        borderColor: '#047857',
                        borderWidth: 1
                    }]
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

            // Gráfico de tendencias
            const trendsCtx = document.getElementById('trendsChart').getContext('2d');
            new Chart(trendsCtx, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct'],
                    datasets: [
                        {
                            label: 'Visitantes',
                            data: [800, 950, 1100, 1050, 1200, 1350, 1500, 1400, 1300, 1248],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Eventos',
                            data: [12, 15, 18, 14, 20, 22, 25, 23, 21, 18],
                            borderColor: '#8b5cf6',
                            backgroundColor: 'rgba(139, 92, 246, 0.1)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Gráfico de hábitats
            const habitatCtx = document.getElementById('habitatChart').getContext('2d');
            new Chart(habitatCtx, {
                type: 'radar',
                data: {
                    labels: ['Sabana', 'Selva', 'Bosque', 'Acuático', 'Desierto', 'Montaña'],
                    datasets: [
                        {
                            label: 'Animales por Hábitat',
                            data: [35, 28, 22, 18, 12, 8],
                            backgroundColor: 'rgba(245, 158, 11, 0.2)',
                            borderColor: '#f59e0b',
                            borderWidth: 2,
                            pointBackgroundColor: '#f59e0b'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 10
                            }
                        }
                    }
                }
            });
        }

        // Función para aplicar filtros
        function applyFilters() {
            const reportType = document.getElementById('reportType').value;
            const dateRange = document.getElementById('dateRange').value;
            const animalGroup = document.getElementById('animalGroup').value;
            const primaryMetric = document.getElementById('primaryMetric').value;
            
            currentFilters = {
                reportType,
                dateRange,
                animalGroup,
                primaryMetric,
                charts: selectedCharts
            };
            
            // Simular carga de datos
            showLoadingState();
            
            setTimeout(() => {
                alert(`Filtros aplicados:\nTipo: ${reportType}\nRango: ${dateRange}\nGrupo: ${animalGroup}\nMétrica: ${primaryMetric}\nGràficos: ${selectedCharts.join(', ')}`);
                hideLoadingState();
            }, 1000);
        }

        // Función para mostrar estado de carga
        function showLoadingState() {
            applyFiltersBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Aplicando...';
            applyFiltersBtn.disabled = true;
        }

        // Función para ocultar estado de carga
        function hideLoadingState() {
            applyFiltersBtn.innerHTML = '<i class="fas fa-play"></i> Aplicar Filtros';
            applyFiltersBtn.disabled = false;
        }

        // Función para exportar reporte
        function exportReport() {
            exportModal.classList.add('active');
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar datos iniciales
            renderSavedReports(savedReportsData);
            initCharts();
            
            // Selección de gráficos
            chartOptions.addEventListener('click', function(e) {
                const chartOption = e.target.closest('.chart-option');
                if (chartOption) {
                    const chartType = chartOption.getAttribute('data-chart');
                    
                    if (selectedCharts.includes(chartType)) {
                        // Deseleccionar
                        chartOption.classList.remove('selected');
                        selectedCharts = selectedCharts.filter(type => type !== chartType);
                    } else {
                        // Seleccionar
                        chartOption.classList.add('selected');
                        selectedCharts.push(chartType);
                    }
                }
            });
            
            // Botones de acción
            generateReportBtn.addEventListener('click', function() {
                alert('Generando reporte automático con configuración óptima...');
            });
            
            resetFiltersBtn.addEventListener('click', function() {
                document.getElementById('reportType').value = 'general';
                document.getElementById('dateRange').value = '30d';
                document.getElementById('animalGroup').value = 'all';
                document.getElementById('primaryMetric').value = 'count';
                
                // Resetear selección de gráficos
                document.querySelectorAll('.chart-option').forEach(option => {
                    option.classList.remove('selected');
                });
                document.querySelector('.chart-option[data-chart="bar"]').classList.add('selected');
                selectedCharts = ['bar'];
                
                alert('Filtros restablecidos a valores predeterminados');
            });
            
            applyFiltersBtn.addEventListener('click', applyFilters);
            exportReportBtn.addEventListener('click', exportReport);
            
            saveTemplateBtn.addEventListener('click', function() {
                alert('Plantilla guardada correctamente. Puede reutilizarla en reportes futuros.');
            });
            
            // Modal de exportación
            closeModal.addEventListener('click', () => exportModal.classList.remove('active'));
            cancelExportBtn.addEventListener('click', () => exportModal.classList.remove('active'));
            
            confirmExportBtn.addEventListener('click', function() {
                const reportName = document.getElementById('reportName').value;
                alert(`Reporte "${reportName}" exportado correctamente. La descarga comenzará automáticamente.`);
                exportModal.classList.remove('active');
            });
            
            // Cerrar modal al hacer clic fuera
            exportModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    exportModal.classList.remove('active');
                }
            });
            
            // Formato de exportación
            document.querySelectorAll('.format-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.format-option').forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    this.classList.add('selected');
                });
            });
        });
    </script>
</body>
</html>