<?php

class SceFocus extends Controller
{
    public function index_action()
    {
        $this->redirectFocus();
        // $this->empresa();
        // $dados['tokenList'] = $this->selecionarEmpresa();
        // $this->view('sceFocus/index', $dados);
    }

    public function faturamento()
    {
        $this->redirectFocus();
        // $this->empresa();

        // $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        // $dados['tokenList'] = $this->selecionarEmpresa();

        // $focus = new sceFocusModel();
        // $dados['faturamento'] = $focus->getFaturamento($_SESSION['token_select_empresa'], $filtro);

        // $this->view('sceFocus/faturamento', $dados);
    }

    public function recebimentos()
    {
        $this->redirectFocus();
        // $this->empresa();

        // $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        // $focus = new sceFocusModel();

        // $dados['tokenList'] = $this->selecionarEmpresa();
        // $dados['recebimento'] = $focus->getRecebimento($_SESSION['token_select_empresa'], $filtro);

        // $this->view('sceFocus/recebimentos', $dados);
    }

    public function pagamentos()
    {
        $this->redirectFocus();
        // $this->empresa();

        // $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        // $focus = new sceFocusModel();

        // $dados['tokenList'] = $this->selecionarEmpresa();
        // $dados['pagamento'] = $focus->getPagamento($_SESSION['token_select_empresa'], $filtro);

        // $this->view('sceFocus/pagamentos', $dados);
    }

    public function graficosValores()
    {
        $this->redirectFocus();
        // try
        // {
        //     $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        //     $ano = date('Y');
        //     if ($filtro && $filtro['ano'] != '')
        //     {
        //         $ano = $filtro['ano'];
        //     }

        //     $mesesAno = conversaoHelper::mostrarMesesAno($ano);
        //     $helper = new conversaoHelper();

        //     $focus = new sceFocusModel();

        //     $resultado = [];

        //     foreach ($mesesAno as $mes)
        //     {
        //         $resultado['receber'][$helper->retornarMesAbreviado((int)$mes)] = (float)$focus->getFinanceiro(
        //             1, $mes, $ano, $_SESSION['token_select_empresa']
        //         );

        //         $resultado['pagar'][$helper->retornarMesAbreviado((int)$mes)] = (float)$focus->getFinanceiro(
        //             2, $mes, $ano, $_SESSION['token_select_empresa']
        //         );
        //     }

        //     echo json_encode($resultado);
        // }
        // catch (Exception $e)
        // {
        //     echo json_encode([]);
        // }
    }

    public function graficos()
    {
        $this->redirectFocus();
        // $dados['nome_page'] = 'Gráficos';
        // $dados['tokenList'] = $this->selecionarEmpresa();
        // $this->empresa();
        // $this->view('sceFocus/grafico', $dados);
    }

    public function atualizaTokenBusca()
    {
        $this->redirectFocus();
        // $_SESSION['token_select_empresa'] = $_POST['token'];
        // $url = $_SERVER['HTTP_REFERER'];
        // header("Location: {$url}");
    }

    public function selecionarEmpresa()
    {
        $this->redirectFocus();
        // try
        // {
        //     $focus = new sceFocusModel();
        //     $res = $focus->clienteSceFocusCodigo($_SESSION['focus_codigo_entidade']);

        //     if (count($res) > 0)
        //     {
        //         if (!isset($_SESSION['token_select_empresa']))
        //         {
        //             $_SESSION['token_select_empresa'] = $res[0]['token'];
        //         }

        //         return $focus->clienteSceFocus($res[0]['token'], $res[0]['tokenMatriz']);
        //     }

        //     return [];
        // }
        // catch (Exception $e)
        // {
        //     return [];
        // }
    }

    public function sair()
    {
        $this->redirectFocus();
        // $sessionHelper = new sessionHelper();
        // $sessionHelper->deleteSession("userAuth")
        //     ->deleteSession("userData")
        //     ->deleteSession("dataEntidade")
        //     ->deleteSession("dataPermissoes")
        //     ->deleteSession("dataPermissoesAcoes")
        //     ->deleteSession("carrinho")
        //     ->deleteSession("carrinhoAlt")
        //     ->deleteSession("carrinhoPP")
        //     ->deleteSession("carrinhoPPAlt")
        //     ->deleteSession('treinamento')
        //     ->deleteSession('focus_codigo_entidade')
        //     ->deleteSession('tokenUserSocket')
        //     ->deleteSession('fintros')
        //     ->deleteSession('setAlertMsg')
        //     ->deleteSession('itensAdendo')
        //     ->deleteSession('flash')
        //     ->deleteSession('dadosLiberacao')
        //     ->deleteSession('infoMenuGestor')
        //     ->deleteSession('dataPermissoesAcoesGestor')
        //     ->deleteSession('historicoUrl');

        // $_SESSION['token_select_empresa'] = null;
        // $_SESSION['focus_codigo_entidade'] = null;

        // unset($_SESSION['token_select_empresa']);
        // unset($_SESSION['focus_codigo_entidade']);
        // header("Location: /");
    }

