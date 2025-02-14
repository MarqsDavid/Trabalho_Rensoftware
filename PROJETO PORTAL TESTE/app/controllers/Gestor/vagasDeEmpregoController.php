<?php


class vagasDeEmprego extends Controller
{
    public function inutilizado()
    {
        // public function retornaDepartamentos()
        // {
        //     $vaga = new vagaDeEmpregoGestorModel();
        //     echo( json_encode($vaga->departamentos()));
        // }

        // public function cadastrar()
        // {
        //     $gestorsession = new GestorSession();
        //     $vaga = new vagaDeEmpregoGestorModel();

        //     if($_POST['nomeVaga'] == '' || $_POST['descricaoVaga'] == '' || $_POST['departamento_codigo'] == '' )
        //     {
        //         $arrCamposVazios = [];
        //         if($_POST['nomeVaga'] == '')
        //         {
        //             $arrCamposVazios[] = 'nomeVaga';
        //         }
        //         if($_POST['descricaoVaga'] == '')
        //         {
        //             $arrCamposVazios[] = 'descricaoVaga';
        //         }
        //         if($_POST['departamento_codigo'] == '')
        //         {
        //             $arrCamposVazios[] = 'departamento_codigo';
        //         }
        //         echo $gestorsession->toastErro(
        //             'Todos os campos são de preenchimento obrigatório', "", 8000
        //         )
        //         ->camposErros($arrCamposVazios)
        //         ->toastShow();
        //         exit;
        //     }
        //     try
        //     {
        //         $arrDados = [
        //             "departamento_codigo" => $_POST['departamento_codigo'],
        //             "nome"                => $_POST['nomeVaga'],
        //             "descricao"           => $_POST['descricaoVaga'],
        //             "status"              => "s",
        //             "data_cad"            => date('Y-m-d'),
        //         ];
        //         $vaga->insert( null, $arrDados );
        //         echo $gestorsession->toastSucesso('Atenção', "Vaga de emprego cadastrada com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        //     } catch (PDOException $e) {
        //         $vaga->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro($vaga->retornoCodigoErroBanco,'', 8000)->toastShow();
        //     }
        // }

        // public function editar()
        // {
        //     $codigo  = $_POST['codigoParametro'];
        //     $vaga    = new vagaDeEmpregoGestorModel();
        //     $where   = "codigo = {$codigo}";
        //     $resultado = $vaga->selectPorId( $where )[0];
        //     echo json_encode($resultado);
        // }


        // public function deletar()
        // {
        //     $gestorsession = new GestorSession();
        //     $codigo = $this->getParam('codigo');

        //     $vaga = new vagaDeEmpregoGestorModel();
        //     try {
        //         $vaga->delete("codigo = ".$codigo);

        //         $url = $this->getEstadoUrl('/vagasDeEmprego/index_action');
        //         echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($url)->toastShow();

        //     } catch (PDOException $e) {
        //         $vaga->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro('Erro', $vaga->retornoCodigoErroBanco, 8000)->toastShow();exit;
        //     }
        // }

        // public function departamento()
        // {
        //     $model = new Model();
        //     $conversor = new conversaoHelper();
        //     $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        //     $where  = "vagasEmpregoDepartamento.codigo > 0";

        //     if ($filtro['nome'] != '') {

        //         $filtroNome = trim($filtro['nome']);

        //         if ($conversor->isInt($filtroNome)) {
        //             $filtroInt = $conversor->soNumero($filtroNome);
        //             $where .= " and vagasEmpregoDepartamento.codigo = {$filtroInt}";
        //         } elseif (is_string($filtroNome)) {
        //             $where .= " and vagasEmpregoDepartamento.nome LIKE '%{$filtroNome}%'";
        //         }
        //     }

        //     $dados['departamentos'] = $model->readPaginate( null, [
        //         "codigo" => "",
        //         "nome"   => "",
        //         "(select group_concat(nome SEPARATOR ', ') from tecnologiasVagasEmprego where vagasEmpregoDepartamentoId = vagasEmpregoDepartamento.codigo) tecnologias"   => "",
        //     ], 'vagasEmpregoDepartamento', null, $where, null, null, 25 );
        //     $this->view( 'Gestor/vagasDeEmpregoDepartamento/index', $dados );
        // }

        // public function novoDepartamento()
        // {
        //     $gestorsession = new GestorSession();
        //     $vaga = new vagaDeEmpregoGestorModel();

        //     if($_POST['nomeDep'] == '')
        //     {
        //         echo $gestorsession->toastErro(
        //             'O nome não pode ficar vazio', "", 8000
        //         )
        //         ->camposErros(['nomeDep'])
        //         ->toastShow();
        //         exit;
        //     }
        //     try
        //     {
        //         $arrDados = [
        //             "nome"     => $_POST['nomeDep'],
        //             "data_cad" => date('Y-m-d'),
        //         ];
        //         $model = new Model();
        //         $model->insert( 'vagasEmpregoDepartamento', $arrDados );

        //         echo $gestorsession->toastSucesso('Atenção', "Departamento criado com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        //     } catch (PDOException $e) {
        //         $vaga->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro($vaga->retornoCodigoErroBanco,'', 8000)->toastShow();
        //     }
        // }

        // public function editarDep()
        // {
        //     $codigo  = $_POST['codigoParametro'];
        //     $model   = new Model();
        //     $model->_tabela = 'vagasEmpregoDepartamento';
        //     $where   = "codigo = {$codigo}";
        //     $resultado = $model->read( null, null, null, null, $where )[0];
        //     echo json_encode($resultado);
        // }

        // public function editarDepartamento()
        // {
        //     $gestorsession = new GestorSession();
        //     $vaga = new vagaDeEmpregoGestorModel();

        //     if($_POST['nomeDepEdit'] == '')
        //     {
        //         echo $gestorsession->toastErro(
        //             'O nome não pode ficar vazio', "", 8000
        //         )
        //         ->camposErros(['nomeDepEdit'])
        //         ->toastShow();
        //         exit;
        //     }

        //     $model = new Model();
        //     try
        //     {
        //         $arrDados = [
        //             "nome" => $_POST['nomeDepEdit'],
        //         ];

        //         $model->update( 'vagasEmpregoDepartamento', $arrDados, 'codigo = '. $_POST['codigoDep'] );

        //         echo $gestorsession->toastSucesso('Atenção', "Departamento editado com sucesso")->redirect($_SERVER['HTTP_REFERER'])->toastShow();

        //     } catch (PDOException $e) {

        //         $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro($model->retornoCodigoErroBanco,'', 8000)->toastShow();
        //     }
        // }

        // public function deletarDep()
        // {
        //     $gestorsession = new GestorSession();
        //     $codigo = $this->getParam('codigo');

        //     $model = new Model();

        //     try {

        //         $model->_tabela = 'vagasEmpregoDepartamento';
        //         $model->delete("codigo = ".$codigo);

        //         echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();

        //     } catch (PDOException $e) {
        //         $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)->toastShow();exit;
        //     }
        // }

        // public function competencias()
        // {
        //     $model = new Model();

        //     $conversor = new conversaoHelper();
        //     $filtro    = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        //     $where  = "tecnologiasVagasEmprego.codigo > 0";

        //     if ($filtro['nome'] != '') {

        //         $filtroNome = trim($filtro['nome']);

        //         if ($conversor->isInt($filtroNome)) {
        //             $filtroInt = $conversor->soNumero($filtroNome);
        //             $where .= " and tecnologiasVagasEmprego.codigo = {$filtroInt}";
        //         } elseif (is_string($filtroNome)) {
        //             $where .= " and tecnologiasVagasEmprego.nome LIKE '%{$filtroNome}%'";
        //         }
        //     }

        //     $dados['competencias'] = $model->readPaginate( null,  null,  'tecnologiasVagasEmprego',  null,  $where,  null,  null,  25 );
        //     $this->view( 'Gestor/vagasDeEmpregoConhecimentos/index',$dados);
        // }

        // public function adicionarCompetencia()
        // {
        //     $gestorsession = new GestorSession();
        //     $vaga = new vagaDeEmpregoGestorModel();

        //     if($_POST['nomeCompetencia'] == '')
        //     {
        //         echo $gestorsession->toastErro(
        //             'O nome não pode ficar vazio', "", 8000
        //         )
        //         ->camposErros(['nomeCompetencia'])
        //         ->toastShow();
        //         exit;
        //     }
        //     $model = new Model();
        //     try
        //     {
        //         $arrDados = [
        //             "nome"     => $_POST['nomeCompetencia'],
        //             "data_cad" => date('Y-m-d'),
        //         ];
        //         if( isset($_POST['codigoCompetencia']) && $_POST['codigoCompetencia'] != '' ){
        //             $where = "codigo = ".$_POST['codigoCompetencia'];
        //             $model->update( 'tecnologiasVagasEmprego', $arrDados, $where );
        //         }else{
        //             $model->insert( 'tecnologiasVagasEmprego', $arrDados );
        //         }
        //         echo $gestorsession->toastSucesso( 'Atenção', "Competência criada com sucesso")
        //             ->redirect($_SERVER['HTTP_REFERER'])
        //             ->toastShow();

        //     } catch (PDOException $e) {
        //         $vaga->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro($vaga->retornoCodigoErroBanco,'', 8000)->toastShow();
        //     }
        // }

        // public function editarCompetencia()
        // {
        //     $model = new Model();
        //     $model->_tabela = 'tecnologiasVagasEmprego';
        //     $codigo  = $_POST['codigoParametro'];
        //     $where   = "codigo = {$codigo}";
        //     $resultado = $model->read( null, [
        //         "tecnologiasVagasEmprego.codigo codigoCompetencia" => "",
        //         "tecnologiasVagasEmprego.nome nomeCompetencia"  => "",
        //     ], null, null, $where )[0];
        //     echo json_encode($resultado);
        // }

        // public function deletarCompetencia()
        // {
        //     $gestorsession = new GestorSession();
        //     $codigo = $this->getParam('codigo');

        //     $model = new Model();

        //     try {

        //         $model->_tabela = 'tecnologiasVagasEmprego';
        //         $model->delete("codigo = ".$codigo);

        //         echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();

        //     } catch (PDOException $e) {
        //         $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
        //         echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)->toastShow();exit;
        //     }
        // }
        $_;
    }

