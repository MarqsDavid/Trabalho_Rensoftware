<?php
$visitor_ip = $_SERVER['REMOTE_ADDR'];

$numero = rand(10, 100);
$numeroString = (string) $numero;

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
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Raleway:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@100..900&family=Mulish:wght@900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@900&display=swap" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <!-- SEO Geral -->
  <meta name="description"
    content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">
  <link rel="canonical" href="https://easyren.com.br/">
  <meta name="author" content="Rensoftware">
  <meta name="subject"
    content="EasyRen - Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade, com um sistema web simples e eficiente.">

  <style>
    @media (min-width: 992px) {
      .mobile-app {
        display: none !important;
      }
    }

    .navbar-mobile ul {
      height: 250px !important;
    }

    .highlight {
      color: orange;
      font-weight: bold;
    }

    .btn-custom {
      background-color: #001E6C;
      color: white;
      border-radius: 30px;
    }

    .btn-custom:hover {
      background-color: #00134D;
    }

    .btn-orange {
      background-color: orange;
      color: white;
      font-weight: bold;
      border-radius: 30px;
    }

    .btn-orange:hover {
      background-color: #FF8C00;
    }

    @media (max-width: 768px) {

      /* Ajusta o tamanho da fonte e o alinhamento para telas pequenas */
      .btn-custom {
        font-size: 10px;
        /* Tamanho da fonte bem pequeno */
      }

      .btn-custom img {
        width: 16px;
        /* Reduz o tamanho das imagens para mais compactação */
        height: 16px;
      }

      .btn-custom span {
        margin-left: 5px;
        /* Ajuste de espaçamento entre ícones e texto */
      }

      /* Remove qualquer margem extra em dispositivos móveis */
      .btn-custom {
        margin-left: 0 !important;
        padding: 5px;
        /* Reduz o padding para compactar mais ainda */
      }

      /* Ajusta os botões para ter mais uso da tela */
      .btn-custom {
        display: block;
        /* Faz os botões ocuparem 100% da largura */
        padding: 5px 10px;
        /* Reduz o espaçamento interno */
      }
    }

    @media (max-width: 767px) {
      #gestao-pedidos {
        height: auto;
        /* Ajuste a altura conforme necessário */
      }

      .mobile-g-pedidos {
        padding: 10px;
      }

      .fs-4 {
        font-size: 1.5rem;
        /* Ajusta o tamanho da fonte em dispositivos móveis */
      }

      .fs-6 {
        font-size: 1rem;
        /* Ajusta o tamanho da fonte em dispositivos móveis */
      }

      .fs-md-5 {
        font-size: 1.25rem;
        /* Ajuste específico para telas grandes */
      }
    }

    /* Responsividade para telas pequenas */
    @media (max-width: 767px) {
      .d-flex.flex-column {
        flex-direction: column !important;
      }

      .d-flex.flex-column .p-3 {
        text-align: center;
      }

      /* Garantindo que a imagem fique abaixo do texto em telas pequenas */
      .d-flex.justify-content-center.align-items-start.position-relative {
        order: 2;
        /* Faz a imagem ficar abaixo do texto */
        margin-top: 20px;
      }

      .d-flex.justify-content-center.align-items-start.position-relative img {
        max-width: 100%;
        height: auto;
        /* Mantém a proporção da imagem */
      }

      .d-flex.justify-content-center.align-items-start {
        margin-top: 20px;
        /* Distância entre o texto e a imagem */
      }
    }

    /* Para telas maiores, manter o comportamento original */
    @media (min-width: 768px) {
      .d-flex.justify-content-center.align-items-start.position-relative {
        order: 1;
        /* A imagem volta para o topo no desktop */
      }

      .d-flex.justify-content-center.align-items-start.position-relative img {
        position: absolute;
        right: -80px;
        bottom: -60px;
        max-width: 105%;
        height: auto;
      }
    }




    .carousel-item-next,
    .carousel-item-prev,
    .carousel-item.active {
      transition: transform 2s ease-in-out !important;
    }

    .carousel-item-next {
      transform: translateX(-100%);
      opacity: 0;
    }

    .carousel-item-prev {
      transform: translateX(100%);
      opacity: 0;
    }

    .carousel-item.active {
      transform: translateX(0);
      opacity: 1;
    }

    .next-button-custom {
      right: -80px;
      top: 50%;
      transform: translateY(-50%);
      position: absolute;
      background-color: #002471;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      justify-content: center;
      align-items: center;
      border: none;
      cursor: pointer;
      box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
    }

    .next-button-custom:hover {
      background-color: #002471;
      box-shadow: 0px 6px 8px rgba(0, 0, 0, 0.3);
    }

    .next-button-custom .carousel-control-next-icon {
      filter: invert(1);
    }

    .carousel-control-next .bi-chevron-right {
      font-size: 2rem;
      /* Ajuste o tamanho conforme necessário */
    }

    /* Media query para telas pequenas (celulares) */
    @media (max-width: 767px) {
      .next-button-custom {
        position: relative;
        top: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(20px);
        /* Ajusta a posição abaixo */
        margin-top: 20px;
        /* Espaçamento entre o carrossel e o botão */
      }
    }

    /* Ajuste para telas pequenas */
    @media (max-width: 768px) {
      #hero .row {
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      #hero .col-lg-6 {
        order: 2;
        /* Coloca a imagem abaixo do texto */
        margin-top: 40px;
        /* Aumenta o espaço acima da imagem */
      }

      #hero .col-md-12 {
        order: 1;
        /* Mantém o texto no topo */
      }
    }

    /* Efeito de profundidade ao passar o mouse no carousel */
    /* Efeito de profundidade estático */


    /* .carousel-item:hover {
  box-shadow: 0px 15px 30px rgba(0, 0, 0, 0.4);

  transform: translateY(-10px);


} */

    .carousel-item:hover h5 {
      color: #e28f1c;
    }

    /* Estilo personalizado para o carrossel */
    #customCarousel .carousel-item {
      display: flex;
      justify-content: center;
      align-items: center;
      transition: transform 0.6s ease-in-out, opacity 0.6s ease-in-out;
      opacity: 0;
      transform: translateX(100%);
    }

    #customCarousel .carousel-item.active {
      opacity: 1;
      transform: translateX(0);
    }

    #customCarousel .carousel-item-next {
      transform: translateX(100%);
    }

    #customCarousel .carousel-item-prev {
      transform: translateX(-100%);
    }

    .carousel-item.starting-next {
      transform: translateX(-100%);
      opacity: 0;
    }

    .carousel-item.starting-prev {
      transform: translateX(100%);
      opacity: 0;
    }

    .img-carousel {
      width: 50px;
      /* Define a largura fixa para as imagens */
      height: 50px;
      /* Define a altura fixa para as imagens */
      object-fit: contain;
      /* Garante que as imagens sejam redimensionadas mantendo a proporção */
    }

    .icon-card {
      margin: 0 30px;
      /* Aumenta o espaçamento entre as imagens */
      background-color: #d3d3d3;
      /* Cor de fundo cinza */
      padding: 20px;
      /* Espaçamento interno entre o fundo e a imagem */
      border-radius: 30px;
      /* Adiciona borda arredondada nas caixas */
      display: flex;
      justify-content: center;
      align-items: center;
      width: 300px;
      /* Aumenta a largura do fundo retangular */
      height: 80px;
      /* Altura do fundo retangular */
    }

    .icon-card {
      margin: 10px;
    }

    .img-carousel {
      max-width: 100%;
      height: auto;
    }

    /* Responsividade para telas pequenas (como smartphones) */
    @media (max-width: 576px) {
      .carousel-item .d-flex {
        flex-direction: column;
        /* Coloca os ícones em coluna em telas pequenas */
        align-items: center;
      }

      .icon-card {
        margin: 10px 0;
      }
    }

    /* Responsividade para telas médias (tablets e telas de tamanho médio) */
    @media (min-width: 577px) and (max-width: 992px) {
      .carousel-item .d-flex {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
      }

      .icon-card {
        margin: 10px;
      }
    }

    /* Responsividade para telas grandes (desktops) */
    @media (min-width: 993px) {
      .carousel-item .d-flex {
        flex-direction: row;
        justify-content: space-evenly;
      }
    }

    .card-item-video iframe {
      border-radius: 30px;
      /* Ajuste o valor conforme desejado */
      overflow: hidden;
      /* Garante que a borda arredondada seja visível */
    }

    /* Ajuste para telas com resolução de 1280x1024 */
    @media (max-width: 1280px) and (max-height: 1024px) {
      .img-custom {
        margin-left: -200px;
        /* Ajuste o valor conforme necessário */
      }
    }

    /* Ajustes gerais de responsividade para mobile */
    @media (max-width: 767px) {

      /* Ajustes do Hero Section */
      #hero {
        padding: 30px 0;
      }

      #hero h1 {
        font-size: 1.5rem !important;
        text-align: center;
      }

      #hero p {
        font-size: 0.9rem !important;
        text-align: center;
      }

      #hero .appointment-btn-topo {
        width: 100%;
        text-align: center;
        margin: 20px auto;
      }

      /* Ajustes para seção de vídeos */
      .card-item-video iframe {
        height: 200px !important;
      }

      .col-md-6.d-flex.flex-column.justify-content-center {
        padding-left: 15px !important;
        margin-top: 30px;
        text-align: center;
      }

      /* Ajustes para o carrossel de ícones */
      .icon-card {
        width: 100% !important;
        margin: 10px 0 !important;
      }

      .carousel-item .d-flex {
        flex-wrap: wrap;
      }

      /* Ajustes para seção de FAQ */
      .faq-section .col-md-4 {
        text-align: center;
        margin-bottom: 30px;
      }

      .accordion-button {
        font-size: 0.9rem;
        padding: 0.8rem;
      }

      /* Ajustes para seção de computador */
      .img-custom {
        width: 100%;
        margin-left: 0 !important;
        margin-top: 20px;
      }

      /* Ajustes para seção de segmentos */
      .stats-item {
        margin-bottom: 20px;
        text-align: center;
      }

      /* Ajustes para seção de solução completa */
      .d-flex.flex-column.flex-md-row {
        padding: 15px !important;
      }

      .d-flex.flex-column.justify-content-center.align-items-start p-3 {
        text-align: center !important;
      }

      h3,
      h1 {
        text-align: center;
      }

      /* Ajustes para o header */
      .logo-m {
        margin-left: 0 !important;
      }

      .navbar {
        padding: 10px;
      }

      /* Ajustes para os botões */
      .btn-custom,
      .btn-orange {
        width: 100%;
        margin: 10px 0;
      }
    }

    /* Ajustes específicos para telas muito pequenas */
    @media (max-width: 375px) {
      #hero h1 {
        font-size: 1.3rem !important;
      }

      .icon-card {
        height: 60px;
      }

      .card-item-video iframe {
        height: 160px !important;
      }
    }

    /* Estilos do accordion que estavam na seção FAQ */
    .accordion-button {
      color: #002471;
      font-weight: 500;
      box-shadow: none !important;
      border-radius: 8px !important;
      padding: 1rem;
    }

    .accordion-button:not(.collapsed) {
      background-color: #f8f9fa;
      color: #002471;
    }

    .accordion-button::after {
      content: '+';
      background-image: none;
      font-size: 1.5rem;
      font-weight: 300;
      color: #002471;
    }

    .accordion-button:not(.collapsed)::after {
      content: '-';
      transform: none;
    }

    .accordion-item {
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
  </style>


  <script src="https://www.plugchat.com.br/widget/8388f5b1-be20-484a-8722-941ecc48fe3c/plug-float.js"></script>
</head>

<body>

  <header id="header" style="padding-top: 20px;">
    <div class="container d-flex align-items-center">
      <a href="#" class="logo me-auto">
        <img src="assets/img/logo-easy.png" alt="EasyRen - Rensoftware" title="EasyRen - Rensoftware"
          class="img-fluid logo-m ms-5">
      </a>

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="#" style="font-size: 1.5rem;">Planos</a></li>
          <li><a class="nav-link scrollto" href="#precos" style="font-size: 1.5rem;">Contato</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle" onclick="toggleMobileMenu()"></i>
        <!-- Ícone para menu em dispositivos móveis -->
      </nav>
      <!-- .navbar -->
      <a href="https://app.easyren.com.br/Autenticacao/IdentificaEmpresa" target="_blank"
        class="appointment-btn-topo scrollto mobile-btn">Entrar</a>
    </div>
  </header>

  <!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <!-- Hero Section -->
  <section id="hero" class="align-items-center" style="background:#012F91;">
    <div class="container">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-lg-6 col-md-12 text-start animate__animated animate__fadeInLeft">
          <h1 class="text-white estilo-banner-t" style="font-size: 1.8rem; font-family: 'Poppins', sans-serif;">
            Soluções inteligentes para gestão empresarial, ao seu alcance.
          </h1>
          <p class="mt-3 estilo-banner-p" style="font-size: 1rem; font-family: 'Poppins', sans-serif;">
            Descubra o Easyren: o sistema de gestão web que combina praticidade e resultados concretos.
          </p>
          <a href="#" class="appointment-btn-topo scrollto btn btn-lg btn-light mt-3" data-bs-toggle="modal"
            data-bs-target="#formularioModal">
            Explore o Easyren gratuitamente
          </a>
        </div>

        <!-- Imagem -->
        <div class="col-lg-6 col-md-12 d-flex justify-content-center mt-4 mt-lg-0">
          <img src="assets/imagens/topo-img.png" class="img-fluid"
            alt="EasyRen Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade"
            title="EasyRen Melhore a performance da sua empresa reduzindo custos e aumentando sua lucratividade"
            style="object-fit: contain; max-width: 100%; height: auto;">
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
      <div class="container" id="" style="max-width: 1140px;">
        <div class="d-flex justify-content-center mb-4">
          <span>
            <img src="./assets/icones/icones neos/grafico.png" alt="" style="width: 80px; height: 80px; margin: 20px;">
          </span>
        </div>

        <div class="section-title mb-4">
          <h2 style="font-size: 3rem; color: #002471; font-weight: bold;">Uma solução completa</h2>
          <h3 style="font-size: 2rem; color: #002471; font-weight: bold;">para o seu negócio.</h3>
        </div>

        <div class="d-flex flex-column flex-md-row"
          style="background-color: #002471; border-radius: 30px; padding: 10px;">

          <!-- Bloco de Texto -->
          <div class="d-flex flex-column justify-content-center align-items-start p-3"
            style="width: 100%; text-align: left;">
            <h3 style="color: #ebebeb;">Ferramentas versáteis e intuitivas que tornam a gestão mais</h3>
            <h1 style="color: #e28f1c;">Simples e eficiente.</h1>
            <a href="#" class="appointment-btn-topo btn-light mt-4 scrollto" data-bs-toggle="modal"
              data-bs-target="#formularioModal" style="width: auto; padding: 10px 20px; text-align: left;">Teste
              gratuitamente</a>
          </div>

          <!-- Bloco de Imagem -->
          <div class="d-flex justify-content-center align-items-start position-relative"
            style="width: 100%; margin-top: 20px;">
            <img src="./assets/imagens/homem tablet.png" alt="" class="img-fluid">
          </div>

        </div>


      </div>
      </div>
    </section>
    <!-- End Principais Segmentos Section -->
    <section class="bg-categorias separador-interno-50">
      <div class="col-12">
        <div class="d-flex align-items-center justify-content-center">
          <h1 class="titulo-categorias">Conheça os segmentos que já atendemos:</h1>
        </div>

        <div class="row justify-content-center">
          <div class="col-6 col-md-4 col-lg-2 d-flex flex-column align-items-center mb-4">
            <div class="stats-item">
              <img src="./assets/icones/icone01.png" alt="" class="img-fluid">
              <p class="text-center">Vestuário</p>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-2 d-flex flex-column align-items-center mb-4">
            <div class="stats-item">
              <img src="./assets/icones/icone02.png" alt="" class="img-fluid">
              <p class="text-center">Quiosque</p>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-2 d-flex flex-column align-items-center mb-4">
            <div class="stats-item">
              <img src="./assets/icones/icone03.png" alt="" class="img-fluid">
              <p class="text-center">Oficinas</p>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-2 d-flex flex-column align-items-center mb-4">
            <div class="stats-item">
              <img src="./assets/icones/icone04.png" alt="" class="img-fluid">
              <p class="text-center">Enxovais</p>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-2 d-flex flex-column align-items-center mb-4">
            <div class="stats-item">
              <img src="./assets/icones/icone05.png" alt="" class="img-fluid">
              <p class="text-center">Presentes</p>
            </div>
          </div>
        </div>
      </div>
    </section>


    <section id="gestao-pedidos" class="gestao-pedidos bg-cliente pt-1 details" style="height: 80vh;">
      <div class="container p-4">
        <div class="row">
          <!-- Primeira coluna (para dispositivos móveis e desktop) -->
          <div class="col-12 col-md-6 text-start mt-5 mobile-g-pedidos">
            <!-- Conteúdo da primeira coluna -->
          </div>
          <!-- Segunda coluna (para dispositivos móveis e desktop) -->
          <div class="col-12 col-md-6 text-start mt-5 mobile-g-pedidos">
            <h1 class="button-text">Precificação Inteligente</h1>
            <p class="button-text-p">
              <span class="n-laranja">Evite prejuízos,</span> eliminando erros na hora de precificar e <span
                class="n-laranja">garanta preços
                competitivos</span> que impulsionam o lucro do seu negócio.<br><br>

              O Easyren é o seu braço direito digital que cuida da parte chata, para
              <span class="n-laranja"> você ter mais tempo livre</span> para <span class="n-laranja">inovar e
                conquistar</span> clientes!
            </p>
          </div>
        </div>
      </div>
    </section>


    <section id="gestao-pedidos" class="gestao-pedidos details separador-interno-50"
      style="padding-top:60px; padding-bottom:60px background-color: #c0c0c0;">
      <div class="container">
        <div class="row align-items-center">
          <!-- Coluna da imagem -->
          <div class="col-md-6 col-12 text-center">
            <img src="assets/img/imgfront/easyren-gestao.png" title="MD-e Busca NF-e" alt="MD-e Busca NF-e"
              class="img-fluid mt-3">
          </div>

          <!-- Coluna do texto -->
          <div class="col-md-6 col-12 text-start">
            <div class="text-center p-4 bg-white rounded" style="max-width: 80%; margin: 0 auto;">
              <h1 class="fs-3 mb-5 text-start" style="font-size: 1.5rem; color: #002471;">
                O <span class="highlight" style="color: #e28f1c;">Easyren</span> transforma sua gestão em uma
                <span class="highlight" style="color: #e28f1c;">experiência</span> simples e fácil.
              </h1>

              <div class="mt-4">
                <!-- Botões com ícones -->
                <a href="#info-financeiro" class="btn btn-custom w-100 mb-4 d-flex flex-column align-items-start fs-6"
                  data-bs-toggle="collapse" data-bs-target="#info-financeiro" aria-expanded="false"
                  aria-controls="info-financeiro">
                  <div class="d-flex align-items-center mb-2 w-100 justify-content-between">
                    <div class="d-flex align-items-center">
                      <img src="./assets/icones/icones neos/financeiro.png" alt="Imagem 1"
                        style="width: 30px; height: 30px; margin-right: 8px;">
                      <span>Controle financeiro simplificado:</span>
                    </div>
                    <span class="bi bi-chevron-right"></span>
                  </div>
                  <div class="collapse" id="info-financeiro">
                    <p class="text-white">O controle financeiro simplificado ajuda a gerenciar suas finanças de forma
                      rápida e eficiente.</p>
                  </div>
                </a>

                <a href="#info-estoque" class="btn btn-custom w-100 mb-4 d-flex flex-column align-items-start fs-6"
                  style="margin-left: 80px;" data-bs-toggle="collapse" aria-expanded="false"
                  aria-controls="info-estoque">
                  <div class="d-flex align-items-center mb-2 w-100 justify-content-between">
                    <div class="d-flex align-items-center">
                      <img src="./assets/icones/icones neos/estoque.png" alt="Imagem 2"
                        style="width: 30px; height: 30px; margin-right: 8px;">
                      <span>Gestão de estoque intuitiva:</span>
                    </div>
                    <span class="bi bi-chevron-right"></span>
                  </div>
                  <div id="info-estoque" class="collapse">
                    <p class="text-white">Gerencie seu estoque de forma intuitiva e tenha mais controle sobre os
                      produtos.</p>
                  </div>
                </a>

                <a href="#info-processos" class="btn btn-custom w-100 mb-4 d-flex flex-column align-items-start fs-6"
                  data-bs-toggle="collapse" aria-expanded="false" aria-controls="info-processos">
                  <div class="d-flex align-items-center mb-2 w-100 justify-content-between">
                    <div class="d-flex align-items-center">
                      <img src="./assets/icones/icones neos/procesos.png" alt="Imagem 3"
                        style="width: 30px; height: 30px; margin-right: 8px;">
                      <span>Automatização de processos:</span>
                    </div>
                    <span class="bi bi-chevron-right"></span>
                  </div>
                  <div id="info-processos" class="collapse">
                    <p class="text-white">Automatize seus processos para melhorar a eficiência e reduzir erros
                      operacionais.</p>
                  </div>
                </a>

                <a href="#info-pdv" class="btn btn-custom w-100 mb-4 d-flex flex-column align-items-start fs-6"
                  style="margin-left: 80px;" data-bs-toggle="collapse" aria-expanded="false" aria-controls="info-pdv">
                  <div class="d-flex align-items-center mb-2 w-100 justify-content-between">
                    <div class="d-flex align-items-center">
                      <img src="./assets/icones/icones neos/pdv.png" alt="Imagem 4"
                        style="width: 30px; height: 30px; margin-right: 8px;">
                      <span>PDV inteligente:</span>
                    </div>
                    <span class="bi bi-chevron-right"></span>
                  </div>
                  <div id="info-pdv" class="collapse">
                    <p class="text-white">Com um PDV inteligente, suas vendas ficam mais rápidas e precisas, garantindo
                      uma experiência mais ágil.</p>
                  </div>
                </a>

                <div class="mt-5">
                  <a href="#" class="btn btn-orange px-3 py-1 fs-6">Teste gratuitamente</a>
                </div>
              </div>

              <!-- Adicionando JavaScript para fazer o toggle dos collapses -->
              <script>
                // Seleciona todos os collapses
                const collapses = document.querySelectorAll('.collapse');

                collapses.forEach(collapse => {
                  collapse.addEventListener('show.bs.collapse', function () {
                    // Muda o ícone para baixo quando o conteúdo abre
                    const button = collapse.previousElementSibling;
                    if (button) {
                      const icon = button.querySelector('span.bi');
                      icon.classList.remove('bi-chevron-right');
                      icon.classList.add('bi-chevron-up');
                    }

                    // Esconde outros collapses abertos
                    collapses.forEach(otherCollapse => {
                      if (otherCollapse !== collapse) {
                        const collapseInstance = bootstrap.Collapse.getInstance(otherCollapse);
                        if (collapseInstance) {
                          collapseInstance.hide();
                        }
                      }
                    });
                  });

                  collapse.addEventListener('hidden.bs.collapse', function () {
                    // Muda o ícone para direita quando o conteúdo fecha
                    const button = collapse.previousElementSibling;
                    if (button) {
                      const icon = button.querySelector('span.bi');
                      icon.classList.remove('bi-chevron-up');
                      icon.classList.add('bi-chevron-right');
                    }
                  });
                });
              </script>

            </div>
          </div>


          <div style="margin-top: 80px;">
            <h3><span style="color: #e28f1c; font-weight: bold;">Soluções pensadas</span>
              <span style="color: #002471; font-weight: bold;">para cada necessidade</span>
            </h3>
            <h1 style="font-size: 4rem; color: #002471; font-weight: bold;">do seu negócio</h1>
          </div>


        </div>
      </div>

    </section>

    <section class="background-section separador-interno-50">
      <div class="section-title mb-4 text-start" style="margin-left: 10%;">
        <h2 style="font-size: 3rem; color: #002471; font-weight: bold;">A escolha ideal para</h2>
        <h3 style="font-size: 2rem; color: #002471; font-weight: bold;">empresa como a sua.</h3>
      </div>

      <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel"
        style="max-width: 500px; margin: 50px auto 0 10%; position: relative;">
        <div class="carousel-inner">
          <!-- Primeiro Slide -->
          <div class="carousel-item active" style="background-color: #002471; color: white; border-radius: 15px;">
            <div class="d-flex justify-content-center align-items-center"
              style="height: 250px; width: 100%; text-align: center; border-radius: 15px;">
              <div>
                <h5>Suporte humanizado:</h5>
                <p>Nosso time está disponível para resolver dúvidas em temp real e com pessoas reais.</p>
                <img src="./assets/icones/icones neos/bater-papo.png" alt="Imagem 4"
                  style="width: 50px; height: 50px; margin-right: 8px;"> <!-- Tamanho ajustado -->
                <span></span>
              </div>
            </div>
          </div>
          <!-- Segundo Slide -->
          <div class="carousel-item" style="background-color: #002471; color: white; border-radius: 15px;">
            <div class="d-flex justify-content-center align-items-center"
              style="height: 250px; width: 100%; text-align: center; border-radius: 15px;">
              <div>
                <h5>Treinamento:</h5>
                <p>Comece a usar em minutos, sem complicações.</p>
                <img src="./assets/icones/icones neos/cronometro.png" alt="Imagem 4"
                  style="width: 50px; height: 50px; margin-right: 8px;"> <!-- Tamanho ajustado -->
                <span></span>
              </div>
            </div>
          </div>
          <!-- Terceiro Slide -->
          <div class="carousel-item" style="background-color: #002471; color: white; border-radius: 15px;">
            <div class="d-flex justify-content-center align-items-center"
              style="height: 250px; width: 100%; text-align: center; border-radius: 15px;">
              <div>
                <h5>Software web:</h5>
                <p>Acesse de qualquer lugar com total segurança.</p>
                <img src="./assets/icones/icones neos/nuvem.png" alt="Imagem 4"
                  style="width: 50px; height: 50px; margin-right: 8px;"> <!-- Tamanho ajustado -->
                <span></span>
              </div>
            </div>
          </div>
          <!-- Quinto Slide -->

          <div class="carousel-item" style="background-color: #002471; color: white; border-radius: 15px;">
            <div class="d-flex justify-content-center align-items-center"
              style="height: 250px; width: 100%; text-align: center; border-radius: 15px;">
              <div>
                <h5>Custo-benefício incomparável:</h5>
                <p>Invista menos e obtenha mais resultados.</p>
                <img src="./assets/icones/icones neos/grafico.png" alt="Imagem 4"
                  style="width: 50px; height: 50px; margin-right: 8px;"> <!-- Tamanho ajustado -->
                <span></span>
              </div>
            </div>
          </div>

          <!-- sexto Slide -->
          <div class="carousel-item" style="background-color: #002471; color: white; border-radius: 15px;">
            <div class="d-flex justify-content-center align-items-center"
              style="height: 250px; width: 100%; text-align: center; border-radius: 15px;">
              <div>
                <h5>Design intuitivo:</h5>
                <p>Interface fácil para qualquer nível de usuário.</p>
                <img src="./assets/icones/icones neos/usabilidade.png" alt="Imagem 4"
                  style="width: 50px; height: 50px; margin-right: 8px;"> <!-- Tamanho ajustado -->
                <span></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Botões de navegação -->
        <button class="carousel-control-next next-button-custom" type="button"
          data-bs-target="#carouselExampleSlidesOnly" data-bs-slide="next">
          <span class="bi bi-chevron-right" aria-hidden="true"></span>
          <span class="visually-hidden">Próximo</span>
        </button>

      </div>

      <!-- Botão Teste Gratuitamente mais à direita -->
      <div class="mt-5 d-flex justify-content-start" style="margin-left: 15%;">
        <!-- Margem aumentada para mover à direita -->
        <a href="#" class="btn btn-orange px-3 py-1 fs-6">Teste gratuitamente</a>
      </div>
    </section>

    <section class="separador-interno-50 py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <h3 class="display-4"
              style="font-family: 'Helvetica Neue', sans-serif; color: #012B85; font-weight: bold; font-size: 2.5rem;">
              Veja por que empresas como estas escolhem o Easyren.
            </h3>
          </div>
          <div class="col-md-6 text-white p-4 rounded-5"
            style="font-family: 'Helvetica Neue', sans-serif; background-color: #012B85;">
            <h3 style="font-size: 1.6rem;">
              Há mais de 6 anos, ajudamos empresas como a sua a crescerem com segurança e agilidade. Nossas soluções são
              projetadas para simplificar a rotina e maximizar resultados.
            </h3>
          </div>
        </div>
      </div>

      <div style="background-image: linear-gradient(to bottom, #012B85  56%, white 30%);">
        <div style="background-image: linear-gradient(to bottom, white  58%,  #012B85 30%);">
          <div class="container" style="margin-top: 100px; ">
            <div id="customCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                <!-- Grupo 1 -->
                <div class="carousel-item active">
                  <div class="d-flex justify-content-center w-100">
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/grafico.png" alt="Ícone de gráfico estatístico"
                        class="img-fluid img-carousel">
                    </div>
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/cabide.png" alt="Ícone 2" class="img-fluid img-carousel">
                    </div>
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/cabide 2.png" alt="Ícone 3" class="img-fluid img-carousel">
                    </div>
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/cabide 2.png" alt="Ícone 4" class="img-fluid img-carousel">
                    </div>
                  </div>
                </div>
                <!-- Grupo 2 -->
                <div class="carousel-item">
                  <div class="d-flex justify-content-center w-100">
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/nota fiscal_.png" alt="Ícone 5"
                        class="img-fluid img-carousel">
                    </div>
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/pdv.png" alt="Ícone 6" class="img-fluid img-carousel">
                    </div>
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/procesos.png" alt="Ícone 7" class="img-fluid img-carousel">
                    </div>
                    <div class="icon-card">
                      <img src="./assets/icones/icones neos/cabide 2.png" alt="Ícone 8" class="img-fluid img-carousel">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="container" style="margin-top: 50px;">
          <div class="row">
            <!-- Coluna do carrossel (50% largura) -->
            <div class="col-md-6">
              <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <!-- Slide 1 (com 2 imagens lado a lado) -->
                  <div class="carousel-item active">
                    <div class="row">
                      <div class="col-6 card-item-video">
                        <iframe width="100%" height="555px" src="https://www.youtube.com/embed/NSfs0slr2hI"
                          frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                      </div>
                      <div class="col-6 card-item-video">
                        <iframe width="100%" height="555px" src="https://www.youtube.com/embed/BrSgVlmFvCk"
                          frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                      </div>
                    </div>
                  </div>
                  <!-- Slide 2 (com 2 imagens lado a lado) -->
                  <div class="carousel-item">
                    <div class="row">
                      <div class="col-6 card-item-video">
                        <iframe width="100%" height="555px" src="https://www.youtube.com/embed/v7ClxDD_w7w"
                          frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                      </div>
                      <div class="col-6 card-item-video">
                        <iframe width="100%" height="555px" src="https://www.youtube.com/embed/NSfs0slr2hI"
                          frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Controles do carrossel -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                  data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                  data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            </div>

            <div class="col-md-6 d-flex flex-column justify-content-center" style=" padding-left: 120px;">
              <h1 class="text-white" style="font-size: 32px;">Resultados comprovados</h1>
              <h1 class="text-white" style="font-size: 32px;">por nossos clientes</h1>
              <h2 style="margin-top: 20px; font-size: 26px; color: #002471;">Empresas de diversos segmentos já confiaram
                no Easyren. Veja como</h2>
              <div class="mt-5 d-flex justify-content-start" style="margin-left: 0;">
                <!-- Margem ajustada para alinhar à esquerda -->
                <a href="#" class="btn btn-orange px-3 py-1 fs-6">Teste gratuitamente</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="separador-interno-50 py-5" style="color: #002471;">
      <div style="background-image: linear-gradient(to bottom, white 13%, #F1F2F4 10%);">
        <div class="container">
          <div class="row align-items-center">
            <!-- Coluna de texto -->
            <div class="col-12 col-md-6" style="padding-top: 40px;">
              <p class="mt-5 mb-4" style="font-size: 1.0rem; font-weight: bold;">
                O Easyren tem uma interface intuitiva e funcional, projetada para lhe proporcionar uma visão geral do
                desempenho de seus negócios sempre que precisar. Ele permite acesso rápido às principais funcionalidades
                do sistema, ajudando na tomada de decisões estratégicas com base em informações precisas e atualizadas.
              </p>
              <h2 class="mt-5 mb-4" style="font-weight: bold; color: #002471;">
                É ideal para otimizar a gestão empresarial com praticidade e eficiência.
              </h2>
            </div>

            <!-- Coluna da imagem -->
            <div class="col-md-6">
              <img src="./assets/imagens/computador 2 1.png" alt="Computador" class="img-custom">
            </div>
          </div>

        </div>
        <div style="height: 40px;"></div>
      </div>
    </section>

    <section class="faq-section py-5">
      <div class="container">
        <div class="row">
          <!-- Coluna da esquerda -->
          <div class="col-md-4">
            <h3 style="color: #FFA500;">Quer saber mais?</h3>
            <h2 style="color: #002471; font-size: 2.5rem; font-weight: bold;">Um espaço para<br>tirar suas dúvidas.</h2>

            <button class="btn btn-secondary rounded-pill px-4 py-2 mt-4"
              style="background-color: #E8E8E8; color: #FFA500; border: none;">
              Mais dúvidas
            </button>
          </div>

          <!-- Coluna da direita -->
          <div class="col-md-8">
            <div class="accordion" id="faqAccordion">
              <!-- Item 1 -->
              <div class="accordion-item border-0 mb-3">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faq1">
                    O Easyren é fácil de usar para quem nunca teve contato com sistemas de gestão?
                  </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Sim, o Easyren foi desenvolvido pensando em usuários iniciantes.
                  </div>
                </div>
              </div>

              <!-- Item 2 -->
              <div class="accordion-item border-0 mb-3">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faq2">
                    O sistema funciona em dispositivos móveis?
                  </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Sim, o Easyren é totalmente responsivo e funciona em qualquer dispositivo.
                  </div>
                </div>
              </div>

              <!-- Item 3 -->
              <div class="accordion-item border-0 mb-3">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faq3">
                    O Easyren atende diferentes tipos de negócios?
                  </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Sim, nossa plataforma é versátil e atende diversos segmentos.
                  </div>
                </div>
              </div>

              <!-- Item 4 -->
              <div class="accordion-item border-0 mb-3">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faq4">
                    Preciso cadastrar um cartão de crédito para o teste gratuito?
                  </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Não, o teste gratuito não requer cartão de crédito.
                  </div>
                </div>
              </div>

              <!-- Item 5 -->
              <div class="accordion-item border-0 mb-3">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faq5">
                    O suporte é rápido e atende via WhatsApp ou apenas por e-mail?
                  </button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Oferecemos suporte via WhatsApp e e-mail para sua conveniência.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Scripts consolidados -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/imask"></script>

    <!-- Scripts customizados -->
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/js/functions.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/validacao.js?v1.0.0.1"></script>
    <script src="assets/js/main.js"></script>

    <!-- Consolidar todo JavaScript inline em um único bloco -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        // Máscara para telefone
        var telefoneInput = document.getElementById('telefone');
        var telefoneMask = IMask(telefoneInput, {
          mask: '(00) 00000-0000'
        });

        // Função toggle text
        window.toggleText = function (card) {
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

        // Configuração do carrossel customizado
        const carousel = document.querySelector('#customCarousel');
        if (carousel) {
          const items = carousel.querySelectorAll('.carousel-item');

          carousel.addEventListener('slide.bs.carousel', function (e) {
            const activeIndex = e.from;
            const nextIndex = e.to;
            items[activeIndex].classList.add(nextIndex > activeIndex ? 'starting-next' : 'starting-prev');
          });

          carousel.addEventListener('slid.bs.carousel', function () {
            items.forEach((item) => {
              item.classList.remove('starting-next', 'starting-prev');
            });
          });
        }
      });
    </script>

  </main>
</body>

</html>