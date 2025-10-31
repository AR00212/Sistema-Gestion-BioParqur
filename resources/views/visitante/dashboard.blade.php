<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitante - Bioparque Municipal</title>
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
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            color: var(--charcoal);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, var(--emerald) 0%, var(--forest) 100%);
            color: white;
            padding: 30px 0;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }
        
        .header-content {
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
            color: var(--sage);
            font-size: 2.2rem;
        }
        
        .user-welcome {
            text-align: right;
        }
        
        .user-welcome h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .user-welcome p {
            opacity: 0.9;
            font-weight: 300;
        }
        
        /* Navigation */
        .nav-bar {
            background: white;
            padding: 20px 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .nav-links {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .nav-link {
            background: white;
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            color: var(--charcoal);
            font-weight: 500;
            transition: var(--transition);
            border: 2px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .nav-link:hover {
            transform: translateY(-3px);
            border-color: var(--emerald);
            color: var(--emerald);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.2);
        }
        
        .nav-link.active {
            background: var(--emerald);
            color: white;
        }
        
        /* Main Content */
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px;
            border-radius: 20px;
            margin-bottom: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .welcome-section h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            font-family: 'Playfair Display', serif;
        }
        
        .welcome-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            border-top: 4px solid var(--emerald);
            text-align: center;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--sage), var(--emerald));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
        }
        
        .feature-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--charcoal);
        }
        
        .feature-card p {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .btn-feature {
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        
        .btn-feature:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }
        
        /* Highlights Section */
        .highlights {
            margin-bottom: 50px;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 40px;
            color: var(--charcoal);
            font-family: 'Playfair Display', serif;
        }
        
        .animals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .animal-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .animal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .animal-image {
            height: 200px;
            background: linear-gradient(135deg, var(--sage), var(--emerald));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        
        .animal-info {
            padding: 20px;
        }
        
        .animal-info h4 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--charcoal);
        }
        
        .animal-info p {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .btn-animal {
            background: var(--sage);
            color: var(--forest);
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-animal:hover {
            background: var(--emerald);
            color: white;
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--charcoal), #111827);
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }
        
        .footer-section h3 {
            color: var(--sage);
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .footer-section p, .footer-section a {
            color: #d1d5db;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-section a:hover {
            color: var(--sage);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .social-link:hover {
            background: var(--emerald);
            transform: translateY(-3px);
        }
        
        .logout-section {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn-logout {
            background: transparent;
            color: white;
            border: 2px solid var(--sage);
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-logout:hover {
            background: var(--sage);
            color: var(--forest);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-link {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .welcome-section {
                padding: 30px 20px;
            }
            
            .welcome-section h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-paw"></i>
                    BIOPARQUE MUNICIPAL
                </div>
                <div class="user-welcome">
                    <h1>¡Bienvenido, {{ session('user')['nombre'] }}! 🌿</h1>
                    <p>Descubre la magia de la naturaleza</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
   <!-- Navigation -->
<div class="nav-bar">
    <div class="container">
        <div class="nav-links">
            <a href="{{ route('visitante.dashboard') }}" class="nav-link active">
                <i class="fas fa-home"></i>
                Inicio
            </a>
            <a href="{{ route('visitante.catalogo_animales') }}" class="nav-link">
                <i class="fas fa-paw"></i>
                Catálogo de Animales
            </a>
            <a href="{{ route('visitante.ficha_animal') }}" class="nav-link">
                <i class="fas fa-file-alt"></i>
                Fichas de Animales
            </a>
            <a href="{{ route('visitante.contactos') }}" class="nav-link">
                <i class="fas fa-envelope"></i>
                Contacto
            </a>
        </div>
    </div>
</div>

    <!-- Main Content -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h2>Explora el Mundo Natural 🌍</h2>
            <p>Sumérgete en una experiencia única donde la biodiversidad y la conservación se encuentran. Descubre, aprende y conéctate con la naturaleza.</p>
        </div>

        <!-- Features Grid -->
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-paw"></i>
                </div>
                <h3>Catálogo de Animales</h3>
                <p>Explora nuestra increíble colección de especies. Conoce sus características, hábitats y comportamientos.</p>
                <a href="/visitante/catalogo_animales" class="btn-feature">Explorar Catálogo</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>Fichas Detalladas</h3>
                <p>Accede a información completa de cada animal con fichas técnicas detalladas y fotografías exclusivas.</p>
                <a href="/visitante/ficha_animal" class="btn-feature">Ver Fichas</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Eventos Especiales</h3>
                <p>Participa en nuestros eventos educativos, tours guiados y actividades de conservación.</p>
                <a href="#" class="btn-feature">Ver Eventos</a>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <h3>Beneficios Exclusivos</h3>
                <p>Disfruta de descuentos en tienda, acceso prioritario y contenido educativo premium.</p>
                <a href="#" class="btn-feature">Ver Beneficios</a>
            </div>
        </div>

        <!-- Animal Highlights -->
        <div class="highlights">
            <h2 class="section-title">Especies Destacadas 🐾</h2>
            <div class="animals-grid">
                <div class="animal-card">
                    <div class="animal-image">
                        <i class="fas fa-cat"></i>
                    </div>
                    <div class="animal-info">
                        <h4>Jaguar</h4>
                        <p>El felino más grande de América, símbolo de fuerza y poder en la cultura prehispánica.</p>
                        <a href="/visitante/ficha_animal" class="btn-animal">Ver más</a>
                    </div>
                </div>
                
                <div class="animal-card">
                    <div class="animal-image">
                        <i class="fas fa-dove"></i>
                    </div>
                    <div class="animal-info">
                        <h4>Guacamaya Roja</h4>
                        <p>Colorida ave tropical conocida por su inteligencia y vistoso plumaje.</p>
                        <a href="/visitante/ficha_animal" class="btn-animal">Ver más</a>
                    </div>
                </div>
                
                <div class="animal-card">
                    <div class="animal-image">
                        <i class="fas fa-frog"></i>
                    </div>
                    <div class="animal-info">
                        <h4>Rana Dendrobates</h4>
                        <p>Pequeña rana venenosa con colores vibrantes que advierten su toxicidad.</p>
                        <a href="/visitante/ficha_animal" class="btn-animal">Ver más</a>
                    </div>
                </div>
                
                <div class="animal-card">
                    <div class="animal-image">
                        <i class="fas fa-otter"></i>
                    </div>
                    <div class="animal-info">
                        <h4>Nutria de Río</h4>
                        <p>Juguetón mamífero acuático esencial para el equilibrio de los ecosistemas fluviales.</p>
                        <a href="/visitante/ficha_animal" class="btn-animal">Ver más</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Bioparque Municipal</h3>
                    <p>Dedicados a la conservación, educación e investigación de la biodiversidad local y global.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Enlaces Rápidos</h3>
                    <a href="/visitante/catalogo_animales">Catálogo de Animales</a>
                    <a href="/visitante/ficha_animal">Fichas Técnicas</a>
                    <a href="/visitante/contactos">Contacto</a>
                    <a href="#">Horarios y Tarifas</a>
                </div>
                
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Av. Naturaleza 123, Ciudad</p>
                    <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                    <p><i class="fas fa-envelope"></i> info@bioparque.com</p>
                </div>
            </div>
            
            <div class="logout-section">
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efectos de hover mejorados
            const cards = document.querySelectorAll('.feature-card, .animal-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Navegación activa
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>