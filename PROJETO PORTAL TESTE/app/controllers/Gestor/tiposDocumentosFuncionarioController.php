<?php

class tiposDocumentosFuncionario extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = " codigo > 0 AND ativo = 1 ";

        $tiposDocumentos = new tiposDocumentosFuncionarioGestorModel();
        $dados['tiposDocumentos'] = $tiposDocumentos->Consulta($where);

        $this->view('Gestor/tiposDocumentosFuncionarios/index', $dados);
    }

    public function filtro($filtro)
    {
        $where = " documentosFuncionarios.status <> 2 ";

        if (isset($filtro['tipo_documento']) && !empty($filtro['tipo_documento']) && $filtro['tipo_documento'] != "null")
        {
            $tDoc = ((int)$filtro['tipo_documento']) - 1;
            $where .= " and documentosFuncionarios.publico = {$tDoc} ";
        }

        if (isset($filtro['codigo_funcionario']) && !empty($filtro['codigo_funcionario']) && $filtro['codigo_funcionario'] != "null")
        {
            $where .= " and documentosFuncionarios.codigo_funcionario = {$filtro['codigo_funcionario']} ";
        }

        if (isset($filtro['nome']) && !empty($filtro['nome']))
        {
            if (is_numeric($filtro['nome']))
            {
                $where .= " and documentosFuncionarios.codigo = {$filtro['nome']} ";
            }
            else
            {
                $where .= " and documentosFuncionarios.nome_arquivo like '%{$filtro['nome']}%' ";
            }
        }

        $docModel = new documentosFuncionarioGestorModel();
        return $docModel->consulta($where);
    }

    public function gravar()
    {
        $gestorsession = new GestorSession();

        $data['nome'] = trim($_POST['nome']);
        $data['codigo_usuario'] = $this->authUserData('codigoFuncionario');

        $docModel = new tiposDocumentosFuncionarioGestorModel();
        $ret = $docModel->Gravar($data);

        if (is_bool($ret) && $ret)
        {
            echo $gestorsession->toastSucesso('Atenção', 'Tipo de documento salvo com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro('Erro', $ret, 4000)->toastShow();
        exit;
    }

    public function atualizar()
    {
        $gestorsession = new GestorSession();

        $data['codigo'] = $_POST['codigo'];
        $data['nome'] = trim($_POST['nome']);
        $data['codigo_usuario'] = $this->authUserData('codigoFuncionario');

        $docModel = new tiposDocumentosFuncionarioGestorModel();
        $ret = $docModel->Atualizar($data);

        if (is_bool($ret) && $ret)
        {
            echo $gestorsession->toastSucesso('Atenção', 'Tipo de documento atualizado com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro('Erro', $ret, 4000)->toastShow();
        exit;
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();

        $data['codigo'] = $_POST['codigo'];
        $data['ativo'] = 2;
        $data['nome'] = $_POST['codigo'];
        $data['codigo_usuario'] = $this->authUserData('codigoFuncionario');

        $docModel = new tiposDocumentosFuncionarioGestorModel();
        $ret = $docModel->Remover($data);

        if (is_bool($ret) && $ret)
        {
            echo $gestorsession->toastSucesso('Atenção', 'Tipo de documento removido com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
            exit;
        }

        echo $gestorsession->toastErro('Erro', $ret, 4000)->toastShow();
        exit;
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
