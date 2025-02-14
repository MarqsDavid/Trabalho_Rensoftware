<?php

// ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(-1);

class documentosFuncionario extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $dados['arquivos'] = $this->filtro($filtro);

        $this->view('Gestor/documentosFuncionarios/index', $dados);
    }

    public function filtro($filtro)
    {
        $filtro["mes"] = empty($filtro["mes"]) ? date("m") : $filtro["mes"];
        $filtro["ano"] = empty($filtro["ano"]) ? date("Y") : $filtro["ano"];
        $where = "documentosFuncionarios.status <> 2 AND documentosFuncionarios.mes = '" . intval($filtro["mes"]) . "' AND documentosFuncionarios.ano = '{$filtro["ano"]}'";

        if (!empty($filtro['tipo_documento']) && $filtro['tipo_documento'] != "null")
        {
            $tDoc = intval($filtro['tipo_documento']) - 1;
            $where .= " AND documentosFuncionarios.publico = {$tDoc} ";
        }

        if (isset($filtro['codigo_funcionario']) && !empty($filtro['codigo_funcionario']) && $filtro['codigo_funcionario'] != "null")
        {
            $where .= " AND documentosFuncionarios.codigo_funcionario = {$filtro['codigo_funcionario']} ";
        }

        if (isset($filtro['nome']) && !empty($filtro['nome']))
        {
            if (is_numeric($filtro['nome']))
            {
                $where .= " AND documentosFuncionarios.codigo = {$filtro['nome']} ";
            }
            else
            {
                $where .= " AND documentosFuncionarios.nome_arquivo LIKE '%{$filtro['nome']}%' ";
            }
        }

        if (!empty(intval($filtro['tipo'])))
        {
            $where .= " AND documentosFuncionarios.tipo = {$filtro['tipo']}";
        }

        $docModel = new documentosFuncionarioGestorModel();
        return $docModel->consulta($where);
    }

    public function gravar()
    {
        $gestorsession = new GestorSession();
        $conversor = new conversaoHelper();
        $nomeArquivo = [];
        $data = $_POST;


        if (empty($data['tipo']))
        {
            echo $gestorsession->toastErro('Erro', "O tipo do documento não foi informado", 4000)->toastShow();
            exit;
        }

        try
        {
            $listaArquivos = $this->filtraListaArquivos($_FILES["arquivo"]);
           
            foreach ($listaArquivos as $arquivo)
            {
                $arquivo["novoNome"] = $this->uploadFile($arquivo);
                $nomeArquivo[] = $arquivo;

            }
        }
        catch (\Exception $e)
        {
            echo $gestorsession->toastErro('Erro', 'Não foi possível fazer upload do arquivo', 4000)->toastShow();
            exit;
        }

        $data['codigo_usuario'] = $this->authUserData('codigoFuncionario');
        $data['data_alteracao'] = date('Y-m-d H:i:s');
        $data['data_cadastro'] = date('Y-m-d H:i:s');
        $data['mes'] = empty($data['mes']) ? date('m') : $data['mes'];
        $data['ano'] = empty($data['ano']) ? date('Y') : $data['ano'];

        if ($data['codigo_funcionario'] == "null")
        {
            $data['publico'] = 1;
            $data['codigo_funcionario'] = null;
        }
        else
        {
            $data['publico'] = 0;
        }

        try
        {
            $docModel = new documentosFuncionarioGestorModel();

            if (!empty($data["vincularTodosIndividualmente"]))
            {
               
                unset($data["vincularTodosIndividualmente"]);

                $conversor = new conversaoHelper();
                $funcionarioModel = new funcionarioGestorModel();

       
             
                foreach ($nomeArquivo as $index => $item)
                {
                    $cpfArquivo = $conversor->soNumero($item["name"]);

                    
                    if (empty($cpfArquivo))
                    {
                        continue;
                    }

                    $funcionario = $funcionarioModel->listaFuncionarioUnidadeMatriz(" AND LIMPA_CPF_CNPJ(funcionario.cnpj_cpf) = '{$cpfArquivo}' ");

                    if (empty($funcionario))
                    {
                        continue;
                    }


                    $data["publico"] = 0;
                    $data['url_arquivo'] = $item["novoNome"];
                    $data["codigo_funcionario"] = $funcionario[0]["codigo"];
                    $docModel->insert(null, $data);
                } 
            }
            else
            {
                foreach ($nomeArquivo as $index => $item)
                {
                    $data['url_arquivo'] = $item["novoNome"];
                    $docModel->insert(null, $data);
                }
            }

            echo $gestorsession->toastSucesso('Atenção', 'Documento salvo com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        catch (\PDOException $e)
        {
            $docModel->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $docModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function alterar()
    {
        $gestorsession = new GestorSession();
        $nomeArquivo = null;

        $codigo = $_POST['codigo'];
        unset($_POST['codigo']);

        $data = $_POST;
        $data['codigo_usuario'] = $this->authUserData('codigoFuncionario');
        $data['data_alteracao'] = date('Y-m-d H:i:s');

        if (empty($data['tipo']))
        {
            echo $gestorsession->toastErro('Erro', "O tipo do documento não foi informado", 4000)->toastShow();
            exit;
        }
       
        if (isset($_FILES['arquivo']['name']) && !empty($_FILES['arquivo']['name']))
        {
            try
            {
                $nomeArquivo = $this->uploadFile($_FILES['arquivo'], $data['url_arquivo']);
                $data['url_arquivo'] = $nomeArquivo;
            }
            catch (\Exception $e)
            {
                echo $gestorsession->toastErro('Erro', 'Não foi possível fazer upload do arquivo', 4000)->toastShow();
                exit;
            }
        }

        if ($data['codigo_funcionario'] == "null")
        {
            $data['publico'] = 1;
            $data['codigo_funcionario'] = null;
        }
        else
        {
            $data['publico'] = 0;
        }

        try
        {
            $docModel = new documentosFuncionarioGestorModel();
            $docModel->update(null, $data, " codigo = {$codigo} ");

            echo $gestorsession->toastSucesso('Atenção', 'Documento salvo com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        catch (\PDOException $e)
        {
            $docModel->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $docModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $docModel = new documentosFuncionarioGestorModel();

        try
        {
            $docModel->update(null, ['status' => 2], " codigo = {$_POST['codigo']} ");

            echo $gestorsession->toastSucesso('Atenção', 'Registro removido com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }
        catch (PDOException $e)
        {
            $docModel->retornaCodigoDeErroBanco($e->errorInfo[1]);

            echo $gestorsession->toastErro('Erro', $docModel->retornoCodigoErroBanco, 4000)->toastShow();
            exit;
        }
    }

    public function consultaExibeArquivo()
    {
       
        $codigo = $this->GetParam('arquivo');

        $docModel = new documentosFuncionarioGestorModel();
        $documento = $docModel->consulta(" documentosFuncionarios.codigo = {$codigo} ");

        if (empty($documento["dados"]))
        {
            $year = date("Y");
            $link = "/Gestor/documentosFuncionario/index/{$year}/156";
            header("Location: {$link}");
            exit;
        }

        $bucket = explode('/', model::configuracao()['bucketAction']['documentosFuncionarios'])[0];

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);
        $aws->setNomeArquivo("documentosFuncionarios/{$documento['dados'][0]['url_arquivo']}");
        $link = $aws->linkArquivo(60);

        header("Location: {$link}");
    }

    public function listaFuncionarioMatriz()
    {
        $funcionarioModel = new funcionarioGestorModel();
        $listaFuncionarios = $funcionarioModel->listaFuncionarioUnidadeMatriz();
        echo json_encode($listaFuncionarios);
    }

    private function limpaNomeArquivo($string)
    {
        $search = ['-', ' ',];
        $alter = '';
        return str_replace($search, $alter, strtolower($string));
    }

    private function extensaoFile($fType)
    {
        $extensao = explode("/", $fType);
        return ($extensao) ? $extensao[1] : "pdf";
    }

    private function uploadFile($fileUploaod, $fileDelete = null)
    {
        $diretorio = "uploads/tmp_documentos";

        if (!is_dir($diretorio))
        {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = date('YmdHis') . rand(11111111111, 99999999999) . md5($this->limpaNomeArquivo($fileUploaod['name'])) . '.' . $this->extensaoFile($fileUploaod['type']);
        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($fileUploaod);
        $upload->setDiretorio($diretorio . '/');
        $upload->uploadFileSimple($novoNome);

        $bucket = model::configuracao()['bucketAction']['documentosFuncionarios'];

        $aws = new awsHelper();
        $aws->setNomeBucket($bucket);

        if (!is_null($fileDelete))
        {
            $aws->setNomeArquivo($fileDelete);
            $aws->apagar();
        }

        $aws->setNomeArquivo($novoNome);
        $aws->setFile($caminhoArquivoSalvo);
        $aws->setVisibilidade('private');
        $aws->subir();

        unlink($caminhoArquivoSalvo);

        return $novoNome;
    }

    private function filtraListaArquivos(array $files)
    {
        $listaArquivos = [];

        for ($i = 0; $i < count($files["name"]); $i++)
        {
            array_push($listaArquivos, [
                "name" => $files["name"][$i],
                "type" => $files["type"][$i],
                "tmp_name" => $files["tmp_name"][$i],
                "error" => $files["error"][$i],
                "size" => $files["size"][$i]
            ]);
        }

        return $listaArquivos;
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
