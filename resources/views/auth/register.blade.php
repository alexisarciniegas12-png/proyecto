<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Registro de Usuario - Restaurante</title>
    {{-- Enlace a Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css"/>
    
    {{-- Bloque de Estilos (CSS) para el diseño del login --}}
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
            background: url("{{ asset('images/parrillada.png') }}") no-repeat center center fixed;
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
        /* Ajuste para que los inputs de Blade usen form-control */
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
        /* Ajuste de estilos predeterminados de Laravel para que se vean bien */
        .text-gray-600 { color: var(--text) !important; }
        .text-sm { font-size: 0.9rem !important; }
        .underline { text-decoration: none !important; }
        .ms-4 { margin-left: 0 !important; } /* Ajuste de margin para botón */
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
        
        <h2>Registro de Usuario</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <x-text-input id="name" class="form-control" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-danger" />
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <x-text-input id="password" class="form-control"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                <x-text-input id="password_confirmation" class="form-control"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill me-2"></i>{{ __('REGISTRAR') }}
                </button>
            </div>
            
            <div class="extra-links mt-3">
                <a class="text-sm text-gray-600" href="{{ route('login') }}">
                    {{ __('¿Ya estás registrado? Iniciar Sesión') }}
                </a>
            </div>
        </form>
    </div>
</body>
</html>