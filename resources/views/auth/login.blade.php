<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Iniciar Sesión - Restaurante</title>
    {{-- Enlace a Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css"/>
    
    {{-- Bloque de Estilos (CSS) del código 2 --}}
    <style>
        :root {
            --primary: #6F4E37;
            --primary-hover: #8B5E3C;
            --secondary: #C49A6C;
            --text: #1A120B;
            --bg-light: rgba(255, 255, 255, 0.9);
        }
        body {
            /* IMPORTANTE: La imagen 'images/parrillada.png' debe existir en public/images/ */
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
            /* Aplica estilos de Bootstrap a los inputs de Laravel */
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
            /* Flexbox agregado para mejor alineación de los enlaces */
            display: flex; 
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }
        .extra-links a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
        }
        .extra-links a:hover { text-decoration: underline; }
        /* Ajuste de estilos predeterminados de Laravel para que se vean bien */
        .text-gray-600 { color: var(--text) !important; }
        .text-sm { font-size: 0.9rem !important; }
        .underline { text-decoration: none !important; }
        .ms-3 { margin-left: 0 !important; }
    </style>
</head>
<body>


    <div class="login-container">
        
        {{-- Logo (Asegúrate de que la imagen exista en public/images/logo.png) --}}
        <div class="login-logo">
            <div class="logo-frame">
                <img src="{{ asset('images/logo.png') }}" alt="Logo del restaurante" />
            </div>
        </div>
        
        <h2>Iniciar Sesión</h2>

        <x-auth-session-status class="mb-4 text-center text-danger" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Campo de Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                {{-- Modificamos la clase para que tome los estilos del .form-control --}}
                <x-text-input 
                    id="email" 
                    class="form-control" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username" 
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
            </div>

            {{-- Campo de Contraseña --}}
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <x-text-input 
                    id="password" 
                    class="form-control"
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password" 
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
            </div>
            
            {{-- Acuérdate de mí (Removido el bloque de comentarios para no modificar el original) --}}

            {{-- Botón de Acceso y Enlaces Adicionales (AGREGADO Y CORREGIDO) --}}
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right me-2"></i>ACCESO
                </button>

                <div class="extra-links">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                    @endif
                    {{-- Enlace de Registro --}}
                    <span>
                        ¿No tienes cuenta? 
                        <a href="{{ route('register') }}" style="color: var(--secondary); font-weight: bold;">Regístrate</a>
                    </span> 
                </div>
            </div>
        </form>
    </div>
</body>
</html>