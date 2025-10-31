<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIOPARQUE MUNICIPAL - Acceso Premium</title>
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
            --transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #0f766e 0%, #065f46 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }
        
        /* Elementos de fondo decorativos */
        .bg-pattern {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .floating-leaves {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
        
        .leaf {
            position: absolute;
            background: rgba(167, 243, 208, 0.1);
            border-radius: 80% 0 55% 50% / 55% 0 80% 50%;
            animation: floatLeaf 15s infinite linear;
        }
        
        .leaf:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }
        
        .leaf:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 70%;
            left: 80%;
            animation-delay: 3s;
        }
        
        .leaf:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 85%;
            animation-delay: 6s;
        }
        
        .leaf:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 80%;
            left: 10%;
            animation-delay: 9s;
        }
        
        @keyframes floatLeaf {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
            }
            100% {
                transform: translateY(0) rotate(360deg);
            }
        }
        
        .login-container {
            display: flex;
            width: 1000px;
            height: 650px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
            transition: var(--transition);
        }
        
        .login-container:hover {
            transform: translateY(-10px);
            box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.6);
        }
        
        .visual-side {
            flex: 1;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9) 0%, rgba(4, 120, 87, 0.9) 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 50px;
        }
        
        .visual-side::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path fill="rgba(255,255,255,0.05)" d="M0,0 L100,0 L100,100 Z" /></svg>');
            background-size: cover;
        }
        
        .logo-section {
            position: relative;
            z-index: 2;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 600;
            color: white;
            margin-bottom: 10px;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .tagline {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }
        
        .features {
            list-style: none;
            margin-top: 40px;
            position: relative;
            z-index: 2;
        }
        
        .features li {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            color: white;
            font-weight: 300;
            transition: var(--transition);
            padding: 10px 15px;
            border-radius: 12px;
        }
        
        .features li:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(10px);
        }
        
        .features li i {
            margin-right: 15px;
            font-size: 1.2rem;
            color: var(--gold);
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .nature-quote {
            position: relative;
            z-index: 2;
            color: white;
            font-style: italic;
            font-size: 1.1rem;
            padding: 20px;
            border-left: 3px solid var(--gold);
            background: rgba(0, 0, 0, 0.1);
            border-radius: 0 12px 12px 0;
        }
        
        .form-side {
            flex: 1;
            background: var(--ivory);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        
        .form-header {
            margin-bottom: 40px;
            text-align: center;
        }
        
        .form-header h2 {
            font-size: 2.2rem;
            color: var(--charcoal);
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .form-header p {
            color: #6b7280;
            font-size: 1rem;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--charcoal);
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .form-control {
            width: 100%;
            padding: 18px 20px 18px 50px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: var(--transition);
            background: #f9fafb;
            color: var(--charcoal);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--emerald);
            background: white;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
        
        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            transition: var(--transition);
        }
        
        .form-control:focus + .input-icon {
            color: var(--emerald);
        }
        
        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .password-toggle:hover {
            color: var(--emerald);
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
        }
        
        .remember-me input {
            margin-right: 10px;
            width: 18px;
            height: 18px;
            accent-color: var(--emerald);
            cursor: pointer;
        }
        
        .forgot-password {
            color: var(--emerald);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }
        
        .forgot-password::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--emerald);
            transition: var(--transition);
        }
        
        .forgot-password:hover::after {
            width: 100%;
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--emerald), var(--forest));
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(16, 185, 129, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-login:hover::after {
            left: 100%;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
        }
        
        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .divider span {
            padding: 0 15px;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .social-login {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .social-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        
        .social-btn.google:hover {
            border-color: #ea4335;
            color: #ea4335;
        }
        
        .social-btn.facebook:hover {
            border-color: #1877f2;
            color: #1877f2;
        }
        
        .social-btn.twitter:hover {
            border-color: #1da1f2;
            color: #1da1f2;
        }
        
        .register-link {
            text-align: center;
            font-size: 0.95rem;
            color: #6b7280;
        }
        
        .register-link a {
            color: var(--emerald);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }
        
        .register-link a::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--emerald);
            transition: var(--transition);
        }
        
        .register-link a:hover::after {
            width: 100%;
        }
        
        .floating-animal {
            position: absolute;
            bottom: 30px;
            right: 30px;
            width: 80px;
            height: 80px;
            background: var(--sage);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--forest);
            font-size: 2rem;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            animation: bounce 5s infinite;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .floating-animal:hover {
            transform: scale(1.1) rotate(10deg);
        }
        
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }
        
        @media (max-width: 1024px) {
            .login-container {
                width: 90%;
                height: auto;
                flex-direction: column;
            }
            
            .visual-side {
                padding: 40px 30px;
            }
            
            .form-side {
                padding: 50px 40px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="floating-leaves">
        <div class="leaf"></div>
        <div class="leaf"></div>
        <div class="leaf"></div>
        <div class="leaf"></div>
    </div>
    
    <div class="login-container">
        <div class="visual-side">
            <div class="logo-section">
                <div class="logo">BIOPARQUE MUNICIPAL</div>
                <div class="tagline">CONEXIÓN NATURAL • BIODIVERSIDAD • CONSERVACIÓN</div>
                
                <ul class="features">
                    <li><i class="fas fa-seedling"></i> Acceso a información exclusiva</li>
                    <li><i class="fas fa-calendar-alt"></i> Reserva de visitas guiadas</li>
                    <li><i class="fas fa-newspaper"></i> Noticias y eventos especiales</li>
                    <li><i class="fas fa-book-open"></i> Contenido educativo interactivo</li>
                    <li><i class="fas fa-tags"></i> Descuentos en tienda y servicios</li>
                </ul>
            </div>
            
            <div class="nature-quote">
                "En cada paseo por la naturaleza, uno recibe mucho más de lo que busca"
            </div>
        </div>
        
        <div class="form-side">
            <div class="form-header">
                <h2>Bienvenido de nuevo</h2>
                <p>Ingresa a tu cuenta para continuar tu experiencia natural</p>
            </div>

            <!-- Mensajes de error -->
            @if($errors->any())
                <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc2626;">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10b981;">
                    {{ session('success') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-with-icon">
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="tu@email.com" value="{{ old('email') }}" required>
                        <i class="input-icon fas fa-envelope"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-with-icon">
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Ingresa tu contraseña" required>
                        <i class="input-icon fas fa-lock"></i>
                        <span class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                
                <div class="remember-forgot">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Recordar sesión</label>
                    </div>
                    <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-leaf"></i> Iniciar Sesión
                </button>
                
                <div class="divider">
                    <span>o continuar con</span>
                </div>
                
                <div class="social-login">
                    <div class="social-btn google">
                        <i class="fab fa-google"></i>
                    </div>
                    <div class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <div class="social-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </div>
                </div>
            </form>
            
            <div class="register-link">
                ¿No tienes una cuenta? <a href="#">Regístrate aquí</a>
            </div>
            
            <div class="floating-animal">
                <i class="fas fa-dove"></i>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle de visibilidad de contraseña
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
            
            // Efectos de entrada en campos de formulario
            const formControls = document.querySelectorAll('.form-control');
            
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.parentElement.querySelector('label').style.color = '#10b981';
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.parentElement.querySelector('label').style.color = '#1f2937';
                });
            });
            
            // Animación del botón de login
            const loginBtn = document.querySelector('.btn-login');
            
            loginBtn.addEventListener('mouseenter', function() {
                this.style.background = 'linear-gradient(135deg, #059669, #065f46)';
            });
            
            loginBtn.addEventListener('mouseleave', function() {
                this.style.background = 'linear-gradient(135deg, #10b981, #047857)';
            });

            // Loading state en submit real
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Accediendo...';
                loginBtn.disabled = true;
            });
        });
    </script>
</body>
</html>