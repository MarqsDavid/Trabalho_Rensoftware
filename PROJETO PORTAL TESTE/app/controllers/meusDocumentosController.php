<?php

// ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class meusDocumentos extends Controller
{
    public function index_Action()
    {
        if ($_SESSION['dataEntidade'][0]['codigoEntidade'] != 1)
        {
            $redirecionamento = sprintf("/principal/index/%s/1", date('Y'));
            $dataValidacao = [
                "tipo" => 1,
                "modal" => true,
                "titulo" => "Atenção",
                "descricao" => "Não foi permitido o seu acesso a página",
                "desktop" => false,
                "tipoMsg" => "erro",
                "ocultarAuto" => true,
                "tempoDuracao" => 8000,
                "redirecionamento" => $redirecionamento,
                "btnClose" => true
            ];

            $this->setAlertMsg($dataValidacao);
            (new redirectorHelper())->goToUrl($redirecionamento);
        }

        $codigoFuncionario = $this->authUserData('codigoFuncionario');

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ano = (isset($filtro['ano']) && !empty($filtro['ano'])) ? $filtro['ano'] : date('Y');

        $where = " documentosFuncionarios.status != 2 AND (documentosFuncionarios.codigo_funcionario = {$codigoFuncionario} OR documentosFuncionarios.publico = 1) AND documentosFuncionarios.ano = {$ano} ";

        if (!empty($filtro['tipo']))
        {
            $where .= " and documentosFuncionarios.tipo = {$filtro['tipo']} ";
        }

        $docModel = new documentosFuncionarioGestorModel();
        $dados['arquivos'] = $docModel->consulta($where);


        $this->view('meusDocumentos/index', $dados);
    }

    public function consultaExibeArquivo()
    {
        $codigo = $this->GetParam('arquivo');

        $docModel = new documentosFuncionarioGestorModel();
        $documento = $docModel->consulta(" documentosFuncionarios.codigo = {$codigo} ");

        if (empty($documento))
        {
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit;
         
        }
  

        $bucket = explode('/', model::configuracao()['bucketAction']['documentosFuncionarios'])[0];

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);
        //$aws->setNomeArquivo("documentosFuncionarios/{$documento[0]['url_arquivo']}");
        $aws->setNomeArquivo("documentosFuncionarios/{$documento['dados'][0]['url_arquivo']}");
        $link = $aws->linkArquivo(60);

        header("Location: {$link}");


    }



    public function listaTipoDocumento()
    {
        $where = " codigo > 0 AND ativo = 1 ";

        $tiposDocumentos = new tiposDocumentosFuncionarioGestorModel();
        $tiposDocumentos = $tiposDocumentos->Consulta($where);

        echo json_encode($tiposDocumentos);
        exit;
    }
}
