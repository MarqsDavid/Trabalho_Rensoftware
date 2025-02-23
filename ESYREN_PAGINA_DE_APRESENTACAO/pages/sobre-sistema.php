<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easyren</title>
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicon.png">
    <link rel="apple-touch-icon" href="../assets/img/apple-touch-icon.png">
    <!-- Bootstrap 5 CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
   
    <style>
        .sidebar {
            background-color: #002B7F;
            min-height: 90vh;
            padding: 2rem;
            color: white;
            border-radius: 40px 0 0 40px;
        }

        .sidebar-btn {
            width: 100%;
            text-align: center;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: none;
            border-radius: 25px;
            color: white;
            background-color: #032060;
            transition: background-color 0.3s;
        }

        #page {
            width: 100%;
            text-align: center;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border: none;
            border-radius: 25px;
            color: #032060;
            background-color: #f2f2f2;
            transition: background-color 0.3s;

        }

        #page:hover {
            background-color: #032060;
            color: #FF8C00;
        }

        .sidebar-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }


        .orange-text {
            color: #FF8C00;
        }

        .search-box {
            background-color: #d9d9d9;
            border-radius: 25px;
            padding: 0.5rem 1rem;
            position: relative;
        }

        .search-box input {
            padding-right: 40px;
            /* Espaço para o ícone */
        }

        .search-icon {
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            color: #002471;
        }

        .sidebar-btn:hover {
            background-color: #032060;
            color: #FF8C00;
        }

        .voltar-btn {
            background-color: #FF8C00;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 0.5rem 2rem;
            margin-top: 2rem;
        }

        .voltar-btn:hover {
            background-color: white;
            color: #FF8C00;
        }

        /* Estilos do Accordion FAQ */
        .accordion-button:hover {
            background-color: #d3d3d3 !important;
        }

        .accordion-button:not(.collapsed),
        .accordion-button:not(.collapsed)+.accordion-collapse {
            background-color: #d3d3d3 !important;
        }

        .accordion-button {
            font-size: 1rem;
            padding: 15px;
            border-radius: 30px;
            box-shadow: none !important;
            color: #002471 !important;
        }

        .accordion-item {
            border: 2px solid #D0D0D0;
            border-radius: 30px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .accordion-item:has(.accordion-button:not(.collapsed)) {
            background-color: #d3d3d3 !important;
        }

        .accordion-body {
            border-radius: 0 0 15px 15px;
            color: #002471 !important;
        }

        /* Ajustes responsivos para dispositivos móveis */
        @media (max-width: 767px) {
            .accordion-button {
                font-size: 1rem;
                padding: 15px;
            }
        }

        /* Personalização do ícone do accordion */
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23002471' viewBox='0 0 16 16'%3E%3Cpath d='M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z'/%3E%3C/svg%3E");
            transition: transform .2s ease-in-out;
        }

        .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23002471' viewBox='0 0 16 16'%3E%3Cpath d='M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            transform: rotate(0deg);
        }

        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: white;
            border-radius: 15px;
            margin-top: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            max-height: 300px;
            overflow-y: auto;
        }

        .search-result-item {
            padding: 10px 15px;
            cursor: pointer;
            color: #002471;
            border-bottom: 1px solid #f0f0f0;
        }

        .search-result-item:hover {
            background-color: #f8f9fa;
        }

        .search-result-item .result-title {
            font-weight: bold;
            margin-bottom: 3px;
        }

        .search-result-item .result-section {
            font-size: 0.8em;
            color: #6c757d;
        }

        #botao-home {

            background: #e28f1c;
            color: #fff;
            border-radius: 50px;
            padding: 8px 25px;
            white-space: nowrap;
            transition: 0.3s;
            font-size: 18px;
            display: inline-block;
            font-family: "Montserrat", sans-serif;
            font-weight: bold;
            width: auto;
            box-sizing: border-box;
        }

        #botao-home:hover {
            background: #fff;
            color: #e28f1c;
        }

        .config-input {
            border-color: #c7c7c7;
            font-size: 15px;
            display: initial !important;
            padding: 18px;
        }

        .main-btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            border: 1px solid #0072d6;
            padding: 0 40px;
            font-size: 15px;
            line-height: 48px;
            border-radius: 50px;
            color: #fff;
            cursor: pointer;
            z-index: 5;
            -webkit-transition: all 0.3s ease-out 0s;
            -moz-transition: all 0.3s ease-out 0s;
            -ms-transition: all 0.3s ease-out 0s;
            -o-transition: all 0.3s ease-out 0s;
            transition: all 0.3s ease-out 0s;
            -webkit-box-shadow: 0px 5px 8px 0px rgb(28 85 224 / 55%);
            -moz-box-shadow: 0px 5px 8px 0px rgba(28, 85, 224, 0.55);
            box-shadow: 0px 5px 8px 0px rgb(28 85 224 / 55%);
            background-color: #0072d6;
            text-transform: uppercase;
        }

        /* Estilos específicos para dispositivos móveis */
        @media (max-width: 768px) {

            /* Ajustes da sidebar */
            .sidebar {
                min-height: auto;
                border-radius: 20px;
                padding: 1rem;
                margin: 0.5rem;
                background-color: #002B7F;
            }

            .sidebar h2 {
                font-size: 1.3rem;
                text-align: center;
                margin: 0.5rem 0;
            }

            /* Botões da sidebar */
            .sidebar-btn {
                width: 100%;
                padding: 0.8rem;
                margin: 0.4rem 0;
                font-size: 0.9rem;
                border-radius: 15px;
                background-color: rgba(255, 255, 255, 0.1);
            }

            /* Área de conteúdo principal */
            .content-wrapper {
                padding: 1rem !important;
                margin: 0.5rem;
                border-radius: 20px;
            }

            /* Barra de pesquisa */
            .search-box {
                margin: 0.5rem 0 1rem 0;
            }

            .search-box input {
                font-size: 0.9rem;
                padding: 0.7rem;
            }

            /* Accordion items */
            .accordion-item {
                margin-bottom: 0.8rem;
                border-radius: 15px !important;
            }

            .accordion-button {
                padding: 0.8rem;
                font-size: 0.9rem;
                border-radius: 15px !important;
            }

            .accordion-body {
                padding: 0.8rem;
                font-size: 0.85rem;
                line-height: 1.4;
            }

            /* Botão CTA */
            #botao-home {
                width: 100%;
                margin: 1rem 0;
                padding: 0.8rem;
                font-size: 0.9rem;
                border-radius: 15px;
            }

            /* Ajustes de espaçamento */
            .mb-5 {
                margin-bottom: 1.5rem !important;
            }

            .mt-5 {
                margin-top: 1.5rem !important;
            }

            /* Container principal */
            .container-fluid {
                padding: 0.5rem;
            }

            /* Grid system */
            .row {
                margin: 0;
            }

            .col-12 {
                padding: 0.5rem;
            }

            /* Botão voltar */
            .voltar-btn {
                width: 100%;
                margin: 0.5rem 0;
                padding: 0.7rem;
                font-size: 0.9rem;
                border-radius: 15px;
            }

            /* Resultados da pesquisa */
            .search-results {
                max-height: 250px;
                border-radius: 15px;
            }

            .search-result-item {
                padding: 0.8rem;
                font-size: 0.85rem;
            }

            /* Animação suave ao trocar de seção */
            .content-section {
                animation: fadeIn 0.2s ease-out;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(5px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        }
    </style>
</head>

<body>
    <?php include "../assets/modal/modal-cadastro.html"; ?>
    <?php include "../assets/modal/modal-termos-uso.html"; ?>
    <?php include "../assets/modal/modal-token.html"; ?>
    <div class="container mt-5 mb-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <div class="text-start" style="text-align: left; padding-left: 1.5rem;">
                    <h2 class="mt-5">Um espaço</h2>
                    <h2>para <span class="orange-text">tirar suas</span></h2>
                    <h2 class="mb-5"><span class="orange-text">dúvidas.</span></h2>
                </div>

                <button data-section="sobre-sistema" class="sidebar-btn" id="page">Sobre o Sistema</button>
                <button data-section="funcionalidades" class="sidebar-btn">Funcionalidades</button>
                <button data-section="customizacao-suporte" class="sidebar-btn">Customização e Suporte</button>
                <button data-section="custo-pagamento" class="sidebar-btn">Custo e Pagamento</button>
                <button data-section="diferenciais" class="sidebar-btn">Diferenciais</button>
                <button data-section="integracoes-expansao" class="sidebar-btn">Integrações e Expansão</button>
                <div onclick="window.history.back()" class="d-flex justify-content-center" style="cursor: pointer;">
                    <button class="voltar-btn">Voltar</button>
                </div>
            </div>
            <!-- Main Content -->
            <div class="col-md-9 p-5" style="background-color: #f2f2f2; border-radius: 0 40px 40px 0; ">
                <!-- Search Box -->
                <div class="search-box mb-5">
                    <div class="position-relative">
                        <input type="text" class="form-control border-0 bg-transparent" id="searchInput"
                            placeholder="Pesquisar...">
                        <i class="bi bi-search search-icon"></i>
                        <div id="searchResults" class="search-results" style="display: none;"></div>
                    </div>
                </div>

                <!-- Seções de conteúdo -->
                <div id="sobre-sistema" class="content-section">
                    <!-- FAQ Accordion -->
                    <div class="accordion" id="faqAccordion">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    O Easyren é fácil de usar para quem nunca teve contato com sistemas de gestão?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Sim, o Easyren foi desenvolvido para ser intuitivo e simples, ideal para quem está
                                    começando..
                                </div>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    Preciso de treinamento para começar a usar o Easyren?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Oferecemos treinamento completo, através do qual você já começa a operar seu sistema
                                    no primeiro dia de uso
                                </div>
                            </div>
                        </div>


                        <!-- Item 3 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    O sistema funciona em dispositivos móveis?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Sim, O Easyren pode ser usado em notebooks e tablets. Basta estar conectado à
                                    internet.
                                </div>
                            </div>
                        </div>


                        <!-- Item 4 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    Posso acessar o Easyren de qualquer lugar?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Sim, o Easyren é 100% web, permitindo acesso a qualquer hora e de qualquer lugar.
                                </div>
                            </div>
                        </div>


                        <!-- Item 5 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq5"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    O Easyren é seguro para armazenar os dados da minha empresa?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Sim, seus dados são armazenados em nuvem com toda a segurança para não violação dos
                                    dados, ao contrário de um sistema desktop onde os dados são armazenados na própria
                                    máquina.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center" style="padding-top: 190px;">
                        <a href="#" id="botao-home" class="scrollto btn btn-lg btn-light" data-bs-toggle="modal"
                            data-bs-target="#formularioModal">
                            Explore o Easyren gratuitamente
                        </a>
                    </div>


                </div>

                <div id="funcionalidades" class="content-section" style="display: none;">
                    <div class="accordion" id="funcionalidadesAccordion">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#func1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    O Easyren é seguro para armazenar os dados da minha empresa?
                                </button>
                            </h2>
                            <div id="func1" class="accordion-collapse collapse"
                                data-bs-parent="#funcionalidadesAccordion">
                                <div class="accordion-body">
                                    Sim, seus dados são armazenados em nuvem com toda a segurança para não violação dos
                                    dados, ao contrário de um sistema desktop onde os dados são armazenados na própria
                                    máquina.
                                </div>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#func2"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    Quais funcionalidades o Easyren oferece para controle financeiro?
                                </button>
                            </h2>
                            <div id="func2" class="accordion-collapse collapse"
                                data-bs-parent="#funcionalidadesAccordion">
                                <div class="accordion-body">
                                    O Easyren oferece gestão de contas a pagar e receber, conciliação bancária, emissão
                                    de boletos e relatórios financeiros.
                                </div>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#func3"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    O Easyren emite nota fiscal?
                                </button>
                            </h2>
                            <div id="func3" class="accordion-collapse collapse"
                                data-bs-parent="#funcionalidadesAccordion">
                                <div class="accordion-body">
                                    Sim, o Easyren emite nota fiscal eletrônica (NFC e NFe) com facilidade.
                                </div>
                            </div>
                        </div>


                        <!-- Item 4 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#func4"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    O sistema ajuda no controle de estoque e remarcação de preços?

                                </button>
                            </h2>
                            <div id="func4" class="accordion-collapse collapse"
                                data-bs-parent="#funcionalidadesAccordion">
                                <div class="accordion-body">
                                    Sim, você pode controlar entradas e saídas de produtos, realizar remarcações e
                                    ajustar preços de forma simples e rápida.

                                </div>
                            </div>
                        </div>
                        <!-- Item 5 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#func5"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    Posso acompanhar o desempenho das vendas sempre que precisar?
                                </button>
                            </h2>
                            <div id="func5" class="accordion-collapse collapse"
                                data-bs-parent="#funcionalidadesAccordion">
                                <div class="accordion-body">
                                    Sim, o Easyren fornece relatórios e gráficos atualizados sempre que você precisapara
                                    análise de vendas.
                                </div>
                            </div>
                        </div>
                        <!-- Item 6 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#func6"
                                    style="border-radius: 30px; color: #002471; background-color: #f2f2f2;">
                                    O Easyren oferece relatórios gerenciais?
                                </button>
                            </h2>
                            <div id="func6" class="accordion-collapse collapse"
                                data-bs-parent="#funcionalidadesAccordion">
                                <div class="accordion-body">
                                    Sim, você pode gerar relatórios completos que ajudam na tomada de decisões
                                    estratégicas.
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-flex justify-content-center" style="padding-top: 133px;">
                        <a href="#" id="botao-home" class="scrollto btn btn-lg btn-light" data-bs-toggle="modal"
                            data-bs-target="#formularioModal">
                            Explore o Easyren gratuitamente
                        </a>
                    </div>
                </div>

                <div id="customizacao-suporte" class="content-section" style="display: none;">
                    <div class="accordion" id="suporteAccordion">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#sup1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    O Easyren atende diferentes tipos de negócios?
                                </button>
                            </h2>
                            <div id="sup1" class="accordion-collapse collapse" data-bs-parent="#suporteAccordion">
                                <div class="accordion-body">
                                    Sim, ele foi desenvolvido para atender segmentos como moda, farmácias e muito mais.
                                    Confira a sessão de segmentos nesta página.
                                </div>
                            </div>
                        </div>
                        <!-- Item 2 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#sup2"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Tenho suporte técnico incluso no plano?
                                </button>
                            </h2>
                            <div id="sup2" class="accordion-collapse collapse" data-bs-parent="#suporteAccordion">
                                <div class="accordion-body">
                                    Sim, nosso suporte especializado está disponível para todos os clientes.
                                </div>
                            </div>
                        </div>
                        <!-- Item 3 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#sup3"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    O suporte é rápido e atende via WhatsApp ou apenas por e-mail?
                                </button>
                            </h2>
                            <div id="sup3" class="accordion-collapse collapse" data-bs-parent="#suporteAccordion">
                                <div class="accordion-body">
                                    Oferecemos suporte via WhatsApp, garantindo agilidade, além de outros canais.
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="d-flex justify-content-center" style="padding-top: 330px;">
                        <a href="#" id="botao-home" class="scrollto btn btn-lg btn-light" data-bs-toggle="modal"
                            data-bs-target="#formularioModal">
                            Explore o Easyren gratuitamente
                        </a>
                    </div>
                </div>

                <div id="custo-pagamento" class="content-section" style="display: none;">
                    <div class="accordion" id="custoAccordion">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#custo1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Quanto custa?
                                </button>
                            </h2>
                            <div id="custo1" class="accordion-collapse collapse" data-bs-parent="#custoAccordion">
                                <div class="accordion-body">
                                    Temos planos a partir de R$ 107,88 por mês.
                                </div>
                            </div>
                        </div>
                        <!-- Item 2 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#custo2"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Posso testar o Easyren antes de contratar?
                                </button>
                            </h2>
                            <div id="custo2" class="accordion-collapse collapse" data-bs-parent="#custoAccordion">
                                <div class="accordion-body">
                                    Sim, oferecemos 15 dias de teste gratuito.
                                </div>
                            </div>
                        </div>
                        <!-- Item 3 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#custo3"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Preciso cadastrar um cartão de crédito para o teste gratuito?
                                </button>
                            </h2>
                            <div id="custo3" class="accordion-collapse collapse" data-bs-parent="#custoAccordion">
                                <div class="accordion-body">
                                    Não, o teste não exige cartão de crédito.
                                </div>
                            </div>
                        </div>
                        <!-- Item 4 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#custo4"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Existe algum custo adicional ou taxas escondidas?
                                </button>
                            </h2>
                            <div id="custo4" class="accordion-collapse collapse" data-bs-parent="#custoAccordion">
                                <div class="accordion-body">
                                    Não, somos transparentes com nossos preços. O que você vê é o que paga. Confira
                                    nossos pacotes.
                                </div>
                            </div>
                        </div>
                        <!-- Item 5 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#custo5"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Quais formas de pagamento são aceitas?
                                </button>
                            </h2>
                            <div id="custo5" class="accordion-collapse collapse" data-bs-parent="#custoAccordion">
                                <div class="accordion-body">
                                    Aceitamos boleto bancário, Pix, cartão de crédito e débito.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center" style="padding-top: 190px;">
                        <a href="#" id="botao-home" class="scrollto btn btn-lg btn-light" data-bs-toggle="modal"
                            data-bs-target="#formularioModal">
                            Explore o Easyren gratuitamente
                        </a>
                    </div>
                </div>

                <div id="diferenciais" class="content-section" style="display: none;">
                    <div class="accordion" id="diferenciaisAccordion">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#dif1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    Qual é o diferencial do Easyren em relação a outros sistemas?
                                </button>
                            </h2>
                            <div id="dif1" class="accordion-collapse collapse" data-bs-parent="#diferenciaisAccordion">
                                <div class="accordion-body">
                                    Nosso suporte é formado por pessoas reais. Você não será atendido por um robô.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center" style="padding-top: 470px;">
                        <a href="#" id="botao-home" class="scrollto btn btn-lg btn-light" data-bs-toggle="modal"
                            data-bs-target="#formularioModal">
                            Explore o Easyren gratuitamente
                        </a>
                    </div>
                </div>

                <div id="integracoes-expansao" class="content-section" style="display: none;">
                    <div class="accordion" id="integracoesAccordion">
                        <!-- Item 1 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#int1"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    O Easyren integra com outros sistemas ou plataformas, como lojas virtuais?
                            </h2>
                            <div id="int1" class="accordion-collapse collapse" data-bs-parent="#integracoesAccordion">
                                <div class="accordion-body">
                                    Não. No momento não temos integração com sistemas ou plataformas como lojas
                                    virtuais.
                                </div>
                            </div>
                        </div>
                        <!-- Item 2 -->
                        <div class="accordion-item mb-3"
                            style="border: 2px solid #D0D0D0; border-radius: 30px; overflow: hidden; background-color: #d3d3d3;">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#int2"
                                    style="border-radius: 30px; box-shadow: none !important; color: #002471; background-color: #f2f2f2;">
                                    O sistema funciona para empresas com mais de uma filial?

                                </button>
                            </h2>
                            <div id="int2" class="accordion-collapse collapse" data-bs-parent="#integracoesAccordion">
                                <div class="accordion-body">
                                    No momento não.
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center" style="padding-top: 400px;">
                            <a href="#" id="botao-home" class="scrollto btn btn-lg btn-light" data-bs-toggle="modal"
                                data-bs-target="#formularioModal">
                                Explore o Easyren gratuitamente
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Adicionar antes do fechamento do body -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.sidebar-btn');

            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove a classe active de todos os botões
                    buttons.forEach(btn => {
                        btn.removeAttribute('id');
                    });

                    // Adiciona a classe active ao botão clicado
                    this.id = 'page';

                    // Esconde todas as seções
                    document.querySelectorAll('.content-section').forEach(section => {
                        section.style.display = 'none';
                    });

                    // Mostra a seção correspondente ao botão clicado
                    const sectionId = this.getAttribute('data-section');
                    document.getElementById(sectionId).style.display = 'block';
                });
            });

            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                if (searchTerm === '') {
                    searchResults.style.display = 'none';
                    return;
                }

                const results = [];
                const accordionItems = document.querySelectorAll('.accordion-item');

                accordionItems.forEach(item => {
                    const question = item.querySelector('.accordion-button').textContent;
                    const answer = item.querySelector('.accordion-body').textContent;
                    const section = item.closest('.content-section');
                    const sectionTitle = document.querySelector(`.sidebar-btn[data-section="${section.id}"]`).textContent;

                    if (question.toLowerCase().includes(searchTerm) ||
                        answer.toLowerCase().includes(searchTerm)) {
                        results.push({
                            question: question,
                            section: sectionTitle,
                            element: item,
                            sectionId: section.id
                        });
                    }
                });

                // Mostrar resultados
                if (results.length > 0) {
                    const resultsHtml = results.map(result => `
                    <div class="search-result-item" data-section="${result.sectionId}" data-question="${result.question}">
                        <div class="result-title">${result.question}</div>
                        <div class="result-section">${result.section}</div>
                    </div>
                `).join('');

                    searchResults.innerHTML = resultsHtml;
                    searchResults.style.display = 'block';
                } else {
                    searchResults.innerHTML = '<div class="search-result-item">Nenhum resultado encontrado</div>';
                    searchResults.style.display = 'block';
                }
            });

            // Lidar com cliques nos resultados
            searchResults.addEventListener('click', function(e) {
                const resultItem = e.target.closest('.search-result-item');
                if (!resultItem) return;

                const sectionId = resultItem.dataset.section;
                const question = resultItem.dataset.question;

                // Mostrar a seção correta
                document.querySelectorAll('.content-section').forEach(section => {
                    section.style.display = section.id === sectionId ? 'block' : 'none';
                });

                // Atualizar botão ativo na sidebar
                document.querySelectorAll('.sidebar-btn').forEach(btn => {
                    btn.removeAttribute('id');
                    if (btn.getAttribute('data-section') === sectionId) {
                        btn.id = 'page';
                    }
                });

                // Encontrar e abrir o accordion correto
                const accordionButton = Array.from(document.querySelectorAll('.accordion-button')).find(
                    button => button.textContent.trim() === question.trim()
                );

                if (accordionButton && accordionButton.classList.contains('collapsed')) {
                    accordionButton.click();
                }

                // Rolar até o elemento
                accordionButton.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                // Limpar a pesquisa
                searchResults.style.display = 'none';
                searchInput.value = '';
            });

            // Fechar resultados quando clicar fora
            document.addEventListener('click', function(e) {
                if (!searchResults.contains(e.target) && e.target !== searchInput) {
                    searchResults.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>