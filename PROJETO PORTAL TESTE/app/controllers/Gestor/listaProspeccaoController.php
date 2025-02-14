<?php

class listaProspeccao extends Controller
{
    private $listaStatus = [38, 39, 40, 41, 42, 43, 44,];

    public function index_Action()
    {
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = " listaProspeccaoParceiro.codigo > 0 and listaProspeccaoParceiro.statusCadastro = '1' ";

        if (isset($filtro['nome']) && (!empty($filtro['nome'])))
        {
            $conversao = new conversaoHelper();

            if ($conversao->isInt($filtro['nome']))
            {
                $where .= " and listaProspeccaoParceiro.codigo = '{$filtro['nome']}' ";
            }
            else
            {
                $where .= " and (listaProspeccaoParceiro.nome like '%{$filtro['nome']}%' or tipoEntidade.nome like '%{$filtro['nome']}%') ";
            }
        }

        $listas = new listaProspeccaoGestorModel();
        $listaProspeccao = $listas->getListas($where);
        $dados['listaProspeccao'] = $listaProspeccao;

        $this->view('Gestor/listaProspecao/index', $dados);
    }

    public function cadastrar()
    {
        $gestorsession = new GestorSession();
        $listaProspeccao = new listaProspeccaoGestorModel();
        $ret = $listaProspeccao->gravar($_POST);

        if ($ret['status'])
        {
            $url = "/Gestor/listaProspeccao/index_action/" . date('Y') . "/137/";
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', $ret['msg'], 4000)->toastShow();
            exit;
        }
    }

    public function update()
    {
        $gestorsession = new GestorSession();
        $listaProspeccao = new listaProspeccaoGestorModel();
        $ret = $listaProspeccao->atualizar($_POST);

        if ($ret['status'] == 'true')
        {
            $url = "/Gestor/listaProspeccao/index_action/" . date('Y') . "/137/";
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
            exit;
        }
    }

    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = intval($this->GetParam('codigo'));

        $listaProspeccao = new listaProspeccaoGestorModel();
        $ret = $listaProspeccao->deletar($codigo);

