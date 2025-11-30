<!DOCTYPE html> <!-- Define el tipo de documento como HTML5 -->
<html lang="en"> <!-- Inicia el documento HTML y establece el idioma en inglés -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionales - Parrilla Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Satisfy&display=swap" rel="stylesheet">
    <style>
        /* 1. RESET Y ESTILOS GLOBALES */
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            list-style: none;
        }

        body{
            /* Fondo gris muy claro, similar al del contenedor del menú */
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7; 
        }

        .container{
            max-width: 1200px; /* Ancho para centrar el contenido */
            margin: 0 auto; 
            padding-left: 15px; /* Padding para evitar que el contenido toque los bordes en pantallas pequeñas */
            padding-right: 15px;
        }

        /* ---------------------------------------------------- */
        /* 2. ESTILOS DEL HEADER/NAVBAR (Copiando el estilo del menú de la tarjeta) */
        /* ---------------------------------------------------- */

        .header {
            background-color: #1c1c1c !important; /* Gris oscuro casi negro, como en el footer/tarjeta */
            min-height: 80px; 
            width: 100%;
            position: fixed; /* Asegura que el header esté fijo */
            top: 0;
            left: 0;
            z-index: 1030; /* Alto z-index para que esté por encima del contenido */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Sombra para destacarlo */
        }
        
        .header .nav-link, 
        .header .dropdown-toggle {
            color: #f8f8f8 !important; /* Texto blanco/claro en fondo oscuro */
            font-weight: 500;
            padding: 10px 15px;
            transition: color 0.3s ease;
        }

        .header .nav-link:hover,
        .header .dropdown-toggle:hover {
            color: #f8c983 !important; /* Color de acento de la tarjeta de menú */
        }

        .header .nav-link.active {
            color: #f8c983 !important; /* Resaltar el link activo con el color de acento */
            font-weight: 600;
        }

        /* Estilo del botón de Carrito */
        .header .btn-outline-light.rounded-pill {
            background-color: #f8c983 !important; /* Fondo del botón con color de acento */
            color: #4a3410 !important; /* Texto oscuro para el contraste */
            border: none; /* Elimina el borde de outline */
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 5px !important; /* Bordes menos redondeados para mantener coherencia */
            transition: background-color 0.3s ease;
        }

        .header .btn-outline-light.rounded-pill:hover {
            background-color: #e5b774 !important;
        }

        /* Estilo para el menú desplegable (dropdown) */
        .dropdown-menu {
            background-color: #1c1c1c; /* Fondo oscuro del navbar */
            border: 1px solid #333;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        .dropdown-item {
            color: #f8f8f8;
        }
        .dropdown-item:hover {
            background-color: #2c2c2c;
            color: #f8c983;
        }
        
        .navbar-brand img {
            width: 100px;
            height: auto;
        }

        /* ---------------------------------------------------- */
        /* 3. ESTILOS DEL CONTENEDOR PRINCIPAL DEL MENÚ DE COMIDAS (.menu-pan) (Originales) */
        /* ---------------------------------------------------- */

        .menu-pan{
            padding-top: 130px; /* Padding superior para dejar espacio al navbar fijo */
            padding-bottom: 80px; 
            text-align: center;
        }

        /* Estilo del título principal "MENÚ" */
        .menu-pan h2{
            font-family: 'Satisfy', cursive; 
            color: #000;
            font-size: 50px; 
            font-weight: 500; 
            margin-bottom: 50px; 
            text-transform: uppercase; 
            letter-spacing: 2px;
        }

        /* 4. ESTILOS DE LA CUADRÍCULA DE PRODUCTOS (.menu-content) */
        .menu-content{
            display: grid; 
            grid-template-columns: repeat(3, 1fr); /* 3 columnas */
            gap: 30px; /* Espacio entre los productos */
            text-align: center;
        }

        /* 5. ESTILOS DE LA TARJETA DE CADA PRODUCTO (.menu-1) */
        .menu-1{
            background-color: #fff; /* Fondo blanco */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Sombra suave */
            border-radius: 10px; 
            transition: transform 0.3s ease-in-out;
            overflow: hidden; 
            display: flex; /* Para organizar el contenido verticalmente */
            flex-direction: column;
            justify-content: space-between; /* Empuja el precio hacia abajo */
        }

        .menu-1:hover{
            transform: translateY(-5px); 
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15); 
        }

        /* Estilos de la imagen del producto */
        .menu-1 img{
            width: 100%; 
            height: 200px; /* Altura fija para todas las imágenes */
            object-fit: cover; 
            margin-bottom: 20px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        /* Contenedor de texto dentro de la tarjeta */
        .menu-txt{
            padding: 0 25px 25px; /* Padding horizontal y en la parte inferior */
            flex-grow: 1; /* Permite que el área de texto crezca para alinear el botón */
            display: flex;
            flex-direction: column;
        }

        /* Título del producto */
        .menu-1 h3{
            font-size: 20px; /* Ligeramente ajustado para el espacio */
            font-weight: 600; 
            color: #333; 
            margin-bottom: 10px; 
            text-transform: capitalize; 
        }

        /* Descripción del producto */
        .menu-1 p{
            font-size: 14px;
            color: #777; 
            margin-bottom: 20px;
            line-height: 1.4;
            flex-grow: 1; /* Esto es clave para alinear los precios de todos los productos */
        }

        /* 6. ESTILOS DEL BOTÓN/PRECIO (.btn-1) (Originales) */
        .menu-1 .btn-1{
            align-self: center; /* Centra el botón/precio */
            display: inline-block;
            padding: 8px 20px; 
            background-color: #f8c983; /* Tono de color arena/beige, similar al de la imagen */
            color: #4a3410; /* Color de texto oscuro para el contraste */
            font-size: 16px;
            font-weight: 700; /* Más en negrita para destacar el precio */
            text-transform: uppercase;
            border-radius: 5px; 
            transition: background-color 0.3s ease;
        }

        .menu-1 .btn-1:hover{
            background-color: #e5b774; 
        }

        /* 7. MEDIA QUERIES PARA RESPONSIVIDAD */
        @media (max-width: 991px) {
            .menu-content{
                grid-template-columns: repeat(2, 1fr); /* 2 columnas en tablets */
            }
            .menu{
                /* Ocultar menú en móviles por defecto si no usamos el toggler de bootstrap */
                display: none; 
            }
        }

        @media (max-width: 576px) {
            .menu-pan {
                padding-top: 100px; /* Reducir el padding superior en móviles */
            }
            .menu-pan h2 {
                font-size: 40px;
            }
            .menu-content{
                grid-template-columns: 1fr; /* 1 columna en móviles */
            }
            .menu-1 img {
                height: 180px;
            }
        }
    </style>
</head>
<body>
    <header class="header fixed-top">
        <div class="container d-flex align-items-center justify-content-between" style="height: 100%;">
            <a class="navbar-brand" href="/" style="height: 100%;">
                <img src="images/logo.png" alt="Logo" class="img-fluid" style="width: 100px; height: auto;">
            </a>
            
            <nav class="menu">
                <ul class="navbar-nav d-flex flex-row">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="/">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registro</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Catálogo</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Productos</a></li>
                            <li><a class="dropdown-item" href="#">Servicios</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">Ofertas</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light rounded-pill px-4" href="#">
                            <i class="fas fa-shopping-cart me-2"></i> Carrito
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>


    <main class="menu-pan container"> <!-- Inicia la sección principal de la página -->
        <h2>menu</h2> <!-- Título de la sección del catálogo -->

        <div class="menu-content"> <!-- Inicia el contenedor para los elementos del menú -->
            <div class="menu-1"> <!-- Inicia un contenedor para un producto -->
                <img src="images/porcion_arroz.jfif" alt=""> <!-- Imagen del producto: mesa de comedor -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                  <h3>porcion de arrox</h3>    <!-- Título del producto -->
                 
                  <a href="{{ route('login') }}" class="btn-1">4.000</a> <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->

            <div class="menu-1"> <!-- Inicia otro contenedor para un producto -->
                <img src="images/porcion_ensalada.jfif" alt=""> <!-- Imagen del producto: mesas de oficina -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                    <h3>porcion de ensalada </h3>    <!-- Título del producto -->
                    <a href="{{ route('login') }}" class="btn-1">4.000</a> <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->

            <div class="menu-1"> <!-- Inicia otro contenedor para un producto -->
                <img src="images/porcion_arepa_queso.jfif" alt=""> <!-- Imagen del producto: mesas de jardín -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                    <h3>porcion arepa con queso</h3>    <!-- Título del producto -->
                    <a href="{{ route('login') }}" class="btn-1">6.000</a>  <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->

            <div class="menu-1"> <!-- Inicia otro contenedor para un producto -->
                <img src="images/porcion_chorizo.webp" alt=""> <!-- Imagen del producto: mesas de restaurante -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                    <h3>porcion de chorizo</h3>    <!-- Título del producto -->
                    <a href="{{ route('login') }}" class="btn-1">6.000</a> <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->

            <div class="menu-1"> <!-- Inicia otro contenedor para un producto -->
                <img src="images/porcion de sopa.jfif" alt=""> <!-- Imagen del producto: mesitas de noche -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                    <h3>sopa del dia </h3>    <!-- Título del producto -->
                
                    <a href="{{ route('login') }}" class="btn-1">5.000</a> <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->

            <div class="menu-1"> <!-- Inicia otro contenedor para un producto -->
                <img src="images/porcion_arepa_chorizo_papa.jfif" alt=""> <!-- Imagen del producto: mesas de sala -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                    <h3>porcion de arepa chorizo y papa</h3>    <!-- Título del producto -->
                    
                    <a href="{{ route('login') }}" class="btn-1">8.500</a> <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->

             <div class="menu-1"> <!-- Inicia otro contenedor para un producto -->
                <img src="images/porcion_carne.jpg" alt=""> <!-- Imagen del producto: mesas de sala -->
                <div class="menu-txt"> <!-- Inicia el contenedor para el texto del producto -->
                    <h3>adicion de carne</h3>    <!-- Título del producto -->
                    
                    <a href="{{ route('login') }}" class="btn-1">12.500</a> <!-- Enlace para añadir el producto al carrito -->
                </div> <!-- Cierra el contenedor de texto del producto -->
            </div> <!-- Cierra el contenedor del producto -->
        </div> <!-- Cierra el contenedor de los elementos del menú -->
    </main>

</body>
</html>
