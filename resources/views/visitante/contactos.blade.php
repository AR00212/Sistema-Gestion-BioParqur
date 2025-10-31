<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto y Reservas | BIOPARQUE MUNICIPAL</title>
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
        .contact-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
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
        
        /* Grid Principal */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }
        
        /* Formularios */
        .form-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--forest);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .section-title i {
            color: var(--gold);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--charcoal);
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background: white;
            transition: var(--transition);
            font-size: 1rem;
            font-family: inherit;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        .radio-option input {
            width: 18px;
            height: 18px;
        }
        
        .btn-primary {
            background: var(--emerald);
            color: white;
            padding: 15px 30px;
            font-size: 1.1rem;
            width: 100%;
            justify-content: center;
        }
        
        .btn-primary:hover {
            background: var(--forest);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        
        /* Información de Contacto */
        .info-section {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .info-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .info-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: rgba(16, 185, 129, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald);
            font-size: 1.3rem;
        }
        
        .info-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--charcoal);
        }
        
        .contact-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 10px;
            transition: var(--transition);
        }
        
        .contact-item:hover {
            background: #f8fafc;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald);
            flex-shrink: 0;
        }
        
        .contact-details {
            flex: 1;
        }
        
        .contact-label {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 4px;
        }
        
        .contact-value {
            font-weight: 500;
            color: var(--charcoal);
        }
        
        /* Horarios */
        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .schedule-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-radius: 10px;
            transition: var(--transition);
        }
        
        .schedule-item:hover {
            background: #f8fafc;
        }
        
        .schedule-day {
            font-weight: 500;
            color: var(--charcoal);
        }
        
        .schedule-time {
            color: #6b7280;
            font-weight: 500;
        }
        
        .schedule-note {
            margin-top: 15px;
            padding: 12px;
            background: #fef3c7;
            border-radius: 8px;
            color: #92400e;
            font-size: 0.9rem;
            border-left: 4px solid #f59e0b;
        }
        
        /* Mapa y Ubicación */
        .map-section {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 50px;
        }
        
        .map-header {
            padding: 30px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .map-container {
            height: 400px;
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .map-placeholder {
            text-align: center;
            color: #6b7280;
        }
        
        .map-placeholder i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--emerald);
        }
        
        /* Preguntas Frecuentes */
        .faq-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 50px;
        }
        
        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .faq-item {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: var(--transition);
        }
        
        .faq-item:hover {
            border-color: var(--emerald);
        }
        
        .faq-question {
            padding: 20px;
            background: #f8fafc;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
            color: var(--charcoal);
        }
        
        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: var(--transition);
            color: #6b7280;
            line-height: 1.6;
        }
        
        .faq-item.active .faq-answer {
            padding: 20px;
            max-height: 200px;
        }
        
        .faq-item.active .faq-question {
            background: rgba(16, 185, 129, 0.05);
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
            .contact-grid {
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
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-section {
                padding: 30px 20px;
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
                    Volver al Inicio
                </a>
                <a href="#" class="btn btn-outline">
                    <i class="fas fa-ticket-alt"></i>
                    Comprar Entradas
                </a>
            </div>
        </div>
    </header>

    <!-- Navegación de Migas -->
    <nav class="breadcrumb">
        <div class="breadcrumb-links">
            <a href="#">Inicio</a>
            <i class="fas fa-chevron-right"></i>
            <span>Contacto y Reservas</span>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="contact-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <h1 class="hero-title">Contacto y Reservas</h1>
            <p class="hero-subtitle">
                Estamos aquí para ayudarte. Contáctanos para planificar tu visita, 
                solicitar una visita guiada o resolver cualquier duda sobre nuestro bioparque.
            </p>
        </section>

        <!-- Grid Principal -->
        <div class="contact-grid">
            <!-- Formulario de Contacto -->
            <section class="form-section">
                <h2 class="section-title">
                    <i class="fas fa-envelope"></i>
                    Solicitar Información
                </h2>
                
                <form id="contactForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="firstName" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Apellido *</label>
                            <input type="text" class="form-control" id="lastName" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="phone">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Asunto *</label>
                        <select class="form-control" id="subject" required>
                            <option value="">Seleccionar asunto</option>
                            <option value="visit">Información sobre visitas</option>
                            <option value="tour">Solicitud de visita guiada</option>
                            <option value="school">Visita escolar/grupo</option>
                            <option value="event">Información sobre eventos</option>
                            <option value="membership">Membresías y socios</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tipo de Consulta</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="queryType" value="general" checked>
                                <span>Consulta general</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="queryType" value="reservation">
                                <span>Reserva/Visita</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="queryType" value="emergency">
                                <span>Urgencia</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Mensaje *</label>
                        <textarea class="form-control" id="message" placeholder="Describe tu consulta o solicitud..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Mensaje
                    </button>
                </form>
            </section>

            <!-- Formulario de Visita Guiada -->
            <section class="form-section">
                <h2 class="section-title">
                    <i class="fas fa-calendar-check"></i>
                    Reservar Visita Guiada
                </h2>
                
                <form id="tourForm">
                    <div class="form-group">
                        <label class="form-label">Fecha Preferida *</label>
                        <input type="date" class="form-control" id="tourDate" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Horario Preferido *</label>
                            <select class="form-control" id="tourTime" required>
                                <option value="">Seleccionar horario</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="16:00">4:00 PM</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Número de Personas *</label>
                            <select class="form-control" id="groupSize" required>
                                <option value="">Seleccionar</option>
                                <option value="1-5">1-5 personas</option>
                                <option value="6-10">6-10 personas</option>
                                <option value="11-20">11-20 personas</option>
                                <option value="21-50">21-50 personas</option>
                                <option value="51+">Más de 50 personas</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tipo de Grupo</label>
                        <select class="form-control" id="groupType">
                            <option value="family">Familia</option>
                            <option value="school">Escuela/Colegio</option>
                            <option value="university">Universidad</option>
                            <option value="company">Empresa</option>
                            <option value="tourist">Grupo turístico</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Idioma Preferido</label>
                        <select class="form-control" id="language">
                            <option value="es">Español</option>
                            <option value="en">Inglés</option>
                            <option value="fr">Francés</option>
                            <option value="de">Alemán</option>
                            <option value="pt">Portugués</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Requerimientos Especiales</label>
                        <textarea class="form-control" id="specialRequirements" placeholder="Accesibilidad, necesidades especiales, intereses específicos..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-calendar-plus"></i>
                        Solicitar Reserva
                    </button>
                </form>
            </section>
        </div>

        <!-- Información de Contacto y Horarios -->
        <div class="contact-grid">
            <!-- Información de Contacto -->
            <div class="info-section">
                <div class="info-card">
                    <div class="info-header">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h3 class="info-title">Información de Contacto</h3>
                    </div>
                    
                    <div class="contact-list">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <div class="contact-label">Teléfono Principal</div>
                                <div class="contact-value">+1 (555) 123-4567</div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <div class="contact-label">Email</div>
                                <div class="contact-value">info@bioparque.org</div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <div class="contact-details">
                                <div class="contact-label">Reservas</div>
                                <div class="contact-value">reservas@bioparque.org</div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-school"></i>
                            </div>
                            <div class="contact-details">
                                <div class="contact-label">Visitas Escolares</div>
                                <div class="contact-value">educacion@bioparque.org</div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <div class="contact-label">Dirección</div>
                                <div class="contact-value">Av. Naturaleza 123, Ciudad, CP 12345</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-header">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="info-title">Horarios de Atención</h3>
                    </div>
                    
                    <div class="schedule-list">
                        <div class="schedule-item">
                            <span class="schedule-day">Lunes a Viernes</span>
                            <span class="schedule-time">9:00 - 18:00</span>
                        </div>
                        
                        <div class="schedule-item">
                            <span class="schedule-day">Sábados</span>
                            <span class="schedule-time">8:00 - 19:00</span>
                        </div>
                        
                        <div class="schedule-item">
                            <span class="schedule-day">Domingos</span>
                            <span class="schedule-time">8:00 - 19:00</span>
                        </div>
                        
                        <div class="schedule-item">
                            <span class="schedule-day">Festivos</span>
                            <span class="schedule-time">9:00 - 17:00</span>
                        </div>
                    </div>
                    
                    <div class="schedule-note">
                        <i class="fas fa-info-circle"></i>
                        La taquilla cierra 1 hora antes del cierre del bioparque. 
                        Horarios sujetos a cambios en temporada baja.
                    </div>
                </div>
            </div>

            <!-- Mapa y Ubicación -->
            <section class="map-section">
                <div class="map-header">
                    <h2 class="section-title">
                        <i class="fas fa-map-marked-alt"></i>
                        Ubicación del Bioparque
                    </h2>
                    <p style="color: #6b7280; margin-top: 10px;">
                        Encuéntranos fácilmente en el corazón de la ciudad. 
                        Contamos con amplio estacionamiento y acceso para personas con movilidad reducida.
                    </p>
                </div>
                
                <div class="map-container">
                    <div class="map-placeholder">
                        <i class="fas fa-map"></i>
                        <h3 style="color: var(--charcoal); margin-bottom: 10px;">Mapa Interactivo</h3>
                        <p style="color: #6b7280;">Aquí se integraría un mapa interactivo<br>con la ubicación exacta del bioparque</p>
                        <button class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-directions"></i>
                            Cómo Llegar
                        </button>
                    </div>
                </div>
            </section>
        </div>

        <!-- Preguntas Frecuentes -->
        <section class="faq-section">
            <h2 class="section-title">
                <i class="fas fa-question-circle"></i>
                Preguntas Frecuentes
            </h2>
            
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>¿Necesito reservar con anticipación?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Se recomienda reservar con al menos 48 horas de anticipación, especialmente para fines de semana y festivos. 
                        Las visitas guiadas requieren reserva previa obligatoria.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>¿Hay descuentos para grupos o estudiantes?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sí, ofrecemos descuentos para grupos de más de 10 personas, estudiantes con identificación válida, 
                        niños menores de 12 años y adultos mayores. Consulta nuestra página de tarifas para más información.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>¿Puedo cancelar o modificar mi reserva?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Las cancelaciones con 24 horas de anticipación tienen reembolso completo. 
                        Las modificaciones pueden realizarse sujetas a disponibilidad. 
                        Para grupos grandes, consulta nuestras políticas específicas.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>¿El bioparque es accesible para sillas de ruedas?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Sí, todo el bioparque es completamente accesible. Contamos con rampas, 
                        baños adaptados y sillas de ruedas disponibles para préstamo gratuito.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>¿Puedo llevar comida al bioparque?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Se permite comida en las áreas designadas para picnic. 
                        No está permitido alimentar a los animales. Contamos con cafetería y restaurante.
                    </div>
                </div>
            </div>
        </section>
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
                <h3>Enlaces Rápidos</h3>
                <ul class="footer-links">
                    <li><a href="#">Planifica tu visita</a></li>
                    <li><a href="#">Tarifas y horarios</a></li>
                    <li><a href="#">Eventos especiales</a></li>
                    <li><a href="#">Hazte socio</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Recursos</h3>
                <ul class="footer-links">
                    <li><a href="#">Mapa del bioparque</a></li>
                    <li><a href="#">Normas de visita</a></li>
                    <li><a href="#">Preguntas frecuentes</a></li>
                    <li><a href="#">Accesibilidad</a></li>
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
        // Funcionalidad del FAQ
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ Accordion
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', function() {
                    // Cerrar otros items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Alternar item actual
                    item.classList.toggle('active');
                });
            });
            
            // Formulario de Contacto
            const contactForm = document.getElementById('contactForm');
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    firstName: document.getElementById('firstName').value,
                    lastName: document.getElementById('lastName').value,
                    email: document.getElementById('email').value,
                    subject: document.getElementById('subject').value,
                    message: document.getElementById('message').value
                };
                
                // Simular envío
                showNotification('¡Mensaje enviado correctamente! Te contactaremos pronto.', 'success');
                contactForm.reset();
            });
            
            // Formulario de Visita Guiada
            const tourForm = document.getElementById('tourForm');
            tourForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    date: document.getElementById('tourDate').value,
                    time: document.getElementById('tourTime').value,
                    groupSize: document.getElementById('groupSize').value,
                    groupType: document.getElementById('groupType').value
                };
                
                // Simular envío
                showNotification('¡Solicitud de visita guiada enviada! Confirmaremos tu reserva en 24 horas.', 'success');
                tourForm.reset();
            });
            
            // Botón de cómo llegar
            document.querySelector('.map-placeholder .btn').addEventListener('click', function() {
                alert('Abriendo indicaciones de navegación en tu aplicación de mapas preferida 🗺️');

            });
            <script>
                