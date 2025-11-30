<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Restablecer Contraseña - Parrilla Express</title>
    {{-- Enlace a Bootstrap y Font Awesome para íconos --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    {{-- Bloque de Estilos CSS (COPIADO DE TU LOGIN) --}}
    <style>
        :root {
            --primary: #6F4E37; /* Marrón Oscuro */
            --primary-hover: #8B5E3C;
            --secondary: #C49A6C; /* Ámbar/Dorado */
            --text: #1A120B;
            --bg-light: rgba(255, 255, 255, 0.9);
        }
        body {
            /* Fondo de la Parrilla */
            background: url("images/parrillada.png") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            background: var(--bg-light);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(5px);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 1.8rem;
        }
        .logo-frame {
            background: #3a2415;
            padding: 14px;
            border-radius: 10px;
            display: inline-block;
        }
        .login-logo img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        h2 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }
        .form-label { font-weight: 600; }
        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background-color: #fff;
        }
        /* Estilos ajustados para que las etiquetas de Laravel usen form-control */
        .block input {
            box-sizing: border-box; 
            width: 100%;
        }
        .form-control:focus, .form-control:focus ~ input { 
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(111, 78, 55, 0.2);
        }
        .btn-primary {
            background-color: var(--primary);
            border: none;
            padding: 12px;
            font-weight: bold;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .extra-links {
            margin-top: 1rem;
            text-align: center;
        }
        .extra-links a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
        }
        .extra-links a:hover { text-decoration: underline; }
        /* Clases de texto adaptadas al diseño */
        .text-gray-600 { color: var(--text) !important; }
        .text-sm { font-size: 0.9rem !important; }
    </style>
</head>
<body>
    <div class="login-container">
        
        {{-- Logo --}}
        <div class="login-logo">
            <div class="logo-frame">
                <img src="{{ asset('images/logo.png') }}" alt="Logo del restaurante" />
            </div>
        </div>
        
        <h2>Restablecer Contraseña</h2>

        {{-- Texto de bienvenida y traducción --}}
        <div class="mb-4 text-sm text-gray-600 text-center">
            ¿Olvidaste tu contraseña? No hay problema. Solo indícanos tu dirección de correo electrónico y te enviaremos un enlace de restablecimiento que te permitirá elegir una nueva.
        </div>

        <x-auth-session-status class="mb-4 text-center text-danger" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                
                <x-text-input id="email" 
                    class="form-control" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send-fill me-2"></i>Enviar Enlace de Restablecimiento
                </button>
            </div>
            {{-- NUEVA OPCIÓN DE INICIO DE SESIÓN --}}
            <div class="extra-links">
                <a href="{{ route('login') }}">Volver a Iniciar Sesión</a>
            </div>
        </form>
    </div>
</body>
</html>