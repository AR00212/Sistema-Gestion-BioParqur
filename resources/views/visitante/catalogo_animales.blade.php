<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Animales | BIOPARQUE MUNICIPAL</title>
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
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            color: var(--charcoal);
            overflow-x: hidden;
        }
        
        /* Header Público */
        .public-header {
            background: linear-gradient(135deg, var(--forest) 0%, var(--emerald) 100%);
            color: white;
            padding: 30px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            color: var(--gold);
        }
        
        .header-actions {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
        }
        
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }
        
        /* Contenido Principal */
        .catalog-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        /* Hero Section */
        .hero-section {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 600;
            color: var(--forest);
            margin-bottom: 15px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }
        
        /* Filtros */
        .filters-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }
        
        .filters-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--charcoal);
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .filter-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #374151;
        }
        
        .filter-select, .filter-input {
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: white;
            transition: var(--transition);
            font-size: 1rem;
        }
        
        .filter-select:focus, .filter-input:focus {
            outline: none;
            border-color: var(--emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        .filter-actions {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        
        .btn-primary {
            background: var(--emerald);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--forest);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        /* Estadísticas */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-item {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            border-bottom: 4px solid var(--emerald);
        }
        
        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }
        
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--forest);
            margin-bottom: 8px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 500;
        }
        
        /* Grid de Animales */
        .animals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .animal-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            position: relative;
        }
        
        .animal-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .animal-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            position: relative;
            overflow: hidden;
        }
        
        .animal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .animal-card:hover .animal-image img {
            transform: scale(1.05);
        }
        
        .animal-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
        }
        
        .badge-endangered {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        .badge-vulnerable {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        
        .badge-least-concern {
            background: linear-gradient(135deg, #10b981, #047857);
        }
        
        .animal-content {
            padding: 25px;
        }
        
        .animal-name {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--charcoal);
            margin-bottom: 8px;
        }
        
        .animal-scientific {
            font-style: italic;
            color: #6b7280;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .animal-details {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .detail-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald);
        }
        
        .animal-description {
            color: #6b7280;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .animal-actions {
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .action-btn.primary {
            background: var(--emerald);
            color: white;
        }
        
        .action-btn.primary:hover {
            background: var(--forest);
        }
        
        .action-btn.secondary {
            background: #f3f4f6;
            color: #6b7280;
        }
        
        .action-btn.secondary:hover {
            background: #e5e7eb;
        }
        
        /* Paginación */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 50px;
        }
        
        .page-btn {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            background: white;
            border: 2px solid #e5e7eb;
            color: #374151;
            font-weight: 500;
        }
        
        .page-btn.active {
            background: var(--emerald);
            border-color: var(--emerald);
            color: white;
        }
        
        .page-btn:hover:not(.active) {
            background: #f3f4f6;
            border-color: var(--emerald);
        }
        
        /* Footer */
        .public-footer {
            background: var(--charcoal);
            color: white;
            padding: 50px 0 30px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
        }
        
        .footer-section h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
        }
        
        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .footer-links a {
            color: #d1d5db;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 40px auto 0;
            padding: 20px 20px 0;
            border-top: 1px solid #374151;
            text-align: center;
            color: #9ca3af;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .filters-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stats-bar {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .animals-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-actions {
                flex-direction: column;
            }
            
            .stats-bar {
                grid-template-columns: 1fr;
            }
            
            .animals-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header Público -->
    <header class="public-header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-paw"></i>
                <span>BIOPARQUE MUNICIPAL</span>
            </div>
            <div class="header-actions">
                <button class="btn btn-outline">
                    <i class="fas fa-calendar-alt"></i>
                    Visítanos
                </button>
                <button class="btn btn-outline">
                    <i class="fas fa-info-circle"></i>
                    Información
                </button>
            </div>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="catalog-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <h1 class="hero-title">Nuestros Animales</h1>
            <p class="hero-subtitle">
                Descubre la increíble diversidad de especies que habitan en nuestro bioparque. 
                Cada animal tiene una historia única y forma parte de nuestros esfuerzos de conservación.
            </p>
        </section>

        <!-- Estadísticas -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-value">142</div>
                <div class="stat-label">Especies Diferentes</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">15</div>
                <div class="stat-label">Especies en Peligro</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">8</div>
                <div class="stat-label">Hábitats Diferentes</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">98%</div>
                <div class="stat-label">Tasa de Supervivencia</div>
            </div>
        </div>

        <!-- Filtros -->
        <section class="filters-section">
            <div class="filters-header">
                <h2 class="section-title">Encuentra tu animal favorito</h2>
            </div>
            
            <div class="filters-grid">
                <div class="filter-group">
                    <label class="filter-label">Nombre del Animal</label>
                    <input type="text" class="filter-input" id="nameFilter" placeholder="Ej: León, Panda...">
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Especie</label>
                    <select class="filter-select" id="speciesFilter">
                        <option value="">Todas las especies</option>
                        <option value="felino">Felinos</option>
                        <option value="ave">Aves</option>
                        <option value="reptil">Reptiles</option>
                        <option value="mamifero">Mamíferos</option>
                        <option value="acuatico">Acuáticos</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Hábitat</label>
                    <select class="filter-select" id="habitatFilter">
                        <option value="">Todos los hábitats</option>
                        <option value="sabana">Sabana</option>
                        <option value="selva">Selva Tropical</option>
                        <option value="bosque">Bosque</option>
                        <option value="acuario">Acuario</option>
                        <option value="aviario">Aviario</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button class="btn btn-primary" id="applyFilters">
                        <i class="fas fa-search"></i>
                        Buscar Animales
                    </button>
                    <button class="btn btn-outline" id="resetFilters">
                        <i class="fas fa-redo"></i>
                        Limpiar
                    </button>
                </div>
            </div>
        </section>

        <!-- Grid de Animales -->
        <div class="animals-grid" id="animalsGrid">
            <!-- Las tarjetas de animales se cargarán dinámicamente con JavaScript -->
        </div>

        <!-- Paginación -->
        <div class="pagination">
            <button class="page-btn">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <button class="page-btn">4</button>
            <button class="page-btn">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="public-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Bioparque Municipal</h3>
                <p style="color: #d1d5db; line-height: 1.6; margin-bottom: 20px;">
                    Un espacio dedicado a la conservación, educación e investigación de la vida silvestre. 
                    Trabajamos para proteger las especies y sus hábitats naturales.
                </p>
                <div style="display: flex; gap: 15px;">
                    <i class="fab fa-facebook" style="color: #d1d5db; cursor: pointer; font-size: 1.2rem;"></i>
                    <i class="fab fa-instagram" style="color: #d1d5db; cursor: pointer; font-size: 1.2rem;"></i>
                    <i class="fab fa-twitter" style="color: #d1d5db; cursor: pointer; font-size: 1.2rem;"></i>
                    <i class="fab fa-youtube" style="color: #d1d5db; cursor: pointer; font-size: 1.2rem;"></i>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Horarios</h3>
                <ul class="footer-links">
                    <li>Lunes a Viernes: 9:00 - 18:00</li>
                    <li>Sábados: 8:00 - 19:00</li>
                    <li>Domingos: 8:00 - 19:00</li>
                    <li>Festivos: 9:00 - 17:00</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Enlaces Rápidos</h3>
                <ul class="footer-links">
                    <li><a href="#">Planifica tu visita</a></li>
                    <li><a href="#">Actividades educativas</a></li>
                    <li><a href="#">Programas de conservación</a></li>
                    <li><a href="#">Hazte socio</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contacto</h3>
                <ul class="footer-links">
                    <li>📞 +1 (555) 123-4567</li>
                    <li>✉️ info@bioparque.org</li>
                    <li>📍 Av. Naturaleza 123, Ciudad</li>
                    <li>🌐 www.bioparque.org</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 Bioparque Municipal. Todos los derechos reservados. | Diseñado con ❤️ para la conservación</p>
        </div>
    </footer>

    <script>
        // Datos de ejemplo para el catálogo
        const animalsCatalogData = [
            {
                id: 1,
                name: "León Africano",
                scientificName: "Panthera leo",
                species: "felino",
                habitat: "sabana",
                conservationStatus: "vulnerable",
                description: "El majestuoso rey de la sabana africana. Vive en manadas lideradas por un macho dominante y caza en grupo.",
                diet: "Carnívoro",
                size: "1.2m altura, 190kg",
                lifespan: "10-14 años en libertad",
                location: "Sabana Africana",
                image: "https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=400&h=300&fit=crop"
            },
            {
                id: 2,
                name: "Panda Gigante",
                scientificName: "Ailuropoda melanoleuca",
                species: "mamifero",
                habitat: "bosque",
                conservationStatus: "vulnerable",
                description: "Símbolo de la conservación mundial. Se alimenta casi exclusivamente de bambú y es nativo de China.",
                diet: "Herbívoro (bambú)",
                size: "0.9m altura, 160kg",
                lifespan: "20 años en cautiverio",
                location: "Bosques de Bambú",
                image: "https://images.unsplash.com/photo-1564349683135-4c19b43da0bf?w=400&h=300&fit=crop"
            },
            {
                id: 3,
                name: "Águila Real",
                scientificName: "Aquila chrysaetos",
                species: "ave",
                habitat: "aviario",
                conservationStatus: "least-concern",
                description: "Una de las aves rapaces más poderosas del mundo. Excelente cazadora con vista extraordinaria.",
                diet: "Carnívoro",
                size: "2.3m envergadura, 6kg",
                lifespan: "20-30 años",
                location: "Montañas y áreas abiertas",
                image: "https://images.unsplash.com/photo-1598880940080-ff9a29891b85?w=400&h=300&fit=crop"
            },
            {
                id: 4,
                name: "Cocodrilo del Nilo",
                scientificName: "Crocodylus niloticus",
                species: "reptil",
                habitat: "acuario",
                conservationStatus: "least-concern",
                description: "Uno de los reptiles más grandes y peligrosos de África. Excelente nadador y cazador acuático.",
                diet: "Carnívoro",
                size: "5m longitud, 750kg",
                lifespan: "70-100 años",
                location: "Ríos y lagos africanos",
                image: "https://images.unsplash.com/photo-1570481662006-a3a1374699f8?w=400&h=300&fit=crop"
            },
            {
                id: 5,
                name: "Tigre de Bengala",
                scientificName: "Panthera tigris tigris",
                species: "felino",
                habitat: "selva",
                conservationStatus: "endangered",
                description: "El felino más grande del mundo. Cazador solitario con un característico patrón de rayas único.",
                diet: "Carnívoro",
                size: "1.1m altura, 220kg",
                lifespan: "8-10 años en libertad",
                location: "Selvas y manglares",
                image: "https://images.unsplash.com/photo-1547407139-3c921a66005c?w=400&h=300&fit=crop"
            },
            {
                id: 6,
                name: "Loro Guacamayo",
                scientificName: "Ara macao",
                species: "ave",
                habitat: "aviario",
                conservationStatus: "endangered",
                description: "Colorida ave tropical conocida por su inteligencia y capacidad de imitar sonidos humanos.",
                diet: "Frutas y semillas",
                size: "90cm longitud, 1kg",
                lifespan: "50-60 años",
                location: "Selvas tropicales",
                image: "https://images.unsplash.com/photo-1551085254-e96b210db58a?w=400&h=300&fit=crop"
            },
            {
                id: 7,
                name: "Elefante Africano",
                scientificName: "Loxodonta africana",
                species: "mamifero",
                habitat: "sabana",
                conservationStatus: "endangered",
                description: "El animal terrestre más grande del mundo. Destaca por su inteligencia y compleja estructura social.",
                diet: "Herbívoro",
                size: "3.3m altura, 6000kg",
                lifespan: "60-70 años",
                location: "Sabanas africanas",
                image: "https://images.unsplash.com/photo-1557050543-4d5f4e07ef46?w=400&h=300&fit=crop"
            },
            {
                id: 8,
                name: "Pingüino Rey",
                scientificName: "Aptenodytes patagonicus",
                species: "ave",
                habitat: "acuario",
                conservationStatus: "least-concern",
                description: "Elegante ave no voladora adaptada a la vida marina. Excelente nadador con distintivo plumaje.",
                diet: "Peces y crustáceos",
                size: "95cm altura, 15kg",
                lifespan: "15-20 años",
                location: "Océano Antártico",
                image: "https://images.unsplash.com/photo-1518156677180-95a2893f3e9f?w=400&h=300&fit=crop"
            }
        ];

        // Elementos del DOM
        const animalsGrid = document.getElementById('animalsGrid');
        const nameFilter = document.getElementById('nameFilter');
        const speciesFilter = document.getElementById('speciesFilter');
        const habitatFilter = document.getElementById('habitatFilter');
        const applyFilters = document.getElementById('applyFilters');
        const resetFilters = document.getElementById('resetFilters');

        // Función para obtener texto de estado de conservación
        function getConservationText(status) {
            const texts = {
                'endangered': 'En Peligro',
                'vulnerable': 'Vulnerable',
                'least-concern': 'Preocupación Menor'
            };
            return texts[status] || status;
        }

        // Función para obtener icono de hábitat
        function getHabitatIcon(habitat) {
            const icons = {
                'sabana': 'fa-mountain',
                'selva': 'fa-tree',
                'bosque': 'fa-tree',
                'acuario': 'fa-water',
                'aviario': 'fa-dove'
            };
            return icons[habitat] || 'fa-paw';
        }

        // Función para renderizar animales
        function renderAnimals(animals) {
            animalsGrid.innerHTML = '';
            
            animals.forEach(animal => {
                const animalCard = document.createElement('div');
                animalCard.className = 'animal-card';
                
                const badgeClass = `badge-${animal.conservationStatus}`;
                const badgeText = getConservationText(animal.conservationStatus);
                
                animalCard.innerHTML = `
                    <div class="animal-image">
                        <img src="${animal.image}" alt="${animal.name}" onerror="this.src='https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=400&h=300&fit=crop'">
                        <div class="animal-badge ${badgeClass}">${badgeText}</div>
                    </div>
                    
                    <div class="animal-content">
                        <h3 class="animal-name">${animal.name}</h3>
                        <p class="animal-scientific">${animal.scientificName}</p>
                        
                        <div class="animal-details">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas ${getHabitatIcon(animal.habitat)}"></i>
                                </div>
                                <span>${animal.habitat.charAt(0).toUpperCase() + animal.habitat.slice(1)}</span>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <span>${animal.diet}</span>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-ruler-combined"></i>
                                </div>
                                <span>${animal.size}</span>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <span>${animal.location}</span>
                            </div>
                        </div>
                        
                        <p class="animal-description">${animal.description}</p>
                        
                        <div class="animal-actions">
                            <button class="action-btn primary" data-id="${animal.id}">
                                <i class="fas fa-heart"></i>
                                Favorito
                            </button>
                            <button class="action-btn secondary" data-id="${animal.id}">
                                <i class="fas fa-share"></i>
                                Compartir
                            </button>
                        </div>
                    </div>
                `;
                
                animalsGrid.appendChild(animalCard);
            });
            
            // Agregar event listeners a los botones
            addAnimalActionListeners();
        }

        // Función para agregar event listeners a los botones de animales
        function addAnimalActionListeners() {
            document.querySelectorAll('.action-btn.primary').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    const animal = animalsCatalogData.find(a => a.id == animalId);
                    alert(`¡${animal.name} agregado a tus favoritos! ❤️`);
                });
            });
            
            document.querySelectorAll('.action-btn.secondary').forEach(btn => {
                btn.addEventListener('click', function() {
                    const animalId = this.getAttribute('data-id');
                    const animal = animalsCatalogData.find(a => a.id == animalId);
                    alert(`Compartiendo información sobre ${animal.name} 🐾`);
                });
            });
        }

        // Función para filtrar animales
        function filterAnimals() {
            const nameValue = nameFilter.value.toLowerCase();
            const speciesValue = speciesFilter.value;
            const habitatValue = habitatFilter.value;
            
            let filteredAnimals = [...animalsCatalogData];
            
            // Filtro por nombre
            if (nameValue) {
                filteredAnimals = filteredAnimals.filter(animal => 
                    animal.name.toLowerCase().includes(nameValue) ||
                    animal.scientificName.toLowerCase().includes(nameValue)
                );
            }
            
            // Filtro por especie
            if (speciesValue) {
                filteredAnimals = filteredAnimals.filter(animal => animal.species === speciesValue);
            }
            
            // Filtro por hábitat
            if (habitatValue) {
                filteredAnimals = filteredAnimals.filter(animal => animal.habitat === habitatValue);
            }
            
            renderAnimals(filteredAnimals);
        }

        // Función para limpiar filtros
        function clearFilters() {
            nameFilter.value = '';
            speciesFilter.value = '';
            habitatFilter.value = '';
            renderAnimals(animalsCatalogData);
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Renderizar datos iniciales
            renderAnimals(animalsCatalogData);
            
            // Filtros
            applyFilters.addEventListener('click', filterAnimals);
            resetFilters.addEventListener('click', clearFilters);
            
            // Búsqueda en tiempo real
            nameFilter.addEventListener('input', filterAnimals);
            speciesFilter.addEventListener('change', filterAnimals);
            habitatFilter.addEventListener('change', filterAnimals);
        });
    </script>
</body>
</html>