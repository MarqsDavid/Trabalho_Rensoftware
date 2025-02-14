<?php

class funcionario extends Controller
{
    public function index_Action()
    {
        $this->VerificaAcao(1);

        //esta condição permite filtrar a lista de funcionarios por tipos de entidades
        if (!$this->getParam('tipo'))
        {//se nao for setado nenhum paramentro de filtro traz todos os funcionarios desta entidade
            $FiltroEntidade = ' and funcionario.codigo_unidade =' . $this->IdEntidade();
        }

        if ($this->getParam('tipo'))
        {
            $FiltroEntidade = ' and funcionario.tipo_entidade =' . $this->getParam('tipo');
        }

        if ($this->getParam('tipo') == 9)
        {
            //lista todos os funcionários
            $FiltroEntidade = null;
        }

        if ($this->getParam('tipo') == 5)
        {
            //lista apenas os funcionários Rensoftware
            $FiltroEntidade = ' and funcionario.codigo_unidade =' . $this->IdEntidade();
        }
        //fim da verificação

        if ($this->auth->userData('tipo_usuario') <= 2)
        {
            $condicional = '';
        }
        else
        {
            if ($this->auth->userData('tipo_entidade') == 1)
            {
                $condicional = ' and funcionario.codigo_unidade =' . $this->IdEntidade() . ' or cliente.representante_codigo =' . $this->IdEntidade();
            }

            if ($this->auth->userData('tipo_entidade') == 2)
            {
                $condicional = ' and funcionario.codigo_cliente =' . $this->IdEntidade();
            }

            if ($this->auth->userData('tipo_entidade') == 3)
            {
                $condicional = ' and funcionario.codigo_contabilidade =' . $this->IdEntidade();
            }

            if ($this->auth->userData('tipo_entidade') == 4)
            {
                $condicional = ' and funcionario.codigo_parceiro =' . $this->IdEntidade();
            }
        }

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $funcionario = new funcionarioModel();
        $listaFuncionario = $funcionario->consultaFuncionario(null, null, null, null, 'funcionario.codigo != ' . $this->auth->userData('codigo_funcionario') . ' and funcionario.status != 2' . $condicional . $FiltroEntidade, null, null, null);
        $dados['listaFuncionario'] = $listaFuncionario;

        $tipoEntidade = new tipoEntidadeModel();
        $listaTipoEntidade = $tipoEntidade->consultaTipoEntidade(null, null, null, null, 'status = 1', null, null, null);
        $dados['listaTipoEntidade'] = $listaTipoEntidade;

        $cargo = new cargoModel();
        $listaCargo = $cargo->consultaCargo(null, null, null, null, null, null, null, null);
        $dados['listaCargo'] = $listaCargo;

        $empresaFuncionario = new empresaModel();
        $listaEmpresaFuncionario = $empresaFuncionario->consultaEmpresaFuncionario(null, null, 'funcionario', null, null, null, null, null);
        $dados['listaEmpresaFuncionario'] = $listaEmpresaFuncionario;

        $this->view('datafuncionario', $dados);
    }

