<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Animales | BIOPARQUE MUNICIPAL</title>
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
        
        /* Contenido de Gestión */
        .management-content {
            padding: 30px;
        }
        
        /* Filtros y Búsqueda */
        .filters-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .filters-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .search-box {
            position: relative;
            width: 300px;
        }
        
        .search-box input {
            padding: 12px 15px 12px 45px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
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
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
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
        
        .filter-select {
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            transition: var(--transition);
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--emerald);
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: flex-end;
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
        
        /* Tabla de Animales */
        .animals-table-container {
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
        
        .btn-success {
            background: var(--emerald);
            color: white;
        }
        
        .btn-success:hover {
            background: var(--forest);
            transform: translateY(-2px);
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
        
        .animal-name {
            font-weight: 500;
        }
        
        .animal-species {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        .status-badge {
            padding: 6px 12px;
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
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .action-btn.view:hover {
            background: #dbeafe;
            color: #3b82f6;
        }
        
        .action-btn.edit:hover {
            background: rgba(16, 185, 129, 0.1);
            color: var(--emerald);
        }
        
        .action-btn.delete:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .action-btn.history:hover {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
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
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .filters-grid {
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
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .search-box {
                width: 100%;
            }
            
            .filters-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
                    <h1>Gestión de Animales</h1>
                    <p>Administra el registro de animales del bioparque</p>
                </div>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <div class="user-avatar">AM</div>
                        <div class="user-info">
                            <div class="user-name">Admin Manager</div>
                            <div class="user-role">Administrador</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de Gestión -->
            <div class="management-content">
                <!-- Filtros y Búsqueda -->
                <div class="filters-section">
                    <div class="filters-header">
                        <div class="section-title">Filtros y Búsqueda</div>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Buscar animal...">
                        </div>
                    </div>
                    
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label class="filter-label">Especie</label>
                            <select class="filter-select" id="speciesFilter">
                                <option value="">Todas las especies</option>
                                <option value="felino">Felino</option>
                                <option value="ave">Ave</option>
                                <option value="reptil">Reptil</option>
                                <option value="mamifero">Mamífero</option>
                                <option value="acuatico">Acuático</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Estado de Salud</label>
                            <select class="filter-select" id="healthFilter">
                                <option value="">Todos los estados</option>
                                <option value="healthy">Saludable</option>
                                <option value="observation">En observación</option>
                                <option value="critical">Crítico</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label">Hábitat</label>
                            <select class="filter-select" id="habitatFilter">
                                <option value="">Todos los hábitats</option>
                                <option value="sabana">Sabana</option>
                                <option value="selva">Selva</option>
                                <option value="bosque">Bosque</option>
                                <option value="acuario">Acuario</option>
                            </select>
                        </div>
                        
                        <div class="filter-actions">
                            <button class="btn btn-outline" id="resetFilters">
                                <i class="fas fa-redo"></i>
                                Limpiar
                            </button>
                            <button class="btn btn-primary" id="applyFilters">
                                <i class="fas fa-filter"></i>
                                Aplicar Filtros
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Tabla de Animales -->
                <div class="animals-table-container">
                    <div class="table-header">
                        <div class="table-title">Registro de Animales</div>
                        <div class="table-actions">
                            <button class="btn btn-outline">
                                <i class="fas fa-download"></i>
                                Exportar
                            </button>
                            <button class="btn btn-success" id="addAnimalBtn">
                                <i class="fas fa-plus"></i>
                                Agregar Animal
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
                        <tbody id="animalsTableBody">
                            <!-- Los datos se cargarán dinámicamente con JavaScript -->
                        </tbody>
                    </table>
                    
                    <div class="pagination">
                        <div class="pagination-info">Mostrando 1-10 de 142 animales</div>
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
            </div>
        </div>
    </div>

    <!-- Modal para Agregar/Editar Animal -->
    <div class="modal-overlay" id="animalModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Agregar Nuevo Animal</div>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="animalForm">
                    <div class="form-group">
                        <label class="form-label">Nombre del Animal</label>
                        <input type="text" class="form-control" id="animalName" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Especie</label>
                            <select class="form-control" id="animalSpecies" required>
                                <option value="">Seleccionar especie</option>
                                <option value="felino">Felino</option>
                                <option value="ave">Ave</option>
                                <option value="reptil">Reptil</option>
                                <option value="mamifero">Mamífero</option>
                                <option value="acuatico">Acuático</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Hábitat</label>
                            <select class="form-control" id="animalHabitat" required>
                                <option value="">Seleccionar hábitat</option>
                                <option value="sabana">Sabana</option>
                                <option value="selva">Selva</option>
                                <option value="bosque">Bosque</option>
                                <option value="acuario">Acuario</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Edad</label>
                            <input type="text" class="form-control" id="animalAge" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Estado de Salud</label>
                            <select class="form-control" id="animalHealth" required>
                                <option value="healthy">Saludable</option>
                                <option value="observation">En observación</option>
                                <option value="critical">Crítico</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="animalDescription" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" id="cancelBtn">Cancelar</button>
                <button class="btn btn-primary" id="saveAnimalBtn">Guardar Animal</button>
            </div>
        </div>
    </div>

    <script>
        // Datos de ejemplo para la tabla
        const animalsData = [
            { id: 1, name: "León", species: "Felino", scientificName: "Panthera leo", habitat: "Sabana", age: "8 años", health: "healthy" },
            { id: 2, name: "Águila", species: "Ave", scientificName: "Aquila chrysaetos", habitat: "Montaña", age: "12 años", health: "healthy" },
            { id: 3, name: "Elefante", species: "Mamífero", scientificName: "Loxodonta africana", habitat: "Sabana", age: "15 años", health: "observation" },
            { id: 4, name: "Cocodrilo", species: "Reptil", scientificName: "Crocodylus acutus", habitat: "Pantano", age: "10 años", health: "healthy" },
            { id: 5, name: "Tiburón", species: "Acuático", scientificName: "Carcharodon carcharias", habitat: "Océano", age: "20 años", health: "healthy" },
            { id: 6, name: "Oso Panda", species: "Mamífero", scientificName: "Ailuropoda melanoleuca", habitat: "Bosque", age: "5 años", health: "critical" },
            { id: 7, name: "Jirafa", species: "Mamífero", scientificName: "Giraffa camelopardalis", habitat: "Sabana", age: "12 años", health: "healthy" },
            { id: 8, name: "Tucán", species: "Ave", scientificName: "Ramphastos toco", habitat: "Selva", age: "7 años", health: "observation" },
            { id: 9, name: "Serpiente", species: "Reptil", scientificName: "Python regius", habitat: "Selva", age: "4 años", health: "healthy" },
            { id: 10, name: "Delfín", species: "Acuático", scientificName: "Tursiops truncatus", habitat: "Océano", age: "14 años", health: "healthy" }
        ];

        // Elementos del DOM
        const animalsTableBody = document.getElementById('animalsTableBody');
        const searchInput = document.getElementById('searchInput');
        const speciesFilter = document.getElementById('speciesFilter');
        const healthFilter = document.getElementById('healthFilter');
        const habitatFilter = document.getElementById('habitatFilter');
        const resetFiltersBtn = document.getElementById('resetFilters');
        const applyFiltersBtn = document.getElementById('applyFilters');
        const addAnimalBtn = document.getElementById('addAnimalBtn');
        const animalModal = document.getElementById('animalModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const saveAnimalBtn = document.getElementById('saveAnimalBtn');
        const modalTitle = document.getElementById('modalTitle');
        const animalForm = document.getElementById('animalForm');

        // Estado de la aplicación
        let currentAnimals = [...animalsData];
        let isEditing = false;
        let currentEditId = null;

        // Función para renderizar la tabla
        function renderAnimalsTable(animals) {
            animalsTableBody.innerHTML = '';
            
            animals.forEach(animal => {
                const healthStatus = getHealthStatus(animal.health);
                const row = document.createElement('tr');
                
                row.innerHTML = `
                    <td>
                        <div class="animal-info">
                            <div class="animal-avatar">${animal.name.charAt(0)}</div>
                            <div>
                                <div class="animal-name">${animal.name}</div>
                                <div class="animal-species">${animal.scientificName}</div>
                            </div>
                        </div>
                    </td>
                    <td>${animal.species}</td>
                    <td>${animal.habitat}</td>
                    <td>${animal.age}</td>
                    <td><span class="status-badge ${healthStatus.class}">${healthStatus.text}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" data-id="${animal.id}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit" data-id="${animal.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn history" data-id="${animal.id}">
                                <i class="fas fa-history"></i>
                            </button>
                            <button class="action-btn delete" data-id="${animal.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                
                animalsTableBody.appendChild(row);
            });
            
            // Agregar event listeners a los botones de acción
            addActionListeners();
        }

        // Función para obtener el estado de salud
        function getHealthStatus(health) {
            switch(health) {
                case 'healthy':
                    return { class: 'status-healthy', text: 'Saludable' };
                case 'observation':
                    return { class: 'status-warning', text: 'En Observación' };
                case 'critical':
                    return { class: 'status-critical', text: 'Crítico' };
                default:
                    return { class: 'status-healthy', text: 'Saludable' };
            }
        }

        // Función para agregar event listeners a los botones de acción
        function addActionListeners() {
            // Botón Ver
            document.querySelectorAll('.action-btn.view').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    const animal = currentAnimals.find(a => a.id == animalId);
                    alert(`Viendo detalles de: ${animal.name}`);
                });
            });
            
            // Botón Editar
            document.querySelectorAll('.action-btn.edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    openEditModal(animalId);
                });
            });
            
            // Botón Historial
            document.querySelectorAll('.action-btn.history').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    const animal = currentAnimals.find(a => a.id == animalId);
                    alert(`Abriendo historial médico de: ${animal.name}`);
                });
            });
            
            // Botón Eliminar
            document.querySelectorAll('.action-btn.delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    const animal = currentAnimals.find(a => a.id == animalId);
                    
                    if (confirm(`¿Está seguro de eliminar a ${animal.name}?`)) {
                        currentAnimals = currentAnimals.filter(a => a.id != animalId);
                        renderAnimalsTable(currentAnimals);
                        alert(`${animal.name} ha sido eliminado del sistema`);
                    }
                });
            });
        }

        // Función para abrir modal de edición
        function openEditModal(animalId) {
            const animal = currentAnimals.find(a => a.id == animalId);
            
            if (animal) {
                isEditing = true;
                currentEditId = animalId;
                modalTitle.textContent = 'Editar Animal';
                
                // Llenar el formulario con los datos del animal
                document.getElementById('animalName').value = animal.name;
                document.getElementById('animalSpecies').value = animal.species.toLowerCase();
                document.getElementById('animalHabitat').value = animal.habitat.toLowerCase();
                document.getElementById('animalAge').value = animal.age;
                document.getElementById('animalHealth').value = animal.health;
                document.getElementById('animalDescription').value = `Descripción de ${animal.name}`;
                
                animalModal.classList.add('active');
            }
        }

        // Función para abrir modal de agregar
        function openAddModal() {
            isEditing = false;
            currentEditId = null;
            modalTitle.textContent = 'Agregar Nuevo Animal';
            animalForm.reset();
            animalModal.classList.add('active');
        }

        // Función para aplicar filtros
        function applyFilters() {
            let filteredAnimals = [...animalsData];
            
            // Filtro por búsqueda
            const searchTerm = searchInput.value.toLowerCase();
            if (searchTerm) {
                filteredAnimals = filteredAnimals.filter(animal => 
                    animal.name.toLowerCase().includes(searchTerm) ||
                    animal.scientificName.toLowerCase().includes(searchTerm) ||
                    animal.species.toLowerCase().includes(searchTerm)
                );
            }
            
            // Filtro por especie
            const speciesValue = speciesFilter.value;
            if (speciesValue) {
                filteredAnimals = filteredAnimals.filter(animal => 
                    animal.species.toLowerCase() === speciesValue
                );
            }
            
            // Filtro por estado de salud
            const healthValue = healthFilter.value;
            if (healthValue) {
                filteredAnimals = filteredAnimals.filter(animal => 
                    animal.health === healthValue
                );
            }
            
            // Filtro por hábitat
            const habitatValue = habitatFilter.value;
            if (habitatValue) {
                filteredAnimals = filteredAnimals.filter(animal => 
                    animal.habitat.toLowerCase() === habitatValue
                );
            }
            
            currentAnimals = filteredAnimals;
            renderAnimalsTable(currentAnimals);
        }

        // Función para limpiar filtros
        function resetFilters() {
            searchInput.value = '';
            speciesFilter.value = '';
            healthFilter.value = '';
            habitatFilter.value = '';
            currentAnimals = [...animalsData];
            renderAnimalsTable(currentAnimals);
        }

        // Función para guardar animal (agregar o editar)
        function saveAnimal() {
            const name = document.getElementById('animalName').value;
            const species = document.getElementById('animalSpecies').value;
            const habitat = document.getElementById('animalHabitat').value;
            const age = document.getElementById('animalAge').value;
            const health = document.getElementById('animalHealth').value;
            
            if (!name || !species || !habitat || !age || !health) {
                alert('Por favor, complete todos los campos obligatorios');
                return;
            }
            
            if (isEditing) {
                // Editar animal existente
                const animalIndex = currentAnimals.findIndex(a => a.id == currentEditId);
                if (animalIndex !== -1) {
                    currentAnimals[animalIndex] = {
                        ...currentAnimals[animalIndex],
                        name,
                        species: species.charAt(0).toUpperCase() + species.slice(1),
                        habitat: habitat.charAt(0).toUpperCase() + habitat.slice(1),
                        age,
                        health
                    };
                }
                alert(`Animal ${name} actualizado correctamente`);
            } else {
                // Agregar nuevo animal
                const newId = Math.max(...currentAnimals.map(a => a.id)) + 1;
                const newAnimal = {
                    id: newId,
                    name,
                    species: species.charAt(0).toUpperCase() + species.slice(1),
                    scientificName: `Especie ${species}`,
                    habitat: habitat.charAt(0).toUpperCase() + habitat.slice(1),
                    age,
                    health
                };
                currentAnimals.unshift(newAnimal);
                alert(`Animal ${name} agregado correctamente`);
            }
            
            renderAnimalsTable(currentAnimals);
            animalModal.classList.remove('active');
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar tabla inicial
            renderAnimalsTable(currentAnimals);
            
            // Filtros
            applyFiltersBtn.addEventListener('click', applyFilters);
            resetFiltersBtn.addEventListener('click', resetFilters);
            searchInput.addEventListener('input', applyFilters);
            
            // Modal
            addAnimalBtn.addEventListener('click', openAddModal);
            closeModal.addEventListener('click', () => animalModal.classList.remove('active'));
            cancelBtn.addEventListener('click', () => animalModal.classList.remove('active'));
            saveAnimalBtn.addEventListener('click', saveAnimal);
            
            // Cerrar modal al hacer clic fuera
            animalModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    animalModal.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>