    /**
     *
     *
     *
     *
     *
     *
     * Aqui entra as novas funcionalidades da nova forma de corruculo
     */

    public function index_Action()
    {
        // $vaga      = new vagaDeEmpregoGestorModel();
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "cand.codigo > 0";

        if ($filtro['nome'] != '')
        {

            $filtroNome = trim($filtro['nome']);

            if ($conversor->isInt($filtroNome))
            {
                $filtroInt = $conversor->soNumero($filtroNome);
                $where .= " and cand.codigo = {$filtroInt}";
            }
            elseif (is_string($filtroNome))
            {
                $where .= " and (cand.nome LIKE '%{$filtroNome}%' or vev.nome LIKE '%{$filtroNome}%')";
            }
        }

        $_ = null;
        $model = new Model();
        $dados['candidatos'] = $model->readPaginate($_,
            [
                "cand.codigo" => "",
                "cand.nome" => "",
                "cand.email" => "",
                "cand.contato" => "",
                "vev.nome vaga" => "",
                "cand.anexo anexo" => "",
                "date_format(cand.data_cad,'%d/%m/%Y') candidatura" => "",
            ],
            'vagas_de_emprego_condidatos cand',
            "INNER JOIN vagas_de_empregos_Vagas vev ON cand.codigoVaga = vev.codigo"
            , $where, $_, 'cand.codigo desc', 25);

        $this->view('Gestor/vagasDeEmprego/candidato', $dados);
    }

