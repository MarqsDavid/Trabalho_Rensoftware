<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyRen - Planos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicon.png">
    <link rel="apple-touch-icon" href="../assets/img/apple-touch-icon.png">
    <link rel="stylesheet" href="../assets/css/planos.css">
</head>
<style>
    .bg-custom-blue {
        background-color: #002687;
    }

    .text-orange {
        color: #FF8C00;
    }

    .btn-orange {
        background-color: #FF8C00;
        color: white;
        border-radius: 50px;
        padding: 15px 40px;
        font-size: 18px;
        margin: 20px 0;
        width: 100%;
        max-width: 250px;
        font-weight: 500;
        transition: background-color 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-orange:hover {
        background-color: #e67e00;
        color: white;
    }

    .card .btn-orange {
        display: block;
        margin: 20px auto;
    }

    .card {
        border-radius: 30px;
        padding: 35px;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        transform: translate(0, 0);
        /* Posição inicial */
    }

    .card:hover {
        transform: translate(10px, -10px);
        /* Move 10px para direita e 10px para cima */
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        /* Sombra mais pronunciada */
    }

    .card-destacado {
        background-color: #002471;
        color: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .card-title {
        color: #002687;
        font-size: 24px;
        margin-bottom: 30px;
    }

    .card-destacado .card-title {
        color: white;
    }

    .price-container {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
    }

    .price {
        display: flex;
        align-items: baseline;
        font-weight: bold;
        font-family: Arial, sans-serif;
        position: relative;
    }

    .price .currency {
        font-size: 1.2rem;
        color: #002687;
        margin-right: 2px;
        position: relative;
        z-index: 2;
    }

    .card-destacado .price .currency {
        color: white;
    }

    .price .amount {
        font-size: 4rem;
        line-height: 1;
        color: #002687;
        position: relative;
        z-index: 2;
    }

    .card-destacado .price .amount {
        color: white;
    }

    .price .decimals {
        font-size: 1.2rem;
        margin-left: 2px;
        color: #002687;
        position: relative;
        z-index: 2;
    }

    .card-destacado .price .decimals {
        color: white;
    }

    .price::before {
        content: '';
        position: absolute;
        width: 50px;
        height: 50px;
        background-color: #FF8C00;
        border-radius: 50%;
        left: -1px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 1;
    }

    .price-suffix {
        font-size: 0.9rem;
        color: #002687;
        margin-left: 5px;
        display: block;
        text-align: center;
    }

    .card-destacado .price-suffix {
        color: rgba(255, 255, 255, 0.8);
    }

    .description {
        color: #002687;
        font-size: 14px;
        margin: 20px 0;
    }

    .card-destacado .description {
        color: white;
    }

    .resources-title {
        color: #002687;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .card-destacado .resources-title {
        color: white;
    }

    .resources-list {
        text-align: left;
        color: #002687;
        list-style: none;
        padding: 0;
    }

    .card-destacado .resources-list {
        color: white;
    }

    .mais-vendidos {
        color: #FF8C00;
        font-size: 20px;
        font-weight: bold;
        margin-top: 30px;
        text-align: center;
    }

    .navbar {
        padding: 15px 0;
    }

    .navbar-brand img {
        height: 45px;
    }

    .nav-link {
        font-size: 16px;
        margin: 0 20px;
        font-weight: 500;
    }

    .btn-orange {
        background-color: #FF8C00;
        color: white;
        border-radius: 30px;
        padding: 8px 25px;
        font-size: 16px;
        border: none;
    }

    .header-section {
        padding: 60px 0;
        text-align: center;
    }

    .header-title {
        font-size: 64px;
        color: #002687;
        font-weight: bold;
        margin-bottom: 0;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }

    .header-subtitle {
        font-size: 64px;
        color: #FF8C00;
        font-weight: bold;
        margin-bottom: 30px;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }

    .header-description {
        font-size: 28px;
        color: #002687;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }

    body {

        min-height: 100vh;
    }

    .planos-section {
        position: relative;
        padding-bottom: 60px;
        margin-top: -40px;
    }

    .container.pb-5 {
        padding-bottom: 3rem !important;
    }

    .card {
        border-radius: 30px;
        padding: 35px;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background-color: #f1f2f4;
    }

    .card-destacado {
        background-color: #002471;
        color: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .list-unstyled {
        color: #002687;
    }

    .card-destacado .list-unstyled,
    .card-destacado .mb-2 {
        color: white;
    }

    .fw-bold {
        color: #002687;
    }

    .card-destacado .fw-bold {
        color: white;
    }

    #custom-hero {
        background-color: #002E88;
        padding: 60px 60px !important;
        min-height: 280px;
        display: flex;
        align-items: center;
        border-radius: 24px !important;
    }

    #custom-hero .text-orange {
        color: #FF8A00;
    }

    #custom-hero .rounded-4 {
        border-radius: 24px !important;
    }

    #custom-hero .hero-text {
        font-size: 3.2rem;
        line-height: 1.2;
        font-weight: 600;
        font-family: 'Segoe UI', Arial, sans-serif;
        margin: 0;
    }

    .custom-hero-bg {
        background-color: #002E88;
        padding: 40px;
        border-radius: 32px !important;
        height: 305px;
    }

    @media (max-width: 1280px) and (min-width: 1024px) {
        .custom-hero-bg {
            height: 260px;
        }
    }

    .hero-text {
        font-size: 2.5rem;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .accordion-item {
        border: 2px solid #E8E8E8;
        /* Borda dos itens do acordeão */
        border-radius: 30px;
        /* Arredondamento dos cantos */
        overflow: hidden;
        /* Esconde o conteúdo que ultrapassa os limites */
    }

    .accordion-header {
        /* Estilo do cabeçalho do acordeão */
    }

    .accordion-button {
        border-radius: 30px;
        /* Arredondamento dos botões */
        box-shadow: none !important;
        /* Remove a sombra padrão */
    }

    .accordion-body {
        border-radius: 0 0 15px 15px;
        /* Arredondamento do fundo do corpo do acordeão */
        color: #002471;
        /* Cor do texto */
    }

    /* Estilo para o botão "Mais dúvidas" */
    #botao-mais-duvidas {
        background-color: #e28f1c;
        /* Cor de fundo */
        color: white;
        /* Cor do texto */
        transition: all 0.3s ease;
        /* Transição suave */
    }

    .offcanvas {
        max-width: 300px;
    }

    .offcanvas-title {
        color: #002471;
        font-weight: bold;
    }

    .offcanvas .nav-link {
        padding: 0.5rem 1rem;
        color: #002471;
    }

    .offcanvas .nav-link:hover {
        background-color: #f8f9fa;
    }

    .offcanvas .btn-primary {
        background-color: #002471;
        border: none;
    }

    .offcanvas .btn-primary:hover {
        background-color: #001d5a;
    }

    .navbar-nav .nav-item .nav-link {
        font-size: 1.5rem;
        /* Tamanho da fonte dos links */
        color: #002471;
        /* Cor do texto dos links */
    }

    .btn-close {
        /* Estilo do botão de fechar */
        color: white;
        /* Cor do ícone de fechar */
    }

    .accordion-button:hover {
        background-color: #d3d3d3 !important;
        color: #001d5a !important;
    }

    #btn-hover:hover {
        background-color: white !important;
        color: #e28f1c !important;
    }

    .accordion-button.active {
        background-color: #d3d3d3 !important;
        /* Cor de fundo cinza */
        color: #002471 !important;
        /* Cor do texto */
    }

    .accordion-button::after {
        display: none;
        /* Oculta a seta padrão */
    }

    .bg-categorias {
        background: url(../assets/imagens/elipse.png);
        background-repeat: no-repeat;
        background-position: right 200px top -250px;
        background-size: 20%;
    }

    @media (max-width: 991px) {
        footer .col-12 img {
            margin-left: 0 !important;
            margin-bottom: 2rem;
        }

        footer h2 {
            font-size: 2.2rem !important;
            text-align: center;
        }

        footer .btn {
            display: block;
            margin: 0 auto;
            max-width: 300px;
        }
    }
