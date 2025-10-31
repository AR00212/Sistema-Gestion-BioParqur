<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Salud | BIOPARQUE MUNICIPAL</title>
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
        
        /* Contenido de Gestión de Salud */
        .health-content {
            padding: 30px;
        }
        
        /* Alertas Urgentes */
        .urgent-alerts {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .alert-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--coral);
            transition: var(--transition);
        }
        
        .alert-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .alert-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        
        .alert-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(249, 115, 22, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--coral);
            font-size: 1.2rem;
        }
        
        .alert-title {
            font-weight: 600;
            font-size: 1rem;
        }
        
        .alert-content {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .alert-actions {
            display: flex;
            gap: 10px;
        }
        
        /* Panel Principal */
        .health-panel {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Historial Clínico */
        .medical-history {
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
        
        /* Consultas Veterinarias */
        .consultations-list {
            padding: 0;
        }
        
        .consultation-item {
            padding: 20px 25px;
            border-bottom: 1px solid #f3f4f6;
            transition: var(--transition);
        }
        
        .consultation-item:hover {
            background: #f9fafb;
        }
        
        .consultation-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }
        
        .consultation-animal {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .animal-avatar {
            width: 45px;
            height: 45px;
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
        
        .consultation-date {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .consultation-details {
            margin-bottom: 15px;
        }
        
        .consultation-diagnosis {
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--charcoal);
        }
        
        .consultation-treatment {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 12px;
        }
        
        .consultation-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .veterinarian {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .vet-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .consultation-actions {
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
            background: #dbeafe;
            color: var(--blue);
        }
        
        .action-btn.edit:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .action-btn.attach:hover {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }
        
        /* Panel Lateral */
        .side-panel {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }
        
        /* Alertas Programadas */
        .scheduled-alerts {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .alerts-list {
            margin-top: 20px;
        }
        
        .alert-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .alert-item:last-child {
            border-bottom: none;
        }
        
        .alert-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        
        .alert-indicator.high {
            background: var(--coral);
        }
        
        .alert-indicator.medium {
            background: var(--gold);
        }
        
        .alert-indicator.low {
            background: var(--emerald);
        }
        
        .alert-details {
            flex: 1;
        }
        
        .alert-time {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        /* Documentos */
        .documents-panel {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .documents-list {
            margin-top: 20px;
        }
        
        .document-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .document-item:last-child {
            border-bottom: none;
        }
        
        .document-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
        }
        
        .document-info {
            flex: 1;
        }
        
        .document-name {
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .document-date {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .document-actions {
            display: flex;
            gap: 5px;
        }
        
        /* Estadísticas Rápidas */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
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
            min-height: 100px;
            resize: vertical;
        }
        
        .file-upload {
            border: 2px dashed #e5e7eb;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }
        
        .file-upload:hover {
            border-color: var(--emerald);
        }
        
        .file-upload i {
            font-size: 2rem;
            color: #9ca3af;
            margin-bottom: 10px;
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
            .health-panel {
                grid-template-columns: 1fr;
            }
            
            .urgent-alerts, .quick-stats {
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
            
            .urgent-alerts, .quick-stats {
                grid-template-columns: 1fr;
            }
            
            .form-row {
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
                    <h1>Gestión de Salud Animal</h1>
                    <p>Historiales clínicos, consultas veterinarias y alertas programadas</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">VM</div>
                        <div class="user-info">
                            <div class="user-name">Veterinario Master</div>
                            <div class="user-role">Veterinario Jefe</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de Gestión de Salud -->
            <div class="health-content">
                <!-- Alertas Urgentes -->
                <div class="urgent-alerts">
                    <div class="alert-card">
                        <div class="alert-header">
                            <div class="alert-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="alert-title">Control Pendiente</div>
                        </div>
                        <div class="alert-content">
                            3 animales requieren control veterinario urgente hoy.
                        </div>
                        <div class="alert-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-eye"></i>
                                Ver Detalles
                            </button>
                        </div>
                    </div>
                    
                    <div class="alert-card">
                        <div class="alert-header">
                            <div class="alert-icon">
                                <i class="fas fa-syringe"></i>
                            </div>
                            <div class="alert-title">Vacunación</div>
                        </div>
                        <div class="alert-content">
                            5 animales pendientes de vacunación esta semana.
                        </div>
                        <div class="alert-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-calendar"></i>
                                Programar
                            </button>
                        </div>
                    </div>
                    
                    <div class="alert-card">
                        <div class="alert-header">
                            <div class="alert-icon">
                                <i class="fas fa-pills"></i>
                            </div>
                            <div class="alert-title">Tratamientos</div>
                        </div>
                        <div class="alert-content">
                            2 tratamientos necesitan renovación inmediata.
                        </div>
                        <div class="alert-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-notes-medical"></i>
                                Revisar
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Estadísticas Rápidas -->
                <div class="quick-stats">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">42</div>
                                <div class="stat-label">Consultas Este Mes</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-stethoscope"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">8</div>
                                <div class="stat-label">En Tratamiento</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-pills"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value">94%</div>
                                <div class="stat-label">Salud General</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panel Principal -->
                <div class="health-panel">
                    <!-- Historial Clínico -->
                    <div class="medical-history">
                        <div class="section-header">
                            <div class="section-title">Historial Clínico</div>
                            <button class="btn btn-primary" id="newConsultationBtn">
                                <i class="fas fa-plus"></i>
                                Nueva Consulta
                            </button>
                        </div>
                        
                        <div class="consultations-list" id="consultationsList">
                            <!-- Las consultas se cargarán dinámicamente con JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Panel Lateral -->
                    <div class="side-panel">
                        <!-- Alertas Programadas -->
                        <div class="scheduled-alerts">
                            <div class="section-header">
                                <div class="section-title">Alertas Programadas</div>
                            </div>
                            
                            <div class="alerts-list">
                                <div class="alert-item">
                                    <div class="alert-indicator high"></div>
                                    <div class="alert-details">
                                        <div class="alert-title">Control León Simba</div>
                                        <div class="alert-time">Hoy, 10:00 AM</div>
                                    </div>
                                    <button class="action-btn view">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                
                                <div class="alert-item">
                                    <div class="alert-indicator medium"></div>
                                    <div class="alert-details">
                                        <div class="alert-title">Vacunación Primates</div>
                                        <div class="alert-time">Mañana, 9:00 AM</div>
                                    </div>
                                    <button class="action-btn view">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                
                                <div class="alert-item">
                                    <div class="alert-indicator low"></div>
                                    <div class="alert-details">
                                        <div class="alert-title">Revisión Acuario</div>
                                        <div class="alert-time">15 Oct, 2:00 PM</div>
                                    </div>
                                    <button class="action-btn view">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Documentos -->
                        <div class="documents-panel">
                            <div class="section-header">
                                <div class="section-title">Documentos Recientes</div>
                                <button class="btn btn-outline">
                                    <i class="fas fa-upload"></i>
                                    Subir
                                </button>
                            </div>
                            
                            <div class="documents-list">
                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="document-info">
                                        <div class="document-name">Análisis_Sangre_León.pdf</div>
                                        <div class="document-date">05 Oct 2023</div>
                                    </div>
                                    <div class="document-actions">
                                        <button class="action-btn view">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-image"></i>
                                    </div>
                                    <div class="document-info">
                                        <div class="document-name">Radiografía_Panda.jpg</div>
                                        <div class="document-date">03 Oct 2023</div>
                                    </div>
                                    <div class="document-actions">
                                        <button class="action-btn view">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                    <div class="document-info">
                                        <div class="document-name">Historial_Elefante.docx</div>
                                        <div class="document-date">01 Oct 2023</div>
                                    </div>
                                    <div class="document-actions">
                                        <button class="action-btn view">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Nueva Consulta -->
    <div class="modal-overlay" id="consultationModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Nueva Consulta Veterinaria</div>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="consultationForm">
                    <div class="form-group">
                        <label class="form-label">Animal</label>
                        <select class="form-control" id="consultationAnimal" required>
                            <option value="">Seleccionar animal</option>
                            <option value="1">León Simba</option>
                            <option value="2">Elefante Dumbo</option>
                            <option value="3">Panda Po</option>
                            <option value="4">Águila Thor</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Fecha de Consulta</label>
                            <input type="date" class="form-control" id="consultationDate" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Veterinario</label>
                            <select class="form-control" id="consultationVet" required>
                                <option value="">Seleccionar veterinario</option>
                                <option value="1">Dr. María González</option>
                                <option value="2">Dr. Carlos Rodríguez</option>
                                <option value="3">Dra. Ana Martínez</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Diagnóstico</label>
                        <textarea class="form-control" id="consultationDiagnosis" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tratamiento</label>
                        <textarea class="form-control" id="consultationTreatment" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-control" id="consultationNotes" rows="2"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Documentos Adjuntos</label>
                        <div class="file-upload" id="fileUpload">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Arrastra archivos aquí o haz clic para subir</p>
                            <small>PDF, JPG, PNG (Máx. 10MB)</small>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelBtn">Cancelar</button>
                <button class="btn btn-primary" id="saveConsultationBtn">Guardar Consulta</button>
            </div>
        </div>
    </div>

    <script>
        // Datos de ejemplo para consultas
        const consultationsData = [
            {
                id: 1,
                animal: { name: "León Simba", species: "Panthera leo", initial: "L" },
                date: "2023-10-10",
                diagnosis: "Control rutinario de salud. Estado general bueno.",
                treatment: "Vitaminas complejo B, desparasitación interna",
                vet: { name: "Dr. María González", initial: "MG" },
                notes: "Peso estable, buen apetito"
            },
            {
                id: 2,
                animal: { name: "Panda Po", species: "Ailuropoda melanoleuca", initial: "P" },
                date: "2023-10-08",
                diagnosis: "Problemas digestivos leves",
                treatment: "Dieta especial por 5 días, probióticos",
                vet: { name: "Dr. Carlos Rodríguez", initial: "CR" },
                notes: "Monitorear consumo de bambú"
            },
            {
                id: 3,
                animal: { name: "Elefante Dumbo", species: "Loxodonta africana", initial: "E" },
                date: "2023-10-05",
                diagnosis: "Revisión podológica rutinaria",
                treatment: "Limpieza y recorte de pezuñas",
                vet: { name: "Dra. Ana Martínez", initial: "AM" },
                notes: "Estado óptimo de extremidades"
            },
            {
                id: 4,
                animal: { name: "Águila Thor", species: "Aquila chrysaetos", initial: "A" },
                date: "2023-10-03",
                diagnosis: "Vacunación anual",
                treatment: "Vacuna aviar polivalente",
                vet: { name: "Dr. María González", initial: "MG" },
                notes: "Sin reacciones adversas"
            }
        ];

        // Elementos del DOM
        const consultationsList = document.getElementById('consultationsList');
        const newConsultationBtn = document.getElementById('newConsultationBtn');
        const consultationModal = document.getElementById('consultationModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const saveConsultationBtn = document.getElementById('saveConsultationBtn');
        const consultationForm = document.getElementById('consultationForm');
        const fileUpload = document.getElementById('fileUpload');

        // Función para formatear fecha
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('es-ES', options);
        }

        // Función para renderizar consultas
        function renderConsultations(consultations) {
            consultationsList.innerHTML = '';
            
            consultations.forEach(consultation => {
                const consultationItem = document.createElement('div');
                consultationItem.className = 'consultation-item';
                
                consultationItem.innerHTML = `
                    <div class="consultation-header">
                        <div class="consultation-animal">
                            <div class="animal-avatar">${consultation.animal.initial}</div>
                            <div class="animal-info">
                                <div class="animal-name">${consultation.animal.name}</div>
                                <div class="animal-species">${consultation.animal.species}</div>
                            </div>
                        </div>
                        <div class="consultation-date">${formatDate(consultation.date)}</div>
                    </div>
                    
                    <div class="consultation-details">
                        <div class="consultation-diagnosis">${consultation.diagnosis}</div>
                        <div class="consultation-treatment">${consultation.treatment}</div>
                    </div>
                    
                    <div class="consultation-footer">
                        <div class="veterinarian">
                            <div class="vet-avatar">${consultation.vet.initial}</div>
                            <span>${consultation.vet.name}</span>
                        </div>
                        <div class="consultation-actions">
                            <button class="action-btn view" data-id="${consultation.id}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit" data-id="${consultation.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn attach" data-id="${consultation.id}">
                                <i class="fas fa-paperclip"></i>
                            </button>
                        </div>
                    </div>
                `;
                
                consultationsList.appendChild(consultationItem);
            });
            
            // Agregar event listeners a los botones de acción
            addConsultationActionListeners();
        }

        // Función para agregar event listeners a los botones de consulta
        function addConsultationActionListeners() {
            // Botón Ver
            document.querySelectorAll('.action-btn.view').forEach(btn => {
                btn.addEventListener('click', function() {
                    const consultationId = this.getAttribute('data-id');
                    const consultation = consultationsData.find(c => c.id == consultationId);
                    alert(`Viendo detalles de consulta de: ${consultation.animal.name}`);
                });
            });
            
            // Botón Editar
            document.querySelectorAll('.action-btn.edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const consultationId = this.getAttribute('data-id');
                    openConsultationModal(consultationId);
                });
            });
            
            // Botón Adjuntar
            document.querySelectorAll('.action-btn.attach').forEach(btn => {
                btn.addEventListener('click', function() {
                    const consultationId = this.getAttribute('data-id');
                    alert(`Adjuntando documentos a consulta ID: ${consultationId}`);
                });
            });
        }

        // Función para abrir modal de consulta
        function openConsultationModal(consultationId = null) {
            if (consultationId) {
                // Editar consulta existente
                const consultation = consultationsData.find(c => c.id == consultationId);
                // Llenar formulario con datos existentes
                document.getElementById('consultationAnimal').value = consultation.animal.name;
                document.getElementById('consultationDate').value = consultation.date;
                document.getElementById('consultationVet').value = consultation.vet.name;
                document.getElementById('consultationDiagnosis').value = consultation.diagnosis;
                document.getElementById('consultationTreatment').value = consultation.treatment;
                document.getElementById('consultationNotes').value = consultation.notes;
            } else {
                // Nueva consulta - limpiar formulario
                consultationForm.reset();
            }
            
            consultationModal.classList.add('active');
        }

        // Función para guardar consulta
        function saveConsultation() {
            const animal = document.getElementById('consultationAnimal').value;
            const date = document.getElementById('consultationDate').value;
            const vet = document.getElementById('consultationVet').value;
            const diagnosis = document.getElementById('consultationDiagnosis').value;
            const treatment = document.getElementById('consultationTreatment').value;
            const notes = document.getElementById('consultationNotes').value;
            
            if (!animal || !date || !vet || !diagnosis || !treatment) {
                alert('Por favor, complete todos los campos obligatorios');
                return;
            }
            
            // Aquí iría la lógica para guardar en base de datos
            alert('Consulta guardada correctamente');
            consultationModal.classList.remove('active');
            
            // Recargar la lista de consultas (en una implementación real)
            // renderConsultations(consultationsData);
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar consultas iniciales
            renderConsultations(consultationsData);
            
            // Modal de consulta
            newConsultationBtn.addEventListener('click', () => openConsultationModal());
            closeModal.addEventListener('click', () => consultationModal.classList.remove('active'));
            cancelBtn.addEventListener('click', () => consultationModal.classList.remove('active'));
            saveConsultationBtn.addEventListener('click', saveConsultation);
            
            // Cerrar modal al hacer clic fuera
            consultationModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    consultationModal.classList.remove('active');
                }
            });
            
            // Upload de archivos
            fileUpload.addEventListener('click', function() {
                alert('Funcionalidad de subida de archivos');
            });
            
            // Drag and drop para archivos
            fileUpload.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = var(--emerald);
                this.style.background = 'rgba(16, 185, 129, 0.05)';
            });
            
            fileUpload.addEventListener('dragleave', function() {
                this.style.borderColor = '#e5e7eb';
                this.style.background = 'transparent';
            });
            
            fileUpload.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = '#e5e7eb';
                this.style.background = 'transparent';
                alert('Archivos listos para subir');
            });
        });
    </script>
</body>
</html>