    public function candidatoVisualizar()
    {
        $_ = null;
        $codigo = $this->getParam('codigo');
        $model = new Model();
        $dadosCandidato = $model->read($_,
            [
                "cand.codigo candidatoCod" => "",
                "cand.codigoVaga vagaCod" => "",
                "cand.nome candidatoNome" => "",
                "cand.sobrenome candidatoSobrenome" => "",
                "cand.email candidatoMail" => "",
                "cand.cpfCnpj candidatocpfCnpj" => "",
                "cand.contato candidatoFone" => "",
                "concat(c.nome,' - ',uf.sigla) as localizacao" => "",
                "vev.nome vaga" => "",
                "cand.anexo anexo" => "",
                "date_format(cand.data_cad,'%d/%m/%Y') candidatura" => "",
                "cand.descricao" => "",

                // Novos
                "cand.nascimento" => "",
                "cand.deficiencia" => "",
                "cand.descricaoDeficiencia" => "",
                "cand.genero" => "",
                "cand.cep" => "",
                "cand.endereco" => "",
                "cand.experienciaProfissional" => "",
                "cand.experienciaProfissionalCargo" => "",
                "cand.experienciaProfissionalEmpregador" => "",
                "cand.experienciaProfissionalEstado" => "",
                "cand.experienciaProfissionalCidade" => "",
                "cand.experienciaProfissionalDataInicio" => "",
                "cand.experienciaProfissionalTermino" => "",
                "cand.experienciaProfissionalDescricao" => "",
                "cand.trabalhoAtual" => "",
                "cand.resumoProfissional" => "",
            ],
            'vagas_de_emprego_condidatos cand',
            "INNER JOIN vagas_de_empregos_Vagas vev ON cand.codigoVaga = vev.codigo
         INNER JOIN cidade c on c.codigo = cand.cidade
         INNER JOIN uf on uf.codigo = c.codigo_uf",
            "cand.codigo = {$codigo}");

        $codigoCandidato = $dadosCandidato[0]['candidatoCod'];
        $codigoVaga = $dadosCandidato[0]['vagaCod'];

        $dados['candidato'] = $dadosCandidato;

        $whereUtil = "codigoCandidato = {$codigoCandidato} and codigoVaga = {$codigoVaga}";

        $dados['formacaoAcad'] = $model->read($_, $_, 'vagas_de_emprego_condidatos_formacao_academica', $_, $whereUtil);
        $dados['competencia'] = $model->read($_, $_, 'vagas_de_emprego_condidatos_competencia', $_, $whereUtil);

        $this->view('Gestor/vagasDeEmprego/candidatoInterno', $dados);
    }

