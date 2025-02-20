<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyRen - Planos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            padding: 40px;
            border: none;
            background-color: #f8f9fa;
        }

        .card-destacado {
            background-color: #002687;
            color: white;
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
            width: 60px;
            height: 60px;
            background-color: #FF8C00;
            border-radius: 50%;
            left: -15px;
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
            padding: 25px 0;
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
            padding: 12px 35px;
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
            background: linear-gradient(to bottom, white 60%, #002687 60%);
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
        }

        .card-destacado {
            background-color: #002687;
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
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-custom-blue navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logo-easy.png" alt="EasyRen" height="40">
            </a>
            <div class="d-flex align-items-center">
                <a href="#" class="nav-link text-white me-3">Planos</a>
                <a href="#" class="nav-link text-white me-3">Contato</a>
                <a href="#" class="btn btn-orange">Entrar</a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="header-section">
        <div class="container">
            <h1 class="header-title">Impulsione seu negócio</h1>
            <h1 class="header-subtitle">com a escolha certa!</h1>
            <p class="header-description">Teste 15 dias grátis sem informar dados de pagamento.</p>
        </div>
    </div>

    <!-- Planos -->
    <div class="planos-section">
        <div class="container pb-5">
            <div class="row justify-content-center g-4">
                <!-- Plano Gestão -->
                <div class="col-md-4">
                    <div class="card h-100">
                        <h3 class="card-title">EasyRen Gestão</h3>
                        <div class="price-container">
                            <div class="price">
                                <span class="currency">R$</span>
                                <span class="amount"><strong>107</strong></span>
                                <span class="decimals"><strong>,88</strong></span>
                            </div>
                            <div class="price-suffix">por mês</div>
                        </div>
                        <p class="description">Perfeito para seu negócio que está começando agora</p>
                        <a href="#" class="btn btn-orange">Comece grátis</a>

                        <h6 class="fw-bold mb-3">Recursos ilimitados</h6>
                        <ul class="list-unstyled text-start">
                            <li>• Emissão de Documentos Fiscais</li>
                            <li>• Cadastro de Clientes</li>
                            <li>• Cadastro de Produtos</li>
                            <li>• Módulo Financeiro</li>
                            <li>• Módulo Gestão</li>
                            <li>• Módulo Fiscal</li>
                            <li>• Loja Virtual</li>
                            <li>• Módulo Compras</li>
                        </ul>
                    </div>
                </div>

                <!-- Plano Manifestação -->
                <div class="col-md-4">
                    <div class="card h-100 card-destacado">
                        <h3 class="card-title">EasyRen Manifestação</h3>
                        <div class="price-container">
                            <div class="price">
                                <span class="currency">R$</span>
                                <span class="amount"><strong>190</strong></span>
                                <span class="decimals"><strong>,80</strong></span>
                            </div>
                            <div class="price-suffix">por mês</div>
                        </div>
                        <p class="description">Perfeito para seu negócio que está começando agora</p>
                        <a href="#" class="btn btn-orange">Comece grátis</a>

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
                        <h3 class="card-title">EasyRen Fiscal</h3>
                        <div class="price-container">
                            <div class="price">
                                <span class="currency">R$</span>
                                <span class="amount"><strong>299</strong></span>
                                <span class="decimals"><strong>,84</strong></span>
                            </div>
                            <div class="price-suffix">por mês</div>
                        </div>
                        <p class="description">Perfeito para seu negócio que está começando agora</p>
                        <a href="#" class="btn btn-orange">Comece grátis</a>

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

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>