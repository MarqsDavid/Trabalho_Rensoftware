<?php
$visitor_ip = $_SERVER['REMOTE_ADDR'];

$numero = rand(10, 100);
$numeroString = (string)$numero;

$n1 = substr($numeroString, 0, strlen($numeroString) / 2);
$n2 = substr($numeroString, strlen($numeroString) / 2);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon.png">

  <title>EasyRen</title>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@900&display=swap" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <!-- SEO Geral -->
  <meta name="description" content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">
  <link rel="canonical" href="https://easyren.com.br/">
  <meta name="author" content="Rensoftware">
  <meta name="subject" content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">

  <style>
    @media (min-width: 992px) {
      .mobile-app {
        display: none !important;
      }
    }

    .navbar-mobile ul {
      height: 250px !important;
    }
  </style>

  <script src="https://www.plugchat.com.br/widget/8388f5b1-be20-484a-8722-941ecc48fe3c/plug-float.js"></script>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="container d-flex align-items-center">
      <a href="#" class="logo me-auto">
        <img src="assets/img/logo-easy.png" alt="EasyRen - Rensoftware" title="EasyRen - Rensoftware" class="img-fluid logo-m ms-5">
      </a>

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="#">Planos</a></li>
          <li><a class="nav-link scrollto" href="#precos">Contato</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i> <!-- Ícone para menu em dispositivos móveis -->
      </nav><!-- .navbar -->

      <a href="https://app.easyren.com.br/Autenticacao/IdentificaEmpresa" target="_blank" class="appointment-btn-topo scrollto mobile-btn">Entrar</a>
    </div>
  </header>
  <!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="align-items-center" style="background:#012F91;">
    <div class="container">
      <div class="row">
        <div class="col-md-12 col-12">
          <div class="col-md-12 col-12">
            <div class="carousel-inner" style="overflow: inherit !important;">
              <!-- slide 01-->
              <div class="carousel-item active p-5 mb-5 mt-5">
                <div class="row align-items-center">
                  <!-- Texto -->
                  <div class="col-md-6 mt-5 text-start animate__animated animate__fadeInLeft" style="position: relative; z-index: 1;">
                    <h1 class="text-white estilo-banner-t" style="text-transform: inherit; font-family: 'Poppins';">
                      Soluções inteligentes para gestão empresarial, ao seu alcance.
                    </h1>
                    <p class="mt-3 text-start estilo-banner-p">Descubra o Easyren: o sistema de gestão web que combina praticidade e resultados concretos.</p>
                    <br>
                    <a href="#" class="appointment-btn-topo scrollto btn-lg alinhamento-btn-topo btn-desk" data-bs-toggle="modal" data-bs-target="#formularioModal">Explore o Easyren gratuitamente</a>
                  </div>

                  <!-- Imagem -->
                  <div class="col-md-6 d-flex justify-content-end align-items-center" style="position: relative; height: 100%; padding-left: 20px;">
                    <img src="assets/imagens/topo-img.png" class="animated-img" alt="EasyRen Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade" title="EasyRen Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade" style="max-width: 120%; height: auto; object-fit: contain;">
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Hero Section -->

  <main id="main">
    <!-- ======= Why Us Section ======= -->
    <section id="why-us" class="why-us">
      <div class="container">
        <!-- Conteúdo da seção -->
      </div>
    </section>
    <!-- End Why Us Section -->

    <!-- ======= Home Session ======= -->
    <section id="services" class="services separador-interno-80">
      <div class="container">
        <!-- Conteúdo da seção -->
      </div>
    </section>
    <!-- End Home Session -->

    <!-- ======= Principais Segmentos Section ======= -->
    <section id="" class="bg-categorias separador-interno-50">
      <div class="container" id="segmentos" style="max-width:1140px;">
        <div class="d-flex justify-content-center mb-4">
          <span>
            <img src="./assets/icones/icones neos/grafico.png" alt="" style="width: 80px; height: 80px; margin: 20px;">
          </span>
        </div>

        <div class="section-title mb-4">
          <h2 style="font-size: 3rem; color: #002471; font-weight: bold;">Uma solução completa</h2>
          <h3 style="font-size: 2rem; color: #002471; font-weight: bold;">para o seu negócio.</h3>
        </div>

        <div class="d-flex" style="background-color: #002471; height: 25vh; border-radius: 20px;">
          <div class="d-flex flex-column justify-content-center align-items-start p-3" style="width: 50%;">
            <h3 style="color: #ebebeb;">Ferramentas versáteis e intuitivas que tornam a gestão mais</h3>
            <h1 style="color: #e28f1c;">Simples e eficiente.</h1>
            <a href="#" class="appointment-btn-topo btn-light mt-4 scrollto" data-bs-toggle="modal" data-bs-target="#formularioModal">Teste gratuitamente</a>
          </div>

          <div class="d-flex justify-content-center align-items-end position-relative" style="width: 50%; height: 100%;">
            <img src="./assets/imagens/homem tablet.png" alt="" class="position-absolute" style="right: -150px; bottom: -80px; max-width: 120%; height: auto;">
          </div>
        </div>
      </div>
    </section>
    <!-- End Principais Segmentos Section -->

    <!-- Conheça os segmentos -->
    <section class="bg-categorias separador-interno-50">
      <div class="col-md-12">
        <div class="d-flex align-items-center justify-content-center">
          <h1 class="titulo-categorias">Conheça os segmentos que já atendemos:</h1>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <div class="stats-item">
              <img src="./assets/icones/icone01.png" alt="" class="img-fluid">
              <p class="text-center">Vestuário</p>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <div class="stats-item">
              <img src="./assets/icones/icone02.png" alt="" class="img-fluid">
              <p class="text-center">Quiosque</p>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <div class="stats-item">
              <img src="./assets/icones/icone03.png" alt="" class="img-fluid">
              <p class="text-center">Oficinas</p>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <div class="stats-item">
              <img src="./assets/icones/icone04.png" alt="" class="img-fluid">
              <p class="text-center">Enxovais</p>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 d-flex flex-column align-items-center">
            <div class="stats-item">
              <img src="./assets/icones/icone05.png" alt="" class="img-fluid">
              <p class="text-center">Presentes</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="gestao-pedidos" class="gestao-pedidos bg-cliente pt-1 details">
      <div class="container p-100">
        <div class="row">
          <div class="col-md-6 text-start mt-5 mobile-g-pedidos"></div>
          <div class="col-md-6 text-start mt-5 mobile-g-pedidos">
            <h1 class="button-text">Precificação Inteligente</h1>
            <p class="button-text-p">
              <span class="n-laranja">Evite prejuízos,</span> eliminando erros na hora de precificar e <span class="n-laranja">garanta preços
                competitivos</span> que impulsionam o lucro do seu negócio.<br><br>

              O Easyren é o seu braço direito digital que cuida da parte chata, para
              <span class="n-laranja"> você ter mais tempo livre</span> para <span class="n-laranja">inovar e conquistar</span> clientes!
            </p>
          </div>
        </div>
      </div>
    </section>

    <section id="gestao-pedidos" class="gestao-pedidos details" style="padding-top:60px; padding-bottom:60px;">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-12 text-start gestao-img-mobile align-self-center d-none">
            <img src="assets/img/laptop.png" class="img-fluid m-2" title="MD-e Busca NF-e" alt="MD-e Busca NF-e">
          </div>

          <div class="col-md-6 col-12 text-start gestao-img gestao-img-desk">
            <img src="assets/img/imgfront/easyren-gestao.png" title="MD-e Busca NF-e" alt="MD-e Busca NF-e" class="img-fluid mt-3">
          </div>
          <div class="col-md-6 col-12 text-start mt-5 mobile-g-pedidos"></div>
        </div>
      </div>
    </section>

    <!-- Outros scripts -->
    <div id="preloader"></div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/functions.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/validacao.js?v1.0.0.1"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/imask"></script>

    <script>
      var telefoneInput = document.getElementById('telefone');
      var telefoneMask = IMask(telefoneInput, {
        mask: '(00) 00000-0000'
      });

      function toggleText(card) {
        var listaOculta = card.querySelector('.lista-escondida');
        var listaOculta2 = card.querySelector('.lista-oculta');

        if (listaOculta.style.display === "none" || listaOculta.style.display === "") {
          listaOculta.style.display = "block";
          listaOculta2.style.display = "none";
        } else {
          listaOculta.style.display = "none";
          listaOculta2.style.display = "block";
        }
      }
    </script>
</body>

</html>