    public function curriculo()
    {
        $_ = null;
        $model = new Model();
        $where = "codigo = " . $this->GetParam('candidato');
        $response = $model->read(
            $_, $_, 'vagas_de_emprego_condidatos', $_, $where);

        $bucket = model::configuracao();
        $aws = new awsHelper();

        $aws->setNomeArquivo('banco_de_curriculo_site' . '/' . $response[0]['anexo']);
        $aws->setNomeBucket($bucket['bucketAction']['anexoPedido']);
        $aws->baixar(60);
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $vaga = new vagaDeEmpregoGestorModel();

        $fields = [
            'nomeVagaEdit',
            'descricaoVagaEdit',
            'cargosRecursosEdit'
        ];

        $arrCamposVazios = [];
        foreach ($fields as $keyK => $valueT)
        {
            if (empty($_POST[$valueT]))
            {
                $arrCamposVazios[] = $valueT;
            }
        }
        if (count($arrCamposVazios) > 0)
        {
            echo $gestorsession->toastErro(
                'Todos os campos são de preenchimento obrigatório', "", 8000
            )
                ->camposErros($arrCamposVazios)
                ->toastShow();
            exit;
        }
        try
        {
            $arrDados = [
                "cargoRecursosCodigo" => $_POST['cargosRecursosEdit'],
                "nome" => $_POST['nomeVagaEdit'],
                "descricao" => $_POST['descricaoVagaEdit'],
                "status" => $_POST['statusVagEdi'],
            ];

            $vaga->update(null, $arrDados, "codigo = {$_POST['codigoVagaEdit']}");
            echo $gestorsession->toastSucesso(
                'Atenção', "Vaga de emprego editada com sucesso"
            )->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();

        }
        catch (PDOException $e)
        {
            $vaga->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro($vaga->retornoCodigoErroBanco, '', 8000)->toastShow();
        }
    }

    public function criarVagaDeEmprego()
    {
        $this->view('Gestor/vagasDeEmprego/index');
    }

    // Competência
    ///////////////////////////////////////////////////////////////////////
    public function competencia()
    {
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "codigo > 0";
        if ($filtro['nome'] != '')
        {
            $filtroNome = trim($filtro['nome']);
            if ($conversor->isInt($filtroNome))
            {
                $filtroInt = $conversor->soNumero($filtroNome);
                $where .= " and codigo = {$filtroInt}";
            }
            elseif (is_string($filtroNome))
            {
                $where .= " and descricao LIKE '%{$filtroNome}%'";
            }
        }

        // if($filtro['status'] != '')
        // {
        //     $where .= " and status = '{$filtro['status']}'";
        // }

        $model = new Model();
        $_ = null;
        $dados['competencia'] = $model->readPaginate($_, $_, 'vagas_de_empregos_competencia', $_, $where, $_, $_, 25);
        $this->view('Gestor/vagasDeEmprego/_paginas/competencias', $dados);
    }

