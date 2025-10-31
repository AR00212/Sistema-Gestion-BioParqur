<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Alimentación | BIOPARQUE MUNICIPAL</title>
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
        
        /* Contenido de Gestión de Alimentación */
        .feeding-content {
            padding: 30px;
        }
        
        /* Alertas y Estadísticas */
        .alerts-stats {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Alertas */
        .feeding-alerts {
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
        
        /* Panel Principal */
        .feeding-panel {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Planes Alimenticios */
        .diet-plans {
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
        
        /* Lista de Planes */
        .plans-list {
            padding: 0;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .plan-item {
            padding: 20px 25px;
            border-bottom: 1px solid #f3f4f6;
            transition: var(--transition);
        }
        
        .plan-item:hover {
            background: #f9fafb;
        }
        
        .plan-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .plan-animal {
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
        
        .plan-type {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .plan-type.individual {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .plan-type.group {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .plan-details {
            margin-bottom: 15px;
        }
        
        .plan-schedule {
            display: flex;
            gap: 20px;
            margin-bottom: 10px;
        }
        
        .schedule-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .plan-foods {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .food-tag {
            padding: 4px 10px;
            background: #f3f4f6;
            border-radius: 15px;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .plan-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .plan-actions {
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
        
        /* Control de Consumo */
        .consumption-control {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .consumption-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .date-selector {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .date-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            background: #f3f4f6;
            border: none;
            color: #6b7280;
        }
        
        .date-btn:hover {
            background: #e5e7eb;
        }
        
        .current-date {
            font-weight: 500;
            min-width: 150px;
            text-align: center;
        }
        
        .consumption-list {
            margin-bottom: 25px;
        }
        
        .consumption-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .consumption-item:last-child {
            border-bottom: none;
        }
        
        .consumption-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .consumption-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald);
        }
        
        .consumption-details {
            display: flex;
            flex-direction: column;
        }
        
        .consumption-name {
            font-weight: 500;
        }
        
        .consumption-animal {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .consumption-stats {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .consumption-amount {
            font-weight: 600;
        }
        
        .consumption-status {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .status-missed {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        /* Inventario */
        .inventory-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .inventory-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .inventory-item {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            transition: var(--transition);
            border-left: 4px solid var(--emerald);
        }
        
        .inventory-item.low {
            border-left-color: #ef4444;
        }
        
        .inventory-item.warning {
            border-left-color: #f59e0b;
        }
        
        .inventory-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .inventory-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .inventory-name {
            font-weight: 500;
        }
        
        .inventory-stock {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .inventory-unit {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .inventory-alert {
            font-size: 0.8rem;
            padding: 4px 10px;
            border-radius: 15px;
            font-weight: 500;
        }
        
        .alert-ok {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .alert-low {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        /* Gráfico de Consumo */
        .consumption-chart {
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
        
        textarea.form-control {
            min-height: 80px;
            resize: vertical;
        }
        
        .food-items {
            margin-top: 15px;
        }
        
        .food-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
        
        .food-item select, .food-item input {
            flex: 1;
        }
        
        .add-food-btn {
            background: #f3f4f6;
            border: 1px dashed #d1d5db;
            color: #6b7280;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
        }
        
        .add-food-btn:hover {
            background: #e5e7eb;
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
            .alerts-stats {
                grid-template-columns: 1fr;
            }
            
            .feeding-panel {
                grid-template-columns: 1fr;
            }
            
            .inventory-grid {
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
            
            .inventory-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .plan-schedule {
                flex-direction: column;
                gap: 10px;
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
                    <h1>Gestión de Alimentación</h1>
                    <p>Control de planes alimenticios, consumo diario e inventario</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">NM</div>
                        <div class="user-info">
                            <div class="user-name">Nutricionista Master</div>
                            <div class="user-role">Especialista en Alimentación</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de Gestión de Alimentación -->
            <div class="feeding-content">
                <!-- Alertas y Estadísticas -->
                <div class="alerts-stats">
                    <!-- Alertas -->
                    <div class="feeding-alerts">
                        <div class="section-header">
                            <div class="section-title">Alertas de Alimentación</div>
                        </div>
                        
                        <div class="alerts-list">
                            <div class="alert-item">
                                <div class="alert-icon warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Stock Bajo de Carne</div>
                                    <div class="alert-message">Solo quedan 15kg en inventario</div>
                                </div>
                                <button class="btn btn-outline">Reabastecer</button>
                            </div>
                            
                            <div class="alert-item">
                                <div class="alert-icon danger">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Alimentación Pendiente</div>
                                    <div class="alert-message">3 animales no han sido alimentados hoy</div>
                                </div>
                                <button class="btn btn-primary">Ver</button>
                            </div>
                            
                            <div class="alert-item">
                                <div class="alert-icon info">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Pedido Programado</div>
                                    <div class="alert-message">Nuevo pedido de vegetales llega mañana</div>
                                </div>
                                <button class="btn btn-outline">Detalles</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Estadísticas Rápidas -->
                    <div class="quick-stats">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">42</div>
                                    <div class="stat-label">Animales Alimentados Hoy</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card warning">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">3</div>
                                    <div class="stat-label">Pendientes</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card info">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">87%</div>
                                    <div class="stat-label">Inventario Disponible</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel Principal -->
                <div class="feeding-panel">
                    <!-- Planes Alimenticios -->
                    <div class="diet-plans">
                        <div class="section-header">
                            <div class="section-title">Planes Alimenticios</div>
                            <button class="btn btn-primary" id="newPlanBtn">
                                <i class="fas fa-plus"></i>
                                Nuevo Plan
                            </button>
                        </div>
                        
                        <div class="plans-list" id="plansList">
                            <!-- Los planes se cargarán dinámicamente con JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Control de Consumo -->
                    <div class="consumption-control">
                        <div class="section-header">
                            <div class="section-title">Control de Consumo Diario</div>
                            <div class="date-selector">
                                <button class="date-btn" id="prevDate">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <div class="current-date" id="currentDate">12 de Octubre, 2023</div>
                                <button class="date-btn" id="nextDate">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="consumption-list" id="consumptionList">
                            <!-- El consumo se cargará dinámicamente con JavaScript -->
                        </div>
                        
                        <div class="consumption-summary">
                            <button class="btn btn-outline" style="width: 100%;">
                                <i class="fas fa-file-alt"></i>
                                Generar Reporte Diario
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Inventario -->
                <div class="inventory-section">
                    <div class="section-header">
                        <div class="section-title">Control de Inventario</div>
                        <button class="btn btn-outline">
                            <i class="fas fa-sync"></i>
                            Actualizar Inventario
                        </button>
                    </div>
                    
                    <div class="inventory-grid" id="inventoryGrid">
                        <!-- Los items de inventario se cargarán dinámicamente con JavaScript -->
                    </div>
                </div>
                
                <!-- Gráfico de Consumo -->
                <div class="consumption-chart">
                    <div class="section-header">
                        <div class="section-title">Consumo Semanal</div>
                        <div class="chart-actions">
                            <button class="btn btn-outline">
                                <i class="fas fa-download"></i>
                                Exportar
                            </button>
                        </div>
                    </div>
                    
                    <div class="chart-container">
                        <canvas id="consumptionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Nuevo Plan Alimenticio -->
    <div class="modal-overlay" id="planModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Nuevo Plan Alimenticio</div>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="planForm">
                    <div class="form-group">
                        <label class="form-label">Tipo de Plan</label>
                        <select class="form-control" id="planType" required>
                            <option value="">Seleccionar tipo</option>
                            <option value="individual">Individual</option>
                            <option value="group">Grupo/Especie</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" id="animalLabel">Animal</label>
                        <select class="form-control" id="planAnimal" required>
                            <option value="">Seleccionar animal</option>
                            <option value="1">León Simba</option>
                            <option value="2">Elefante Dumbo</option>
                            <option value="3">Panda Po</option>
                            <option value="4">Águila Thor</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Horario de Mañana</label>
                            <input type="time" class="form-control" id="morningTime" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Horario de Tarde</label>
                            <input type="time" class="form-control" id="afternoonTime" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Alimentos</label>
                        <div class="food-items" id="foodItems">
                            <div class="food-item">
                                <select class="form-control">
                                    <option value="">Seleccionar alimento</option>
                                    <option value="carne">Carne de res</option>
                                    <option value="pollo">Pollo</option>
                                    <option value="pescado">Pescado</option>
                                    <option value="frutas">Frutas variadas</option>
                                    <option value="vegetales">Vegetales frescos</option>
                                </select>
                                <input type="number" class="form-control" placeholder="Cantidad" min="0" step="0.1">
                                <select class="form-control">
                                    <option value="kg">kg</option>
                                    <option value="g">g</option>
                                    <option value="unidades">unidades</option>
                                </select>
                            </div>
                        </div>
                        <button type="button" class="add-food-btn" id="addFoodBtn">
                            <i class="fas fa-plus"></i>
                            Agregar otro alimento
                        </button>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Instrucciones Especiales</label>
                        <textarea class="form-control" id="planInstructions" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelBtn">Cancelar</button>
                <button class="btn btn-primary" id="savePlanBtn">Guardar Plan</button>
            </div>
        </div>
    </div>

    <script>
        // Datos de ejemplo
        const dietPlansData = [
            {
                id: 1,
                animal: { name: "León Simba", species: "Panthera leo", initial: "L" },
                type: "individual",
                morningTime: "08:00",
                afternoonTime: "17:00",
                foods: ["Carne de res", "Pollo", "Suplementos vitamínicos"],
                instructions: "Alimentar en área separada. Controlar consumo."
            },
            {
                id: 2,
                animal: { name: "Panda Po", species: "Ailuropoda melanoleuca", initial: "P" },
                type: "individual",
                morningTime: "09:00",
                afternoonTime: "16:00",
                foods: ["Bambú fresco", "Frutas variadas", "Hojas de eucalipto"],
                instructions: "Proveer bambú de diferentes variedades."
            },
            {
                id: 3,
                animal: { name: "Primates", species: "Grupo de primates", initial: "P" },
                type: "group",
                morningTime: "10:00",
                afternoonTime: "15:00",
                foods: ["Frutas tropicales", "Nueces", "Vegetales", "Insectos"],
                instructions: "Distribuir en diferentes puntos del hábitat."
            }
        ];

        const consumptionData = [
            {
                id: 1,
                animal: "León Simba",
                food: "Carne de res",
                amount: "5 kg",
                status: "completed",
                time: "08:15"
            },
            {
                id: 2,
                animal: "Panda Po",
                food: "Bambú fresco",
                amount: "8 kg",
                status: "completed",
                time: "09:30"
            },
            {
                id: 3,
                animal: "Elefante Dumbo",
                food: "Vegetales variados",
                amount: "15 kg",
                status: "pending",
                time: "10:00"
            },
            {
                id: 4,
                animal: "Águila Thor",
                food: "Pescado fresco",
                amount: "800 g",
                status: "missed",
                time: "11:00"
            }
        ];

        const inventoryData = [
            { id: 1, name: "Carne de res", stock: 15, unit: "kg", alert: "low" },
            { id: 2, name: "Pescado fresco", stock: 25, unit: "kg", alert: "ok" },
            { id: 3, name: "Frutas variadas", stock: 45, unit: "kg", alert: "ok" },
            { id: 4, name: "Vegetales", stock: 38, unit: "kg", alert: "warning" },
            { id: 5, name: "Bambú", stock: 120, unit: "kg", alert: "ok" },
            { id: 6, name: "Suplementos", stock: 8, unit: "kg", alert: "warning" },
            { id: 7, name: "Pollo", stock: 12, unit: "kg", alert: "low" },
            { id: 8, name: "Nueces", stock: 15, unit: "kg", alert: "ok" }
        ];

        // Elementos del DOM
        const plansList = document.getElementById('plansList');
        const consumptionList = document.getElementById('consumptionList');
        const inventoryGrid = document.getElementById('inventoryGrid');
        const newPlanBtn = document.getElementById('newPlanBtn');
        const planModal = document.getElementById('planModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const savePlanBtn = document.getElementById('savePlanBtn');
        const planForm = document.getElementById('planForm');
        const addFoodBtn = document.getElementById('addFoodBtn');
        const foodItems = document.getElementById('foodItems');
        const prevDateBtn = document.getElementById('prevDate');
        const nextDateBtn = document.getElementById('nextDate');
        const currentDateEl = document.getElementById('currentDate');

        // Fecha actual
        let currentDate = new Date();

        // Función para formatear fecha
        function formatDate(date) {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return date.toLocaleDateString('es-ES', options);
        }

        // Función para renderizar planes alimenticios
        function renderDietPlans(plans) {
            plansList.innerHTML = '';
            
            plans.forEach(plan => {
                const planItem = document.createElement('div');
                planItem.className = 'plan-item';
                
                planItem.innerHTML = `
                    <div class="plan-header">
                        <div class="plan-animal">
                            <div class="animal-avatar">${plan.animal.initial}</div>
                            <div class="animal-info">
                                <div class="animal-name">${plan.animal.name}</div>
                                <div class="animal-species">${plan.animal.species}</div>
                            </div>
                        </div>
                        <div class="plan-type ${plan.type}">
                            ${plan.type === 'individual' ? 'Individual' : 'Grupo'}
                        </div>
                    </div>
                    
                    <div class="plan-details">
                        <div class="plan-schedule">
                            <div class="schedule-item">
                                <i class="fas fa-sun"></i>
                                <span>Mañana: ${plan.morningTime}</span>
                            </div>
                            <div class="schedule-item">
                                <i class="fas fa-cloud-sun"></i>
                                <span>Tarde: ${plan.afternoonTime}</span>
                            </div>
                        </div>
                        
                        <div class="plan-foods">
                            ${plan.foods.map(food => `<span class="food-tag">${food}</span>`).join('')}
                        </div>
                    </div>
                    
                    <div class="plan-footer">
                        <div class="plan-instructions">
                            <small>${plan.instructions}</small>
                        </div>
                        <div class="plan-actions">
                            <button class="action-btn edit" data-id="${plan.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn delete" data-id="${plan.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                
                plansList.appendChild(planItem);
            });
            
            // Agregar event listeners a los botones de acción
            addPlanActionListeners();
        }

        // Función para renderizar consumo diario
        function renderConsumption(consumptions) {
            consumptionList.innerHTML = '';
            
            consumptions.forEach(consumption => {
                const consumptionItem = document.createElement('div');
                consumptionItem.className = 'consumption-item';
                
                const statusClass = `status-${consumption.status}`;
                const statusText = {
                    completed: 'Completado',
                    pending: 'Pendiente',
                    missed: 'No realizado'
                }[consumption.status];
                
                consumptionItem.innerHTML = `
                    <div class="consumption-info">
                        <div class="consumption-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="consumption-details">
                            <div class="consumption-name">${consumption.food}</div>
                            <div class="consumption-animal">${consumption.animal} • ${consumption.time}</div>
                        </div>
                    </div>
                    
                    <div class="consumption-stats">
                        <div class="consumption-amount">${consumption.amount}</div>
                        <div class="consumption-status ${statusClass}">${statusText}</div>
                    </div>
                `;
                
                consumptionList.appendChild(consumptionItem);
            });
        }

        // Función para renderizar inventario
        function renderInventory(inventory) {
            inventoryGrid.innerHTML = '';
            
            inventory.forEach(item => {
                const inventoryItem = document.createElement('div');
                inventoryItem.className = `inventory-item ${item.alert !== 'ok' ? item.alert : ''}`;
                
                const alertClass = `alert-${item.alert}`;
                const alertText = {
                    ok: 'Suficiente',
                    warning: 'Bajo',
                    low: 'Crítico'
                }[item.alert];
                
                inventoryItem.innerHTML = `
                    <div class="inventory-header">
                        <div class="inventory-name">${item.name}</div>
                        <div class="inventory-alert ${alertClass}">${alertText}</div>
                    </div>
                    
                    <div class="inventory-stock">${item.stock}</div>
                    <div class="inventory-unit">${item.unit}</div>
                `;
                
                inventoryGrid.appendChild(inventoryItem);
            });
        }

        // Función para agregar event listeners a los botones de planes
        function addPlanActionListeners() {
            // Botón Editar
            document.querySelectorAll('.action-btn.edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const planId = this.getAttribute('data-id');
                    openPlanModal(planId);
                });
            });
            
            // Botón Eliminar
            document.querySelectorAll('.action-btn.delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const planId = this.getAttribute('data-id');
                    const plan = dietPlansData.find(p => p.id == planId);
                    
                    if (confirm(`¿Está seguro de eliminar el plan de ${plan.animal.name}?`)) {
                        alert(`Plan de ${plan.animal.name} eliminado`);
                        // En una implementación real, aquí se eliminaría de la base de datos
                    }
                });
            });
        }

        // Función para abrir modal de plan
        function openPlanModal(planId = null) {
            if (planId) {
                // Editar plan existente
                const plan = dietPlansData.find(p => p.id == planId);
                // Llenar formulario con datos existentes
                document.getElementById('planType').value = plan.type;
                document.getElementById('planAnimal').value = plan.animal.name;
                document.getElementById('morningTime').value = plan.morningTime;
                document.getElementById('afternoonTime').value = plan.afternoonTime;
                document.getElementById('planInstructions').value = plan.instructions;
            } else {
                // Nuevo plan - limpiar formulario
                planForm.reset();
            }
            
            planModal.classList.add('active');
        }

        // Función para agregar campo de alimento
        function addFoodField() {
            const foodItem = document.createElement('div');
            foodItem.className = 'food-item';
            foodItem.innerHTML = `
                <select class="form-control">
                    <option value="">Seleccionar alimento</option>
                    <option value="carne">Carne de res</option>
                    <option value="pollo">Pollo</option>
                    <option value="pescado">Pescado</option>
                    <option value="frutas">Frutas variadas</option>
                    <option value="vegetales">Vegetales frescos</option>
                </select>
                <input type="number" class="form-control" placeholder="Cantidad" min="0" step="0.1">
                <select class="form-control">
                    <option value="kg">kg</option>
                    <option value="g">g</option>
                    <option value="unidades">unidades</option>
                </select>
            `;
            foodItems.appendChild(foodItem);
        }

        // Función para guardar plan
        function savePlan() {
            const type = document.getElementById('planType').value;
            const animal = document.getElementById('planAnimal').value;
            const morningTime = document.getElementById('morningTime').value;
            const afternoonTime = document.getElementById('afternoonTime').value;
            const instructions = document.getElementById('planInstructions').value;
            
            if (!type || !animal || !morningTime || !afternoonTime) {
                alert('Por favor, complete todos los campos obligatorios');
                return;
            }
            
            // Aquí iría la lógica para guardar en base de datos
            alert('Plan alimenticio guardado correctamente');
            planModal.classList.remove('active');
            
            // Recargar la lista de planes (en una implementación real)
            // renderDietPlans(dietPlansData);
        }

        // Función para actualizar fecha
        function updateDateDisplay() {
            currentDateEl.textContent = formatDate(currentDate);
        }

        // Inicializar gráfico de consumo
        function initConsumptionChart() {
            const ctx = document.getElementById('consumptionChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
                    datasets: [
                        {
                            label: 'Carne (kg)',
                            data: [25, 28, 26, 30, 27, 24, 22],
                            backgroundColor: '#ef4444'
                        },
                        {
                            label: 'Frutas (kg)',
                            data: [35, 32, 38, 34, 36, 30, 28],
                            backgroundColor: '#f59e0b'
                        },
                        {
                            label: 'Vegetales (kg)',
                            data: [40, 38, 42, 45, 41, 38, 35],
                            backgroundColor: '#10b981'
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
                            ticks: {
                                callback: function(value) {
                                    return value + ' kg';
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
            renderDietPlans(dietPlansData);
            renderConsumption(consumptionData);
            renderInventory(inventoryData);
            updateDateDisplay();
            initConsumptionChart();
            
            // Modal de plan
            newPlanBtn.addEventListener('click', () => openPlanModal());
            closeModal.addEventListener('click', () => planModal.classList.remove('active'));
            cancelBtn.addEventListener('click', () => planModal.classList.remove('active'));
            savePlanBtn.addEventListener('click', savePlan);
            addFoodBtn.addEventListener('click', addFoodField);
            
            // Navegación de fechas
            prevDateBtn.addEventListener('click', function() {
                currentDate.setDate(currentDate.getDate() - 1);
                updateDateDisplay();
            });
            
            nextDateBtn.addEventListener('click', function() {
                currentDate.setDate(currentDate.getDate() + 1);
                updateDateDisplay();
            });
            
            // Cerrar modal al hacer clic fuera
            planModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    planModal.classList.remove('active');
                }
            });
            
            // Cambiar etiqueta según tipo de plan
            document.getElementById('planType').addEventListener('change', function() {
                const label = document.getElementById('animalLabel');
                if (this.value === 'group') {
                    label.textContent = 'Grupo/Especie';
                } else {
                    label.textContent = 'Animal';
                }
            });
        });
    </script>
</body>
</html>