<?php

class permissaoDownload extends Controller
{
    public function index_Action()
    {
        if ($this->verificaAction(87) == true)
        {
            $condicaoEntidade = '';
        }
        else
        {
            if ($this->auth->userData('tipo_entidade') == 1)
            {
                $condicaoEntidade = ' and funcionario.codigo_unidade =' . $this->IdEntidade();
            }

            if ($this->auth->userData('tipo_entidade') == 2)
            {
                $condicaoEntidade = ' and funcionario.codigo_cliente =' . $this->IdEntidade();
            }

            if ($this->auth->userData('tipo_entidade') == 3)
            {
                $condicaoEntidade = ' and funcionario.codigo_contabilidade =' . $this->IdEntidade();
            }

            if ($this->auth->userData('tipo_entidade') == 4)
            {
                $condicaoEntidade = ' and funcionario.codigo_parceiro =' . $this->IdEntidade();
            }

            $condicional = 'tipoUsuario.status = 1 and tipoUsuario.codigo >=' . $this->auth->userData('tipo_usuario') . ' and usuario.codigo !=' . $this->auth->userData('codigo') . $condicaoEntidade;
        }

        $usuario = new usuarioModel();
        $listaUsuario = $usuario->consultaUsuario(null, null, null, null, $condicional, 'and usuario.status = 1', 'tipo_usuario ASC', null);
        $dados['listaUsuario'] = $listaUsuario;

        $empresaFuncionario = new empresaModel();
        $listaEmpresaFuncionario = $empresaFuncionario->consultaEmpresaFuncionario(null, null, 'funcionario', null, null, null, null, null);
        $dados['listaEmpresaFuncionario'] = $listaEmpresaFuncionario;

        $this->view('permissaoDownload', $dados);
    }

    public function listaDeAplicativos()
    {
        $aplicativo = new aplicativoModel();
        $representanteApp = new downloadRepresentanteModel();

        if ($this->auth->userData('tipo_usuario') <= 2)
        {
            $whereAplicativos = null;
            $listaAplicativo = $aplicativo->consultaAplicativoMaster(null, null, null, null, $whereAplicativos, null, null, null);

            $whereAplicativosRepresentante = null;
            $listaAppRepresentante = $representanteApp->downloadRepresentanteMasterLista(null, null, null, null, $whereAplicativosRepresentante, null, null, null);
        }

        if ($this->auth->userData('tipo_usuario') > 2)
        {
            $whereAplicativos = "permissoesDownload.codigo_usuario=" . $this->auth->userData('codigo');
            $listaAplicativo = $aplicativo->consultaAplicativoEntidades(null, null, null, null, $whereAplicativos, null, null, null);

            // $whereAplicativosRepresentante = "permissoesDownload.codigo_usuario=".$this->auth->userData('codigo');
            // $listaAppRepresentante = $representanteApp->downloadRepresentanteEntidadesLista(null, null, null, null, $whereAplicativosRepresentante, null, null, null);
        }

        // $dados['listaAplicativo'] = array_merge($listaAplicativo,$listaAppRepresentante);
        $dados['listaAplicativo'] = $listaAplicativo;

        $usuarioPermissoesDownload = new permissoesDownloadModel();
        $listaUsuarioPermissoesDownload = $usuarioPermissoesDownload->consultaPermissaoDownload(null, null, null, null, null, null, null, null);
        $dados['listaUsuarioPermissoesDownload'] = $listaUsuarioPermissoesDownload;

        $this->view('permissaoDownloadAplicativos', $dados);
    }

    public function atualizaPermissao()
    {
        $db = new permissoesDownloadModel();

        if (!is_null($_POST['inputAplicativos']))
        {
            foreach ($_POST['inputAplicativos'] as $chaveInput => $valorInput)
            {

                //  $stringValue = substr($chaveInput, 0, 1);
                //  if( $stringValue == 'A' ){
                $coluna = 'aplicativo_token';
                //   }
                //   if( $stringValue == 'R' ){
                //     $coluna    = 'aplicativo_token_representante';
                //   }

                if ($valorInput == 1)
                {
                    $db->insert(null, array(
                        "codigo_usuario" => $this->getParam('codUsuario'),
                        "" . $coluna . "" => $chaveInput
                    ));

                    $perUsuarioAtual = $db->read(null, null, null, null, 'codigo_usuario =' . $_SESSION['userData']['codigo'] . ' and ' . $coluna . ' = "' . $chaveInput . '"', null, null, null);
                    if (count($perUsuarioAtual) < 1)
                    {
                        $db->insert(null, array(
                            "codigo_usuario" => $_SESSION['userData']['codigo'],
                            "" . $coluna . "" => $chaveInput
                        ));
                    }
                }

                if ($valorInput == 0)
                {
                    $db->delete('codigo_usuario=' . $this->getParam('codUsuario') . ' and ' . $coluna . ' = "' . $chaveInput . '"');
                }
            }

            echo "!1/Permissões atualizadas com sucesso!";
        }
        else
        {
            echo "/Nenhuma permissão foi modificada!";
        }
    }
}
