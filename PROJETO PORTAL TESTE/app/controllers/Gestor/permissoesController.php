<?php
class permissoes extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $codigoUsuarioLogado = $this->auth->userData('codigo');
        $permissoesGestorModel = new permissoesGestorModel();
        $where = "usuario.codigo > 1 AND usuario.status = 1 AND usuario.codigo != '{$codigoUsuarioLogado}'  AND usuario.tipo_entidade = 1 AND f.codigo > 1 AND f.status = 1 AND f.codigo_unidade = 1 ";

        if (!empty($filtro["filtro"]))
        {
            $filtro["filtro"] = trim($filtro["filtro"]);
            $conversorHelper = new conversaoHelper();
            $cpfConsulta = $conversorHelper->soNumero($filtro["filtro"]);

            if (!empty($cpfConsulta) && strlen($cpfConsulta) >= 11)
            {
                $where .= " AND f.cnpj_cpf like '%{$filtro['filtro']}%'";                        
            }
            else 
            {
                $where .= " AND (f.nome like '%{$filtro['filtro']}%' OR f.email like '%{$filtro['filtro']}%')";
            }
        }

        $dados["lista"] = $permissoesGestorModel->consultaUsuarioAll(
            [ 
                "usuario.codigo" => "", 
                "usuario.email" => "",
                "usuario.tipo_usuario" => "",
                "f.nome" => "",
                "f.cnpj_cpf" => "",
                "f.cnpj_cpf" => "",
                "t.nome as grupo" => "",
                "u.nome as nomeUnidade" => "",
            ],
            "
                INNER JOIN funcionario f ON usuario.codigo_funcionario = f.codigo
                INNER JOIN tipoUsuario t ON usuario.tipo_usuario = t.codigo
                INNER JOIN unidade u ON (u.codigo = f.codigo_unidade AND u.codigo = 1)
            ",
            $where,
            "f.nome ASC",
            25
        );

        $this->view('Gestor/permissoes/index', $dados);
    }

    public function usuario()
    {   
        $gestorsession = new GestorSession();
        $codigoUsuario = $this->GetParam("codigo");

        //implementação para que o usuario não faça edicao no seu proprio usuario
        $codigoUsuarioLogado = $this->auth->userData('codigo');    
        if($codigoUsuario == $codigoUsuarioLogado){
            $url = $this->getEstadoUrl('/permissoes/index_action');
            $gestorsession->flash("erro", "Atenção você não tem permisão para executar essa Ação")->location($url);
            exit;
        }


        $permissoes = new permissoesGestorModel();
        $listaPaginaPorUsuario = $permissoes->consultaPermissaoPaginaUsuario(null, null, null, null, $codigoUsuario);

        $usuario = new usuarioModel();
        $dadosUsuario = $usuario->consultaUsuarioPerfil(null, null, null, null, "usuario.codigo = {$codigoUsuario} AND usuario.status = 1 AND funcionario.status = 1", null, null, null);
        $idGrupo = $dadosUsuario[0]['codigoTipoUsuario'];

        $verificaPaginasGrupo = new paginaModel();
        $listaPaginaGrupo = $verificaPaginasGrupo->consultaPermissaoGrupo(null, null, null, null, "sugestaoPermissaoGrupo.codigo_grupo = {$idGrupo} AND sugestaoPermissaoGrupo.moduloGestor = 's'", null, "pagina.nome ASC", null);

        foreach ($listaPaginaPorUsuario as $index => $item)
        {
            if (!in_array($item['codigo'], array_column($listaPaginaGrupo, 'codigo')))
            {
                unset($listaPaginaPorUsuario[$index]);
            }
        }

        // Filtra as páginas que o usuário tem permissão
        $listaPaginaPorUsuario = array_filter($listaPaginaPorUsuario, function($item) use ($listaPaginaGrupo) {
            return in_array($item['codigo'], array_column($listaPaginaGrupo, 'codigo'));
        });


        $listaAcoesPorUsuario = $permissoes->listPermissionUser($codigoUsuario);
        $listaAcoesPorUsuario = array_column($listaAcoesPorUsuario, 'codigo_acoes');

        $model = new Model();
        $resultadoRemovePermisaoGrupo = $model->read(null, ['tipo_acao' => ''], 'sugestaoPermissaoAcao', null, "codigo_grupo = {$idGrupo} AND moduloGestor = 's'");    
        $resultadoRemovePermisaoGrupo = array_column($resultadoRemovePermisaoGrupo, 'tipo_acao');


        foreach ($listaPaginaPorUsuario as $key => $value)
        {
            $listAction = $this->listarAcaoPagina($value['codigo']);

            foreach ($listAction as $chaveR => $valorR)
            {
                if (!in_array($valorR['codigo'], $resultadoRemovePermisaoGrupo))
                {
                    unset($listAction[$chaveR]);
                }
            }

            $listaPaginaPorUsuario[$key]['acoes'] = $listAction;

            foreach ($listAction as $chave => $valor)
            {
                $listaPaginaPorUsuario[$key]['acoes'][$chave]['checked'] = in_array($valor['codigo'], $listaAcoesPorUsuario) ? 'checked' : '';
            }
        }

        
        //trazer so os que esta com pagina checada
        $listaPaginaChecada = [];
        
        foreach ($listaPaginaPorUsuario as $value)
        {
            
                if($value['paginaChecada'] == 'checked'){

                    $listaPaginaChecada[] = [
                            'codigo' => $value['codigo'],
                            'nome' => $value['nome'],
                            'acao' => $value['codigo']
                    ];
                }
                
        }
        $dados['listaPaginaPorUsuario'] = $listaPaginaPorUsuario;
        $this->view("Gestor/permissoes/usuario", $dados);

    }


    public function logs()
    { 
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $getModel = new Model();

        $gestorsession = new GestorSession();
        $codigoUsuario = $this->GetParam("codigo");

        //implementação para que o usuario não faça edicao no seu proprio usuario
        $codigoUsuarioLogado = $this->auth->userData('codigo');    
        if($codigoUsuario == $codigoUsuarioLogado){
            $url = $this->getEstadoUrl('/permissoes/index_action');
            $gestorsession->flash("erro", "Atenção você não tem permisão para executar essa Ação")->location($url);
            exit;
        }
        $wherePadrao = "id > 0 and codigo_usuario = '{$codigoUsuario}'";


        if (!empty($filtro["filtro"]))
        {
            $filtro["filtro"] = trim($filtro["filtro"]);
            $paginaAcao = $filtro["filtro"];

            if (!empty($paginaAcao))
            {
                $wherePadrao .= " AND (nome_pagina like '%{$filtro['filtro']}%' OR nome_acoes like '%{$filtro['filtro']}%')";                        
            }
           
        }
        $dados["lista"] = $getModel->readPaginate(null, null, 'log_permissoes', null, $wherePadrao, null, "id DESC", 25);

        $this->view('Gestor/permissoes/logs/index', $dados);

    }

    public function grupo()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "tipoUsuario.codigo > 0";

        if (!empty($filtro))
        {
            $filtro["filtro"] = trim($filtro["filtro"]);

            $conversorHelper = new conversaoHelper();
            $codigo = $conversorHelper->soNumero($filtro["filtro"]);

            if (!empty($codigo))
            {
                $where .= " AND tipoUsuario.codigo = {$filtro['filtro']}";
            }
            else 
            {
                $where .= " AND tipoUsuario.nome like '%{$filtro['filtro']}%'";
            }
        }

        $permissoes = new permissoesGestorModel();
        $dados["lista"] = $permissoes->listaGrupoPorPermissao(null, null, null, null, $where, null, 25, null);

        $this->view('Gestor/permissoes/grupo/index', $dados);
    }

    public function permissaoGrupo()
    {
        $codigoGrupo = $this->GetParam("codigo");

        $permissoes = new permissoesGestorModel();
        $dados['listaPaginaPorGrupo'] = $permissoes->consultaPermissaoPaginaGrupo(null, null, null, null, $codigoGrupo, null, null, null);

        $dados['listaAcoesPorGrupo'] = $permissoes->consultaPermissaoAcaoGrupo(null, null, null, null, $codigoGrupo, null, null, null);
        $this->view('Gestor/permissoes/grupo/grupo', $dados);
    }

    // Metodo responsável por atualizar as permissões dos usuarios
    public function atualizarPermissao()
    {
        $gestorsession = new GestorSession();
        $url = $_SERVER['HTTP_REFERER'];
        $resultado = false;

        try
        {   
            
            $modelTranzactionOperacao = new Model();
            $modelTranzactionOperacao->Db->beginTransaction();

            if ($_POST['codigoUsuario'])
            {
                $this->atualizarPermissaoPorUsuario($_POST['codigoUsuario'], $modelTranzactionOperacao, $_POST['paginasUsuarios'], $_POST['acoesUsuarios']);
            }

            $modelTranzactionOperacao->Db->commit();
            $resultado = true;
            $url = $this->getEstadoUrl('/permissoes/index_action');
        }
        catch (PDOException $e)
        {
            $modelTranzactionOperacao->Db->rollBack();
            $modelTranzactionOperacao->retornaCodigoDeErroBanco($e->errorInfo[1]);
            $resultado = false;
        }

        /* Thiago Barros - 11/10/2021 */
        if ($resultado && $_POST['codigoUsuario'])
        {
            try
            {
                $model = new Model();
                $model->update("forcaLoginUsuario", ["status" => 2], "status = 0 AND codigo_usuario = " . $_POST['codigoUsuario']);
                $model->insert("forcaLoginUsuario", [
                    "status" => 0, 
                    "codigo_usuario" => $_POST['codigoUsuario'], 
                    "data_cadastro" => date("Y-m-d H:i:s"),
                    "log" => "Alterado permissão de usuário" 
                ]);
            }
            catch (Exception $e)
            {}

            $gestorsession->flash("sucesso", "Atualização realizada com sucesso!")->location($url);
            exit;
        }

        $gestorsession->flash("erro", "Erro na atribuição de permissões!")->location($url);
        exit;
    }
 
    // Estas funções são responsáveis por popular a view de dados
    /***************************************************************************/
    // Esta função mostra todos os grupos
    /**/
    public function mostrarGruposGestor()
        /**/
    {
        /**/
        $permissoes = new permissoesGestorModel();
        /**/
        $resultado = $permissoes->listaGrupoPorPermissao();
        /**/
        echo json_encode($resultado);
        /**/
    }
    /**/// Esta função mostra todos os usuarios pertencente aos grupos escolhidos
    public function mostrarUsuariosGruposGestor()
    {
        $codigoGrupo = $this->GetParam('codigoGrupo');
        $usuarioModel = new permissoesGestorModel();
        $resultado = "";

        if ($codigoGrupo)
        {
            echo $this->retornaGrupoEscolhido($codigoGrupo);
        }
        else
        {
            $notFuncionario = $_SESSION['userData']['codigo_funcionario'];
            $whereRegra = "";

            if ($notFuncionario != 1)
            {
                $whereRegra = "and usuario.codigo != 1 and f.codigo != {$notFuncionario}";
            }

            $resultado = $usuarioModel->consultaUsuarioAll(null, [ 
                "usuario.codigo" => "", "CONCAT( f.nome, ' - ', t.nome ) nome" => ""],
                null,
                "inner join funcionario f on f.codigo = usuario.codigo_funcionario
                INNER JOIN tipoUsuario t ON t.codigo = usuario.tipo_usuario",
                "usuario.status = 1 AND usuario.tipo_entidade = 1 and f.status = 1 and f.codigo_unidade = 1 {$whereRegra}",
                null, 
                null, 
                null
            );
        }

        echo json_encode($resultado);
    }

    /***************************************************************************/

    public function gerenciarOrigemContrato()
    {
        $modelOrigemCoontrato = new Model();
        $dados['resultadoOrigem'] = $modelOrigemCoontrato->read(
            null,
            [
                "tipoOrigemIndicacao.codigo" => "",
                "tipoOrigemIndicacao.descricao" => "",
                "oc.codigo_origem" => "",
            ],
            'tipoOrigemIndicacao',
            "left join origemDesvioContrato oc on oc.codigo_origem = tipoOrigemIndicacao.codigo",
            null,
            null,
            "tipoOrigemIndicacao.codigo",
            null
        );

        $this->view('Gestor/configGestor/index', $dados);
    }

    public function cadastrarOrigemContrato()
    {
        $location = $_SERVER['HTTP_REFERER'];

        try
        {
            $gestorsession = new GestorSession();
            $origemDesvioContrato = new origemDesvioContratoModelGestor();
            $origemDesvioContrato->delete("codigo > 0");

            if (count($_POST['origens']) > 0)
            {
                foreach ($_POST['origens'] as $value)
                {
                    $origemDesvioContrato->insert(null, [
                        "codigo_origem" => $value,
                    ]);
                }
            }

            $gestorsession->flash('sucesso', "configuração de origens atualizada com sucesso")->location($location);
        }
        catch (Exception $e)
        {
            $gestorsession->flash('erro', "Erro ao atualizar a configurações informada")->location($location);
        }
    }

    public function checarPermissao()
    {
        $gestorsession = new GestorSession();
        $getgrupo = $this->GetParam('grupo');
        $getchecado = $this->GetParam('checado');
        $getpagina = $this->GetParam('pagina');
        $msg = "";
        $resultado = true;

        $settinUsuario = new usuarioModel();
        $getUsuarioPorGrupo = $settinUsuario->read(null, ['codigo' => ''], 'usuario', null, "usuario.tipo_usuario = {$getgrupo} and usuario.status = 1 and tipo_entidade = 1");

        $objConection = new Model();
        $objConection->Db->beginTransaction();

        try
        {
            if ($getchecado == 'true')
            {
                $objConection->_tabela = "sugestaoPermissaoGrupo";
                $objConection->insert(null, array(
                    "codigo_grupo" => $getgrupo,
                    "codigo_pagina" => $getpagina,
                    "log_edicao" => "",
                    "moduloGestor" => "s",
                ));

                $msg = "Permissão aplicada com sucessso";
            }

            if ($getchecado == 'false')
            {
                $objConection->_tabela = "sugestaoPermissaoGrupo";
                $objConection->delete("codigo_grupo = {$getgrupo} and codigo_pagina = {$getpagina}");
                $objConection->_tabela = "permissoesPagina";

                foreach ($getUsuarioPorGrupo as $value)
                {
                    $objConection->delete("codigo_pagina = {$getpagina} and codigo_usuario = {$value['codigo']}");
                }

                $msg = "Permissão removida com sucesso";
            }

            $objConection->Db->commit();
            $resultado = true;
        }
        catch (PDOException $e)
        {
            $objConection->Db->rollBack();
            $resultado = false;
        }

        if ($resultado && $getpagina == 134) // Página inicial gestor
        {
            $model= new Model();
            $listaCodigoUsuario = $model->read(null, ["codigo" => ""], "usuario", null, "status = 1 AND codigo > 1 AND tipo_usuario = {$getgrupo}", null, null, null, null);
            
            if (!empty($listaCodigoUsuario))
            {
                $listaCodigoUsuario = array_column($listaCodigoUsuario, "codigo");
                $codigos = implode(",", $listaCodigoUsuario);
                $model->_tabela = "permissoesPagina";
                $model->delete("codigo_usuario in({$codigos}) AND codigo_pagina IN (139)");

                if ($getchecado == "true")
                {
                    foreach ($listaCodigoUsuario as $index => $item)
                    {
                        $model->insert(null, [
                            "codigo_usuario" => $item,
                            "codigo_pagina" => "139",
                            "log_edicao" => "Permissão adicionada automaticamente ao habilitar acesso ao gestor",
                            "moduloGestor" => "n",
                        ]);
                    }
                }
            }
        }
        
        if ($resultado)
        {
            echo $gestorsession->toastSucesso("Sucesso", $msg, 4000)->toastShow();
            exit;
        }
        
        echo $gestorsession->toastErro("Alerta", "Falha ao tentar habilitar permissão", 4000)->toastShow();
        exit;
    }

    public function checarAcao()
    {
        $gestorsession = new GestorSession();
        $getgrupo = $this->GetParam('grupo');
        $acao = $this->GetParam('acao');
        $checado = $this->GetParam('checado');
        $msg = "";

        $settinUsuario = new usuarioModel();
        $getUsuarioPorGrupo = $settinUsuario->read(null, ['codigo' => ''], 'usuario', null, "usuario.tipo_usuario = {$getgrupo} and usuario.status = 1");

        $objConection = new Model();
        $objConection->Db->beginTransaction();

        try
        {
            if ($checado == 'true')
            {
                $resultPermissoes = $this->verificaPermissaoAction('sugestaoPermissaoAcao', $getgrupo, $acao, null, null);

                if ($resultPermissoes == false)
                {
                    $objConection->_tabela = "sugestaoPermissaoAcao";
                    $objConection->insert(null, array(
                        "codigo_grupo" => $getgrupo,
                        "tipo_acao" => $acao,
                        "log_edicao" => "",
                        "moduloGestor" => "s",
                    ));
                }
                    
                $msg = "Permissão ação aplicada com sucessso";
            }

            if ($checado == 'false')
            {
                $objConection->_tabela = "sugestaoPermissaoAcao";
                $objConection->delete("codigo_grupo = {$getgrupo} and tipo_acao = {$acao} and moduloGestor = 's'");
                $objConection->_tabela = "permissoes_acoes_gestor";

                if (count($getUsuarioPorGrupo) > 0)

                
                {
                    foreach ($getUsuarioPorGrupo as $value)
                    {
                        $objConection->delete("codigo_acoes = {$acao} and codigo_usuario = {$value['codigo']} and status = 1");
                    }
                }

                $msg = "Permissão ação removida com sucesso";
            }

            $objConection->Db->commit();
            echo $gestorsession->toastSucesso("Sucesso", $msg, 4000)->toastShow();
        }
        catch (PDOException $e)
        {
            $objConection->Db->rollBack();
            echo $gestorsession->toastErro("Alerta", "Falha ao tentar habilitar permissão", 4000)->toastShow();
        }
    }

    /** Thiago Barros - 10/10/2021 */
    public function buscaHashUsuario()
    {
        $codigo = $this->GetParam("codigo");
        $usuarioModel = new usuarioModel();
        $lista = $usuarioModel->read(null, ["senha" => ""], null, null, "codigo = {$codigo}");

        echo json_encode(["status" => (!empty($lista) ? true : false), "info" => $lista[0]["senha"]]);
        exit;
    }

    private function verificaPermissaoAction($tabela, $grupo = null, $acao = null, $pagina = null, $usuario = null)
    {
        $model = new Model();
        $result = [];

        if ($tabela == 'sugestaoPermissaoAcao')
        {
            $result = $model->read(null, ['codigo' => ''], 'sugestaoPermissaoAcao', null, "codigo_grupo = {$grupo} and tipo_acao = {$acao} and moduloGestor = 's'");
        }
        else if ($tabela == 'permissoes_acoes_gestor')
        {
            $result = $model->read(null, ['codigo' => ''], 'permissoes_acoes_gestor', null, "codigo_acoes = {$acao} and codigo_usuario = {$usuario}");
        }
        else
        {
            return false;
        }

        if (count($result) > 0)
        {
            return true;
        }

        return false;
    }

    private function listarAcaoPagina($codigo)
    {
        $resultado = [];
        try
        {
            $model = new Model();
            $where = "codigo > 0 and status = 1 and codigo_pagina = {$codigo}";
            $resultado = $model->read(null, null, 'acoes_gestor', null, $where, null, "ordenacao ASC, nome ASC");
        }
        catch (Exception $e)
        {
            $resultado = [];
        }

        return $resultado;
    }

    // Este método tem a responsabilidade de atribuir as configurações por usuario
    private function atualizarPermissaoPorUsuario($codigosUsuarios, $objConection, $paginasUsuarios, $acoesUsuarios)
    {
        $modelPermisaoPagina = new permissoesPaginaModel();
        // verifica se é um array de usuarios, caso não seja, converte-o para um array
        $codigosUsuarios = is_array($codigosUsuarios) ? $codigosUsuarios : [$codigosUsuarios];

        // Usando implode para juntar os valores em uma string separada por vírgulas
        $stringValores = implode(",", $paginasUsuarios);

        $stringacoes = implode(",", $acoesUsuarios);

        if(!empty($codigosUsuarios)){
            foreach ($codigosUsuarios as $codigoUsuario){
                $wherePaginas = "codigo_usuario = {$codigoUsuario} and moduloGestor = 's' and codigo_pagina NOT IN ($stringValores)";
                $getpaginaDelete = $modelPermisaoPagina->consultaPermissaoPagina(null, null, "permissoesPagina", null, $wherePaginas, null, null, null);
                
                if(!empty($getpaginaDelete)){
                    foreach ($getpaginaDelete as $datePagina){

                        $pagina = $datePagina['codigo_pagina'];

                        $modelgetPaggina = new Model();
                        $pagina = $modelgetPaggina->read(null , null, 'pagina', null, "codigo = {$pagina} and moduloGestor = 's' ");
                        //deleta permisao a paginas
                        $objConection->_tabela = "permissoesPagina";
                        $objConection->delete("codigo = {$datePagina['codigo']}");
                        //inserir log permissoes removidas
                        $objConection->_tabela = "log_permissoes";
                        $objConection->insert(null, [
                            "codigo_usuario" => $datePagina['codigo_usuario'],
                            "acao" => "Removida",
                            "codigo_pagina" => $datePagina['codigo_pagina'],
                            "data"=> date('Y-m-d H:i:s'),
                            "nome_pagina" => $pagina[0]['nome'],
                            "usuario_responsavel" => $_SESSION['dataEntidade'][0]['nome'],
                            "descricao" => "editada por {$_SESSION['dataEntidade'][0]['nome']} em ".date('d/m/Y H:i') . "| Pagina removida {$pagina[0]['nome']}" 
                        ]);
                    }
                }

                foreach ($paginasUsuarios as $paginas){

                    $wherePaginas = "codigo_usuario = {$codigoUsuario} and moduloGestor = 's' and codigo_pagina IN ($paginas)";
                    $getpaginaAll = $modelPermisaoPagina->consultaPermissaoPagina(null, null, "permissoesPagina", null, $wherePaginas, null, null, null);
                    if(empty($getpaginaAll)){
                        $modelgetPaggina = new Model();
                        $pagina = $modelgetPaggina->read(null , null, 'pagina', null, "codigo = {$paginas} and moduloGestor = 's' ");
                       
                       $objConection->_tabela = "permissoesPagina";
                       $objConection->insert(null, [
                            "codigo_usuario" => $codigoUsuario,
                            "codigo_pagina" => $paginas,
                            "log_edicao" => "editada por {$_SESSION['dataEntidade'][0]['nome']}  em ".date('d/m/Y H:i') . "| Edição por Usuario", 
                            "moduloGestor" => "s",
                         ]);
        
                        $objConection->_tabela = "log_permissoes";
                        $objConection->insert(null, [
                            "codigo_usuario" => $codigoUsuario,
                            "acao" => "Adicionada",
                            "codigo_pagina" => $paginas,
                            "data"=> date('Y-m-d H:i:s'),
                            "nome_pagina" => $pagina[0]['nome'],
                            "usuario_responsavel" => $_SESSION['dataEntidade'][0]['nome'],
                            "descricao" => "editada por {$_SESSION['dataEntidade'][0]['nome']} em ".date('d/m/Y H:i') . "| Pagina adicionada {$pagina[0]['nome']}" 
                        ]); 
                    }
                    
                    
                }
        }



        if(!empty($acoesUsuarios)){
            foreach ($codigosUsuarios as $codigoUsuario){
                $usuarioCodigo = $codigoUsuario;
                $responsavel = $_SESSION['dataEntidade'][0]['nome'];

                $whereGetAcoes = "codigo_usuario = {$codigoUsuario} and status = '1' and codigo_acoes NOT IN ($stringacoes)";
                $getacoesDelete = $modelPermisaoPagina->consultaPermissaoPagina(null, null, "permissoes_acoes_gestor", null, $whereGetAcoes, null, null, null);

                //deleta acoes usuario 
                if(!empty($getacoesDelete)){
                    foreach ($getacoesDelete as $dateAcoes){

                        $codigoAcoes = $dateAcoes['codigo_acoes'];

                        $modelgetAcoes = new Model();
                        $acoes = $modelgetAcoes->read(null , null, 'acoes_gestor', null, "codigo = {$codigoAcoes} and status = '1' ");
                        //deleta permisao a paginas
                        $objConection->_tabela = "permissoes_acoes_gestor";
                        $objConection->delete("codigo = {$dateAcoes['codigo']}");
                        //inserir log permissoes removidas
                        $objConection->_tabela = "log_permissoes";
                        $objConection->insert(null, [
                            "codigo_usuario" => $dateAcoes['codigo_usuario'],
                            "acao" => "Removida",
                            "codigo_acoes" => $dateAcoes['codigo_acoes'],
                            "data"=> date('Y-m-d H:i:s'),
                            "nome_acoes" => $acoes[0]['nome'],
                            "usuario_responsavel" => $responsavel,
                            "descricao" => "editada por {$responsavel} em ".date('d/m/Y H:i') . "| acão removida {$acoes[0]['nome']}" 
                        ]);
                    }
                    
                }

                foreach ($acoesUsuarios as $acoes){
                    $whereAcoes = "codigo_usuario = {$usuarioCodigo} and codigo_acoes IN ($acoes)";
                    $getAcoesAll = $modelPermisaoPagina->consultaPermissaoPagina(null, null, "permissoes_acoes_gestor", null, $whereAcoes, null, null, null);
                    if(empty($getAcoesAll)){


                        $modelgetAcoes = new Model();
                        $acoesName = $modelgetAcoes->read(null , null, 'acoes_gestor', null, "codigo = {$acoes} and status = '1' ");
                        
                        $objConection->_tabela = "permissoes_acoes_gestor";
                        $objConection->insert(null, [
                            "codigo_acoes" => $acoes,
                            "codigo_usuario" => $usuarioCodigo,
                            "status" => 1
                        ]);

                        $objConection->_tabela = "log_permissoes";
                        $objConection->insert(null, [
                            "codigo_usuario" => $usuarioCodigo,
                            "acao" => "Adicionada",
                            "codigo_acoes" => $acoes,
                            "nome_acoes" => $acoesName[0]['nome'],
                            "data"=> date('Y-m-d H:i:s'),
                            "usuario_responsavel" =>  $responsavel ,
                            "descricao" => "editada por {$responsavel} em ".date('d/m/Y H:i') . "| Acão adicionada {$acoesName[0]['nome']}" 
                        ]);
                    }
    
                     
                }
            }

        }

    }

        // // deletando permissões de ações de usuários
        // if (count($codigosUsuarios) > 0)
        // {
        //     foreach ($codigosUsuarios as $codigoUsuario)
        //     {

        //         // deletando permissões de páginas de usuários
        //         $objConection->_tabela = "permissoesPagina";
        //         $objConection->delete("codigo_usuario = {$codigoUsuario} AND moduloGestor = 's'");

        //         if (count($paginasUsuarios) > 0)
        //         {
        //             foreach ($paginasUsuarios as $value)
        //             {
        //                 $objConection->insert(null, [
        //                     "codigo_usuario" => $codigoUsuario,
        //                     "codigo_pagina" => $value,
        //                     "log_edicao" => "editada por {$_SESSION['dataEntidade'][0]['nome']}  em ".date('d/m/Y H:i') . "| Edição por Usuario", 
        //                     "moduloGestor" => "s",
        //                 ]);
        //             }
        //         }

        //         $objConection->_tabela = "permissoes_acoes_gestor";
        //         $objConection->delete("codigo_usuario = {$codigoUsuario}");

                // if (count($acoesUsuarios) > 0)
                // {
                //     foreach ($acoesUsuarios as $value)
                //     {
                //         $objConection->insert(null, [
                //             "codigo_usuario" => $codigoUsuario,
                //             "codigo_acoes" => $value,
                //             "status" => 1,
                //         ]);
                //     }
                // }
        //     }
        // }
    }

    private function retornaGrupoEscolhido($codigoGrupo)
    {
        $usuarioModel = new permissoesGestorModel();
        $listaUsuario = $usuarioModel->consultaUsuarioPorGrupo(null, null, null, null, " usuario.tipo_usuario = {$codigoGrupo} and usuario.status = 1 and funcionario.status = 1 and funcionario.codigo_unidade = 1", null, null, null);
        return json_encode($listaUsuario);
    }
}
