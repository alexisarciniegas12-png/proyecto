<!DOCTYPE html>
<html lang="es">
<head>
  <!--Basic-->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!--slider stylesheet-->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />

  <!-- bootstrap core css-->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css"> 
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- custom styles for template-->
  <link href="css/style.css" rel="stylesheet">
  <!--responsive style-->
  <link href="css/responsive.css" rel="stylesheet">

  <!--conexion con mi hoja de stilos (si aplica)-->
  <link rel="stylesheet" type="text/css" href="/css/style.css">

  <!-- Font Awesome para íconos -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- jQuery y Bootstrap JS -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <title>Parrilla Express</title>
</head>
<body>

  <!-- NAVBAR (idéntico al tuyo) -->
  <header class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container" style="height: 100px;">
      <a class="navbar-brand" href="/" style="height: 100%;">
        <img src="images/logo.png" alt="Logo" class="img-fluid" style="width: 100px; height: auto;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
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
      </div>
    </div>
  </header>

  <!-- BLOQUE DE BIENVENIDA (oculto por defecto; solo se muestra si ?usuario=NAME está en la URL) -->
  <div id="welcomeUser" style="margin-top:120px; text-align:center; display:none;">
    <h2 style="font-weight:700; color:#6F4E37; margin-bottom:0.5rem;">Bienvenido, <span id="userName"></span> 🎉</h2>
  </div>

  <!--carousel-->
  <style>
    .carousel-inner > .item > img {
      width: 100%;
      height: auto;
    }

    /* Botones abajo centrados */
    .carousel-buttons {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
    }

    /* Enlaces que parecen botones */
    .carousel-buttons a {
      padding: 18px 36px;
      font-size: 20px;
      font-weight: bold;
      border: none;
      border-radius: 12px;
      background-color: #ffffff;
      color: #000;
      text-decoration: none;
      cursor: pointer;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
      transition: all 0.3s ease;
    }

    .carousel-buttons a:hover {
      background-color: #f0f0f0;
      transform: scale(1.05);
    }

    #myCarousel {
      position: relative;
    }
  </style>

  <div class="container-fluid" style="margin-top: 100px;">
    <div id="myCarousel" class="carousel slide" data-ride="carousel">

      <!-- BOTONES ABAJO CENTRADOS -->
      <div class="carousel-buttons">
        <a href="{{ route('login') }}">Reservas en la zona calle 106</a>
        <a href="{{ route('login') }}">Reservas en la zona calle 100</a>
      </div>

      <!-- Slides -->
      <div class="carousel-inner" role="listbox">
        <div class="item active">
          <img src="images/fuego.jpg" alt="herramientas">
          <div class="carousel-caption"></div>
        </div>

        <div class="item">
          <img src="images/carne.png" alt="personal">
          <div class="carousel-caption"></div>
        </div>

        <div class="item">
          <img src="images/barbacoa.jpeg" alt="taller">
          <div class="carousel-caption"></div>
        </div>

        <div class="item">
          <img src="images/tio.png" alt="casa">
          <div class="carousel-caption"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="conten">
    <div class="container-fluid">
      <div class="cuadro" style="display: flex; align-items: center; gap: 20px; padding: 20px;">
        <!-- Contenedor de la imagen con botón encima -->
        <div style="position: relative; display: inline-block;">
          <img src="images/asadas.webp" alt="Parrilla Express Punto 100" style="width: 800px; border-radius: 10px;">
          
        </div>

        <div class="contenido" style="max-width: 700px;">
          <p>
            En Parrilla Express Punto 100 somos amantes de la buena carne al carbón y la tradición de los sabores auténticos. Nos dedicamos a ofrecer a nuestros clientes una experiencia culinaria única, combinando cortes selectos, ingredientes frescos y una técnica impecable para lograr ese sabor irresistible y jugoso que solo el carbón puede dar.
          </p>
          <p>
            Nuestra pasión por la parrilla se refleja en cada plato, preparado con dedicación y respeto por las raíces de la cocina a la brasa. En Parrilla Express Punto 100, no solo servimos comida, sino momentos para compartir, celebrar y disfrutar con familia y amigos en un ambiente acogedor y familiar.
          </p>
          <p>
            Ven y descubre por qué somos la mejor opción para los amantes de la carne al carbón, donde cada bocado es una celebración de sabor y calidad.
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="cuadro">
    <div class="contenido" style="background-color: #69392d;color: #fff;">
      <style>
        /* Mantengo aquí el CSS tal como lo tenías */
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f8f8f8; }
        .menu-pan.container { max-width: 1200px; margin: 0 auto; }
        h2 { text-align: center; margin-bottom: 30px; font-size: 28px; color: #333; }
        .menu-content { display: flex; justify-content: space-around; align-items: flex-start; gap: 20px; flex-wrap: nowrap; }
        .menu-1 { width: 200px; background-color: white; border-radius: 8px; box-shadow: 0 4px 10px whitesmoke; overflow: hidden; text-align: center; transition: transform 0.3s ease; }
        .menu-1:hover { transform: scale(1.05); }
        .menu-1 img { width: 100%; height: 130px; object-fit: cover; }
        .menu-txt { padding: 15px; }
        .menu-txt h3 { margin: 10px 0; font-size: 18px; color: #444; }
        .menu-txt p { font-size: 12px; color: #777; }
        .btn-1 { display: inline-block; margin-top: 10px; padding: 8px 16px; background-color: #69392d; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold; transition: background-color 0.3s ease; }
        .btn-1:hover { background-color: #69392d; }
      </style>

      <main class="menu-pan container">
        <h2 style="color: #fff;">CARTA</h2> 

        <div class="menu-content">
          <div class="menu-1">
            <img src="images/estilo.avif"  />
            <div class="menu-txt">
              <h3>menu</h3>
              <a href="menu" class="btn-1">Acceder</a>
            </div>
          </div>

          <div class="menu-1">
            <img src="https://jalisco.quadratin.com.mx/www/wp-content/uploads/2022/10/Bebidas-preparadas.jpg"  />
            <div class="menu-txt">
              <h3>bebidas</h3>
              <a href="bebidas" class="btn-1">Acceder</a>
            </div>
          </div>

          <div class="menu-1">
            <img src="images/adicionales.avif" >
            <div class="menu-txt">
              <h3>adicionales</h3>
              <a href="adicionales" class="btn-1">Acceder</a>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <div class="conten">
    <div class="container-fluid">
      <div class="cuadro" style="display: flex; align-items: center; gap: 20px; padding: 20px; background-color: white;">
        <!-- Contenedor de la imagen con botón encima -->
        <div style="position: relative; display: inline-block;">
          <img src="images/eventos.jpg" alt="Parrilla Express Punto 100" style="width: 800px; border-radius: 10px;">
        </div>

        <div class="content">
          <style>
            .buttons { display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; }
            .buttons button { padding: 14px 30px; font-size: 16px; font-weight: bold; border: none; border-radius: 8px; background-color: white; color: black; cursor: pointer; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); transition: all 0.3s ease; }
            .buttons button:hover { background-color: white; transform: translateY(-3px); box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4); }
            @media (max-width: 768px) {
              .content h1 { font-size: 2rem; }
              .content p { font-size: 1rem; }
              .buttons button { font-size: 14px; padding: 12px 24px; }
            }
          </style>

          <div class="container">
            <div class="overlay"></div>

            <div class="content" style="text-align: center">
              <h1>Bienvenido a Nuestra Plataforma de Eventos</h1>
              <p>
                En este espacio descubrirás experiencias únicas pensadas para inspirar, conectar y entretener. Organizamos una amplia variedad de eventos que van desde conciertos, ferias culturales y gastronómicas, hasta talleres formativos, charlas inspiradoras y encuentros profesionales. 
                <br><br>
                Cada evento es una oportunidad para aprender, disfrutar y compartir con personas que comparten tus intereses. ¡Explora todo lo que hemos preparado para ti y sé parte de esta comunidad vibrante y llena de energía!
              </p>
              <br><br>
              <div class="buttons" style="border-top: 19px;">
                <a href="{{ route('login') }}" class="btn-1">solicitar cotizacion</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  

  <!-- FOOTER (tal cual lo tenías) -->
  <footer class="bg-dark text-white py-4 mt-auto">
    <div class="container footer-container" style="max-width:1200px; display:flex; justify-content:space-between; align-items:center;">
      <div class="d-flex align-items-center">
        <div class="footer-logo me-3">
          <img src="images/logo.png" alt="Logo de la empresa" class="img-fluid" style="width: 100px; height: auto;">
        </div>
        <div class="footer-contacto text-center">
          <p>Correo: <a href="mailto:parrillaexpress@gail.com" class="text-white">parrillaexpress@gmail.com</a></p>
          <p>Teléfono: <a href="tel:+573143692164" class="text-white">+57 3143692164</a></p>
          <div class="redes-sociales">
            <a href="https://www.facebook.com/parrillaexpresspunto100/?locale=es_LA" title="Facebook" target="_blank" class="text-white me-2"> 
              <!-- svg FB -->
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/></svg>
            </a>
            <a href="https://www.instagram.com/parrillaexpress.100/?hl=es-la" title="Instagram" target="_blank" class="text-white"> 
              <!-- svg IG -->
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- SCRIPT PARA MOSTRAR EL NOMBRE SOLO SI VIENE DESDE EL LOGIN -->
  <script>
    (function(){
      try {
        const params = new URLSearchParams(window.location.search);
        const usuario = params.get('usuario');
        if (usuario) {
          const el = document.getElementById('welcomeUser');
          const nameEl = document.getElementById('userName');
          if (el && nameEl) {
            nameEl.textContent = decodeURIComponent(usuario);
            el.style.display = 'block';
            // opcional: desplazar un poco la página para que el usuario vea el mensaje
            // window.scrollTo({ top: el.offsetTop - 20, behavior: 'smooth' });
          }
        }
      } catch(e) {
        // no interfiere con tu página si hay algún error
        console.error(e);
      }
    })();
  </script>

</body>
</html>