    public function alteraSenha()
    {
        $this->redirectFocus();
        // $novaSenha = hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'] . '');
        // $usuario = $this->auth->userData('codigo');

        // $model = new Model();
        // $ultimaAlteracaoSenha = $model->read(null, ['data_atualizacao' => ''], 'auth_historico_senha_usuario', null, "codigo_usuario = {$usuario} and senha = '$novaSenha'", null, 'codigo desc', 1);

        // $conversao = new conversaoHelper();
        // $diferencaoEmDias = $conversao->calculaDiferencaoDiasEntreDatas($conversao->ConvDate($ultimaAlteracaoSenha[0]['data_atualizacao']), date('d/m/Y'));

        // $gestorsession = new GestorSession();
        // $url = $_SERVER['HTTP_REFERER'];

        // if ($diferencaoEmDias > 360)
        // {
        //     $db = new usuarioModel();
        //     $db->update(
        //         null,
        //         array(
        //             "senha" => hash('sha512', 'cb79cfab7443ecf6d400211f0098624f0db76d9e' . $_POST['senha'] . '')
        //         ),
        //         "codigo=" . $this->auth->userData('codigo')
        //     );

        //     $logs = new logsAplicacaoHelper();
        //     $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE SENHA', $acao = 'ALTEROU A SENHA DO USUÁRIO CÓDIGO: ' . $this->auth->userData('codigo'));

        //     $model->insert('auth_historico_senha_usuario', [
        //         'codigo_usuario' => $usuario,
        //         'senha' => $novaSenha,
        //         'data_atualizacao' => $this->DataHora()
        //     ]);
        //     $gestorsession->flash("senhaAtualizadaFocusSucesso", 'Sua senha foi atualizada com sucesso')->location($url);
        // }
        // else
        // {
        //     $gestorsession->flash("senhaAtualizadaFocusErro", 'A senha que você informou já foi utilizada recentimente')->location($url);
        // }
    }

    public function agrupamento($arrayGroup)
    {
        $this->redirectFocus();
        // $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        // switch ($filtro['agrupamento'])
        // {
        //     case "Dia":
        //         return $arrayGroup['Dia'];
        //         break;
        //     case "Semana":
        //         return $arrayGroup['Semana'];
        //         break;
        //     case 'Mes':
        //         return $arrayGroup['Mes'];
        //         break;
        //     case 'Ano':
        //         return $arrayGroup['Ano'];
        //         break;
        //     default:
        //         return $arrayGroup['Dia'];
        // }
    }

    // private function empresa()
    // {
    //     if (!isset($_SESSION['focus_codigo_entidade']))
    //     {
    //         if ($this->GetParam('codigo'))
    //         {
    //             $_SESSION['focus_codigo_entidade'] = $this->GetParam('codigo');
    //         }
    //         else
    //         {
    //             if ($_SESSION['dataEntidade'][0]['tipo_entidade'] == 2)
    //             {
    //                 $_SESSION['focus_codigo_entidade'] = $_SESSION['dataEntidade'][0]['codigoEntidade'];
    //             }
    //         }
    //     }

    //     #Caso o acesso venha do portal e seja um cliente diferente.
    //     if ($this->GetParam('codigo') && $this->GetParam('codigo') != $_SESSION['focus_codigo_entidade'])
    //     {
    //         $_SESSION['focus_codigo_entidade'] = $this->GetParam('codigo');

    //         $focus = new sceFocusModel();
    //         $res = $focus->clienteSceFocusCodigo($_SESSION['focus_codigo_entidade']);
    //         $_SESSION['token_select_empresa'] = $res[0]['token'];
    //     }
    // }

    private function redirectFocus()
    {
        header("Location: https://scefocus.com.br/login");
        exit;
    }
}