    public function gravar()
    {
        $this->VerificaAcao(2);

        //* Validações do formulário
        $ver = new verificaModel();
        $resVerEmail = $ver->DadosVerifica('funcionario', 'email=' . '"' . $_POST['email'] . '"');
        $resCpf = $ver->DadosVerifica('funcionario', 'cnpj_cpf=' . '"' . $_POST['cpfCnpj'] . '"');
        $resEmail = $ver->ValidaEmail("{$_POST['email']}");

        if ($_POST['nome'] == "")
        {
            echo "/O nome está vazio!";
            exit;
        }

        if ($_POST['nascimento'] == "")
        {
            echo "/A data de nascimento está vazia!";
            exit;
        }

        if ($_POST['cpfCnpj'] == "")
        {
            echo "/O CPF está vazio!";
            exit;
        }

        if ($resCpf == true)
        {
            echo "/CPF já existe no sistema!";
            exit;
        }

        if ($_POST['email'] == "")
        {
            echo "/O e-mail está vazio!";
            exit;
        }

        if ($resEmail == false)
        {
            echo "/E-mail inválido!";
            exit;
        }

        if ($resVerEmail == true)
        {
            echo "/Já existe um funcionário cadastrado com esse email!";
            exit;
        }

        if ($_POST['estado'] == 0)
        {
            echo "/Selecione a UF!";
            exit;
        }

        if ($_POST['cidade'] == 0)
        {
            echo "/Selecione uma cidade!";
            exit;
        }

        if ($this->auth->userData('tipo_usuario') <= 2 && $_POST['tipoEntidade'] == 0)
        {
            echo "/Selecione uma entidade!";
            exit;
        }

        if ($this->auth->userData('tipo_usuario') <= 2 && $_POST['empresa'] == 0)
        {
            echo "/Selecione uma empresa!";
            exit;
        }

        if ($_POST['telefone'] == "")
        {
            echo "/O telefone está vazio!";
            exit;
        }

        if ($_POST['codigoCargo'] == 0)
        {
            echo "/Selecione um cargo!";
            exit;
        }
        else
        {
            if ($this->auth->userData('tipo_usuario') <= 2)
            {
                if ($_POST['tipoEntidade'] == 1)
                {
                    $unidade = $_POST['empresa'];
                    $cliente = 0;
                    $contabilidade = 0;
                    $parceiro = 0;
                }
                elseif ($_POST['tipoEntidade'] == 2)
                {
                    $unidade = 0;
                    $cliente = $_POST['empresa'];
                    $contabilidade = 0;
                    $parceiro = 0;
                }
                elseif ($_POST['tipoEntidade'] == 3)
                {
                    $unidade = 0;
                    $cliente = 0;
                    $contabilidade = $_POST['empresa'];
                    $parceiro = 0;
                }
                elseif ($_POST['tipoEntidade'] == 4)
                {
                    $unidade = 0;
                    $cliente = 0;
                    $contabilidade = 0;
                    $parceiro = $_POST['empresa'];
                }
            }
            elseif ($this->auth->userData('tipo_usuario') > 2)
            {
                $unidade = $_POST['unidade'];
                $cliente = $_POST['cliente'];
                $contabilidade = $_POST['contabilidade'];
                $parceiro = $_POST['parceiro'];
            }


            $db = new funcionarioModel();
            $db->insert(
                null,
                array(
                    "data_cad" => $this->DataHora(),
                    "codigo_cargo" => ($_POST['codigoCargo']),
                    "nome" => ($_POST['nome']),
                    "nascimento" => $this->converteData->ConvDate($_POST['nascimento']),
                    "tipo_pessoa" => 0,
                    "email" => ($_POST['email']),
                    "bairro" => ($_POST['bairro']),
                    "cep" => ($_POST['cep']),
                    "cnpj_cpf" => ($_POST['cpfCnpj']),
                    "codigo_cidade" => ($_POST['cidade']),
                    "endereco" => ($_POST['endereco']),
                    "fone" => ($_POST['telefone']),
                    "celular" => ($_POST['celular']),
                    "tipo_entidade" => ($_POST['tipoEntidade']),
                    "codigo_cliente" => $cliente,
                    "codigo_unidade" => $unidade,
                    "codigo_contabilidade" => $contabilidade,
                    "codigo_parceiro" => $parceiro,
                    "crc" => ($_POST['crc']),
                    "percentual_comissao" => ($_POST['comissao']),
                    "observacao" => ($_POST['observacao']),
                    "status" => 1,
                    "token" => $db->geraToken(21)
                )
            );

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'CADASTRO', $acao = 'CADASTROU NOVO FUNCIONÁRIO NOME: ' . $_POST['nome']);

            echo "!1/Cadastro efetuado com sucesso!";
        }
    }

    public function editar()
    {
        //ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
        $this->VerificaAcao(1);

        //recebe o codigo do funcionario como parametro (criptografado)

        //verifica se o codigo da entidade logada é diferente de 1 e se o tipo da entidade é diferente de 1
        //se o o resultado do if for falso (se ele nao for rensoftware)
        //faz uma consulta para trazer os dados do funcionario passando o codigo como parametro o codigo
        //se o funcionario o funcionario for nao pertencer a entidade logada redireciona o usuario para lista de funcionarios
        //codigo revenda
        //codigo parceiro
        //codigo cliente
        //codigo contabilidade
        //tipo entidade

        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, null, null, null, null, null, null, null);
        $dados['listaEstado'] = $listaEstado;

        $cargo = new cargoModel();
        $listaCargo = $cargo->consultaCargo(null, null, null, null, null, null, null, null);
        $dados['listaCargo'] = $listaCargo;

        $funcionario = new funcionarioModel();
        $funcionarioConsultado = $funcionario->consultaFuncionario(null, null, null, null, 'funcionario.codigo =' . $this->descriptografaParametro($this->GetParam('cod')), null, null, null);
        $dados['listaFuncionarioAlt'] = $funcionarioConsultado;

        $codigoEntidade = $_SESSION['dataEntidade'][0]['codigoEntidade'];
        $tipoEntidade = $_SESSION['dataEntidade'][0]['tipo_entidade'];

        if ($tipoEntidade != 1 && $codigoEntidade != 1)
        {
            if ($funcionarioConsultado[0]['tipo_entidade'] == 1)
            { // REPRESENTACAO
                if ($funcionarioConsultado[0]['codigo_unidade'] != $codigoEntidade)
                {
                    header("Location: /funcionario/index/" . date('Y') . "/6");
                    exit;
                }
            }
            if ($funcionarioConsultado[0]['tipo_entidade'] == 2)
            { // CLIENTE
                if ($funcionarioConsultado[0]['codigo_cliente'] != $codigoEntidade)
                {
                    header("Location: /funcionario/index/" . date('Y') . "/6");
                    exit;
                }
            }
            if ($funcionarioConsultado[0]['tipo_entidade'] == 3)
            { // CONTABILIDADE
                if ($funcionarioConsultado[0]['codigo_contabilidade'] != $codigoEntidade)
                {
                    header("Location: /funcionario/index/" . date('Y') . "/6");
                    exit;
                }
            }
            if ($funcionarioConsultado[0]['tipo_entidade'] == 4)
            { // PARCEIRO
                if ($funcionarioConsultado[0]['representante_codigo'] != $codigoEntidade)
                {
                    header("Location: /funcionario/index/" . date('Y') . "/6");
                    exit;
                }
            }
        }

        $pessoa = new pessoaModel();
        $listaPessoa = $pessoa->consultaInfoEmpresa("pessoa.codigo_entidade = {$this->descriptografaParametro($this->getParam('idUnidade'))} and pessoa.tipo_entidade = {$this->descriptografaParametro($this->getParam('tipEntidade'))}");

        $departamento = new departamentoModel();
        $listaDepartamento = $departamento->consultaDepartamento(null, null, null, null, 'departamento.cod_pessoa_entidade = ' . intval($listaPessoa[0]["codigo"]), null, null, null);
        $dados['listaDepartamento'] = $listaDepartamento;
        
        $relFunDept = new relFuncionarioDepartamentoModel();
        $listaRelFunDept = $relFunDept->consultaRelFuncDept(null, null, null, null, 'relFuncDept.codigo_funcionario = ' . $this->descriptografaParametro($this->GetParam('cod')), null, null, null);
        $dados['listaRelFunDept'] = array_column($listaRelFunDept, 'codigoDepartamento');

        $this->view('funcionarioAlt', $dados);
    }

    public function alterar()
    {
        $this->VerificaAcao(3);

        //* Validações do formulário
        $ver = new verificaModel();
        $resVerEmail = $ver->DadosVerifica('funcionario', 'status != 2 and email=' . '"' . $_POST['email'] . '" and codigo != ' . $this->getParam('cod'));
        $usuarioVerEmail = $ver->DadosVerifica('usuario', 'status != 2 and email=' . '"' . $_POST['email'] . '" and codigo_funcionario != ' . $this->getParam('cod'));
        $resCpf = $ver->DadosVerifica('funcionario', 'status != 2 and cnpj_cpf=' . '"' . $_POST['cpfCnpj'] . '" and codigo != ' . $this->getParam('cod'));

        //* Validações do formulário
        $ver = new verificaModel();

        if ($_POST['nome'] == "")
        {
            echo "/O nome está vazio!";
            exit;
        }

        if ($_POST['nascimento'] == "")
        {
            echo "/A data de nascimento está vazia!";
            exit;
        }

        $resEmail = $ver->ValidaEmail("{$_POST['email']}");
        if ($resEmail == false)
        {
            echo "/O Email informado é inválido!";
            exit;
        }

        if ($_POST['email'] == "")
        {
            echo "/O e-mail está vazio!";
            exit;
        }

        if ($_POST['estado'] == 0)
        {
            echo "/Selecione a UF!";
            exit;
        }

        if ($_POST['cidade'] == 0)
        {
            echo "/Selecione uma cidade!";
            exit;
        }

        if ($_POST['telefone'] == "")
        {
            echo "/O telefone está vazio!";
            exit;
        }

        if ($resVerEmail == true)
        {
            echo "/O email informado já está sendo utilizado por outro usuário!";
            exit;
        }

        if ($usuarioVerEmail == true)
        {
            echo "/O email informado já está sendo utilizado por outro usuário!";
            exit;
        }
        else
        {
            $dadosFuncionario = [
                "data_alt" => $this->DataHora(),
                "codigo_cargo" => ($_POST['codigoCargo']),
                "nome" => ($_POST['nome']),
                "nascimento" => $this->converteData->ConvDate($_POST['nascimento']),
                "tipo_pessoa" => 0,
                "email" => ($_POST['email']),
                "bairro" => ($_POST['bairro']),
                "cep" => ($_POST['cep']),
                "codigo_cidade" => ($_POST['cidade']),
                "endereco" => ($_POST['endereco']),
                "fone" => ($_POST['telefone']),
                "celular" => ($_POST['celular']),
                "crc" => ($_POST['crc']),
                "percentual_comissao" => ($_POST['comissao']),
                "observacao" => ($_POST['observacao']),
                "vendedor" => ($_POST['vendedor'])
            ];

            if (!empty($_POST['status']))
            {
                $dadosFuncionario["status"] = $_POST['status'];
            }

            $db = new funcionarioModel();
            $db->update(
                null,
                $dadosFuncionario,
                "codigo=" . $this->getParam('cod')
            );

            $usuario = new usuarioModel();
            $listaUsuario = $usuario->consultaUsuario(null, null, null, null, 'usuario.codigo_funcionario =' . $this->GetParam('cod'), null, null, null);

            foreach ($listaUsuario as $valorUser)
            {
                $codUsuario = $valorUser['codigo'];
            }

            $dadosUsuario = [
                "data_alt" => $this->DataHora(),
                "email" => $_POST['email']
            ];

            if (!empty($_POST['status']))
            {
                $dadosUsuario["status"] = $_POST['status'];
            }

            $db = new usuarioModel();
            $db->update(
                null,
                $dadosUsuario,
                "codigo=" . $codUsuario
            );

            $dbFD = new relFuncionarioDepartamentoModel();

            if (count($_POST['relFuncDept']) > 0)
            {
                $dbFD->delete('relFuncDept.codigo_funcionario = ' . $this->getParam('cod') . ' AND relFuncDept.tipo_entidade =' . $_SESSION['dataEntidade'][0]['tipo_entidade']);

                foreach ($_POST['relFuncDept'] as $keyRelFD => $valorRelFD)
                {
                    $dbFD->insert(null, array(
                        "data_cad" => $this->DataHora(),
                        "codigo_funcionario" => $this->getParam('cod'),
                        "codigo_departamento" => $valorRelFD,
                        "tipo_entidade" => $_SESSION['dataEntidade'][0]['tipo_entidade'],
                        "status_check" => 1,
                        "status" => 1
                    ));
                }
            }
            else
            {
                $dbFD->delete('relFuncDept.codigo_funcionario = ' . $this->getParam('cod') . ' AND relFuncDept.tipo_entidade =' . $_SESSION['dataEntidade'][0]['tipo_entidade']);
            }

            $logs = new logsAplicacaoHelper();
            $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO DE CADASTRO', $acao = 'ALTEROU CADASTRO DO FUNCIONÁRIO CÓDIGO: ' . $this->getParam('cod'));

            echo "!2/Alteração efetuada com sucesso!";
        }
    }

    public function excluir()
    {
        $this->VerificaAcao(4);
        $codigoFuncionario = $this->GetParam('cod');

        $dbF = new funcionarioModel();
        $listaFuncionario = $dbF->consultaFuncionario(null, null, null, null, "funcionario.codigo = {$codigoFuncionario}", null, null, null);

        foreach ($listaFuncionario as $valorFunc)
        {
            $emailFuncionario = $valorFunc['email'];
            $cnpjCpfFuncionario = $valorFunc['cnpj_cpf'];
        }

        $dbF->update(
            null,
            [
                "data_alt" => $this->DataHora(),
                "email" => $emailFuncionario . "E",
                "cnpj_cpf" => $cnpjCpfFuncionario . "E",
                "status" => 2
            ],
            "codigo = {$codigoFuncionario}"
        );


        $dbU = new usuarioModel();
        $listaUsuario = $dbU->consultaUsuario(null, null, null, null, "usuario.codigo_funcionario = {$codigoFuncionario}", null, null, null);

        foreach ($listaUsuario as $valorUser)
        {
            $codUsuario = $valorUser['codigo'];
            $emailUsuario = $valorUser['email'];
        }

        $dbU->update(
            null,
            [
                "data_alt" => $this->DataHora(),
                "email" => $emailUsuario . "E",
                "status" => 2
            ],
            "codigo=" . $codUsuario
        );

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'EXCLUSÃO DE CADASTRO', $acao = 'EXCLUIU CADASTRO DO FUNCIONÁRIO CÓDIGO: ' . $this->getParam('cod'));

        echo "!3/Exclusão efetuada com sucesso!";
    }
}
