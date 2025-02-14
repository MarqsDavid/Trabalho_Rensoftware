<?php

class contatoNotificacaoWhats extends Controller
{
 

    public function index_Action()
    {



        $conversao = new conversaoHelper();
        $filtroNotificacao = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);


         $wherePadrao = "";

        if ($filtroNotificacao['nome'] != '')
        {

            if ($conversao->isInt($filtroNotificacao['nome']))
            {

                $filtroRamoAtividadeInt = $conversao->soNumero($filtroNotificacao['nome']);
                $wherePadrao .= " contatoNotificacaoWhatsApp.codigo = " . $filtroRamoAtividadeInt;

            }
            else if (is_string($filtroNotificacao['nome']))
            {

                $caracteres = explode(' ', trim($filtroNotificacao["nome"]));
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "contatoNotificacaoWhatsApp.nomeUsuario LIKE '%" . addslashes($caractere) . "%'";
                }
                $wherePadrao .= "  (" . implode(' and ', $whereFTemp) . " or contatoNotificacaoWhatsApp.nomeUsuario LIKE '%" . trim($filtroNotificacao['nome']) . "%')";
            }
        }
     

        $contatoNotificacao = new contatoNotificacaoWhatsAppModel();
        $dados['tiposNotificacao'] = $contatoNotificacao->getTiposNotificacao();
        $dados['contatoNotificacao'] = $contatoNotificacao->consultaContatosWhats(null, null, null, null, $wherePadrao, null, 'codigo desc', 25);
       
        $this->view('Gestor/contatoNotificacao/index', $dados);

    }


    public function obterTiposNotificacao() {
        
        $contatoNotificacao = new contatoNotificacaoWhatsAppModel();

        $tiposNotificacao = $contatoNotificacao->getTiposNotificacao();

        echo json_encode($tiposNotificacao);
    }

    public function novo()
    {
        $this->view('Gestor/ramoAtividade/novo');
    }

    public function getEstadoUrl($rota)
    {
        if (is_null($_SESSION['situacaoUrl'][$rota])) 
        {
            $itens = array_column($_SESSION['dataPermissoes'], 'url');
            $id    = array_search('/sugestaoMelhoria/index', $itens);
            return $rota . '/' . date('Y') . '/' . $_SESSION['dataPermissoes'][$id]['codigo'];
        } 
        else 
        {
            return $_SESSION['situacaoUrl'][$rota];
        }
    }

    public function cadastrar()
    {

        $gestorsession = new GestorSession();
        //$location = "/Gestor/contasReceber/conciliacaoBoletos/2024/128";
        
        if (empty($_POST['nomeUsuario']))
        {
       
            $url = $this->getEstadoUrl('/contatoNotificacaoWhats/index_action');
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio",2000)->redirect($url)->toastShow();
            exit;

            // echo $gestorsession->toastSucesso('Atenção', "Registro cadastrado com sucesso!")->redirect($location)->toastShow();
            // exit;
        }

        try
        {
            $contatoNotificacao = new contatoNotificacaoWhatsAppModel();

            $tipoNotificacao = $_POST['tiponotificacao'];
            $tipoNotificacaoString = implode(',', $tipoNotificacao);

            $contatoNotificacao->insert(null, [
                    'nomeUsuario' => $_POST['nomeUsuario'],
                    'numeroWhatsApp' => $_POST['numeroWhatsApp'],
                    'tipoNotificacao' => $tipoNotificacaoString,
                    'data_cad' => date('Y-m-d H:i:s')
                ]
            );

            $url = $this->getEstadoUrl('/contatoNotificacaoWhats/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro realizado com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $contatoNotificacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contatoNotificacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function ajaxEditar()
    {
        $codigo = $_POST['codigoParametro'];
        $ramoAtividade = new contatoNotificacaoWhatsAppModel();
        
        $wherePadrao = "contatoNotificacaoWhatsApp.codigo = {$codigo}";
        $ramoAtividadeResultado = $ramoAtividade->getContatoNotificacao(null, null, null, null, $wherePadrao, null, null, null)[0];
        echo json_encode($ramoAtividadeResultado);

    }

  
    public function update()
    {
        $gestorsession = new GestorSession();
        $codigoNotificacao = $_POST['codigoNotificacao'];


        if (empty($_POST['nomeUsuario']))
        {
            $url = $this->getEstadoUrl('/contatoNotificacaoWhats/index_action');
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 2000)->redirect('/contatoNotificacaoWhats/index_action')->toastShow();
            exit;
        }

        try
        {

            $tipoNotificacao = $_POST['tiponotificacao'];
            $tipoNotificacaoString = implode(',', $tipoNotificacao);

            $contatoNotificacao = new contatoNotificacaoWhatsAppModel();
            $contatoNotificacao->update(null, 
            [
                'nomeUsuario' => $_POST['nomeUsuario'],
                'numeroWhatsApp' => $_POST['numeroWhatsApp'],
                'tipoNotificacao' => $tipoNotificacaoString,
                'data_alt' => date('Y-m-d H:i:s')
                 ],
             "codigo = " . $codigoNotificacao);

             $url = $this->getEstadoUrl('/contatoNotificacaoWhats/index_action');
             echo $gestorsession->toastSucesso('Atenção', "Cadastro alterado com sucesso!")->redirect($url)->toastShow();
             exit;

        }
        catch (PDOException $e)
        {
            $contatoNotificacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contatoNotificacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigoContatoNotificacao = $this->getParam('codigo');

        try
        {

            $contatoNotificacao = new contatoNotificacaoWhatsAppModel();
            $contatoNotificacao->delete("codigo = " . $codigoContatoNotificacao);

            $url = $this->getEstadoUrl('/contatoNotificacaoWhats/index_action');
            echo $gestorsession->toastSucesso('Atenção', "Cadastro deletado com sucesso!")->redirect($url)->toastShow();
            exit;

        }
        catch (PDOException $e)
        {
            $contatoNotificacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $contatoNotificacao->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }
}