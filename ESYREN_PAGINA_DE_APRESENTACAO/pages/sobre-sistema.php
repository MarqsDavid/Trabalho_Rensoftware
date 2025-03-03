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
    <link rel="stylesheet" href="../assets/css/sobre-sistema.css">


    <style>
.modal-content {
  border-radius: 20px 20px !important;
}

.config-input {
  border-color: #c7c7c7 !important;
  font-size: 15px !important;
  display: initial !important;
  padding: 18px !important;
  border-radius: 50px !important;
}

.modal-content {
  width: 90%;
}

.modal-header {

  border-bottom: none;
}
.n-laranja {
  font-weight: bold;
  color: #FF9400;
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


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/imask"></script>

    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="../assets/js/functions.js"></script>
    <script src="../assets/js/script.js"></script>
    <script src="../assets/js/validacao.js?v1.0.0.1"></script>
    <script src="../assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Adicionar antes do fechamento do body -->
    <script src="../assets/js/sobre-sistema.js"></script>
    </script>
</body>

</html>