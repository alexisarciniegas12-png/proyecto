<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - Parrilla Express</title>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
      </button>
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

    <main class="menu-pan container">
        <h2>MENÚ</h2>
        <div class="menu-content">
            
            <div class="menu-1">
                <img src="images/punta-de-anca-.jpg" alt="Punta de Anca 400 grs">
                <div class="menu-txt">
                    <h3>Punta de Anca 400 grs</h3>
                    <p>Acompañamiento del día con arepa de queso, ensalada y aguacate</p>
                    <a href="{{ route('login') }}" class="btn-1">38.000</a>
                </div>
            </div>

            <div class="menu-1">
                <img src="images/punta_anca_ranchera.jfif" alt="Punta de Anca Ranchera 400 grs">
                <div class="menu-txt">
                    <h3>Punta de Anca Ranchera 400 grs</h3>    
                    <p>Acompañamiento del día con Queso gratinado, chorizo ahumado, arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$43.000</a>
                </div>
            </div>

            <div class="menu-1">
                <img src="images/churrasco.jpg" alt="Churrasco 400 grs">
                <div class="menu-txt">
                    <h3>Churrasco 400 grs</h3>    
                    <p>Acompañamiento del día con arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$36.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/churrasco ranchero.jpeg" alt="Churrasco Ranchero">
                <div class="menu-txt">
                    <h3>Churrasco Ranchero</h3>    
                    <p>Acompañamiento del día con Queso gratinado, chorizo ahumado, arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$40.000</a>
                </div>
            </div>

            <div class="menu-1">
                <img src="images/Carne asada.jpg" alt="Carne Asada 250 grs">
                <div class="menu-txt">
                    <h3>Carne Asada 250 grs</h3>    
                    <p>Acompañamiento del día con Arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$20.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/carne de res ranchera.jpg" alt="Carne Res Ranchera">
                <div class="menu-txt">
                    <h3>Carne Res Ranchera</h3>    
                    <p>Acompañamiento del día con Queso gratinado, chorizo ahumado, arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$32.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/carne_encebollada.jpg" alt="Carne Encebollada 250 grs">
                <div class="menu-txt">
                    <h3>Carne Encebollada 250 grs</h3>    
                    <p>Acompañamiento del día con Arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$26.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/morrillo.jfif" alt="Morrillo 250 grs">
                <div class="menu-txt">
                    <h3>Morrillo 250 grs</h3>    
                    <p>Acompañamiento del día con Arepa y ensalada. </p>
                    <a href="{{ route('login') }}" class="btn-1">$23.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/bistec a caballo .avif" alt="Bisteck a Caballo 250 grs">
                <div class="menu-txt">
                    <h3>Bisteck a Caballo 250 grs</h3>    
                    <p>Acompañamiento del día con Arroz, huevo y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$28.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/steak al arriero.jfif" alt="Steck del Arriero">
                <div class="menu-txt">
                    <h3>Steck del Arriero</h3>    
                    <p>Acompañamiento del día con Frijol, queso gratinado, arroz y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">$30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/combo.jpg" alt="Combo Almuerzo">
                <div class="menu-txt">
                    <h3>Combo Almuerzo</h3>    
                    <p>Acompañamiento del día con Taza de sopa del día, media porción de carne de res o pechuga, arroz y ensalada</p>
                    <a href="{{ route('login') }}" class="btn-1">$16.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/frijola.jpg" alt="Frijolada">
                <div class="menu-txt">
                    <h3>Frijolada (Disponible solo los Jueves)</h3>    
                    <p>Acompañada de media Carne de res, arroz, arepa, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">$18.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/sobre_barriga_salsa.jfif" alt="Sobrebarriga en salsa o a la parrilla 250 grs">
                <div class="menu-txt">
                    <h3>Sobrebarriga en salsa o a la parrilla 250 grs</h3>    
                    <p>Acompañamiento del día con Arroz, arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$27.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/ternera.jpg" alt="Tenera 250 grs">
                <div class="menu-txt">
                    <h3>Tenera 250 grs</h3>    
                    <p>Acompañamiento del día con Arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$23.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/chiguiro.jpg" alt="Chigüiro 250 grs">
                <div class="menu-txt">
                    <h3>Chigüiro 250 grs</h3>    
                    <p>Acompañamiento del día con Arepa, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">$30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/higado.jfif" alt="Hígado 250 grs">
                <div class="menu-txt">
                    <h3>Hígado 250 grs</h3>    
                    <p>Acompañamiento del día con Arepa, ensalada, picado de cebolla y cilantro.</p>
                    <a href="{{ route('login') }}" class="btn-1">$20.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/tres_carnes.jfif" alt="Mixto al carbón">
                <div class="menu-txt">
                    <h3>Mixto al carbón</h3>    
                    <p>Acompañado de Carne de res, pechuga, chorizo de cerdo ahumado, arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$31.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/parrillada.avif" alt="Parrillada">
                <div class="menu-txt">
                    <h3>Parrillada</h3>    
                    <p>Carne de res, pechuga, lomo de cerdo en salsa BBQ, chorizo de cerdo ahumado, papa, arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$33.500</a> 
                </div>
            </div>


            <div class="menu-1">
                <img src="images/parrillada_española.jfif" alt="Parrillada Española">
                <div class="menu-txt">
                    <h3>Parrillada Española</h3>    
                    <p>Costillas de cerdo en salsa BBQ 400 grs, chigüiro, rellena, chorizo de cerdo ahumado, papa y arepa.</p>
                    <a href="{{ route('login') }}" class="btn-1">$41.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/parrillada_hornida.jpg" alt="Parrilla a la Hornilla">
                <div class="menu-txt">
                    <h3>Parrilla a la Hornilla</h3>    
                    <p>Acompañado de Pechuga, chigüiro, costillas ahumadas, papa, arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_gratinada.webp" alt="Pechuga Gratinada">
                <div class="menu-txt">
                    <h3>Pechuga Gratinada</h3>    
                    <p>Acompañamiento del día con Arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$26.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga-ranchera.jpg" alt="Pechuga Ranchera">
                <div class="menu-txt">
                    <h3>Pechuga Ranchera</h3>    
                    <p>Acompañamiento del día con Queso gratinado, chorizo ahumado, arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$31.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_apanada.jpg" alt="Pechuga Apanada con Jamón y Queso">
                <div class="menu-txt">
                    <h3>Pechuga Apanada con Jamón y Queso</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$28.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_crunch.jpg" alt="Pechuga Croch Apanada">
                <div class="menu-txt">
                    <h3>Pechuga Croch Apanada</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$26.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_jardinera.jfif" alt="Pechuga a la Plancha">
                <div class="menu-txt">
                    <h3>Pechuga a la Plancha</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$24.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechugas-de-pollo-con-salsa-de-champiñones.webp" alt="Pechuga en Salsa de Champiñones">
                <div class="menu-txt">
                    <h3>Pechuga en Salsa de Champiñones</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">$26.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_asada..jpeg" alt="pechuga asada">
                <div class="menu-txt">
                    <h3>pechuga asada</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}"" class="btn-1">22.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_hawuaina.jfif" alt="pechuga hawaiana">
                <div class="menu-txt">
                    <h3>pechuga hawaiana</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">26.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_maxicana.jfif" alt="pechuga mexicana">
                <div class="menu-txt">
                    <h3>pechuga mexicana</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/pechuga_rellena.jfif" alt="pechuga rellena de jamon y queso">
                <div class="menu-txt">
                    <h3>pechuga rellena de jamon y queso</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">28.500</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/lomo-de-cerdo-BBQ.jpg" alt="Lomo de Cerdo en Salsa BBQ 250 grs">
                <div class="menu-txt">
                    <h3>Lomo de Cerdo en Salsa BBQ 250 grs</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">25.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/lomo-cerdo-ranchero.jpg" alt="Lomo de Cerdo Ranchero">
                <div class="menu-txt">
                    <h3>Lomo de Cerdo Ranchero</h3>    
                    <p>Acompañado con queso gratinado, chorizo ahumado, arepas, ensalada y acompañamiento del día.</p>
                    <a href="{{ route('login') }}" class="btn-1">30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/lomo-cerdo-mexicano.jpg" alt="Lomo de Cerdo Mexicano 250 grs">
                <div class="menu-txt">
                    <h3>Lomo de Cerdo Mexicano 250 grs</h3>    
                    <p>Acompañamiento del día con tocineta, champiñones, queso gratinado, arepa y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">28.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/chuleta valluna.jfif" alt="Chuleta Valluna Apanada">
                <div class="menu-txt">
                    <h3>Chuleta Valluna Apanada</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">26.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/Costilla-de-cerdo-ahumada.jpg" alt="Costillas Ahumadas">
                <div class="menu-txt">
                    <h3>Costillas Ahumadas pasadas por la parrilla (400 grs)</h3>    
                    <p>Acompañamiento del día con arroz y ensalada</p>
                    <a href="{{ route('login') }}" class="btn-1">30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/costillas_casa.png" alt="Costillas de la Casa en Salsa BBQ">
                <div class="menu-txt">
                    <h3>Costillas de la Casa en Salsa BBQ (400 grs)</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">32.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/carne-de-cerdo-.jpg" alt="Carne de Cerdo 250 grs">
                <div class="menu-txt">
                    <h3>Carne de Cerdo 250 grs</h3>    
                    <p>Acompañamiento del día con arroz y ensalada.</p>
                    <a href="{{ route('login') }}" class="btn-1">21.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/trucha_champiñones.jpg" alt="Trucha en Salsa de Champiñones">
                <div class="menu-txt">
                    <h3>Trucha en Salsa de Champiñones</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">33.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/trucha_camarones.jfif" alt="Trucha en Salsa de Camarón">
                <div class="menu-txt">
                    <h3>Trucha en Salsa de Camarón</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">33.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/trucha_planca.jfif" alt="Trucha a la Plancha con Ajo">
                <div class="menu-txt">
                    <h3>Trucha a la Plancha con Ajo</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/mojarra-frita.jpg" alt="mojarra de 650 gr">
                <div class="menu-txt">
                    <h3>mojarra de 650 gr</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/rubalo_champiñones.jfif" alt="robalo en salsa de champiñones">
                <div class="menu-txt">
                    <h3>robalo en salsa de champiñones</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">30.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/robalo_camarones.jpg" alt="robalo en salsa de camarones">
                <div class="menu-txt">
                    <h3>robalo en salsa de camarones</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">33.000</a> 
                </div>
            </div>

            <div class="menu-1">
                <img src="images/ROBALO-A-LA-PLANCHA.png" alt="robalo a la plancha">
                <div class="menu-txt">
                    <h3>robalo a la plancha</h3>    
                    <p>Acompañamiento del día con arroz, ensalada y aguacate.</p>
                    <a href="{{ route('login') }}" class="btn-1">28.000</a> 
                </div>
            </div>
            
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>