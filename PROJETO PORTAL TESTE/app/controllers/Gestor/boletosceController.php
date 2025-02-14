<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class boletosce extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER["REQUEST_URI"]);
        $filtro["ano"] = !empty($filtro["ano"]) ? $filtro["ano"] : date("Y");
        $filtro["mes"] = !empty($filtro["mes"]) ? $filtro["mes"] : date("m");

        if ($filtro["mes"] < 10) {
            $filtro["mes"] = "0{$filtro["mes"]}";
        }

        $where = " titulos.codigo > 0 AND year(titulos.data_vencimento) = {$filtro["ano"]} AND month(titulos.data_vencimento) = {$filtro["mes"]} ";
        $whereTipoBoleto = " AND titulos.origem = 'A' ";

        if (!empty($filtro["tipo_boleto"])) {
            if ($filtro["tipo_boleto"] == "A") {
                $whereTipoBoleto = " AND titulos.origem IN('{$filtro["tipo_boleto"]}') ";
            } else {
                $whereTipoBoleto = " AND titulos.origem IN('F', '{$filtro["tipo_boleto"]}') ";
            }
        }

        $where .= $whereTipoBoleto;

        if (!empty($filtro["nome"])) {
            $conversao = new conversaoHelper();
            $cnpj = $conversao->soNumero($filtro["nome"]);

            if (!empty($cnpj) && strlen($cnpj) == strlen($filtro["nome"])) {
                $where .= " AND cliente.codigo = {$cnpj} ";
            } else {
                $where .= " AND (cliente.nome LIKE '%{$filtro["nome"]}%' OR LIMPA_CPF_CNPJ(cliente.cnpjCpf) = '{$cnpj}') ";
            }
        }

        $whereSemBoleto = " AND (titulos.tem_boleto != 1 OR titulos.tem_boleto IS NULL) ";
        $whereListaEmailsPendetes = $where;
        $filtroBoleto = strval($filtro["boleto"]);

        if (!empty($filtroBoleto)) {
            $where .= ($filtro["boleto"] == 1) ? " AND titulos.tem_boleto = 1 " : $whereSemBoleto;
        } else {
            $where .= ($filtro["boleto"] == '0') ? "" : $whereSemBoleto . " AND titulos.pagamento <= 0";
        }


        $join = "INNER JOIN cliente ON cliente.codigo = titulos.codigo_cliente";
        $colunas = [
            "titulos.*" => "",
            "cliente.codigo as clienteCodigo" => "",
            "cliente.nome as clienteNome" => "",
            "cliente.razao as clienteRazao" => "",
            "cliente.cnpjCpf as clienteCnpjCpf" => "",
            "cliente.email" => ""
        ];

        $boletoSceModel = new boletosceGestorModel();
        $listaBoletos = $boletoSceModel->readPaginate(null, $colunas, null, $join, $where, null, "titulos.codigo DESC", 30);
        $lista["boletos"] = $listaBoletos;

        $quantidadeListaEmailBoletos = 0;

        if ($filtroBoleto == '1') {
            $whereListaEmailsPendetes .= " AND titulos.email_enviado = 0 and titulos.tem_boleto = 1 and origem = 'A' AND year(titulos.data_vencimento) = {$filtro["ano"]} AND month(titulos.data_vencimento) = {$filtro["mes"]} AND titulos.pagamento <= 0";
            $quantidadeListaEmailBoletos = $boletoSceModel->read(null, ["count(1) as quantidade" => ""], null, $join, $whereListaEmailsPendetes, "GROUP BY year(titulos.data_vencimento)");
            $lista["quantidadeListaEmailBoletos"] = !empty($quantidadeListaEmailBoletos) ? $quantidadeListaEmailBoletos[0]["quantidade"] : 0;
        }

        $totalBoletos = $boletoSceModel->read(null, ["SUM(titulos.valor) as valor" => ""], null, $join, $where, "GROUP BY year(titulos.data_vencimento)");
        $quantidadeBoletos = $boletoSceModel->read(null, ["count(1) as quantidade" => ""], null, $join, $where, "GROUP BY year(titulos.data_vencimento)");
        $lista["totalBoletos"] = !empty($totalBoletos) ? $totalBoletos[0]["valor"] : 0;
        $lista["quantidadeBoletos"] = !empty($quantidadeBoletos) ? $quantidadeBoletos[0]["quantidade"] : 0;

        $anoPrimeiroRegistro = $boletoSceModel->read(null, ["year(data_emissao) ano" => ""], null, null, null, null, "year(data_emissao) ASC", 1);
        $lista["anoPrimeiroRegistro"] = !empty($anoPrimeiroRegistro) ? $anoPrimeiroRegistro[0]["ano"] : date("Y");

        $codigoFuncionario = $this->authUserData("codigoFuncionario");

        $filaEmailsModel = new filaEmailsGestorModel();
        $filasDisparoEmail = $filaEmailsModel->ConsultaFilasEmAndamento(" codigo_funcionario = {$codigoFuncionario} AND status = 1 ");
        $lista["filas_disparo_email"] = isset($filasDisparoEmail[0]) ? $filasDisparoEmail[0]["total"] : 0;

        $this->view("Gestor/boletosce/index", $lista);
    }

    public function enviarListaEmail()
    {
        $gestorsession = new GestorSession();
        $dados = $_POST["codigoParametro"];

        if (empty($dados["mes"]) || empty($dados["ano"])) {
            echo $gestorsession->toastErro('Atenção', "O ano ou mês não foi informado para geração dos boletos", 4000)->toastShow();
            exit;
        }

        $this->mqttNotifica("Iniciado envio de e-mails com boleto dos clientes");
        AsyncHelper::Start();

        $boletoSceModel = new boletosceGestorModel();
        $boletoSceModel->enviarEmailParaClienteComBoletos($dados);

        $this->mqttNotifica($boletoSceModel->mensagemRetorno);
        AsyncHelper::Finish();
    }

    public function enviarEmailBoletoPorCodigoTitulo()
    {
        $dados = $_POST["codigoParametro"];

        $boletoSceModel = new boletosceGestorModel();
        $boletoSceModel->enviarEmailComBoletoPorCodigoTitulo($dados['codigoLancamento'], $dados['codigoCliente'], $dados['email'], $dados['cnpj']);

        $gestorsession = new GestorSession();
        echo $gestorsession->toastSucesso("Sucesso", 'Email enviado com sucesso!')->toastShow();
    }

    public function gerarBoletosPeriodo()
    {
        $gestorsession = new GestorSession();
        $dados = $_POST["codigoParametro"];


        if (empty($dados["mes"]) || empty($dados["ano"])) {
            echo $gestorsession->toastErro('Atenção', "O ano ou mês não foi informado para geração dos boletos", 4000)->toastShow();
            exit;
        }

        $configuracaoGestorModel = new configuracaoGestorModel();
        $listaConfiguracao = $configuracaoGestorModel->getConfiguracaoGestor();

        if (!empty($listaConfiguracao)) {
            $ultimoBoletoEmitido = empty($listaConfiguracao[0]["EmissaoUltimoBoletoSceIn"]) ? 0 : strtotime($listaConfiguracao[0]["EmissaoUltimoBoletoSceIn"]);

            if ($ultimoBoletoEmitido > 0) {
                $dataHoraAtual = strtotime(date("Y-m-d H:i:s"));
                $diferenca = ($dataHoraAtual - $ultimoBoletoEmitido);

                if ($diferenca < 600) // 10 min
                {
                    echo $gestorsession->toastErro('Atenção', "Existe um fila de boletos em geração, aguarde o término da mesma para inicializar outro processo", 4000)->toastShow();
                    exit;
                }
            }
        }

        $this->mqttNotifica("Iniciado processo de geração de boletos");
        AsyncHelper::Start();

        $gerarBoletoSceGestorModel = new gerarBoletoSceGestorModel();
        $resultado = $gerarBoletoSceGestorModel->gerarBoletosPeriodo($dados["mes"], $dados["ano"]);
        $gerarBoletoSceGestorModel->atualizaDatetimeUltimaEmissao("");

        $this->mqttNotifica($gerarBoletoSceGestorModel->msgRetorno, (($resultado) ? "success" : "danger"));
        AsyncHelper::Finish();
    }

    public function gerarBoletosPorCodigo()
    {
        $gestorsession = new GestorSession();
        $dados = $_POST["codigoParametro"];

        if (empty($dados["codigoTitulo"])) {
            echo $gestorsession->toastErro('Atenção', "O código do título não foi informado para geração dos boletos", 4000)->toastShow();
            exit;
        }

        $boletoSceGestor = new boletosceGestorModel();
        $boletoSceGestor->atualizarContaBancariaClienteSceAll();

        $gerarBoletoSceGestorModel = new gerarBoletoSceGestorModel();
        $resultado = $gerarBoletoSceGestorModel->gerarUnicoBoleto($dados["codigoTitulo"]);

        if ($resultado) {
            echo $gestorsession->redirect('')->toastSucesso("Sucesso", $gerarBoletoSceGestorModel->msgRetorno)->toastShow();
        } else {
            echo $gestorsession->toastErro('Atenção', $gerarBoletoSceGestorModel->msgRetorno, 4000)->toastShow();
        }
    }

    public function consultaJsonEnviadoApiCobranca()
    {
        $jsonEnviadoApiBoletoModel = new jsonEnviadoApiBoletoModel();
        $lista = $jsonEnviadoApiBoletoModel->read(null, null, null, null, "codigo_titulo = {$_POST['codigo']}", null, "codigo DESC", 1);
        echo json_encode($lista);
    }

    private function mqttNotifica($mensagem, $tipo = "success")
    {
        $topico = base64_encode($this->auth->userData('codigo') . "/boletosce");

        $mqtt = new mqttHelperPortal();
        $mqtt->Topico($topico)
            ->Mensagem($mensagem)
            ->Tipo($tipo)
            ->Enviar();
    }
}
