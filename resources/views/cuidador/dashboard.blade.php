<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Cuidador | BIOPARQUE MUNICIPAL</title>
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
        
        /* Contenido del Cuidador */
        .keeper-content {
            padding: 30px;
        }
        
        /* Panel de Resumen */
        .summary-panel {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Alertas Urgentes */
        .urgent-alerts {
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
        
        .alert-time {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-top: 5px;
        }
        
        .alert-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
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
        .keeper-panel {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Animales Asignados */
        .assigned-animals {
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
        
        .view-all {
            color: var(--emerald);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .view-all:hover {
            color: var(--forest);
        }
        
        /* Lista de Animales */
        .animals-list {
            padding: 0;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .animal-item {
            padding: 20px 25px;
            border-bottom: 1px solid #f3f4f6;
            transition: var(--transition);
            cursor: pointer;
        }
        
        .animal-item:hover {
            background: #f9fafb;
        }
        
        .animal-item:last-child {
            border-bottom: none;
        }
        
        .animal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .animal-info {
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
        
        .animal-details {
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
        
        .animal-status {
            padding: 4px 12px;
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
        
        .animal-tasks {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }
        
        .task-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #f3f4f6;
            border-radius: 15px;
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .task-item.urgent {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .task-item.completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .animal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .animal-habitat {
            font-size: 0.8rem;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .animal-actions {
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
        
        .action-btn.feed:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .action-btn.medical:hover {
            background: rgba(59, 130, 246, 0.1);
            color: var(--blue);
        }
        
        .action-btn.notes:hover {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }
        
        /* Tareas del Día */
        .daily-tasks {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .tasks-list {
            margin-top: 20px;
        }
        
        .task-card {
            background: #f9fafb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: var(--transition);
            border-left: 4px solid var(--emerald);
        }
        
        .task-card.urgent {
            border-left-color: #ef4444;
        }
        
        .task-card.warning {
            border-left-color: #f59e0b;
        }
        
        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .task-title {
            font-weight: 500;
        }
        
        .task-time {
            font-size: 0.9rem;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .task-animal {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        
        .task-animal-avatar {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .task-description {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .task-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .task-priority {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .priority-high {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .priority-medium {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .priority-low {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .task-actions {
            display: flex;
            gap: 8px;
        }
        
        /* Horario de Alimentación */
        .feeding-schedule {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .schedule-item {
            background: #f9fafb;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            transition: var(--transition);
        }
        
        .schedule-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .schedule-time {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--charcoal);
        }
        
        .schedule-animals {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .schedule-status {
            margin-top: 8px;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 500;
        }
        
        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }
        
        .status-completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .summary-panel {
                grid-template-columns: 1fr;
            }
            
            .keeper-panel {
                grid-template-columns: 1fr;
            }
            
            .schedule-grid {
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
            
            .schedule-grid {
                grid-template-columns: 1fr;
            }
            
            .animal-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .animal-footer {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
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
                <div class="nav-item active">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span>
                </div>
                <div class="nav-item">
                    <i class="fas fa-paw"></i>
                    <span>Mis Animales</span>
                </div>
                <div class="nav-item">
                    <i class="fas fa-tasks"></i>
                    <span>Tareas</span>
                </div>
            </div>
            
            <div class="nav-section">
                <div class="nav-title">Registros</div>
                <div class="nav-item">
                    <i class="fas fa-utensils"></i>
                    <span>Alimentación</span>
                </div>
                <div class="nav-item">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Observaciones</span>
                </div>
                <div class="nav-item">
                    <i class="fas fa-file-medical"></i>
                    <span>Reportes</span>
                </div>
            </div>
        </div>
        
        <!-- Contenido Principal -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title">
                    <h1>Panel del Cuidador</h1>
                    <p>Bienvenido de vuelta, María. Aquí tienes tu resumen del día.</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">ML</div>
                        <div class="user-info">
                            <div class="user-name">María López</div>
                            <div class="user-role">Cuidadora Principal</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido del Cuidador -->
            <div class="keeper-content">
                <!-- Panel de Resumen -->
                <div class="summary-panel">
                    <!-- Alertas Urgentes -->
                    <div class="urgent-alerts">
                        <div class="section-title">Alertas Urgentes</div>
                        
                        <div class="alerts-list">
                            <div class="alert-item">
                                <div class="alert-icon danger">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Control Médico Pendiente</div>
                                    <div class="alert-message">León Simba requiere revisión veterinaria urgente</div>
                                    <div class="alert-time">Hace 30 minutos</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                        Ver
                                    </button>
                                </div>
                            </div>
                            
                            <div class="alert-item">
                                <div class="alert-icon warning">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Alimentación Retrasada</div>
                                    <div class="alert-message">Panda Po no ha sido alimentado esta mañana</div>
                                    <div class="alert-time">Hace 1 hora</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-primary">
                                        <i class="fas fa-check"></i>
                                        Marcar
                                    </button>
                                </div>
                            </div>
                            
                            <div class="alert-item">
                                <div class="alert-icon info">
                                    <i class="fas fa-temperature-high"></i>
                                </div>
                                <div class="alert-content">
                                    <div class="alert-title">Temperatura del Hábitat</div>
                                    <div class="alert-message">La selva tropical requiere ajuste de humidificador</div>
                                    <div class="alert-time">Hace 2 horas</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-outline">
                                        <i class="fas fa-cog"></i>
                                        Ajustar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Estadísticas Rápidas -->
                    <div class="quick-stats">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">8</div>
                                    <div class="stat-label">Animales Asignados</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-paw"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card warning">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">3</div>
                                    <div class="stat-label">Tareas Pendientes</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-tasks"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card info">
                            <div class="stat-header">
                                <div>
                                    <div class="stat-value">12</div>
                                    <div class="stat-label">Observaciones Hoy</div>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-clipboard-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel Principal -->
                <div class="keeper-panel">
                    <!-- Animales Asignados -->
                    <div class="assigned-animals">
                        <div class="section-header">
                            <div class="section-title">Mis Animales</div>
                            <a href="#" class="view-all">Ver todos</a>
                        </div>
                        
                        <div class="animals-list" id="animalsList">
                            <!-- Los animales se cargarán dinámicamente con JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Tareas del Día -->
                    <div class="daily-tasks">
                        <div class="section-header">
                            <div class="section-title">Tareas de Hoy</div>
                            <div class="task-count">5 tareas</div>
                        </div>
                        
                        <div class="tasks-list" id="tasksList">
                            <!-- Las tareas se cargarán dinámicamente con JavaScript -->
                        </div>
                    </div>
                </div>
                
                <!-- Horario de Alimentación -->
                <div class="feeding-schedule">
                    <div class="section-header">
                        <div class="section-title">Horario de Alimentación</div>
                        <div class="view-all">Horario completo</div>
                    </div>
                    
                    <div class="schedule-grid" id="scheduleGrid">
                        <!-- El horario se cargará dinámicamente con JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Datos de ejemplo
        const assignedAnimalsData = [
            {
                id: 1,
                name: "León Simba",
                species: "Panthera leo",
                avatar: "LS",
                status: "warning",
                habitat: "Sabana",
                tasks: [
                    { type: "feeding", status: "pending", urgent: true },
                    { type: "medical", status: "pending", urgent: true },
                    { type: "enrichment", status: "completed", urgent: false }
                ],
                lastFeeding: "2023-10-14 17:00",
                nextFeeding: "2023-10-15 08:00"
            },
            {
                id: 2,
                name: "Panda Po",
                species: "Ailuropoda melanoleuca",
                avatar: "PP",
                status: "healthy",
                habitat: "Bosque Templado",
                tasks: [
                    { type: "feeding", status: "pending", urgent: true },
                    { type: "observation", status: "pending", urgent: false }
                ],
                lastFeeding: "2023-10-14 16:00",
                nextFeeding: "2023-10-15 09:00"
            },
            {
                id: 3,
                name: "Elefante Dumbo",
                species: "Loxodonta africana",
                avatar: "ED",
                status: "healthy",
                habitat: "Sabana",
                tasks: [
                    { type: "feeding", status: "completed", urgent: false },
                    { type: "bath", status: "pending", urgent: false }
                ],
                lastFeeding: "2023-10-15 07:30",
                nextFeeding: "2023-10-15 17:00"
            },
            {
                id: 4,
                name: "Águila Thor",
                species: "Aquila chrysaetos",
                avatar: "AT",
                status: "critical",
                habitat: "Aviario",
                tasks: [
                    { type: "medical", status: "pending", urgent: true },
                    { type: "feeding", status: "pending", urgent: false }
                ],
                lastFeeding: "2023-10-14 18:00",
                nextFeeding: "2023-10-15 11:00"
            }
        ];

        const dailyTasksData = [
            {
                id: 1,
                title: "Alimentación Mañana",
                animal: { name: "León Simba", avatar: "LS" },
                time: "08:00 - 09:00",
                description: "Proveer 5kg de carne de res y suplementos vitamínicos",
                priority: "high",
                completed: false
            },
            {
                id: 2,
                title: "Limpieza de Hábitat",
                animal: { name: "Panda Po", avatar: "PP" },
                time: "09:30 - 10:30",
                description: "Limpiar área de bambú y renovar sustrato",
                priority: "medium",
                completed: false
            },
            {
                id: 3,
                title: "Control de Salud",
                animal: { name: "Águila Thor", avatar: "AT" },
                time: "11:00 - 12:00",
                description: "Revisión de alas y chequeo general con veterinario",
                priority: "high",
                completed: false
            },
            {
                id: 4,
                title: "Enriquecimiento Ambiental",
                animal: { name: "Elefante Dumbo", avatar: "ED" },
                time: "14:00 - 15:00",
                description: "Colocar nuevos juguetes y elementos de estimulación",
                priority: "low",
                completed: true
            },
            {
                id: 5,
                title: "Alimentación Tarde",
                animal: { name: "Todos", avatar: "ALL" },
                time: "16:00 - 18:00",
                description: "Segunda ronda de alimentación según dietas específicas",
                priority: "medium",
                completed: false
            }
        ];

        const feedingScheduleData = [
            { time: "08:00", animals: ["León Simba", "Elefante Dumbo"], status: "pending" },
            { time: "09:00", animals: ["Panda Po", "Primates"], status: "pending" },
            { time: "11:00", animals: ["Águila Thor", "Aves"], status: "pending" },
            { time: "16:00", animals: ["Reptiles", "Acuáticos"], status: "pending" },
            { time: "17:00", animals: ["León Simba", "Felinos"], status: "pending" },
            { time: "18:00", animals: ["Herbívoros"], status: "pending" }
        ];

        // Elementos del DOM
        const animalsList = document.getElementById('animalsList');
        const tasksList = document.getElementById('tasksList');
        const scheduleGrid = document.getElementById('scheduleGrid');

        // Función para renderizar animales
        function renderAnimals(animals) {
            animalsList.innerHTML = '';
            
            animals.forEach(animal => {
                const animalItem = document.createElement('div');
                animalItem.className = 'animal-item';
                
                const statusClass = `status-${animal.status}`;
                const statusText = {
                    healthy: 'Saludable',
                    warning: 'En Observación',
                    critical: 'Crítico'
                }[animal.status];
                
                // Contar tareas urgentes
                const urgentTasks = animal.tasks.filter(task => task.urgent && task.status === 'pending').length;
                
                animalItem.innerHTML = `
                    <div class="animal-header">
                        <div class="animal-info">
                            <div class="animal-avatar">${animal.avatar}</div>
                            <div class="animal-details">
                                <div class="animal-name">${animal.name}</div>
                                <div class="animal-species">${animal.species}</div>
                            </div>
                        </div>
                        <div class="animal-status ${statusClass}">${statusText}</div>
                    </div>
                    
                    <div class="animal-tasks">
                        ${animal.tasks.map(task => `
                            <div class="task-item ${task.urgent ? 'urgent' : ''} ${task.status === 'completed' ? 'completed' : ''}">
                                <i class="fas ${getTaskIcon(task.type)}"></i>
                                <span>${getTaskText(task.type)}</span>
                            </div>
                        `).join('')}
                    </div>
                    
                    <div class="animal-footer">
                        <div class="animal-habitat">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>${animal.habitat}</span>
                        </div>
                        <div class="animal-actions">
                            <button class="action-btn feed" data-id="${animal.id}">
                                <i class="fas fa-utensils"></i>
                            </button>
                            <button class="action-btn medical" data-id="${animal.id}">
                                <i class="fas fa-heartbeat"></i>
                            </button>
                            <button class="action-btn notes" data-id="${animal.id}">
                                <i class="fas fa-clipboard"></i>
                            </button>
                        </div>
                    </div>
                `;
                
                animalsList.appendChild(animalItem);
            });
            
            // Agregar event listeners a los botones de acción
            addAnimalActionListeners();
        }

        // Función para obtener icono de tarea
        function getTaskIcon(taskType) {
            const icons = {
                feeding: 'fa-utensils',
                medical: 'fa-heartbeat',
                observation: 'fa-eye',
                enrichment: 'fa-puzzle-piece',
                bath: 'fa-shower'
            };
            return icons[taskType] || 'fa-tasks';
        }

        // Función para obtener texto de tarea
        function getTaskText(taskType) {
            const texts = {
                feeding: 'Alimentación',
                medical: 'Médico',
                observation: 'Observación',
                enrichment: 'Enriquecimiento',
                bath: 'Baño'
            };
            return texts[taskType] || 'Tarea';
        }

        // Función para renderizar tareas
        function renderTasks(tasks) {
            tasksList.innerHTML = '';
            
            tasks.forEach(task => {
                const taskCard = document.createElement('div');
                taskCard.className = `task-card ${task.priority === 'high' ? 'urgent' : task.priority === 'medium' ? 'warning' : ''}`;
                
                const priorityClass = `priority-${task.priority}`;
                const priorityText = {
                    high: 'Alta',
                    medium: 'Media',
                    low: 'Baja'
                }[task.priority];
                
                taskCard.innerHTML = `
                    <div class="task-header">
                        <div class="task-title">${task.title}</div>
                        <div class="task-time">
                            <i class="far fa-clock"></i>
                            <span>${task.time}</span>
                        </div>
                    </div>
                    
                    <div class="task-animal">
                        <div class="task-animal-avatar">${task.animal.avatar}</div>
                        <span>${task.animal.name}</span>
                    </div>
                    
                    <div class="task-description">${task.description}</div>
                    
                    <div class="task-footer">
                        <div class="task-priority ${priorityClass}">Prioridad ${priorityText}</div>
                        <div class="task-actions">
                            <button class="btn ${task.completed ? 'btn-outline' : 'btn-primary'}" data-id="${task.id}">
                                <i class="fas ${task.completed ? 'fa-redo' : 'fa-check'}"></i>
                                ${task.completed ? 'Reabrir' : 'Completar'}
                            </button>
                        </div>
                    </div>
                `;
                
                tasksList.appendChild(taskCard);
            });
            
            // Agregar event listeners a los botones de tareas
            addTaskActionListeners();
        }

        // Función para renderizar horario
        function renderSchedule(schedule) {
            scheduleGrid.innerHTML = '';
            
            schedule.forEach(item => {
                const scheduleItem = document.createElement('div');
                scheduleItem.className = 'schedule-item';
                
                const statusClass = `status-${item.status}`;
                const statusText = {
                    pending: 'Pendiente',
                    completed: 'Completado'
                }[item.status];
                
                scheduleItem.innerHTML = `
                    <div class="schedule-time">${item.time}</div>
                    <div class="schedule-animals">${item.animals.join(', ')}</div>
                    <div class="schedule-status ${statusClass}">${statusText}</div>
                `;
                
                scheduleGrid.appendChild(scheduleItem);
            });
        }

        // Función para agregar event listeners a los botones de animales
        function addAnimalActionListeners() {
            document.querySelectorAll('.action-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    const action = this.classList[1]; // feed, medical, notes
                    const animal = assignedAnimalsData.find(a => a.id == animalId);
                    
                    const actions = {
                        feed: `Registrar alimentación para ${animal.name}`,
                        medical: `Registrar observación médica para ${animal.name}`,
                        notes: `Agregar notas para ${animal.name}`
                    };
                    
                    alert(actions[action]);
                });
            });
        }

        // Función para agregar event listeners a los botones de tareas
        function addTaskActionListeners() {
            document.querySelectorAll('.task-actions .btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const taskId = this.getAttribute('data-id');
                    const task = dailyTasksData.find(t => t.id == taskId);
                    
                    if (task.completed) {
                        alert(`Reabriendo tarea: ${task.title}`);
                    } else {
                        alert(`Completando tarea: ${task.title}`);
                    }
                });
            });
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar datos iniciales
            renderAnimals(assignedAnimalsData);
            renderTasks(dailyTasksData);
            renderSchedule(feedingScheduleData);
        });
    </script>
</body>
</html>