</style>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-custom-blue navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <img src="../assets/img/logo-easy.png" alt="EasyRen" height="40">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-none d-lg-flex align-items-center">
                <a href="../index.php" class="nav-link text-white me-5" style="font-size: 1.5rem; font-family: 'Montserrat', sans-serif;">Inicio</a>
                <a href="https://web.whatsapp.com/send?phone=556384121040&text=Olá, estou entrando em contato pelo site" class="nav-link text-white me-5" target="_blank" style="font-size: 1.5rem; font-family: 'Montserrat', sans-serif;">Contato</a>
                <a id="btn-hover" href="https://app.easyren.com.br/Autenticacao/IdentificaEmpresa" target="_blank" class="btn btn-orange" style="font-size: 18px; font-family: 'Montserrat', sans-serif; font-weight: bold;">Entrar</a>
            </div>
        </div>
    </nav>

    <!-- Sidebar para mobile -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="sidebarLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="../index.php" style="font-size: 1.5rem;">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://api.whatsapp.com/send?phone=556384121040&text=Olá, estou entrando em contato pelo site" target="blank" style="font-size: 1.5rem;">Contato</a>
                </li>
                <li class="nav-item mt-3">
                    <a href="https://app.easyren.com.br/Autenticacao/IdentificaEmpresa" target="_blank"
                        class="btn btn-primary w-100">Entrar</a>
                </li>
            </ul>
        </div>
    </div>


    <!-- Header -->
    <div class="bg-categorias header-section">
        <div class="container">
            <h1 class="header-title" style="font-size: 3.3rem; color: #002471; font-weight: bold; margin-top: -10px;"><strong>Impulsione seu negócio</strong></h1>
            <h1 class="header-subtitle"><strong>com a escolha certa!</strong></h1>
            <p class="header-description" style="font-size: 1.5rem; margin-top: -15px;">Teste 15 dias grátis sem informar dados de pagamento.</p>
        </div>
    </div>

    <!-- Planos -->
    <div style="background-image: linear-gradient(to bottom, white  50%,  #012B85 40%);">
        <div class="planos-section">
            <div class="container pb-5">
                <div class="row justify-content-center g-4">
                    <!-- Plano Gestão -->
                    <div class="col-md-4">
                        <div class="card h-100">
                            <h3 class="card-title text-center">EasyRen Gestão</h3>
                            <div class="price-container">
                                <div class="price">
                                    <span class="currency">R$</span>
                                    <span class="amount"><strong>107</strong></span>
                                    <span class="decimals"><strong>,88</strong></span>
                                </div>
                                <div class="price-suffix">por mês</div>
                            </div>
                            <p class="description">Perfeito para seu negócio que está começando agora</p>
                            <a href="#" id="btn-hover" class="btn btn-orange">Comece grátis</a>

                            <h6 class="fw-bold mb-3">Recursos ilimitados</h6>
                            <ul class="list-unstyled text-start">
                                <li>• Emissão de Documentos Fiscais</li>
                                <li>• Cadastro de Clientes</li>
                                <li>• Cadastro de Produtos</li>
                                <li>• Módulo Financeiro</li>
                                <li>• Módulo Gestão</li>
                                <li>• Módulo Fiscal</li>
                                <li>• Módulo Compras</li>
                                <li>• Loja Virtual</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Plano Manifestação -->
                    <div class="col-md-4">
                        <div class="card h-100 card-destacado">
                            <h3 class="card-title text-center">EasyRen Manifestação</h3>
                            <div class="price-container">
                                <div class="price">
                                    <span class="currency">R$</span>
                                    <span class="amount"><strong>190</strong></span>
                                    <span class="decimals"><strong>,80</strong></span>
                                </div>
                                <div class="price-suffix">por mês</div>
                            </div>
                            <p class="description">Perfeito para seu negócio que está começando agora</p>
                            <a href="#" id="btn-hover" class="btn btn-orange">Comece grátis</a>

                            <h6 class="fw-bold mb-3">Recursos ilimitados</h6>
                            <p class="mb-2">Tudo do plano gestão +</p>
                            <ul class="list-unstyled text-start">
                                <li>• Cotação Online</li>
                                <li>• Manifestação de Destinatário - MD-e</li>
                            </ul>
                            <div class="mt-4">
                                <div class="mais-vendidos">
                                    Mais vendidos
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Plano Fiscal -->
                    <div class="col-md-4">
                        <div class="card h-100">
                            <h3 class="card-title text-center">EasyRen Fiscal</h3>
                            <div class="price-container">
                                <div class="price">
                                    <span class="currency">R$</span>
                                    <span class="amount"><strong>299</strong></span>
                                    <span class="decimals"><strong>,84</strong></span>
                                </div>
                                <div class="price-suffix">por mês</div>
                            </div>
                            <p class="description">Perfeito para seu negócio que está começando agora</p>
                            <a href="#" id="btn-hover" class="btn btn-orange">Comece grátis</a>

                            <h6 class="fw-bold mb-3">Recursos ilimitados</h6>
                            <p class="mb-2" style="color: #002687;">Tudo do plano Manifestação +</p>
                            <ul class="list-unstyled text-start">
                                <li>• PDV MOBILE</li>
                                <li>• Módulo SPED</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="hero-section" class="container section-spacing mt-5">
        <div class="row align-items-center justify-content-center g-4">
            <div class="col-12 col-md-7">
                <div class="custom-hero-bg text-white rounded-4 py-3 py-md-5 d-flex align-items-center">
                    <h1 class="hero-text ps-3 ps-md-5" style="font-size: clamp(1.8rem, 4vw, 2.7rem);">
                        Mais que um sistema,<br>
                        um <span class="text-orange">investimento estratégico</span><br>
                        para o seu negócio.
                    </h1>
                </div>
            </div>
            <div class="col-md-5">
                <img src="../assets/imagens/pessoa01a.jpg" class="img-fluid rounded-5" alt="Descrição">
            </div>
        </div>
    </section>

    <!-- Seção de Imagens -->
    <section id="image-section" class="container section-spacing mt-2">
        <div class="row justify-content-center g-4">
            <div class="col-12 col-md-5">
                <img src="../assets/imagens/pessoa02a.png" class="img-fluid rounded-5" alt="Descrição">
            </div>
            <div class="col-12 col-md-7">
                <div class="custom-hero-bg text-white rounded-4 mt-1 py-3 py-md-5 d-flex align-items-center">
                    <h2 class="hero-text ps-3 ps-md-5" style="font-size: clamp(1.8rem, 4vw, 2.7rem);">
                        Gestão sem complicação:<br>
                        <span class="text-orange">mais tempo, mais lucro!</span><br>

                    </h2>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials py-5">
        <div class="container">
            <!-- Título da seção -->
            <div class="text-center mb-5" style="font-family: 'HelveticaLight';">
                <h2 class="display-5 fw-bold mt-5 mb-5" style="color: #002687;">
                    Clientes de segmentos diversos já obtiveram<br>
                    resultados comprovados com o Easyren. <span style="color: #FF8C00;">Confira o<br>
                        que eles dizem.</span>
                </h2>
            </div>

            <!-- Cards de depoimentos -->
            <div class="row justify-content-center g-4 mb-5 mt-5">
                <!-- Depoimento 1 -->
                <div class="col-md-6">
                    <div class="card h-100" style="background-color: #002687; border-radius: 25px; border: none; transform: none !important; padding: 5px;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <img src="../assets/imagens/depoimento 1 1.png" alt="Karina Alencar"
                                    class="rounded-circle me-3" style="width: 160px; height: 160px; object-fit: cover;">
                                <div class="text-white" style="font-family: 'HelveticaLight'; font-size: 1.8rem; line-height: 1;">
                                    <h5 class="mb-1">Karina Alencar - sócia</h5>
                                    <p class="mb-0">proprietária Mary Makes<br>Araguaina-TO</p>
                                </div>
                            </div>
                            <p class="card-text text-white fs-5" style="font-family: 'HelveticaLight';">
                                "Tem superado as nossas expectativas desde a parte do financeiro quanto à parte de vendas, em todos esses aspectos a gente tem se surpreendido e a gente fica muito feliz."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Depoimento 2 -->
                <div class="col-md-6">
                    <div class="card h-100" style="background-color: #002687; border-radius: 25px; border: none; transform: none !important; padding: 5px;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <img src="../assets/imagens/depoimento 2 1.png" alt="Jaqueline"
                                    class="rounded-circle me-3" style="width: 170px; height: 170px; object-fit: cover;">
                                <div class="text-white" style="font-family: 'HelveticaLight'; font-size: 1.8rem; line-height: 1;">
                                    <h5 class="mb-1">Jaqueline - proprietária</h5>
                                    <p class="mb-0">MB Latas Araguaina-TO</p>
                                </div>
                            </div>
                            <p class="card-text text-white fs-5" style="font-family: 'HelveticaLight';">
                                "Estou muito satisfeita com o Easyren! Por ser online. Consigo acessar em qualquer horário. Às vezes, chego em casa sem ter tido tempo de conferir as coisas, mas posso acessar tudo de lá e verificar o caixa certinho."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section py-5">
        <div class="container">
            <div class="row">
                <!-- Coluna da esquerda -->
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <h3 style="color: #FFA500;">Quer saber mais?</h3>
                    <h2 style="color: #002471; font-size: 2.5rem;">Um espaço para<br>tirar suas
                        dúvidas.</h2>

                    <button id="btn-hover" onclick="window.location.href='../pages/sobre-sistema.php'" id="botao-mais-duvidas" class="btn rounded-pill px-5 py-3 mt-4 fs-5" style="background-color: #e28f1c; color: white; transition: all 0.3s ease;">
                        Mais dúvidas
                    </button>
                </div>


                <!-- Coluna da direita -->
                <div class="col-12 col-md-8">
                    <div class="accordion" id="faqAccordion" style="max-width: px; margin: auto;">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-white d-flex justify-content-between" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; padding: 1rem; font-size: 1.1rem;">
                                    <span>O Easyren é fácil de usar para quem nunca teve contato com sistemas de gestão?</span>
                                    <span class="ms-2 toggle-icon" style="font-size: 1.5rem; margin-left: auto; line-height: 1;">&#43;</span>
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="border-radius: 0 0 15px 15px; color: #002471; font-size: 1rem;">
                                    Sim, o Easyren foi desenvolvido para ser intuitivo e simples, ideal para quem está começando.
                                </div>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-white d-flex justify-content-between" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq2"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; padding: 1rem; font-size: 1.1rem;">
                                    <span>Preciso de treinamento para começar a usar o Easyren?</span>
                                    <span class="ms-2 toggle-icon" style="font-size: 1.5rem; margin-left: auto; line-height: 1;">&#43;</span>
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="color: #002471; font-size: 1rem;">
                                    Oferecemos treinamento completo, através do qual você já começa a operar seu sistema no primeiro dia de uso.
                                </div>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-white d-flex justify-content-between" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq3"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; padding: 1rem; font-size: 1.1rem;">
                                    <span>O sistema funciona em dispositivos móveis?</span>
                                    <span class="ms-2 toggle-icon" style="font-size: 1.5rem; margin-left: auto; line-height: 1;">&#43;</span>
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="color: #002471; font-size: 1rem;">
                                    Sim, O Easyren pode ser usado em notebooks e tablets. Basta estar conectado à internet.
                                </div>
                            </div>
                        </div>

                        <!-- Item 4 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-white d-flex justify-content-between" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq4"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; padding: 1rem; font-size: 1.1rem;">
                                    <span>Posso acessar o Easyren de qualquer lugar?</span>
                                    <span class="ms-2 toggle-icon" style="font-size: 1.5rem; margin-left: auto; line-height: 1;">&#43;</span>
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="color: #002471; font-size: 1rem;">
                                    Sim, o Easyren é 100% web, permitindo acesso a qualquer hora e de qualquer lugar.
                                </div>
                            </div>
                        </div>

                        <!-- Item 5 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #E8E8E8; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-white d-flex justify-content-between" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq5"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; padding: 1rem; font-size: 1.1rem;">
                                    <span>O Easyren é seguro para armazenar os dados da minha empresa?</span>
                                    <span class="ms-2 toggle-icon" style="font-size: 1.5rem; margin-left: auto; line-height: 1;">&#43;</span>
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="color: #002471; font-size: 1rem;">
                                    Sim, seus dados são armazenados em nuvem com toda a segurança para não violação dos dados, ao contrário de um sistema desktop onde os dados são armazenados na própria máquina.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="py-5" style="background-image: linear-gradient(to bottom, white  28%,  #012B85 10%);">
        <div class="container">
            <div class="row align-items-center">
                <!-- Coluna da esquerda com a imagem -->
                <div class="col-12 col-lg-5">
                    <img src="../assets/imagens/personas easyren 1.png" alt="Especialistas" class="img-fluid"
                        style="max-width: 120%; margin-left: -80px; margin-bottom: -50px;">
                </div>

                <!-- Coluna da direita com o texto -->
                <div class="col-12 col-lg-7 text-white text-lg-start ps-lg-5 mt-5 pt-5">
                    <h2 style="font-size: 2.2rem; line-height: 1.2; font-weight: 600; margin-bottom: 2rem; font-family: 'HelveticaLight';" class="mt-5 pt-4 ms-5">
                        Ainda tem dúvida sobre como o<br>
                        Easyren pode ajudar a organizar<br>
                        a gestão da sua empresa?
                    </h2>
                    <a id="btn-hover" href="https://api.whatsapp.com/send?phone=556384121040&text=Olá, estou entrando em contato pelo site"
                        class="btn btn-lg px-4 py-2 rounded-pill fw-bold mb-5 ms-5"
                        target="_blank"
                        style="background-color: #FF8A00; 
                              border: none;
                              color: white;
                              font-size: 1.25rem;
                              transition: all 0.3s ease;">
                        Fale com especialista
                    </a>
                </div>
            </div>
        </div>
    </footer>


    <script src="../assets/js/planos.js"></script>
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>