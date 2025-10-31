<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>León Africano | BIOPARQUE MUNICIPAL</title>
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
            padding: 20px 0;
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
            font-size: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo i {
            color: var(--gold);
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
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
            text-decoration: none;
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
        
        /* Navegación de Migas */
        .breadcrumb {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .breadcrumb-links {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .breadcrumb-links a {
            color: var(--emerald);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .breadcrumb-links a:hover {
            color: var(--forest);
        }
        
        /* Contenido Principal */
        .animal-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header del Animal */
        .animal-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }
        
        /* Galería de Imágenes */
        .animal-gallery {
            position: relative;
        }
        
        .main-image {
            width: 100%;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            margin-bottom: 15px;
        }
        
        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .main-image:hover img {
            transform: scale(1.05);
        }
        
        .image-thumbnails {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        
        .thumbnail {
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            border: 3px solid transparent;
        }
        
        .thumbnail.active {
            border-color: var(--emerald);
        }
        
        .thumbnail:hover {
            transform: translateY(-3px);
        }
        
        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Información Principal */
        .animal-info {
            padding: 20px 0;
        }
        
        .animal-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 600;
            color: var(--forest);
            margin-bottom: 10px;
            line-height: 1.1;
        }
        
        .animal-scientific {
            font-style: italic;
            color: #6b7280;
            font-size: 1.2rem;
            margin-bottom: 25px;
        }
        
        .conservation-badge {
            display: inline-block;
            padding: 8px 16px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }
        
        .animal-description {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #4b5563;
            margin-bottom: 30px;
        }
        
        .quick-facts {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .fact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        
        .fact-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(16, 185, 129, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald);
            font-size: 1.2rem;
        }
        
        .fact-content {
            flex: 1;
        }
        
        .fact-label {
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 4px;
        }
        
        .fact-value {
            font-weight: 600;
            color: var(--charcoal);
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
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
        
        .btn-secondary {
            background: white;
            color: var(--charcoal);
            border: 2px solid #e5e7eb;
        }
        
        .btn-secondary:hover {
            border-color: var(--emerald);
            transform: translateY(-2px);
        }
        
        /* Secciones de Contenido */
        .content-sections {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
        }
        
        /* Información Detallada */
        .info-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--forest);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .section-title i {
            color: var(--gold);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--charcoal);
            font-size: 1rem;
        }
        
        .info-value {
            color: #6b7280;
            line-height: 1.5;
        }
        
        /* Curiosidades */
        .curiosities-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .curiosities-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .curiosity-item {
            display: flex;
            gap: 15px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            border-left: 4px solid var(--gold);
            transition: var(--transition);
        }
        
        .curiosity-item:hover {
            transform: translateX(10px);
            background: #f0fdf4;
        }
        
        .curiosity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        
        .curiosity-content {
            flex: 1;
        }
        
        .curiosity-title {
            font-weight: 600;
            color: var(--charcoal);
            margin-bottom: 8px;
        }
        
        .curiosity-description {
            color: #6b7280;
            line-height: 1.5;
        }
        
        /* Panel Lateral */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        /* Hábitat */
        .habitat-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .habitat-image {
            width: 100%;
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        
        .habitat-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .habitat-name {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--charcoal);
            margin-bottom: 10px;
        }
        
        .habitat-description {
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        
        /* Animales Relacionados */
        .related-animals {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .related-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .related-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border-radius: 12px;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        
        .related-item:hover {
            background: #f8fafc;
            transform: translateX(5px);
        }
        
        .related-avatar {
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
            flex-shrink: 0;
        }
        
        .related-info {
            flex: 1;
        }
        
        .related-name {
            font-weight: 500;
            color: var(--charcoal);
            margin-bottom: 4px;
        }
        
        .related-species {
            font-size: 0.8rem;
            color: #6b7280;
        }
        
        /* Footer */
        .public-footer {
            background: var(--charcoal);
            color: white;
            padding: 50px 0 30px;
            margin-top: 80px;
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
            .animal-header {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .content-sections {
                grid-template-columns: 1fr;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .animal-title {
                font-size: 2.2rem;
            }
            
            .quick-facts {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .image-thumbnails {
                grid-template-columns: repeat(2, 1fr);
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
                <a href="#" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i>
                    Volver al Catálogo
                </a>
                <a href="#" class="btn btn-outline">
                    <i class="fas fa-calendar-alt"></i>
                    Planificar Visita
                </a>
            </div>
        </div>
    </header>

    <!-- Navegación de Migas -->
    <nav class="breadcrumb">
        <div class="breadcrumb-links">
            <a href="#">Inicio</a>
            <i class="fas fa-chevron-right"></i>
            <a href="#">Catálogo de Animales</a>
            <i class="fas fa-chevron-right"></i>
            <a href="#">Felinos</a>
            <i class="fas fa-chevron-right"></i>
            <span>León Africano</span>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="animal-content">
        <!-- Header del Animal -->
        <section class="animal-header">
            <!-- Galería de Imágenes -->
            <div class="animal-gallery">
                <div class="main-image">
                    <img src="https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=600&h=400&fit=crop" alt="León Africano" id="mainImage">
                </div>
                <div class="image-thumbnails">
                    <div class="thumbnail active" data-image="https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=600&h=400&fit=crop">
                        <img src="https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=150&h=100&fit=crop" alt="León descansando">
                    </div>
                    <div class="thumbnail" data-image="https://images.unsplash.com/photo-1562552475-6c2f83cb3382?w=600&h=400&fit=crop">
                        <img src="https://images.unsplash.com/photo-1562552475-6c2f83cb3382?w=150&h=100&fit=crop" alt="León en la sabana">
                    </div>
                    <div class="thumbnail" data-image="https://images.unsplash.com/photo-1552410260-0fd9b577afa6?w=600&h=400&fit=crop">
                        <img src="https://images.unsplash.com/photo-1552410260-0fd9b577afa6?w=150&h=100&fit=crop" alt="León rugiendo">
                    </div>
                    <div class="thumbnail" data-image="https://images.unsplash.com/photo-1534188753412-8963587d0c6f?w=600&h=400&fit=crop">
                        <img src="https://images.unsplash.com/photo-1534188753412-8963587d0c6f?w=150&h=100&fit=crop" alt="León con crías">
                    </div>
                </div>
            </div>

            <!-- Información Principal -->
            <div class="animal-info">
                <h1 class="animal-title">León Africano</h1>
                <p class="animal-scientific">Panthera leo</p>
                <div class="conservation-badge">Vulnerable</div>
                
                <p class="animal-description">
                    El majestuoso rey de la sabana africana, conocido por su imponente melena y su poderoso rugido. 
                    Los leones son los únicos felinos que viven en manadas, mostrando una compleja estructura social 
                    liderada por un macho dominante.
                </p>

                <div class="quick-facts">
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-birthday-cake"></i>
                        </div>
                        <div class="fact-content">
                            <div class="fact-label">Edad</div>
                            <div class="fact-value">8 años</div>
                        </div>
                    </div>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="fact-content">
                            <div class="fact-label">Alimentación</div>
                            <div class="fact-value">Carnívoro</div>
                        </div>
                    </div>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-globe-africa"></i>
                        </div>
                        <div class="fact-content">
                            <div class="fact-label">Origen</div>
                            <div class="fact-value">África Subsahariana</div>
                        </div>
                    </div>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="fact-content">
                            <div class="fact-label">Hábitat</div>
                            <div class="fact-value">Sabana Africana</div>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn btn-primary">
                        <i class="fas fa-heart"></i>
                        Agregar a Favoritos
                    </button>
                    <button class="btn btn-secondary">
                        <i class="fas fa-share-alt"></i>
                        Compartir
                    </button>
                    <button class="btn btn-secondary">
                        <i class="fas fa-camera"></i>
                        Ver Más Fotos
                    </button>
                </div>
            </div>
        </section>

        <!-- Secciones de Contenido -->
        <div class="content-sections">
            <!-- Columna Principal -->
            <div class="main-content">
                <!-- Información Detallada -->
                <section class="info-section">
                    <h2 class="section-title">
                        <i class="fas fa-info-circle"></i>
                        Información Detallada
                    </h2>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Nombre Científico</span>
                            <span class="info-value">Panthera leo</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Familia</span>
                            <span class="info-value">Felidae</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Esperanza de Vida</span>
                            <span class="info-value">10-14 años en libertad</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Tamaño</span>
                            <span class="info-value">1.2 m de altura, 190 kg</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Dieta Principal</span>
                            <span class="info-value">Grandes herbívoros (cebras, antílopes)</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Actividad</span>
                            <span class="info-value">Crepuscular y nocturna</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Estructura Social</span>
                            <span class="info-value">Manadas de 5-30 individuos</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Estado de Conservación</span>
                            <span class="info-value">Vulnerable (UICN)</span>
                        </div>
                    </div>
                    
                    <h3 style="color: var(--charcoal); margin-bottom: 15px;">Descripción Física</h3>
                    <p style="color: #6b7280; line-height: 1.6; margin-bottom: 20px;">
                        Los leones machos se caracterizan por su imponente melena, que varía en color desde rubio 
                        hasta negro oscuro. Esta melena protege el cuello durante las peleas y es un indicador de 
                        salud y madurez. Las leonas carecen de melena y son las principales cazadoras de la manada.
                    </p>
                    
                    <h3 style="color: var(--charcoal); margin-bottom: 15px;">Comportamiento en Manada</h3>
                    <p style="color: #6b7280; line-height: 1.6;">
                        Las manadas de leones, llamadas orgullos, están compuestas principalmente por hembras 
                        relacionadas, sus crías y un pequeño grupo de machos. Las leonas cooperan en la caza y 
                        el cuidado de los cachorros, mientras que los machos defienden el territorio de intrusos.
                    </p>
                </section>

                <!-- Curiosidades -->
                <section class="curiosities-section">
                    <h2 class="section-title">
                        <i class="fas fa-lightbulb"></i>
                        Curiosidades y Comportamientos
                    </h2>
                    
                    <div class="curiosities-list">
                        <div class="curiosity-item">
                            <div class="curiosity-icon">
                                <i class="fas fa-volume-up"></i>
                            </div>
                            <div class="curiosity-content">
                                <h3 class="curiosity-title">El Rugido Más Poderoso</h3>
                                <p class="curiosity-description">
                                    El rugido de un león puede escucharse hasta a 8 km de distancia. Es la forma 
                                    en que marcan territorio y se comunican con otros miembros de la manada.
                                </p>
                            </div>
                        </div>
                        
                        <div class="curiosity-item">
                            <div class="curiosity-icon">
                                <i class="fas fa-bed"></i>
                            </div>
                            <div class="curiosity-content">
                                <h3 class="curiosity-title">Expertos en Descanso</h3>
                                <p class="curiosity-description">
                                    Los leones pasan entre 16 y 20 horas al día descansando o durmiendo. 
                                    Conservan energía para la caza, que generalmente ocurre al anochecer o 
                                    amanecer.
                                </p>
                            </div>
                        </div>
                        
                        <div class="curiosity-item">
                            <div class="curiosity-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="curiosity-content">
                                <h3 class="curiosity-title">Caza en Equipo</h3>
                                <p class="curiosity-description">
                                    Las leonas coordinan estrategias de caza sofisticadas. Algunas actúan como 
                                    "alas" para flanquear a la presa, mientras otras se aproximan directamente.
                                </p>
                            </div>
                        </div>
                        
                        <div class="curiosity-item">
                            <div class="curiosity-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="curiosity-content">
                                <h3 class="curiosity-title">Vínculos Familiares</h3>
                                <p class="curiosity-description">
                                    Las leonas de una misma manada suelen ser hermanas, primas o madre e hijas. 
                                    Esta relación familiar fortalece la cooperación en la caza y crianza.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Panel Lateral -->
            <div class="sidebar">
                <!-- Hábitat -->
                <section class="habitat-section">
                    <h3 style="color: var(--charcoal); margin-bottom: 15px;">Hábitat Natural</h3>
                    <div class="habitat-image">
                        <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=300&h=200&fit=crop" alt="Sabana Africana">
                    </div>
                    <h4 class="habitat-name">Sabana Africana</h4>
                    <p class="habitat-description">
                        Amplias llanuras con vegetación dispersa, ideales para la caza. 
                        Los leones prefieren áreas con cobertura suficiente para acechar 
                        pero abiertas para perseguir a sus presas.
                    </p>
                    <button class="btn btn-outline" style="color: var(--charcoal); border-color: #e5e7eb; width: 100%; justify-content: center;">
                        <i class="fas fa-map-marked-alt"></i>
                        Ver Mapa del Hábitat
                    </button>
                </section>

                <!-- Animales Relacionados -->
                <section class="related-animals">
                    <h3 style="color: var(--charcoal); margin-bottom: 15px;">Otros Felinos</h3>
                    <div class="related-list">
                        <a href="#" class="related-item">
                            <div class="related-avatar" style="background: linear-gradient(135deg, #f59e0b, #d97706);">TG</div>
                            <div class="related-info">
                                <div class="related-name">Tigre de Bengala</div>
                                <div class="related-species">Panthera tigris tigris</div>
                            </div>
                        </a>
                        
                        <a href="#" class="related-item">
                            <div class="related-avatar" style="background: linear-gradient(135deg, #6b7280, #4b5563);">LP</div>
                            <div class="related-info">
                                <div class="related-name">Leopardo</div>
                                <div class="related-species">Panthera pardus</div>
                            </div>
                        </a>
                        
                        <a href="#" class="related-item">
                            <div class="related-avatar" style="background: linear-gradient(135deg, #ef4444, #dc2626);">GC</div>
                            <div class="related-info">
                                <div class="related-name">Guepardo</div>
                                <div class="related-species">Acinonyx jubatus</div>
                            </div>
                        </a>
                        
                        <a href="#" class="related-item">
                            <div class="related-avatar" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">JG</div>
                            <div class="related-info">
                                <div class="related-name">Jaguar</div>
                                <div class="related-species">Panthera onca</div>
                            </div>
                        </a>
                    </div>
                </section>
            </div>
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
        // Funcionalidad de la galería de imágenes
        document.addEventListener('DOMContentLoaded', function() {
            const thumbnails = document.querySelectorAll('.thumbnail');
            const mainImage = document.getElementById('mainImage');
            
            thumbnails.forEach(thumbnail => {
                thumbnail.addEventListener('click', function() {
                    // Remover clase active de todas las miniaturas
                    thumbnails.forEach(t => t.classList.remove('active'));
                    
                    // Agregar clase active a la miniatura clickeada
                    this.classList.add('active');
                    
                    // Cambiar la imagen principal
                    const newImage = this.getAttribute('data-image');
                    mainImage.src = newImage;
                });
            });
            
            // Botones de acción
            document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
                btn.addEventListener('click', function() {
                    const buttonText = this.textContent.trim();
                    
                    if (buttonText.includes('Favoritos')) {
                        alert('¡León Africano agregado a tus favoritos! 🦁❤️');
                    } else if (buttonText.includes('Compartir')) {
                        alert('Compartiendo información del León Africano 🦁📤');
                    } else if (buttonText.includes('Fotos')) {
                        alert('Abriendo galería completa de fotos 📸');
                    } else if (buttonText.includes('Mapa')) {
                        alert('Mostrando mapa del hábitat natural 🗺️');
                    }
                });
            });
            
            // Navegación de animales relacionados
            document.querySelectorAll('.related-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const animalName = this.querySelector('.related-name').textContent;
                    alert(`Navegando a la ficha de: ${animalName}`);
                });
            });
        });
    </script>
</body>
</html>