<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Animales | BIOPARQUE MUNICIPAL</title>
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
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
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
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding: 10px 15px 10px 40px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            width: 300px;
            transition: var(--transition);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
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
        
        /* Contenido del Dashboard */
        .dashboard-content {
            padding: 30px;
        }
        
        /* Alertas */
        .alert-banner {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-left: 4px solid var(--gold);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .alert-banner i {
            color: #d97706;
            font-size: 1.2rem;
        }
        
        .alert-content h3 {
            color: #92400e;
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .alert-content p {
            color: #92400e;
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        /* Estadísticas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            border-left: 4px solid var(--emerald);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card.warning {
            border-left-color: #f59e0b;
        }
        
        .stat-card.danger {
            border-left-color: #ef4444;
        }
        
        .stat-card.info {
            border-left-color: #3b82f6;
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
        
        .stat-card.info .stat-icon {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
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
        
        .stat-change {
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
        }
        
        .stat-change.positive {
            color: var(--emerald);
        }
        
        .stat-change.negative {
            color: #ef4444;
        }
        
        /* Gráficos y Contenido */
        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-title {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .chart-actions {
            display: flex;
            gap: 10px;
        }
        
        .chart-action-btn {
            background: #f3f4f6;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .chart-action-btn:hover {
            background: #e5e7eb;
        }
        
        .chart-container {
            height: 300px;
            position: relative;
        }
        
        /* Tabla de Animales */
        .animals-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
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
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #d1d5db;
            color: #374151;
        }
        
        .btn-outline:hover {
            background: #f9fafb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f9fafb;
        }
        
        th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        td {
            padding: 15px 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        tbody tr {
            transition: var(--transition);
        }
        
        tbody tr:hover {
            background: #f9fafb;
        }
        
        .animal-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .animal-avatar {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .animal-name {
            font-weight: 500;
        }
        
        .animal-species {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-healthy {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .status-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .status-critical {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .action-buttons {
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
            background: #e5e7eb;
        }
        
        .action-btn.edit:hover {
            color: var(--emerald);
        }
        
        .action-btn.delete:hover {
            color: #ef4444;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .search-box input {
                width: 200px;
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
                    <h1>Dashboard de Animales</h1>
                    <p>Resumen general y estadísticas del bioparque</p>
                </div>
                
                <div class="header-actions">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Buscar animal, hábitat...">
                    </div>
                    
                    <div class="user-menu">
                        <div class="user-avatar">AM</div>
                        <div class="user-info">
                            <div class="user-name">Admin Manager</div>
                            <div class="user-role">Administrador</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido del Dashboard -->
            <div class="dashboard-content">
                <!-- Alertas -->
                <div class="alert-banner">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div class="alert-content">
                        <h3>Revisión veterinaria pendiente</h3>
                        <p>3 animales requieren revisión médica urgente</p>
                    </div>
                </div>
                
                <!-- Estadísticas -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">142</div>
                                <div class="stat-label">Total Animales</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-paw"></i>
                            </div>
                        </div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>12% vs último mes</span>
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">23</div>
                                <div class="stat-label">En Observación</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                        <div class="stat-change negative">
                            <i class="fas fa-arrow-up"></i>
                            <span>5% vs última semana</span>
                        </div>
                    </div>
                    
                    <div class="stat-card danger">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">3</div>
                                <div class="stat-label">Críticos</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                        </div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-down"></i>
                            <span>2% vs última semana</span>
                        </div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">87%</div>
                                <div class="stat-label">Salud General</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>3% vs último mes</span>
                        </div>
                    </div>
                </div>
                
                <!-- Gráficos -->
                <div class="charts-grid">
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title">Distribución de Animales por Hábitat</div>
                            <div class="chart-actions">
                                <button class="chart-action-btn"><i class="fas fa-download"></i></button>
                                <button class="chart-action-btn"><i class="fas fa-expand"></i></button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="habitatChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title">Estado de Salud</div>
                            <div class="chart-actions">
                                <button class="chart-action-btn"><i class="fas fa-download"></i></button>
                                <button class="chart-action-btn"><i class="fas fa-expand"></i></button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="healthChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Tabla de Animales -->
                <div class="animals-table">
                    <div class="table-header">
                        <div class="table-title">Lista de Animales Recientes</div>
                        <div class="table-actions">
                            <button class="btn btn-outline">
                                <i class="fas fa-filter"></i>
                                Filtrar
                            </button>
                            <button class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Nuevo Animal
                            </button>
                        </div>
                    </div>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>Animal</th>
                                <th>Especie</th>
                                <th>Hábitat</th>
                                <th>Edad</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="animal-info">
                                        <div class="animal-avatar">L</div>
                                        <div>
                                            <div class="animal-name">León</div>
                                            <div class="animal-species">Panthera leo</div>
                                        </div>
                                    </div>
                                </td>
                                <td>Felino</td>
                                <td>Sabana</td>
                                <td>8 años</td>
                                <td><span class="status-badge status-healthy">Saludable</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="animal-info">
                                        <div class="animal-avatar">E</div>
                                        <div>
                                            <div class="animal-name">Elefante</div>
                                            <div class="animal-species">Loxodonta africana</div>
                                        </div>
                                    </div>
                                </td>
                                <td>Proboscidio</td>
                                <td>Sabana</td>
                                <td>15 años</td>
                                <td><span class="status-badge status-warning">Observación</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="animal-info">
                                        <div class="animal-avatar">J</div>
                                        <div>
                                            <div class="animal-name">Jaguar</div>
                                            <div class="animal-species">Panthera onca</div>
                                        </div>
                                    </div>
                                </td>
                                <td>Felino</td>
                                <td>Selva</td>
                                <td>6 años</td>
                                <td><span class="status-badge status-healthy">Saludable</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="animal-info">
                                        <div class="animal-avatar">O</div>
                                        <div>
                                            <div class="animal-name">Oso Panda</div>
                                            <div class="animal-species">Ailuropoda melanoleuca</div>
                                        </div>
                                    </div>
                                </td>
                                <td>Úrsido</td>
                                <td>Bosque Templado</td>
                                <td>4 años</td>
                                <td><span class="status-badge status-critical">Crítico</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="animal-info">
                                        <div class="animal-avatar">C</div>
                                        <div>
                                            <div class="animal-name">Cocodrilo</div>
                                            <div class="animal-species">Crocodylus acutus</div>
                                        </div>
                                    </div>
                                </td>
                                <td>Reptil</td>
                                <td>Pantano</td>
                                <td>12 años</td>
                                <td><span class="status-badge status-healthy">Saludable</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Inicializar gráficos
        document.addEventListener('DOMContentLoaded', function() {
            // Gráfico de distribución por hábitat
            const habitatCtx = document.getElementById('habitatChart').getContext('2d');
            const habitatChart = new Chart(habitatCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Sabana', 'Selva', 'Bosque', 'Acuático', 'Desierto', 'Montaña'],
                    datasets: [{
                        data: [35, 25, 15, 12, 8, 5],
                        backgroundColor: [
                            '#10b981',
                            '#f59e0b',
                            '#3b82f6',
                            '#06b6d4',
                            '#ef4444',
                            '#8b5cf6'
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
                        }
                    }
                }
            });
            
            // Gráfico de estado de salud
            const healthCtx = document.getElementById('healthChart').getContext('2d');
            const healthChart = new Chart(healthCtx, {
                type: 'bar',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Saludable',
                        data: [85, 82, 88, 87, 89, 87],
                        backgroundColor: '#10b981'
                    }, {
                        label: 'En Observación',
                        data: [10, 12, 8, 9, 7, 9],
                        backgroundColor: '#f59e0b'
                    }, {
                        label: 'Crítico',
                        data: [5, 6, 4, 4, 4, 4],
                        backgroundColor: '#ef4444'
                    }]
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
            
            // Interacción con elementos de la tabla
            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const isEdit = this.classList.contains('edit');
                    const animalName = this.closest('tr').querySelector('.animal-name').textContent;
                    
                    if (isEdit) {
                        alert(`Editando información de: ${animalName}`);
                    } else {
                        if (confirm(`¿Está seguro de eliminar a ${animalName}?`)) {
                            alert(`${animalName} ha sido eliminado del sistema`);
                        }
                    }
                });
            });
            
            // Simulación de búsqueda
            const searchInput = document.querySelector('.search-box input');
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const animalName = row.querySelector('.animal-name').textContent.toLowerCase();
                    const species = row.querySelector('.animal-species').textContent.toLowerCase();
                    const habitat = row.cells[2].textContent.toLowerCase();
                    
                    if (animalName.includes(searchTerm) || species.includes(searchTerm) || habitat.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>