        if ($ret['status'] == 'true')
        {
            $url = "/Gestor/listaProspeccao/index_action/" . date('Y') . "/137/";
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
            exit;
        }
    }

    public function contatos()
    {
        $gestorsession = new GestorSession();

        $codigo = intval($this->GetParam('codigo'));
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $status = (isset($filtro['situacao']) && !empty($filtro['situacao']) ? $this->listaStatus[($filtro['situacao'] - 1)] : 38);

        $where = " itemListaProspeccaoParceiro.codigoListaProspeccao = {$codigo} and itemListaProspeccaoParceiro.statusCadastro = '1' and itemListaProspeccaoParceiro.codigoStatus =  '{$status}' ";

        if (isset($filtro['consultor']) && (!empty($filtro['consultor'])))
        {
            $where .= " and funcionario.nome LIKE '%{$filtro['consultor']}%' ";
        }

        if (isset($filtro['nome']) && (!empty($filtro['nome'])))
        {
            $conversao = new conversaoHelper();

            if ($conversao->isInt($filtro['nome']))
            {
                $where .= " and itemListaProspeccaoParceiro.sequencia = '{$filtro['nome']}' ";
            }
            else
            {
                $where .= " and (itemListaProspeccaoParceiro.nome like '%{$filtro['nome']}%' OR itemListaProspeccaoParceiro.email like '%{$filtro['nome']}%' OR itemListaProspeccaoParceiro.cidade like '%{$filtro['nome']}%' OR uf.nome like '%{$filtro['nome']}%') ";
            }
        }

        $listaProspeccao = new listaProspeccaoGestorModel();
        $lista = $listaProspeccao->getLista(" listaProspeccaoParceiro.codigo > 0 and listaProspeccaoParceiro.codigo = {$codigo} ")[0];

        $contatosProspeccao = new itemListaProspeccaoGestorModel();
        $contatos = $contatosProspeccao->getItens($where);

        $dados['listaprospeccao'] = $lista;
        $dados['listaprospeccao']['statusItens'] = $status;
        $dados['listacontatos'] = $contatos;

        $this->view('Gestor/listaProspecao/itensListaProspeccao/index', $dados);
    }

    /**
     * Referente ao cadastro de um novo contato na lista e não ao cadastro da lista.
     */
    public function novo()
    {
        $codigo = intval($this->GetParam('codigo'));
        $listaProspeccao = new listaProspeccaoGestorModel();
        $dados['listaprospeccao'] = $listaProspeccao->getLista(" listaProspeccaoParceiro.codigo > 0 and listaProspeccaoParceiro.codigo = {$codigo} ")[0];

        $this->view('Gestor/listaProspecao/itensListaProspeccao/novo', $dados);
    }

    /**
     * Referente a alteração de um cadastro de contato na lista e não edição do nome da lista.
     */
    public function editar()
    {
        $codigoLista = intval($this->GetParam('lista'));
        $codigoContato = intval($this->GetParam('codigo'));

        $listaProspeccao = new listaProspeccaoGestorModel();
        $dados['lista'] = $listaProspeccao->getLista(" listaProspeccaoParceiro.codigo > 0 and listaProspeccaoParceiro.codigo = {$codigoLista} ")[0];

        $contato = new itemListaProspeccaoGestorModel();
        $dados['contato'] = $contato->getItem(" itemListaProspeccaoParceiro.codigo = {$codigoContato} and itemListaProspeccaoParceiro.codigoListaProspeccao = {$codigoLista} ")[0];

        $this->view('Gestor/listaProspecao/itensListaProspeccao/editar', $dados);
    }

    public function salvarContato()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        $contato = new itemListaProspeccaoGestorModel();
        $ret = $contato->gravar($_POST);

        if ($ret['status'] == 'true')
        {
            $url = "/Gestor/listaProspeccao/contatos/" . date('Y') . "/137/codigo/" . $_POST['codigoListaProspeccao'];
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
            exit;
        }
    }

    public function atualizarContato()
    {
        $gestorsession = new GestorSession();

        if (empty($_POST['nome']))
        {
            echo $gestorsession->toastErro('Atenção', "O campo Nome está vazio", 4000)->camposErros(['nome',])->toastShow();
            exit;
        }

        $contato = new itemListaProspeccaoGestorModel();
        $ret = $contato->atualizar($_POST);

        if ($ret['status'] == 'true')
        {
            $url = "/Gestor/listaProspeccao/contatos/" . date('Y') . "/137/codigo/" . $_POST['codigoListaProspeccao'];
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
            exit;
        }
    }

    public function deletarContato()
    {
        $gestorsession = new GestorSession();

        $lista = intval($this->GetParam('lista'));
        $codigo = intval($this->GetParam('codigo'));

        $contato = new itemListaProspeccaoGestorModel();
        $ret = $contato->deletar($codigo);

        if ($ret['status'] == 'true')
        {
            $url = "/Gestor/listaProspeccao/contatos/" . date('Y') . "/137/codigo/" . $lista;
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
            exit;
        }
    }

    public function atividades()
    {
        $lista = intval($this->GetParam('lista'));
        $listaProspeccao = new listaProspeccaoGestorModel();
        $dados['lista'] = $listaProspeccao->getLista(" listaProspeccaoParceiro.codigo > 0 and listaProspeccaoParceiro.codigo = {$lista} ")[0];

        $contato = intval($this->GetParam('codigo'));
        $contatoProspeccao = new itemListaProspeccaoGestorModel();
        $dados['contato'] = $contatoProspeccao->getItem(" itemListaProspeccaoParceiro.codigo = {$contato} ")[0];

        $where = " situacaoItemListaProspeccaoParceiro.codigoItem = '{$contato}' AND itemListaProspeccaoParceiro.codigoListaProspeccao = '{$lista}' ";
        $status = new situacaoItemListaProspeccaoGestorModel();
        $dados['listaEventos'] = $status->lista($where, ' situacaoItemListaProspeccaoParceiro.data_cadastro DESC ');

        $this->view('Gestor/listaProspecao/itensListaProspeccao/atividades', $dados);
    }

    public function vincularConsultor()
    {
        $gestorsession = new GestorSession();

        $url = "/Gestor/listaProspeccao/atividades/" . date('Y') . "/137/lista/{$_POST['codigo_lista']}/codigo/{$_POST['codigo_contato']}";

        $consultor = (new funcionarioModel())->consultaFuncionario(null, ['funcionario.codigo' => '', 'funcionario.nome' => '',], null, null, " funcionario.codigo_unidade = 1 AND funcionario.status = 1 and funcionario.codigo = {$_POST['selectConsultor']} ", null, null, null)[0];

        $dadosContato = [
            'consultorCodigo' => $_POST['selectConsultor'],
            'codigoListaProspeccao' => $_POST['codigo_lista'],
            'codigo' => $_POST['codigo_contato'],
        ];

        $objContato = new itemListaProspeccaoGestorModel();
        $r = $objContato->atualizar($dadosContato);

        $status = new situacaoItemListaProspeccaoGestorModel();
        $ret = $status->gravar([
            'titulo' => 'Consultor vinculado',
            'observacao' => "O Consultor {$consultor['nome']} foi vinculado ao contato",
            'codigoItem' => $_POST['codigo_contato'],
            'statusItem' => $_POST['codigo_status'],
        ]);

        if ($r['status'] == 'true' && $ret['status'] == 'true')
        {
            echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
            exit;
        }
    }

    public function lancarObservacao()
    {
        $gestorsession = new GestorSession();

        $retStatus = (new statusProspectModel())->consultaStatusAll(null, ['statusProspect.codigo' => '', 'statusProspect.descricao' => '',], null, " INNER JOIN tipoStatus ON tipoStatus.codigo = statusProspect.tipo_status ", " statusProspect.codigo = '{$_POST['codigo_status']}' AND tipoStatus.codigo = '5' ", null, null, null)[0];

        $url = "/Gestor/listaProspeccao/atividades/" . date('Y') . "/137/lista/{$_POST['codigo_lista']}/codigo/{$_POST['codigo_contato']}";

        $dadosSituacao = [];
        if (isset($_POST['data']) && !empty($_POST['data']))
        {
            $con = new conversaoHelper();

            $dataApresentacao = $con->convDataAmericano($_POST['data']);

            $dadosSituacao = [
                'titulo' => 'Apresentação',
                'observacao' => 'Data de apresentação marcada para ' . $_POST['data'],
                'dataApresentacao' => $dataApresentacao,
            ];

            $dadosContato = [
                'dataApresentacao' => $dataApresentacao,
                'codigoListaProspeccao' => $_POST['codigo_lista'],
                'codigo' => $_POST['codigo_contato'],
            ];

            $objContato = new itemListaProspeccaoGestorModel();
            $objContato->atualizar($dadosContato);
        }
        else
        {
            $dadosSituacao = [
                'titulo' => $retStatus['descricao'] . ' - Observação',
                'observacao' => $_POST['descricao'],
            ];
        }

        $dadosSituacao['codigoItem'] = $_POST['codigo_contato'];
        $dadosSituacao['statusItem'] = $_POST['codigo_status'];

        if (is_array($retStatus) && !empty($retStatus))
        {
            $status = new situacaoItemListaProspeccaoGestorModel();
            $ret = $status->gravar($dadosSituacao);

            if ($ret['status'] == 'true')
            {
                echo $gestorsession->toastSucesso('Sucesso', $ret['msg'])->redirect($url)->toastShow();
            }
            else
            {
                echo $gestorsession->toastErro('Erro', json_encode($ret['msg']), 4000)->toastShow();
                exit;
            }
        }
        else
        {
            echo $gestorsession->toastErro('Erro', json_encode(['O status do contato não foi definido, falha ao inserir observações.']), 4000)->toastShow();
            exit;
        }
    }

    public function alteraStatus()
    {
        $gestorsession = new GestorSession();

        $novoStatus = (($_POST['acao'] == "proximo") ? (intval($_POST['status_atual']) + 1) : (intval($_POST['status_atual']) - 1));
        $retStatus = (new statusProspectModel())->consultaStatusAll(null, ['statusProspect.descricao' => '',], null, " INNER JOIN tipoStatus ON tipoStatus.codigo = statusProspect.tipo_status ", " statusProspect.codigo = '{$novoStatus}' AND tipoStatus.codigo = '5' ", null, null, null)[0];
        $contatoStatus = (new itemListaProspeccaoGestorModel())->getItem(" itemListaProspeccaoParceiro.codigoListaProspeccao = '{$_POST['lista']}' AND itemListaProspeccaoParceiro.codigo = '{$_POST['contato']}' ")[0];

        if ($novoStatus == 40)
        {
            if (empty($contatoStatus['funcionarioCodigo']) || is_null($contatoStatus['funcionarioCodigo']))
            {
                echo $gestorsession->toastErro('Erro', 'Para prosseguir é preicso vincular o consultor', 4000)->toastShow();
                return false;
                exit;
            }
        }

        if ($novoStatus == 41)
        {
            if (empty($contatoStatus['dataApresentacao']) || is_null($contatoStatus['dataApresentacao']) || ($contatoStatus['dataApresentacao'] == '0000-00-00'))
            {
                echo $gestorsession->toastErro('Erro', 'Para prosseguir é preicso adicionar a data da apresentação', 4000)->toastShow();
                return false;
                exit;
            }
        }

        if ($_POST['status_atual'] == 43 && $novoStatus == 42)
        {
            $novoStatus = 41;
            $retStatus['descricao'] = 'Negociação';
        }

        if ($_POST['status_atual'] == 44 && $novoStatus == 43)
        {
            $novoStatus = 41;
            $retStatus['descricao'] = 'Negociação';
        }

        $dadosContato = [
            'codigoStatus' => $novoStatus,
            'codigoListaProspeccao' => $_POST['lista'],
            'codigo' => $_POST['contato'],
        ];

        $objContato = new itemListaProspeccaoGestorModel();
        $r = $objContato->atualizar($dadosContato);

        $dadosStatus = [
            'titulo' => $retStatus['descricao'],
            'observacao' => "Status alterado com sucesso.",
            'codigoItem' => $_POST['contato'],
            'statusItem' => $novoStatus,
        ];

        $status = new situacaoItemListaProspeccaoGestorModel();
        $ret = $status->gravar($dadosStatus);

        if ($ret['status'] == 'true')
        {
            $url = "/Gestor/listaProspeccao/atividades/" . date('Y') . "/137/lista/{$_POST['lista']}/codigo/{$_POST['contato']}";
            echo $gestorsession->toastSucesso('Sucesso', "{$ret['msg']}")->redirect($url)->toastShow();
        }
        else
        {
            echo $gestorsession->toastErro('Erro', $ret['msg'], 4000)->toastShow();
            exit;
        }
    }

    /**
     * Importação de dados de planilha do excel.
     */
    public function importarListaExcel()
    {
        set_time_limit(0);

        $gestorsession = new GestorSession();

        if (isset($_FILES['arquivo']['tmp_name']) && !empty($_FILES['arquivo']['tmp_name']))
        {
            $arquivo = new importaExcelHelper($_FILES['arquivo']['tmp_name']);
            $lista = $arquivo->importar();
            $cabecalhoLista = $lista[0];

            foreach ($cabecalhoLista as $chave => $valor)
            {
                $cabecalhoLista[$chave] = strtolower($valor);
            }

            if (!in_array('nome', $cabecalhoLista))
            {
                echo $gestorsession->toastErro('Erro', 'A planilha não segue o padrão para importação, siga o exemplo apresentado.', 4000)->toastShow();
                exit;
            }

            $validacao = false;
            if (in_array('email', $cabecalhoLista))
            {
                $validacao = true;
            }

            $cabecalhoListaValidacao = ['nome', 'contato', 'email', 'telefone', 'celular', 'endereco', 'uf', 'cidade', 'cep',];

            $ufs = false;
            if (in_array('uf', $cabecalhoLista))
            {
                $uf = new estadoModel();
                $ufsConsulta = $uf->consultaEstado(null, ['uf.codigo' => '', 'uf.sigla' => '',], $tabela, null, " uf.codigo > 0 ", null, null, null);

                for ($i = 0; $i < count($ufsConsulta); $i++)
                {
                    $ufs[$ufsConsulta[$i]['codigo']] = $ufsConsulta[$i]['sigla'];
                }
            }

            array_shift($lista);

            $contatosNaoInseridos = [];
            foreach ($lista as $linha)
            {
                for ($i = 0; $i < count($linha); $i++)
                {
                    if (in_array($cabecalhoLista[$i], $cabecalhoListaValidacao))
                    {
                        if ($cabecalhoLista[$i] == 'uf' && $ufs != false)
                        {
                            if (in_array($linha[$i], $ufs))
                            {
                                $dadosInserir['codigoUF'] = array_keys($ufs, $linha[$i])[0];
                            } // IF
                        }
                        else
                        {
                            $dadosInserir[$cabecalhoLista[$i]] = str_replace("'", "", $linha[$i]);
                        } // ELSE
                    } // IF
                } // FOR

                if (empty($dadosInserir['nome']))
                {
                    unset($dadosInserir);
                    continue;
                }

                if ($validacao && !empty($dadosInserir['email']))
                {
                    $item = new itemListaProspeccaoGestorModel();
                    $retLeitura = $item->getItem(" itemListaProspeccaoParceiro.nome = '{$dadosInserir['nome']}' AND itemListaProspeccaoParceiro.email = '{$dadosInserir['email']}' AND itemListaProspeccaoParceiro.codigoListaProspeccao = '{$_POST['codigo_lista']}' ");

                    if ($retLeitura)
                    {
                        $contatosNaoInseridos[] = $dadosInserir;
                        unset($dadosInserir);
                        continue;
                    }
                } // IF

                $dadosInserir['codigoListaProspeccao'] = $_POST['codigo_lista'];
                $dadosInserir['codigoTipoEntidade'] = $_POST['codigo_entidade'];
                $item = new itemListaProspeccaoGestorModel();
                $retCadastro = $item->gravar($dadosInserir);

                if ($retCadastro['status'] == 'false')
                {
                    $contatosNaoInseridos[] = $dadosInserir;
                }
            } // FOREACH

            $url = "/Gestor/listaProspeccao/contatos/" . date('Y') . "/137/codigo/{$_POST['codigo_lista']}";

            if (empty($contatosNaoInseridos) && count($contatosNaoInseridos) < 1)
            {
                echo $gestorsession->toastSucesso('Sucesso', "A planinha foi importada com sucesso.")->redirect($url)->toastShow();
            }
            else
            {
                echo $gestorsession->toastSucesso('Sucesso', count($contatosNaoInseridos) . " registro(s) não foram pois pois já constam em outra lista.")->redirect($url)->toastShow();
                exit;
            }
        }
        else
        {
            echo $gestorsession->toastErro('Erro', 'Nenhuma planilha localizada para importação.', 4000)->toastShow();
            exit;
        }
    }

    public function relatorioContatoPorStatus()
    {
        $codigo = intval($this->GetParam('codigo'));
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $status = (isset($filtro['situacao']) && !empty($filtro['situacao']) ? $this->listaStatus[($filtro['situacao'] - 1)] : 38);

        $where = " itemListaProspeccaoParceiro.codigoListaProspeccao = {$codigo} and itemListaProspeccaoParceiro.statusCadastro = '1' and itemListaProspeccaoParceiro.codigoStatus =  '{$status}' ";

        if (isset($filtro['consultor']) && (!empty($filtro['consultor'])))
        {
            $where .= " and funcionario.nome LIKE '%{$filtro['consultor']}%' ";
        }

        if (isset($filtro['nome']) && (!empty($filtro['nome'])))
        {
            $conversao = new conversaoHelper();

            if ($conversao->isInt($filtro['nome']))
            {
                $where .= " and itemListaProspeccaoParceiro.sequencia = '{$filtro['nome']}' ";
            }
            else
            {
                $where .= " and (itemListaProspeccaoParceiro.nome like '%{$filtro['nome']}%' OR itemListaProspeccaoParceiro.email like '%{$filtro['nome']}%' OR itemListaProspeccaoParceiro.cidade like '%{$filtro['nome']}%' OR uf.nome like '%{$filtro['nome']}%') ";
            }
        }

        $listaProspeccao = new listaProspeccaoGestorModel();
        $lista = $listaProspeccao->getLista(" listaProspeccaoParceiro.codigo > 0 and listaProspeccaoParceiro.codigo = {$codigo} ")[0];

        $contatosProspeccao = new itemListaProspeccaoGestorModel();
        $contatos = $contatosProspeccao->getItensRelatorio($where);

        $dados['listaprospeccao'] = $lista;
        $dados['listacontatos'] = $contatos;

        $this->view('Gestor/listaProspecao/relatorios/relatorioPessoasPorStatus', $dados);
    }

    /*
    private function carregaEstadoCidadeLista($localidade)
    {
        $local = explode('/', $localidade);

        $where = " cidade.nome like '%{$local[0]}%' ";
        if (isset($local[1]) && !empty($local[1])) {
            $where .= " and uf.sigla like '{$local[1]}' ";
        }

        $cidadeModel = new cidadeModel();
        $listaCidades = $cidadeModel->consultaCidadeNome(null, null, null, null, $where, null, null, null)[0];

        if (is_array($listaCidades) && count($listaCidades) > 0) {
            return $listaCidades;
        }

        return '';
    }
    */

    public function carregaDadosLista()
    {
        $codigo = intval($this->GetParam('codigo'));

        $listaProspeccao = new listaProspeccaoGestorModel();
        echo json_encode($listaProspeccao->getLista(" listaProspeccaoParceiro.codigo = {$codigo} "));
    }

    public function listaTiposEntidade()
    {
        $tiposEntidades = new tipoEntidadeModel();
        echo json_encode($tiposEntidades->consultaTipoEntidade());
    }

    public function listaStatus()
    {
        $status = new statusProspectModel();
        echo json_encode($status->consultaStatusAll(null, ['statusProspect.codigo' => '', 'statusProspect.descricao nome' => '',], null, null, " tipo_status = 5 "));
    }

    public function listaFUncionarios()
    {
        $status = new funcionarioModel();
        echo json_encode($status->consultaFuncionario(null, ['funcionario.codigo' => '', 'funcionario.nome' => '',], null, null, " funcionario.codigo_unidade = 1 AND funcionario.status = 1 and funcionario.codigo > 1 ", null, null, null));
    }

    public function totalPorEstatus()
    {
        $st = intval($this->GetParam('codigo_status'));
        $list = intval($this->GetParam('codigo_lista'));
        $where = " itemListaProspeccaoParceiro.codigoStatus = '{$this->listaStatus[($st - 1)]}' AND itemListaProspeccaoParceiro.codigoListaProspeccao = '{$list}' ";
        $total = new itemListaProspeccaoGestorModel();
        echo json_encode($total->listaPorEstatus($where)[0]);
    }
}
