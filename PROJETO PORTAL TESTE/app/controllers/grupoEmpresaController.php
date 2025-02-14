<?php

class grupoEmpresa extends Controller
{
    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $whereFiltro = 'grupoEmpresa.codigo != -1';

        if ($filtro['nomeGrupoFiltro'] != '')
        {
            $whereFiltro .= " and grupoEmpresa.descricao LIKE '%" . addslashes($filtro['nomeGrupoFiltro']) . "%'";
        }

        if ($filtro['statusGrupoFiltro'] != '')
        {
            $whereFiltro .= " and grupoEmpresa.status = " . $filtro['statusGrupoFiltro'];
        }

        $grupo = new grupoEmpresaModel();
        $lista = $grupo->consultaGrupoEmpresa(null, null, null, null, $whereFiltro, null, 'codigo desc', 25);
        $dados['listaGrupo'] = $lista;

        $this->view('grupoEmpresa/listaGrupo', $dados);
    }

    public function gravaGrupo()
    {
        if (is_null($_POST['nome']))
        {
            echo '/Favor informe um nome para o grupo!';
            exit;
        }
        else
        {
            $conversao = new conversaoHelper();

            $grupo = new grupoEmpresaModel();
            $grupo->insert(null, [
                'data_cad' => $this->DataHora(),
                'descricao' => $_POST['nome'],
                'token' => $conversao->GeraToken(21),
                'status' => 1
            ]);

            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Novo grupo cadastrado com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }

    public function editaGrupo()
    {
        if (is_null($_POST['nomeEditar']))
        {
            echo '/Favor informe um nome para o grupo!';
            exit;
        }
        else
        {
            $conversao = new conversaoHelper();

            $grupo = new grupoEmpresaModel();
            $grupo->update(null, [
                'data_alt' => $this->DataHora(),
                'descricao' => $_POST['nomeEditar'],
                'status' => $_POST['statusEditar']
            ], 'codigo =' . $this->descriptografaParametro($this->getParam('codigo')));

            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Grupo atualizado com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );

            $this->setAlertMsg($result);
            echo(json_encode($result));
        }
    }

    public function empresaRelacionada()
    {
        $grupo = new grupoEmpresaModel();
        $lista = $grupo->consultaEmpresaRelacionada(null, null, null, null, "grupoEmpresa.token = '" . $this->descriptografaParametro($this->getParam('tokenGrupo')) . "'", null, null, null);
        $dados['listaEmpresa'] = $lista;

        $this->view('grupoEmpresa/relacionaEmpresa', $dados);
    }

    public function atualizaEmpresa()
    {
        $empresasOutroGrupo = null;
        $empresas = array_unique($_POST['empresaVinculada']);
        $grupo = $this->descriptografaParametro($this->getParam('grupo'));

        $infoGrupo = new grupoEmpresaModel();
        $empresasAtuais = $infoGrupo->consultaEmpresaRelacionada(null, null, null, null, 'relGrupoEmpresa.codigo_grupo = ' . $grupo, null, null, null);
        $atuais = array_column($empresasAtuais, 'token_empresa');

        $relGrupo = new relGrupoEmpresaModel();
        $deleta = "'" . implode("','", $empresas) . "'";

        foreach ($empresas as $empresa)
        {
            if (!in_array($empresa, $atuais))
            {
                //verifica se a empresa ja esta relacionada a outro grupo
                $verificaExiste = $infoGrupo->consultaEmpresaRelacionada(null, null, null, null, 'relGrupoEmpresa.token_empresa = "' . $empresa . '"', null, null, null);


                if (count($verificaExiste) < 1)
                {
                    $relGrupo->insert(
                        null,
                        ['data_cad' => $this->DataHora(),
                            'codigo_grupo' => $grupo,
                            'token_empresa' => $empresa,
                            'status' => 1
                        ]
                    );
                }
                else
                {
                    $empresasOutroGrupo[] = $verificaExiste[0]['nome'];
                }
            }
        }

        if (is_null($empresasOutroGrupo))
        {
            $retornoApi = $this->setApiSceFocus($empresasAtuais, $grupo);

            if ($retornoApi == false)
            {
                $msg = 'Não foi possível sincronizar os dados com o SCE Focus porque a empresa não possui usuário relacionado';
                $classe = 'error';
                $titulo = 'Atenção';
            }
            else
            {
                $msg = 'Atualizado com sucesso';
                $classe = 'success';
                $titulo = 'Concluído';
            }
        }
        else
        {
            $msg = 'Não foi possível atualizar os dados no SCE Focus por que as seguintes empresas já estão vinculadas a outro grupo: ' . implode(', ', $empresasOutroGrupo);
            $classe = 'warning';
            $titulo = 'Atenção';
        }

        //deleta as empresas que foram removidas
        $relGrupo->delete('codigo_grupo =' . $grupo . ' and token_empresa NOT IN (' . $deleta . ')');

        $referer = getallheaders()['Referer'];
        $result = array(
            "tipo" => 1,
            "modal" => false,
            "titulo" => $titulo,
            "descricao" => $msg,
            "desktop" => false,
            "tipoMsg" => $classe,
            "ocultarAuto" => false,
            "tempoDuracao" => 4000,
            "redirecionamento" => "",
            "btnClose" => true,
            "irPara" => $referer
        );

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function setApiSceFocus($atuais, $codigoGrupo)
    {
        $grupo = new grupoEmpresaModel();
        $cliente = $grupo->consultaEmpresaRelacionada(null, null, null, null, 'relGrupoEmpresa.codigo_grupo = ' . $codigoGrupo, null, null, null);

        //dados do grupo
        $grupoEmpresa = new grupoEmpresaModel();
        $dadosGrupo = $grupoEmpresa->consultaGrupoEmpresaEditar(null, null, null, null, 'codigo = ' . $codigoGrupo, null, null, null);

        $empresasAtuais = array_column($atuais, 'token_empresa');
        $empresasNovas = array_column($cliente, 'token_empresa');

        if (!is_null($empresasAtuais))
        {
            $empresasExcluidas = array_diff($empresasAtuais, $empresasNovas);
        }
        $empresasFalse = null;

        if ($empresasExcluidas != '')
        {
            foreach ($atuais as $itemAtual)
            {
                if (in_array($itemAtual['token_empresa'], $empresasExcluidas))
                {
                    $empresas[] = ['codigoEmpresa' => $itemAtual['codigoCliente'],
                        'nomeEmpresa' => $itemAtual['razao'],
                        'cnpjCpfEmpresa' => $itemAtual['cnpjCpf'],
                        'ativo' => 'false'];
                }
            }
        }

        foreach ($cliente as $listaCliente)
        {
            $empresas[] = ['codigoEmpresa' => $listaCliente['codigoCliente'],
                'nomeEmpresa' => $listaCliente['razao'],
                'cnpjCpfEmpresa' => $listaCliente['cnpjCpf'],
                'ativo' => 'true'];
        }

        if (is_null($atuais) && !is_null($cliente))
        {
            $codigos = array_column($cliente, 'codigoCliente');
        }
        elseif (!is_null($atuais) && is_null($cliente))
        {
            $codigos = array_column($atuais, 'codigoCliente');
        }
        else
        {
            $codigosAtuais = array_column($atuais, 'codigoCliente');
            $codigosNovo = array_column($cliente, 'codigoCliente');
            $codigos = array_merge($codigosAtuais, $codigosNovo);
        }

        $usuario = new usuarioModel();
        $codigosClientes = implode(',', array_unique($codigos));
        $dadosUsuario = $usuario->consultaUsuario(null, null, null, null, 'cliente.codigo IN (' . $codigosClientes . ')', null, null, null);

        foreach ($dadosUsuario as $infoUsuario)
        {
            $listaUsuario[] = [
                'id' => $infoUsuario['codigo'],
                'email' => $infoUsuario['email'],
                'status' => $infoUsuario['status'],
                'codigoFuncionario' => $infoUsuario['codigofuncionario'],
                'nome' => $infoUsuario['nomefuncionario'],
                'imagem' => $infoUsuario['imagem'],
                'tokenCliente' => $infoUsuario['tokenCliente'],
                'dataAtualizacao' => $this->DataHora(),
                'grupoId' => null,
                'grupo' => null
            ];
        }

        if ($dadosUsuario[0]['codigo'] != '' && $dadosGrupo[0]['codigo'] != '' && $empresas[0]['codigoEmpresa'] != '')
        {
            $dados = [
                'grupoEmpresa' => [
                    'codigoGrupo' => $dadosGrupo[0]['codigo'],
                    'nomeGrupo' => $dadosGrupo[0]['descricao'],
                    'listaEmpresa' => $empresas,
                    'listaUsuario' => $listaUsuario
                ]
            ];

            $data_string = json_encode($dados);

            $ch = curl_init('http://scefocus.rensoftware.com.br/api/SetGrupo');
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/json',
                    'Authorization: Token Ah37o18t538pkah1vs9qx')
            );

            $result = curl_exec($ch);

            return true;
        }
        else
        {
            return false;
        }
    }

    public function listaCliente()
    {
        if ($_POST['filtro'] != '')
        {
            $nome = $_POST['filtro'];
            $where = "cliente.nome LIKE '%" . addslashes($nome) . "%' and cliente.ativo = 1";

            $cliente = new clienteModel();
            $lista = $cliente->consultaClienteRelGrupo(null, null, null, null, $where, null, 'cliente.nome asc', 50);
        }

        echo json_encode($lista);
    }

    public function listaGrupo()
    {
        if ($_POST['filtro'] != '')
        {
            $codigo = $_POST['filtro'];

            $grupo = new grupoEmpresaModel();
            $lista = $grupo->consultaGrupoEmpresaEditar(null, null, null, null, 'grupoEmpresa.codigo = ' . $codigo, null, null, null);

            $lista[0]['codigo'] = $this->criptografaParametro($lista[0]['codigo']);

            if ($lista[0]['status'] == 1)
            {
                $lista[0]['status'] = ['codigo' => 1, 'nome' => 'Ativo'];
            }
            if ($lista[0]['status'] == 0)
            {
                $lista[0]['status'] = ['codigo' => 0, 'nome' => 'Inativo'];
            }
        }

        echo json_encode($lista[0]);
    }

    public function deletaGrupo()
    {
        $codigoGrupo = $_POST['filtro'];

        $grupo = new grupoEmpresaModel();
        $lista = $grupo->consultaEmpresaRelacionada(null, null, null, null, 'grupoEmpresa.codigo = ' . $codigoGrupo, null, null, null);

        if (count($lista) < 1)
        {
            $grupo->delete('codigo =' . $codigoGrupo);

            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Concluído",
                "descricao" => "Excluido com sucesso",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );
        }
        else
        {
            $referer = getallheaders()['Referer'];
            $result = array(
                "tipo" => 1,
                "modal" => false,
                "titulo" => "Alerta",
                "descricao" => "Não foi possivel concluir a operação, existe empresa(s) no grupo informado",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => false,
                "tempoDuracao" => 3000,
                "redirecionamento" => "",
                "btnClose" => true,
                "irPara" => $referer
            );
        }

        $this->setAlertMsg($result);
        echo(json_encode($result));
    }

    public function dispositivos()
    {
        $codigoGrupo = $this->descriptografaParametro($this->getParam('codigo'));

        $url_send = model::configuracao()['urlApi']['sceFocus'];
        $token = model::configuracao()['autenticaApiSceFocus']['token_app'];

        $ch = curl_init($url_send . "{$codigoGrupo}");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                "Content-Type: application/json",
                "Authorization:" . $token
            )
        );

        $result = curl_exec($ch);

        $listaDevice = json_decode($result, true);

        $dados['listaDevice'] = $listaDevice;

        $grupo = new grupoEmpresaModel();
        $listaGrupo = $grupo->consultaGrupoEmpresaEditar(null, null, null, null, 'codigo = ' . $codigoGrupo, null, null, null);


        $dados['listaGrupo'] = $listaGrupo[0];

        $this->view('grupoEmpresa/listaDevice', $dados);
    }

    public function statusDispositivos()
    {
        $url_send = model::configuracao()['urlApi']['sceFocus'];
        $token = model::configuracao()['autenticaApiSceFocus']['token_app'];

        if ($_POST["Ativo"] != 1)
        {
            $Ativo = "true";
        }
        else
        {
            $Ativo = "false";
        }

        $parametros = array(
            "Id" => $_POST["Id"],
            "IdDevice" => $_POST["IdDevice"],
            "Ativo" => $Ativo,
            "Email" => $_POST["Email"]
        );

        $data = json_encode($parametros);


        $ch = curl_init($url_send);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                "Content-Type: application/json",
                "Content-Length: " . strlen($data),
                "Authorization:" . $token)
        );

        $result = curl_exec($ch);

        $resposta = json_decode($result, true);


        if ($resposta["status"] == true)
        {
            $resposta = "!2/Dispositivo atualizado com sucesso!";
        }
        else
        {
            $resposta = "!0/Tente novamente!";
        }

        echo $resposta;
    }
}
