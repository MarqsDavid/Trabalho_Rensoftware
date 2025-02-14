<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class login extends ControllerLogin
{
    public $auth;

    protected function Init()
    {
        $this->auth = new authHelper();
    }

    public function index_Action()
    {
        if (!is_null($this->auth->userData('email'))) {
            header("Location: /principal/index/" . date('Y') . "/1");
        }

        $this->view('login');
    }

    public function logar()
    {

        $this->auth->setTableName('usuario')
            ->setUserColumn('email')
            ->setPassColumn('senha')
            ->setPassTempColumn('senha_temp')
            ->setUser($_POST['email'])
            ->setPass(hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'] . ''))
            ->login($_POST['senha']);

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'LOGIN', $acao = 'ACESSOU O SISTEMA PORTAL WEB');

        $startSocket = model::configuracao()['webSocket']['socketStart'];
        $hostSocket = model::configuracao()['webSocket']['socketHost'];
        $portaSocket = model::configuracao()['webSocket']['portaNotificacao'];

        if ($startSocket == true) {
            $webSocketClient = new webSocketClienteHelper($hostSocket, $portaSocket);
            $chekConect = $webSocketClient->statusConect();

            if ($chekConect == true) {
                $startWSNotificacao = true;
            } else {
                $startWSNotificacao = false;
            }
        } else {
            $startWSNotificacao = false;
        }

        $urlPersonalizada = isset($_SESSION['historicoUrl']) ? $_SESSION['historicoUrl'] : null;

        /**
         * Thiago Barros 24/02/2020
         * Metodo para controllar acesso do portal força de vendas e outros
         */
        $dominiosPersonalizados = model::configuracao()['AcessosPersonalizados'];
        $dominioDaRequisicao = $_SERVER['HTTP_HOST'];

        if (in_array($dominioDaRequisicao, array_keys($dominiosPersonalizados))) {
            $listaControllersDominio = (array)$dominiosPersonalizados[$dominioDaRequisicao];

            if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == '2') {
                $controllerPrincipalPermitido = array_keys($listaControllersDominio[0])[0];
                $codigoPaginaPrincipalPermitido = $listaControllersDominio[0][$controllerPrincipalPermitido];

                $urlPersonalizada = sprintf("/%s/index/%s/%s", $controllerPrincipalPermitido, date('Y'), $codigoPaginaPrincipalPermitido);

                /**
                 *    Dominio do força de vendas tem um tratamento diferenciado, pois solicita parametro "empresa" na url
                 */
                $dominioForcaVendas = array_keys($dominiosPersonalizados)[0];

                if ($dominioDaRequisicao == $dominioForcaVendas) {
                    $clienteModel = new clienteModel();
                    $tokenClienteUrl = $clienteModel->getTokenCliente($_SESSION['dataEntidade'][0]['codigoFuncionario']);

                    $urlPersonalizada = sprintf("/%s/index/%s/%s/empresa/{$tokenClienteUrl[0]['token']}", $controllerPrincipalPermitido, date('Y'), $codigoPaginaPrincipalPermitido);
                }
            } else {
                $param = 1;
                $dominioSceFocus = array_keys($dominiosPersonalizados)[2];
                if ($dominioDaRequisicao == $dominioSceFocus) {
                    $param = 2;
                }
                // Caso o usuário não seja de um cliente encerra o acesso
                $this->auth->encerraAcessoPortal($param);
            }
        }

        echo json_encode(array("login" => true, "statusLogin" => true, "webSocketNotificacao" => $startWSNotificacao, "urlPersonalizada" => $urlPersonalizada));
    }

    public function logout()
    {
        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'LOGOUT', $acao = 'SAIU DO SISTEMA PORTAL WEB');
        $this->auth->setLogoutControllerAction('login', 'index')->logout();
    }
}