    public function competenciaCadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeCompetenciaCad']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeCompetenciaCad'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeCompetenciaCad'],
            "data_cad" => date('Y-m-d'),
        ];
        $model = new Model();
        try
        {
            $model->insert('vagas_de_empregos_competencia', $arrDados);
            echo $gestorsession->toastSucesso(
                '', "Cadastro realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeCompetenciaCad'])
                ->toastShow();
        }
    }

    public function getCompetencia()
    {
        $model = new Model();
        $_ = null;
        $cod = $_POST['codigoParametro'];
        $where = "codigo = {$cod}";
        $response = $model->read($_, $_, 'vagas_de_empregos_competencia', $_, $where);
        echo json_encode($response[0]);
    }

    public function competenciaEditar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeCompetenciaEdi'] || empty($_POST['codigoCompetenciaEdi'])))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeCompetenciaEdi'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeCompetenciaEdi'],
            "status" => $_POST['statusCompEdi'],
        ];
        $model = new Model();
        try
        {
            $model->update('vagas_de_empregos_competencia', $arrDados, "codigo = " . $_POST['codigoCompetenciaEdi']);
            echo $gestorsession->toastSucesso(
                '', "Edição realizada com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeCompetenciaCad'])
                ->toastShow();
        }
    }

    public function competenciaExcluir()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->getParam('codigo');
        $model = new Model();
        try
        {
            $model->_tabela = 'vagas_de_empregos_competencia';
            $model->delete("codigo = " . $codigo);

            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')
                ->redirect($_SERVER['HTTP_REFERER'])->toastShow();

        }
        catch (PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)
                ->toastShow();
            exit;
        }
    }

    // requisitos 
    ///////////////////////////////////////////////////////////////////////
    public function requisitos()
    {
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "codigo > 0";
        if ($filtro['nome'] != '')
        {
            $filtroNome = trim($filtro['nome']);
            if ($conversor->isInt($filtroNome))
            {
                $filtroInt = $conversor->soNumero($filtroNome);
                $where .= " and codigo = {$filtroInt}";
            }
            elseif (is_string($filtroNome))
            {
                $where .= " and descricao LIKE '%{$filtroNome}%'";
            }
        }

        // if($filtro['status'] != '')
        // {
        //     $where .= " and status = '{$filtro['status']}'";
        // }

        $model = new Model();
        $_ = null;
        $dados['requisitos'] = $model->readPaginate($_, $_, 'vagas_de_empregos_requisitos', $_, $where, $_, $_, 25);
        $this->view('Gestor/vagasDeEmprego/_paginas/requisitos', $dados);
    }

    public function requisitosCadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeRequisitoCad']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeRequisitoCad'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeRequisitoCad'],
            "data_cad" => date('Y-m-d'),
        ];
        $model = new Model();
        try
        {
            $model->insert('vagas_de_empregos_requisitos', $arrDados);
            echo $gestorsession->toastSucesso(
                '', "Cadastro realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeRequisitoCad'])
                ->toastShow();
        }
    }

    public function requisitosEditar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeRequisitoEdi']) || empty($_POST['codigoRequisitoEdi']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeRequisitoEdi'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeRequisitoEdi'],
            "status" => $_POST['statusReqEdi'],
        ];
        $model = new Model();
        try
        {
            $model->update('vagas_de_empregos_requisitos', $arrDados, "codigo = " . $_POST['codigoRequisitoEdi']);
            echo $gestorsession->toastSucesso(
                '', "Edição realizada com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('', $model->retornoCodigoErroBanco, 8000)->camposErros(['nomeRequisitoEdi'])->toastShow();
        }
    }

    public function getRequisitos()
    {
        $model = new Model();
        $_ = null;
        $cod = $_POST['codigoParametro'];
        $where = "codigo = {$cod}";
        $response = $model->read($_, $_, 'vagas_de_empregos_requisitos', $_, $where);
        echo json_encode($response[0]);
    }

    public function requisitosExcluir()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->getParam('codigo');
        $model = new Model();

        try
        {
            $model->_tabela = 'vagas_de_empregos_requisitos';
            $model->delete("codigo = " . $codigo);

            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')->redirect($_SERVER['HTTP_REFERER'])->toastShow();
        }
        catch (PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)->toastShow();
            exit;
        }
    }

    // cargos e recursos 
    ///////////////////////////////////////////////////////////////////////
    public function cargoRecursos()
    {
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "codigo > 0";
        if ($filtro['nome'] != '')
        {
            $filtroNome = trim($filtro['nome']);
            if ($conversor->isInt($filtroNome))
            {
                $filtroInt = $conversor->soNumero($filtroNome);
                $where .= " and codigo = {$filtroInt}";
            }
            elseif (is_string($filtroNome))
            {
                $where .= " and descricao LIKE '%{$filtroNome}%'";
            }
        }

        // if($filtro['status'] != '')
        // {
        //     $where .= " and status = '{$filtro['status']}'";
        // }

        $model = new Model();
        $_ = null;
        $dados['cargoRecursos'] = $model->readPaginate($_, $_, 'vagas_de_empregos_cargosRecursos', $_, $where, $_, $_, 25);
        $this->view('Gestor/vagasDeEmprego/_paginas/cargosRecursos', $dados);
    }

    public function cargoRecursosCadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeRecursoCad']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeRecursoCad'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeRecursoCad'],
            "data_cad" => date('Y-m-d'),
        ];
        $model = new Model();
        try
        {
            $model->insert('vagas_de_empregos_cargosRecursos', $arrDados);
            echo $gestorsession->toastSucesso(
                '', "Cadastro realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeRecursoCad'])
                ->toastShow();
        }
    }

    public function getCargoRecursos()
    {
        $model = new Model();
        $_ = null;
        $cod = $_POST['codigoParametro'];
        $where = "codigo = {$cod}";
        $response = $model->read($_, $_, 'vagas_de_empregos_cargosRecursos', $_, $where);
        echo json_encode($response[0]);
    }

    public function cargoRecursosEditar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeRecursoEdit']) || empty($_POST['codigoRecursoEdit']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeRecursoEdit'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeRecursoEdit'],
            "status" => $_POST['statusCarEdi'],
        ];
        $model = new Model();
        try
        {
            $model->update('vagas_de_empregos_cargosRecursos', $arrDados, "codigo = " . $_POST['codigoRecursoEdit']);
            echo $gestorsession->toastSucesso(
                '', "Edição realizada com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeRecursoEdit'])
                ->toastShow();
        }
    }

    public function cargoRecursosExcluir()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->getParam('codigo');
        $model = new Model();
        try
        {
            $model->_tabela = 'vagas_de_empregos_cargosRecursos';
            $model->delete("codigo = " . $codigo);

            echo $gestorsession->toastSucesso('Sucesso', 'excluido com sucesso')
                ->redirect($_SERVER['HTTP_REFERER'])->toastShow();

        }
        catch (PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro('Erro', $model->retornoCodigoErroBanco, 8000)
                ->toastShow();
            exit;
        }
    }

    // Vagas 
    ////////////////////////////////////////////////
    public function vagas()
    {
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "v.codigo > 0";
        if ($filtro['nome'] != '')
        {
            $filtroNome = trim($filtro['nome']);
            if ($conversor->isInt($filtroNome))
            {
                $filtroInt = $conversor->soNumero($filtroNome);
                $where .= " and v.codigo = {$filtroInt}";
            }
            elseif (is_string($filtroNome))
            {
                $where .= " and v.nome LIKE '%{$filtroNome}%'";
            }
        }

        if ($filtro['status'] != '')
        {
            $where .= " and v.status = '{$filtro['status']}'";
        }

        $model = new Model();
        $_ = null;

        $vagasEmprego = $model->readPaginate($_, [
            "v.codigo codigo" => "",
            "v.nome nome" => "",
            "r.descricao cargoRecursosCodigo" => "",
            "DATE_FORMAT(v.data_cad, '%d/%m/%Y') data_cad" => "",
            "v.status status" => "",
        ],
            'vagas_de_empregos_Vagas v',
            "INNER JOIN vagas_de_empregos_cargosRecursos r ON r.codigo = v.cargoRecursosCodigo",
            $where, $_, 'v.codigo desc', 25);

        foreach ($vagasEmprego['dados'] as $key => $vaga)
        {
            $whereC = "vc.codigoVaga = {$vaga['codigo']}";
            $vagasEmprego['dados'][$key]['competencias'] =
                $model->read($_, ["c.descricao" => ""], 'vagas_de_empregos_competencia c',
                    "inner join vagas_de_emprego_vagas_competencia vc on vc.codigoCompetencia = c.codigo"
                    , $whereC);

            $whereR = "vr.codigoVaga = {$vaga['codigo']}";
            $vagasEmprego['dados'][$key]['requisitos'] =
                $model->read($_, ["r.descricao" => ""], 'vagas_de_empregos_requisitos r',
                    "inner join vagas_de_emprego_vagas_requisitos vr on vr.codigoRequisito = r.codigo"
                    , $whereR);

            $whereB = "vb.codigoVaga = {$vaga['codigo']}";
            $vagasEmprego['dados'][$key]['beneficios'] =
                $model->read($_, ["b.descricao" => ""], 'vagas_de_empregos_beneficios b',
                    "inner join vagas_de_emprego_vagas_beneficios vb on vb.codigoBeneficio = b.codigo"
                    , $whereB);
        }

        $dados['vagas'] = $vagasEmprego;

        $this->view('Gestor/vagasDeEmprego/_paginas/vagas', $dados);
    }

    public function getCargosRecursosAjax()
    {
        $model = new Model();
        $response = $model->read(null, [
            'codigo' => '',
            'descricao as nome' => '',
        ], 'vagas_de_empregos_cargosRecursos');

        echo json_encode($response);
    }

    public function vagasCadastrar()
    {
        $gestorsession = new GestorSession();

        $errorCampos = [];
        $campos = [
            'cargosRecursosCad',
            'nomeVagaCad',
            'descricaoVagaCad',
        ];
        foreach ($campos as $keyK => $valueV)
        {
            if (empty($_POST[$valueV]))
            {
                $errorCampos[] = $valueV;
            }
        }
        if (count($errorCampos) > 0)
        {
            echo $gestorsession->toastErro(
                'Verifique todos os campos e tente novamente',
                "",
                8000
            )->camposErros($errorCampos)
                ->toastShow();
            exit;
        }

        $arrDados = [
            "cargoRecursosCodigo" => $_POST['cargosRecursosCad'],
            "nome" => $_POST['nomeVagaCad'],
            "descricao" => $_POST['descricaoVagaCad'],
            "status" => 1,
            "data_cad" => date('Y-m-d'),
        ];

        $model = new Model();
        try
        {
            $model->insert('vagas_de_empregos_Vagas', $arrDados);
            echo $gestorsession->toastSucesso(
                '', "Cadastro realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeRecursoCad'])
                ->toastShow();
        }
    }

    public function getVaga()
    {
        $model = new Model();
        $_ = null;
        $cod = $_POST['codigoParametro'];
        $where = "codigo = {$cod}";
        $response = $model->read($_, $_, 'vagas_de_empregos_Vagas', $_, $where);
        echo json_encode($response[0]);
    }

    public function getAllRequisitos()
    {
        $codigo = $_POST['codigoParametro'];
        $model = new Model();

        $responseReq = $model->read(null,
            [
                "codigo" => "",
                "descricao as nome" => ""
            ],
            'vagas_de_empregos_requisitos', null, null, null, null, null);

        $whereTem = "codigoVaga = $codigo";
        $responseVagReq = $model->read(null,
            [
                "codigo" => "",
                "codigoVaga" => "",
                "codigoRequisito" => "",
            ],
            'vagas_de_emprego_vagas_requisitos', null, $whereTem);

        $arrayColumn = array_column($responseVagReq, 'codigoRequisito');
        if (count($responseReq) > 0)
        {
            foreach ($responseReq as $keyR => $valueR['codigo'])
            {
                $valueRcodigo = $valueR['codigo'];
                if (in_array($valueRcodigo['codigo'], $arrayColumn))
                {
                    $responseReq[$keyR]['checked'] = 'checked';
                }
                else
                {
                    $responseReq[$keyR]['checked'] = '';
                }
            }
        }
        echo json_encode($responseReq);
    }

    public function getAllRequisitosUpdate()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['codigoVagaRequisito']))
        {
            echo $gestorsession->toastErro(
                'Não existe código vinculado a essa configuração',
                "",
                8000
            )->camposErros($errorCampos)
                ->toastShow();
            exit;
        }

        $vaga = $_POST['codigoVagaRequisito'];

        $model = new Model();
        try
        {
            $model->_tabela = 'vagas_de_emprego_vagas_requisitos';
            $model->delete("codigoVaga = {$vaga}");

            if (isset($_POST['vagas_requisitos']) && count($_POST['vagas_requisitos']) > 0)
            {
                foreach ($_POST['vagas_requisitos'] as $campoK => $campoV)
                {
                    $model->insert(null, [
                        "codigoVaga" => $vaga,
                        "codigoRequisito" => $campoV,
                        "data_cad" => date('Y-m-d'),
                    ]);
                }
            }
            echo $gestorsession->toastSucesso(
                '', "Atualização realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )->toastShow();
        }
    }

    public function getAllCompetencia()
    {
        $codigo = $_POST['codigoParametro'];
        $model = new Model();

        $responseReq = $model->read(null,
            [
                "codigo" => "",
                "descricao as nome" => ""
            ],
            'vagas_de_empregos_competencia', null, null, null, null, null);

        $whereTem = "codigoVaga = $codigo";
        $responseVagComp = $model->read(null,
            [
                "codigo" => "",
                "codigoVaga" => "",
                "codigoCompetencia" => "",
            ],
            'vagas_de_emprego_vagas_competencia', null, $whereTem);

        $arrayColumn = array_column($responseVagComp, 'codigoCompetencia');
        if (count($responseReq) > 0)
        {
            foreach ($responseReq as $keyR => $valueR['codigo'])
            {
                $valueRcodigo = $valueR['codigo'];
                if (in_array($valueRcodigo['codigo'], $arrayColumn))
                {
                    $responseReq[$keyR]['checked'] = 'checked';
                }
                else
                {
                    $responseReq[$keyR]['checked'] = '';
                }
            }
        }
        echo json_encode($responseReq);
    }

    public function getAllCompetenciaUpdate()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['codigoVagaCompetencia']))
        {
            echo $gestorsession->toastErro(
                'Não existe código vinculado a essa configuração',
                "",
                8000
            )->camposErros($errorCampos)
                ->toastShow();
            exit;
        }

        $vaga = $_POST['codigoVagaCompetencia'];

        $model = new Model();
        try
        {
            $model->_tabela = 'vagas_de_emprego_vagas_competencia';
            $model->delete("codigoVaga = {$vaga}");

            if (isset($_POST['vagas_competencias']) && count($_POST['vagas_competencias']) > 0)
            {
                foreach ($_POST['vagas_competencias'] as $campoK => $campoV)
                {
                    $model->insert(null, [
                        "codigoVaga" => $vaga,
                        "codigoCompetencia" => $campoV,
                        "data_cad" => date('Y-m-d'),
                    ]);
                }
            }
            echo $gestorsession->toastSucesso(
                '', "Atualização realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )->toastShow();
        }
    }

    public function vagasEditar()
    {

    }

    public function vagasExcluir()
    {

    }

    public function beneficios()
    {
        $conversor = new conversaoHelper();
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "codigo > 0";
        if ($filtro['nome'] != '')
        {
            $filtroNome = trim($filtro['nome']);
            if ($conversor->isInt($filtroNome))
            {
                $filtroInt = $conversor->soNumero($filtroNome);
                $where .= " and codigo = {$filtroInt}";
            }
            elseif (is_string($filtroNome))
            {
                $where .= " and descricao LIKE '%{$filtroNome}%'";
            }
        }

        // if($filtro['status'] != '')
        // {
        //     $where .= " and status = '{$filtro['status']}'";
        // }

        $model = new Model();
        $_ = null;
        $dados['beneficios'] = $model->readPaginate($_, $_, 'vagas_de_empregos_beneficios', $_, $where, $_, $_, 25);
        $this->view('Gestor/vagasDeEmprego/_paginas/beneficios', $dados);
    }

    public function beneficiosCadastrar()
    {
        $gestorsession = new GestorSession();
        if (empty($_POST['nomeBeneficioCad']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeBeneficioCad'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeBeneficioCad'],
            "data_cad" => date('Y-m-d'),
        ];
        $model = new Model();
        try
        {
            $model->insert('vagas_de_empregos_beneficios', $arrDados);
            echo $gestorsession->toastSucesso(
                '', "Cadastro realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeBeneficioCad'])
                ->toastShow();
        }
    }

    public function getBeneficio()
    {
        $model = new Model();
        $_ = null;
        $cod = $_POST['codigoParametro'];
        $where = "codigo = {$cod}";
        $response = $model->read($_, $_, 'vagas_de_empregos_beneficios', $_, $where);
        echo json_encode($response[0]);
    }

    public function getAllBeneficios()
    {
        $codigo = $_POST['codigoParametro'];
        $model = new Model();

        $responseReq = $model->read(null,
            [
                "codigo" => "",
                "descricao as nome" => ""
            ],
            'vagas_de_empregos_beneficios', null, null, null, null, null);

        $whereTem = "codigoVaga = $codigo";
        $responseVagBen = $model->read(null,
            [
                "codigo" => "",
                "codigoVaga" => "",
                "codigoBeneficio" => "",
            ],
            'vagas_de_emprego_vagas_beneficios', null, $whereTem);

        // $responseVagBen = [];
        $arrayColumn = array_column($responseVagBen, 'codigoBeneficio');
        if (count($responseReq) > 0)
        {
            foreach ($responseReq as $keyR => $valueB['codigo'])
            {
                $valueBcodigo = $valueB['codigo'];
                if (in_array($valueBcodigo['codigo'], $arrayColumn))
                {
                    $responseReq[$keyR]['checked'] = 'checked';
                }
                else
                {
                    $responseReq[$keyR]['checked'] = '';
                }
            }
        }
        echo json_encode($responseReq);
    }

    public function getAllBeneficiosUpdate()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['codigoVagaBeneficio']))
        {
            echo $gestorsession->toastErro(
                'Não existe código vinculado a essa configuração',
                "",
                8000
            )->camposErros($errorCampos)
                ->toastShow();
            exit;
        }

        $vaga = $_POST['codigoVagaBeneficio'];

        $model = new Model();
        try
        {
            $model->_tabela = 'vagas_de_emprego_vagas_beneficios';
            $model->delete("codigoVaga = {$vaga}");

            if (isset($_POST['vagas_beneficios']) && count($_POST['vagas_beneficios']) > 0)
            {
                foreach ($_POST['vagas_beneficios'] as $campoK => $campoV)
                {
                    $model->insert(null, [
                        "codigoVaga" => $vaga,
                        "codigoBeneficio" => $campoV,
                        "data_cad" => date('Y-m-d'),
                    ]);
                }
            }
            echo $gestorsession->toastSucesso(
                '', "Atualização realizado com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();
        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )->toastShow();
        }
    }

    public function beneficiosEditar()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nomeBeneficioEdit']) || empty($_POST['codigoBeneficioEdit']))
        {
            echo $gestorsession->toastErro(
                'O nome não pode ficar vazio', "", 8000
            )->camposErros(['nomeBeneficioEdit'])
                ->toastShow();
            exit;
        }
        $url = $_SERVER['HTTP_REFERER'];
        $arrDados = [
            "descricao" => $_POST['nomeBeneficioEdit'],
            "status" => $_POST['statusBenEdi'],
        ];
        $model = new Model();
        try
        {
            $model->update('vagas_de_empregos_beneficios', $arrDados, "codigo = " . $_POST['codigoBeneficioEdit']);
            echo $gestorsession->toastSucesso(
                '', "Edição realizada com sucesso"
            )
                ->redirect($_SERVER['HTTP_REFERER'])
                ->toastShow();

        }
        catch (\PDOException $e)
        {
            $model->retornaCodigoDeErroBanco($e->errorInfo[1]);
            echo $gestorsession->toastErro(
                '', $model->retornoCodigoErroBanco, 8000
            )
                ->camposErros(['nomeBeneficioEdit'])
                ->toastShow();
        }
    }

    public function retornarStatus($chave)
    {
        $status = [
            '0' => 'Inativo',
            '1' => 'Ativo',
        ];
        return $status[$chave];
    }
}