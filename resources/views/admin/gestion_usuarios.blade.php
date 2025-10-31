<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios | BIOPARQUE MUNICIPAL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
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
        
        /* Contenido de Gestión de Usuarios */
        .users-content {
            padding: 30px;
        }
        
        /* Panel de Resumen */
        .summary-panel {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Estadísticas de Usuarios */
        .users-stats {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: var(--transition);
            border-left: 4px solid var(--emerald);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card.warning {
            border-left-color: var(--gold);
        }
        
        .stat-card.danger {
            border-left-color: #ef4444;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.8rem;
            margin-top: 8px;
        }
        
        .trend-up {
            color: var(--emerald);
        }
        
        .trend-down {
            color: #ef4444;
        }
        
        /* Actividad Reciente */
        .recent-activity {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .activity-list {
            margin-top: 20px;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        
        .activity-icon.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .activity-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--gold);
        }
        
        .activity-icon.info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .activity-time {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        /* Panel Principal */
        .users-panel {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Lista de Usuarios */
        .users-list {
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
        
        /* Filtros y Búsqueda */
        .filters-section {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .search-box {
            position: relative;
            flex: 1;
        }
        
        .search-box input {
            padding: 12px 15px 12px 45px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            width: 100%;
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
        
        .filter-select {
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            min-width: 150px;
            transition: var(--transition);
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--emerald);
        }
        
        /* Tabla de Usuarios */
        .users-table {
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
            border-bottom: 1px solid #f3f4f6;
        }
        
        tbody tr {
            transition: var(--transition);
        }
        
        tbody tr:hover {
            background: #f9fafb;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-avatar-table {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .user-details {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .user-email {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .role-admin {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .role-manager {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .role-veterinarian {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .role-keeper {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .role-viewer {
            background: rgba(107, 114, 128, 0.1);
            color: #6b7280;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .status-inactive {
            background: rgba(107, 114, 128, 0.1);
            color: #6b7280;
        }
        
        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .user-actions {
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
        
        .action-btn.edit:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .action-btn.delete:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .action-btn.permissions:hover {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }
        
        /* Panel de Roles y Permisos */
        .roles-panel {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .roles-list {
            margin-top: 20px;
        }
        
        .role-item {
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: var(--transition);
            cursor: pointer;
        }
        
        .role-item:hover {
            border-color: var(--emerald);
            transform: translateY(-2px);
        }
        
        .role-item.selected {
            border-color: var(--emerald);
            background: rgba(16, 185, 129, 0.05);
        }
        
        .role-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .role-name {
            font-weight: 500;
        }
        
        .role-users {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .role-permissions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .permission-tag {
            padding: 4px 8px;
            background: #f3f4f6;
            border-radius: 12px;
            font-size: 0.7rem;
            color: #6b7280;
        }
        
        /* Distribución de Roles */
        .roles-distribution {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .distribution-chart {
            height: 200px;
            position: relative;
            margin-top: 20px;
        }
        
        /* Modal de Usuario */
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
            width: 600px;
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
        
        .permissions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }
        
        .permission-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .permission-item:hover {
            border-color: var(--emerald);
        }
        
        .permission-item.selected {
            border-color: var(--emerald);
            background: rgba(16, 185, 129, 0.05);
        }
        
        .permission-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .permission-item.selected .permission-checkbox {
            background: var(--emerald);
            border-color: var(--emerald);
            color: white;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Paginación */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
        }
        
        .pagination-info {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .pagination-controls {
            display: flex;
            gap: 10px;
        }
        
        .page-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            background: white;
            border: 1px solid #e5e7eb;
            color: #374151;
        }
        
        .page-btn.active {
            background: var(--emerald);
            border-color: var(--emerald);
            color: white;
        }
        
        .page-btn:hover:not(.active) {
            background: #f3f4f6;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .summary-panel {
                grid-template-columns: 1fr;
            }
            
            .users-panel {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-section {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .permissions-grid {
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
                    <h1>Gestión de Usuarios</h1>
                    <p>Administración de cuentas, roles y permisos del sistema</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">SA</div>
                        <div class="user-info">
                            <div class="user-name">Super Admin</div>
                            <div class="user-role">Administrador del Sistema</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de Gestión de Usuarios -->
            <div class="users-content">
                <!-- Panel de Resumen -->
                <div class="summary-panel">
                    <!-- Estadísticas de Usuarios -->
                    <div class="users-stats">
                        <div class="section-title">Resumen de Usuarios</div>
                        
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">42</div>
                                <div class="stat-label">Usuarios Activos</div>
                                <div class="stat-trend trend-up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>+3 este mes</span>
                                </div>
                            </div>
                            
                            <div class="stat-card warning">
                                <div class="stat-value">5</div>
                                <div class="stat-label">Pendientes de Activación</div>
                                <div class="stat-trend trend-down">
                                    <i class="fas fa-arrow-down"></i>
                                    <span>-2 este mes</span>
                                </div>
                            </div>
                            
                            <div class="stat-card danger">
                                <div class="stat-value">3</div>
                                <div class="stat-label">Cuentas Inactivas</div>
                                <div class="stat-trend trend-up">
                                    <i class="fas fa-arrow-up"></i>
                                    <span>+1 este mes</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actividad Reciente -->
                    <div class="recent-activity">
                        <div class="section-title">Actividad Reciente</div>
                        
                        <div class="activity-list">
                            <div class="activity-item">
                                <div class="activity-icon success">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Nuevo usuario registrado</div>
                                    <div class="activity-time">Dr. Ana García - Hace 2 horas</div>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon warning">
                                    <i class="fas fa-user-edit"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Rol de usuario actualizado</div>
                                    <div class="activity-time">Carlos Rodríguez - Hace 5 horas</div>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon info">
                                    <i class="fas fa-key"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Contraseña restablecida</div>
                                    <div class="activity-time">María López - Hace 1 día</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel Principal -->
                <div class="users-panel">
                    <!-- Lista de Usuarios -->
                    <div class="users-list">
                        <div class="section-header">
                            <div class="section-title">Lista de Usuarios</div>
                            <button class="btn btn-primary" id="addUserBtn">
                                <i class="fas fa-user-plus"></i>
                                Nuevo Usuario
                            </button>
                        </div>
                        
                        <!-- Filtros y Búsqueda -->
                        <div class="filters-section">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchUsers" placeholder="Buscar usuarios...">
                            </div>
                            
                            <select class="filter-select" id="roleFilter">
                                <option value="">Todos los roles</option>
                                <option value="admin">Administrador</option>
                                <option value="manager">Gerente</option>
                                <option value="veterinarian">Veterinario</option>
                                <option value="keeper">Cuidador</option>
                                <option value="viewer">Visitante</option>
                            </select>
                            
                            <select class="filter-select" id="statusFilter">
                                <option value="">Todos los estados</option>
                                <option value="active">Activo</option>
                                <option value="inactive">Inactivo</option>
                                <option value="pending">Pendiente</option>
                            </select>
                        </div>
                        
                        <!-- Tabla de Usuarios -->
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Rol</th>
                                    <th>Departamento</th>
                                    <th>Estado</th>
                                    <th>Último Acceso</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                                <!-- Los usuarios se cargarán dinámicamente con JavaScript -->
                            </tbody>
                        </table>
                        
                        <!-- Paginación -->
                        <div class="pagination">
                            <div class="pagination-info">Mostrando 1-10 de 42 usuarios</div>
                            <div class="pagination-controls">
                                <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
                                <button class="page-btn active">1</button>
                                <button class="page-btn">2</button>
                                <button class="page-btn">3</button>
                                <button class="page-btn">4</button>
                                <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Panel de Roles y Permisos -->
                    <div class="roles-panel">
                        <div class="section-title">Roles del Sistema</div>
                        
                        <div class="roles-list">
                            <div class="role-item selected">
                                <div class="role-header">
                                    <div class="role-name">Administrador</div>
                                    <div class="role-users">3 usuarios</div>
                                </div>
                                <div class="role-permissions">
                                    <span class="permission-tag">Todos los permisos</span>
                                    <span class="permission-tag">Gestión usuarios</span>
                                    <span class="permission-tag">Configuración</span>
                                </div>
                            </div>
                            
                            <div class="role-item">
                                <div class="role-header">
                                    <div class="role-name">Veterinario</div>
                                    <div class="role-users">8 usuarios</div>
                                </div>
                                <div class="role-permissions">
                                    <span class="permission-tag">Gestión salud</span>
                                    <span class="permission-tag">Historial médico</span>
                                    <span class="permission-tag">Reportes</span>
                                </div>
                            </div>
                            
                            <div class="role-item">
                                <div class="role-header">
                                    <div class="role-name">Cuidador</div>
                                    <div class="role-users">15 usuarios</div>
                                </div>
                                <div class="role-permissions">
                                    <span class="permission-tag">Alimentación</span>
                                    <span class="permission-tag">Observaciones</span>
                                    <span class="permission-tag">Reportes básicos</span>
                                </div>
                            </div>
                            
                            <div class="role-item">
                                <div class="role-header">
                                    <div class="role-name">Visitante</div>
                                    <div class="role-users">16 usuarios</div>
                                </div>
                                <div class="role-permissions">
                                    <span class="permission-tag">Solo lectura</span>
                                    <span class="permission-tag">Dashboard</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="roles-actions" style="margin-top: 20px;">
                            <button class="btn btn-outline" style="width: 100%;">
                                <i class="fas fa-plus"></i>
                                Crear Nuevo Rol
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Distribución de Roles -->
                <div class="roles-distribution">
                    <div class="section-title">Distribución de Roles</div>
                    
                    <div class="distribution-chart">
                        <canvas id="rolesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Usuario -->
    <div class="modal-overlay" id="userModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Nuevo Usuario</div>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="firstName" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="lastName" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="userEmail" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Rol</label>
                            <select class="form-control" id="userRole" required>
                                <option value="">Seleccionar rol</option>
                                <option value="admin">Administrador</option>
                                <option value="manager">Gerente</option>
                                <option value="veterinarian">Veterinario</option>
                                <option value="keeper">Cuidador</option>
                                <option value="viewer">Visitante</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Departamento</label>
                            <select class="form-control" id="userDepartment" required>
                                <option value="">Seleccionar departamento</option>
                                <option value="veterinary">Veterinaria</option>
                                <option value="animal-care">Cuidado Animal</option>
                                <option value="education">Educación</option>
                                <option value="maintenance">Mantenimiento</option>
                                <option value="administration">Administración</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="userPassword" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select class="form-control" id="userStatus" required>
                            <option value="active">Activo</option>
                            <option value="inactive">Inactivo</option>
                            <option value="pending">Pendiente</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Permisos Especiales</label>
                        <div class="permissions-grid" id="permissionsGrid">
                            <div class="permission-item">
                                <div class="permission-checkbox">
                                    <i class="fas fa-check" style="font-size: 12px; display: none;"></i>
                                </div>
                                <div class="permission-info">
                                    <div class="permission-name">Gestión de Animales</div>
                                    <div class="permission-desc">Crear, editar y eliminar animales</div>
                                </div>
                            </div>
                            
                            <div class="permission-item">
                                <div class="permission-checkbox">
                                    <i class="fas fa-check" style="font-size: 12px; display: none;"></i>
                                </div>
                                <div class="permission-info">
                                    <div class="permission-name">Reportes Avanzados</div>
                                    <div class="permission-desc">Generar y exportar reportes</div>
                                </div>
                            </div>
                            
                            <div class="permission-item">
                                <div class="permission-checkbox">
                                    <i class="fas fa-check" style="font-size: 12px; display: none;"></i>
                                </div>
                                <div class="permission-info">
                                    <div class="permission-name">Configuración</div>
                                    <div class="permission-desc">Modificar ajustes del sistema</div>
                                </div>
                            </div>
                            
                            <div class="permission-item">
                                <div class="permission-checkbox">
                                    <i class="fas fa-check" style="font-size: 12px; display: none;"></i>
                                </div>
                                <div class="permission-info">
                                    <div class="permission-name">Gestión de Usuarios</div>
                                    <div class="permission-desc">Administrar cuentas y permisos</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelBtn">Cancelar</button>
                <button class="btn btn-primary" id="saveUserBtn">Guardar Usuario</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Datos de ejemplo
        const usersData = [
            {
                id: 1,
                firstName: "Ana",
                lastName: "González",
                email: "ana.gonzalez@bioparque.org",
                role: "admin",
                department: "administration",
                status: "active",
                lastAccess: "2023-10-15 14:30",
                avatar: "AG"
            },
            {
                id: 2,
                firstName: "Carlos",
                lastName: "Rodríguez",
                email: "carlos.rodriguez@bioparque.org",
                role: "veterinarian",
                department: "veterinary",
                status: "active",
                lastAccess: "2023-10-15 10:15",
                avatar: "CR"
            },
            {
                id: 3,
                firstName: "María",
                lastName: "López",
                email: "maria.lopez@bioparque.org",
                role: "keeper",
                department: "animal-care",
                status: "active",
                lastAccess: "2023-10-14 16:45",
                avatar: "ML"
            },
            {
                id: 4,
                firstName: "Pedro",
                lastName: "Martínez",
                email: "pedro.martinez@bioparque.org",
                role: "manager",
                department: "administration",
                status: "active",
                lastAccess: "2023-10-14 09:20",
                avatar: "PM"
            },
            {
                id: 5,
                firstName: "Laura",
                lastName: "Hernández",
                email: "laura.hernandez@bioparque.org",
                role: "veterinarian",
                department: "veterinary",
                status: "pending",
                lastAccess: "2023-10-13 11:30",
                avatar: "LH"
            },
            {
                id: 6,
                firstName: "Javier",
                lastName: "García",
                email: "javier.garcia@bioparque.org",
                role: "viewer",
                department: "education",
                status: "active",
                lastAccess: "2023-10-12 15:10",
                avatar: "JG"
            }
        ];

        // Elementos del DOM
        const usersTableBody = document.getElementById('usersTableBody');
        const addUserBtn = document.getElementById('addUserBtn');
        const searchUsers = document.getElementById('searchUsers');
        const roleFilter = document.getElementById('roleFilter');
        const statusFilter = document.getElementById('statusFilter');
        const userModal = document.getElementById('userModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const saveUserBtn = document.getElementById('saveUserBtn');
        const userForm = document.getElementById('userForm');
        const permissionsGrid = document.getElementById('permissionsGrid');

        // Estado de la aplicación
        let currentUsers = [...usersData];
        let isEditing = false;
        let currentEditId = null;

        // Función para formatear fecha
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES') + ' ' + date.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
        }

        // Función para renderizar usuarios
        function renderUsers(users) {
            usersTableBody.innerHTML = '';
            
            users.forEach(user => {
                const roleClass = `role-${user.role}`;
                const roleText = {
                    admin: 'Administrador',
                    manager: 'Gerente',
                    veterinarian: 'Veterinario',
                    keeper: 'Cuidador',
                    viewer: 'Visitante'
                }[user.role];
                
                const statusClass = `status-${user.status}`;
                const statusText = {
                    active: 'Activo',
                    inactive: 'Inactivo',
                    pending: 'Pendiente'
                }[user.status];
                
                const departmentText = {
                    veterinary: 'Veterinaria',
                    'animal-care': 'Cuidado Animal',
                    education: 'Educación',
                    maintenance: 'Mantenimiento',
                    administration: 'Administración'
                }[user.department];
                
                const row = document.createElement('tr');
                
                row.innerHTML = `
                    <td>
                        <div class="user-info">
                            <div class="user-avatar-table">${user.avatar}</div>
                            <div class="user-details">
                                <div class="user-name">${user.firstName} ${user.lastName}</div>
                                <div class="user-email">${user.email}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="role-badge ${roleClass}">${roleText}</span>
                    </td>
                    <td>${departmentText}</td>
                    <td>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                    </td>
                    <td>${formatDate(user.lastAccess)}</td>
                    <td>
                        <div class="user-actions">
                            <button class="action-btn edit" data-id="${user.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn permissions" data-id="${user.id}">
                                <i class="fas fa-key"></i>
                            </button>
                            <button class="action-btn delete" data-id="${user.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                
                usersTableBody.appendChild(row);
            });
            
            // Agregar event listeners a los botones de acción
            addUserActionListeners();
        }

        // Función para agregar event listeners a los botones de usuario
        function addUserActionListeners() {
            // Botón Editar
            document.querySelectorAll('.action-btn.edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.getAttribute('data-id');
                    openUserModal(userId);
                });
            });
            
            // Botón Permisos
            document.querySelectorAll('.action-btn.permissions').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.getAttribute('data-id');
                    const user = currentUsers.find(u => u.id == userId);
                    alert(`Editando permisos de: ${user.firstName} ${user.lastName}`);
                });
            });
            
            // Botón Eliminar
            document.querySelectorAll('.action-btn.delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.getAttribute('data-id');
                    const user = currentUsers.find(u => u.id == userId);
                    
                    if (confirm(`¿Está seguro de eliminar a ${user.firstName} ${user.lastName}?`)) {
                        currentUsers = currentUsers.filter(u => u.id != userId);
                        renderUsers(currentUsers);
                        alert(`Usuario ${user.firstName} ${user.lastName} eliminado correctamente`);
                    }
                });
            });
        }

        // Función para abrir modal de usuario
        function openUserModal(userId = null) {
            if (userId) {
                // Editar usuario existente
                const user = currentUsers.find(u => u.id == userId);
                isEditing = true;
                currentEditId = userId;
                document.getElementById('modalTitle').textContent = 'Editar Usuario';
                
                // Llenar formulario con datos existentes
                document.getElementById('firstName').value = user.firstName;
                document.getElementById('lastName').value = user.lastName;
                document.getElementById('userEmail').value = user.email;
                document.getElementById('userRole').value = user.role;
                document.getElementById('userDepartment').value = user.department;
                document.getElementById('userStatus').value = user.status;
            } else {
                // Nuevo usuario - limpiar formulario
                isEditing = false;
                currentEditId = null;
                document.getElementById('modalTitle').textContent = 'Nuevo Usuario';
                userForm.reset();
            }
            
            userModal.classList.add('active');
        }

        // Función para guardar usuario
        function saveUser() {
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('userEmail').value;
            const role = document.getElementById('userRole').value;
            const department = document.getElementById('userDepartment').value;
            const password = document.getElementById('userPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const status = document.getElementById('userStatus').value;
            
            if (!firstName || !lastName || !email || !role || !department || !status) {
                alert('Por favor, complete todos los campos obligatorios');
                return;
            }
            
            if (!isEditing && (!password || !confirmPassword)) {
                alert('Por favor, ingrese y confirme la contraseña');
                return;
            }
            
            if (!isEditing && password !== confirmPassword) {
                alert('Las contraseñas no coinciden');
                return;
            }
            
            if (isEditing) {
                // Editar usuario existente
                const userIndex = currentUsers.findIndex(u => u.id == currentEditId);
                if (userIndex !== -1) {
                    currentUsers[userIndex] = {
                        ...currentUsers[userIndex],
                        firstName,
                        lastName,
                        email,
                        role,
                        department,
                        status,
                        avatar: firstName.charAt(0) + lastName.charAt(0)
                    };
                }
                alert(`Usuario ${firstName} ${lastName} actualizado correctamente`);
            } else {
                // Agregar nuevo usuario
                const newId = Math.max(...currentUsers.map(u => u.id)) + 1;
                const newUser = {
                    id: newId,
                    firstName,
                    lastName,
                    email,
                    role,
                    department,
                    status,
                    lastAccess: new Date().toISOString(),
                    avatar: firstName.charAt(0) + lastName.charAt(0)
                };
                currentUsers.unshift(newUser);
                alert(`Usuario ${firstName} ${lastName} creado correctamente`);
            }
            
            renderUsers(currentUsers);
            userModal.classList.remove('active');
        }

        // Función para filtrar usuarios
        function filterUsers() {
            const searchTerm = searchUsers.value.toLowerCase();
            const roleValue = roleFilter.value;
            const statusValue = statusFilter.value;
            
            let filteredUsers = [...usersData];
            
            // Filtro por búsqueda
            if (searchTerm) {
                filteredUsers = filteredUsers.filter(user => 
                    user.firstName.toLowerCase().includes(searchTerm) ||
                    user.lastName.toLowerCase().includes(searchTerm) ||
                    user.email.toLowerCase().includes(searchTerm)
                );
            }
            
            // Filtro por rol
            if (roleValue) {
                filteredUsers = filteredUsers.filter(user => user.role === roleValue);
            }
            
            // Filtro por estado
            if (statusValue) {
                filteredUsers = filteredUsers.filter(user => user.status === statusValue);
            }
            
            currentUsers = filteredUsers;
            renderUsers(currentUsers);
        }

        // Inicializar gráfico de roles
        function initRolesChart() {
            const ctx = document.getElementById('rolesChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Administradores', 'Veterinarios', 'Cuidadores', 'Visitantes', 'Gerentes'],
                    datasets: [{
                        data: [3, 8, 15, 16, 1],
                        backgroundColor: [
                            '#ef4444', '#10b981', '#3b82f6', '#6b7280', '#f59e0b'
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
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar datos iniciales
            renderUsers(currentUsers);
            initRolesChart();
            
            // Modal de usuario
            addUserBtn.addEventListener('click', () => openUserModal());
            closeModal.addEventListener('click', () => userModal.classList.remove('active'));
            cancelBtn.addEventListener('click', () => userModal.classList.remove('active'));
            saveUserBtn.addEventListener('click', saveUser);
            
            // Filtros
            searchUsers.addEventListener('input', filterUsers);
            roleFilter.addEventListener('change', filterUsers);
            statusFilter.addEventListener('change', filterUsers);
            
            // Permisos
            permissionsGrid.addEventListener('click', function(e) {
                const permissionItem = e.target.closest('.permission-item');
                if (permissionItem) {
                    permissionItem.classList.toggle('selected');
                    const checkbox = permissionItem.querySelector('.permission-checkbox i');
                    checkbox.style.display = permissionItem.classList.contains('selected') ? 'block' : 'none';
                }
            });
            
            // Cerrar modal al hacer clic fuera
            userModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    userModal.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>