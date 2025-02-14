<?php

class gerenciarContato extends Controller
{
    public function index_Action()
    {
        $this->VerificaPagina(33);

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        
        
        $where = 'cmmk_lead.codigo > 0';

        if (isset($filtro['tipo']) != '')
        {
            if ($filtro['tipo'] == 1)
            {
                $this->VerificaAcao(74);
                $where .= ' and cmmk_lead.tipo_contato = 1';
            }
            if ($filtro['tipo'] == 2)
            {
                $this->VerificaAcao(75);
                $where .= ' and cmmk_lead.tipo_contato = 2';
            }
            if ($filtro['tipo'] == 3)
            {
                $this->VerificaAcao(76);
                $where .= ' and cmmk_lead.tipo_contato = 3';
            }
            if ($filtro['tipo'] == 4)
            {
                $this->VerificaAcao(77);
                $where .= ' and cmmk_lead.tipo_contato = 4';
            }
            if ($filtro['tipo'] == 5)
            {
                $this->VerificaAcao(78);
                $where .= ' and cmmk_lead.tipo_contato = 5';
            }
            if ($filtro['tipo'] == 6)
            {
                $this->VerificaAcao(79);
                $where .= ' and cmmk_lead.tipo_contato = 6';
            }
        }
        else
        {
            $tipos = [6 => 79, 5 => 78, 4 => 77, 3 => 76, 2 => 75, 1 => 74];
            $acoesDoUsuario = array_column($_SESSION['dataPermissoesAcoes'], 'tipo_acao');

            foreach ($tipos as $chaveItemTipo => $valorItemTipo)
            {
                if (in_array($valorItemTipo, $acoesDoUsuario))
                {
                    $stringWhere = ' and cmmk_lead.tipo_contato = ' . $chaveItemTipo;
                }
            }

            $where .= $stringWhere;
        }

        if ($filtro && $filtro != '')
        {
            if ($filtro["nome"] != '')
            {
                $caracteres = explode(' ', $filtro["nome"]);
                $whereFTemp = '';

                foreach ($caracteres as $caractere)
                {
                    $whereFTemp[] = "(cmmk_lead.nome LIKE '%" . addslashes($caractere) . "%')";
                }

                $where .= " and (" . implode(' and ', $whereFTemp) . ")";
            }

            if ($filtro["email"] != '')
            {
                $where .= " and (cmmk_lead.email LIKE '%" . addslashes($filtro["email"]) . "%')";
            }

            if ($filtro['estado_uf'] != '')
            {
                $where .= ' and cmmk_lead.codigo_estado = ' . $filtro['estado_uf'];
            }

            if ($filtro['cidade_uf'] != '')
            {
                $where .= ' and cmmk_lead.codigo_cidade = ' . $filtro['cidade_uf'];
            }
        }
        $contatos = new leadModel();
        $listaContato = $contatos->listaMensagens(null, null, null, null, $where, null, 'cmmk_lead.codigo desc', 15);

        foreach ($listaContato["dados"] as $index => $item)
        {
            $msgSuspeita = false;
            $listaContato["dados"][$index]["spam"] = false;

            for ($a = 0; $a <= 9; $a++)
            {
                if (strpos($item["nome"], $a) > -1)
                {
                    $msgSuspeita = true;
                }
            }

            if (strpos(htmlentities($item["mensagem"]), "&lt;") > -1)
            {
                $msgSuspeita = true;
            }

            if (strpos(htmlentities($item["mensagem"]), "&lt;/") > -1)
            {
                $msgSuspeita = true;
            }

            if (substr_count($item["mensagem"], "?") > 5)
            {
                if (strpos($item["mensagem"], "?????") > -1)
                {
                    $msgSuspeita = true;
                }
            }

            if (!empty($msgSuspeita))
            {
                $listaContato["dados"][$index]["spam"] = true;
            }
        }

        $dados['contatos'] = $listaContato;
        $this->view('gerenciadorContato/caixaEntrada', $dados);
    }

    public function detalhe()
    {
        $this->VerificaPagina(33);

        $codigo = $this->descriptografaParametro($this->getParam('id'));
        $where = 'cmmk_lead.codigo =' . $codigo;

        $contatos = new leadModel();

        $listaContato = $contatos->detalheMensagem(null, null, null, null, $where, null, null, null)[0];

        if ($listaContato['status'] < 2)
        {
            $contatos->update(null, ['status' => 2], $where);
        }
        $dados['detalhes'] = $listaContato;

        $respostaLead = new respostaLeadModel();
        $dados['listaResposta'] = $respostaLead->respostaMensagem(null, null, null, null, 'codigo_lead =' . $codigo, null, 'codigo desc', null);

        $this->view('gerenciadorContato/detalhe', $dados);
    }

    public function responder()
    {
        $this->VerificaAcao(79);

        $camposObrigatorios =
            [
                'resposta' => 'Conteúdo da resposta',
            ];

        $validacao = retornoProcessoHelper::validaCampoVazio($camposObrigatorios);

        if ($validacao == true)
        {
            $codigo = $this->descriptografaParametro($this->getParam('id'));
            $where = 'cmmk_lead.codigo =' . $codigo;

            $contatos = new leadModel();
            $listaContato = $contatos->detalheMensagem(null, ['cmmk_lead.codigo' => '', 'cmmk_lead.email' => ''], null, null, $where, null, null, null)[0];

            $dados['mensagem'] = $_POST['resposta'];
            $renderiza = new renderHtmlHelper();
            $template = $renderiza->render('templateEmail/gerenciadorContato/respostaEmailContato', $dados);

            $email = new emailHelper();
            $email->setDestinatarios($listaContato['email'])
                ->setUsuarioEnvio('info@rensoftware.com.br')
                ->setSenha('inf1057')
                ->setNomeDestinatario($listaContato['email'])
                ->setNomeRemetente('Rensoftware desenvolvimento de sistemas')
                ->setRemetente('info@rensoftware.com.br')
                ->setAssunto("Resposta Rensoftware")
                ->setMensagem($template)
                ->enviar();

            $respostaLead = new respostaLeadModel();
            $respostaLead->insert(null, [
                'data_cad' => $this->DataHora(),
                'usuario_logado' => $_SESSION['userData']['email'],
                'mensagem' => $_POST['resposta'],
                'codigo_lead' => $listaContato['codigo'],
            ]);

            $contatos->update(null, ['status' => 3], $where);

            $url = $_SERVER['HTTP_REFERER'];
            $this->setAlertMsg(retornoProcessoHelper::sucesso(null, null, $url));
        }
    }

    public function excluir()
    {
        $this->VerificaAcao(80);

        $id = $this->descriptografaParametro($this->getParam('id'));

        $contatos = new leadModel();
        $contatos->delete('codigo =' . $id);

        $respostaLead = new respostaLeadModel();
        $respostaLead->delete('codigo_lead =' . $id);

        $urlAtual = $_SERVER['REQUEST_URI'];
        $this->setAlertMsg(retornoProcessoHelper::sucesso(null, 'Excluído com sucesso', $urlAtual));
    }

    public function realizarIndicacao()
    {
        $retornoAnterior = $_SERVER['HTTP_REFERER'];

        $contatos = new leadModel();

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = 'cmmk_lead.codigo > 0';

        if ($filtro['id'] != '')
        {
            $where .= ' and cmmk_lead.codigo = ' . $this->descriptografaParametro($filtro['id']);
        }

        $listaContato = $contatos->listaMensagens(null, null, null, null, $where, null, 'cmmk_lead.codigo desc', 15);

        $emailexistente = $listaContato['dados'][0]['email'];
        $codigoLead = $listaContato['dados'][0]['codigo'];

        $codigoProspect = $this->codigoMax('prospect') + 1;
        $codigoProposta = $this->codigoMax('pedido') + 1;

        $responsavelProspect = $this->codigoMax('responsavelProspect') + 1;
        if ($emailexistente != '')
        {
            $where = " email = '{$emailexistente}' and codigo = {$codigoLead} ";
        }
        else
        {
            $this->setAlertMsg(retornoProcessoHelper::erro());
            header('Location: ' . $retornosAnterior);
        }

        $dbProspect = new prospectModel();
        $existente = $dbProspect->consultaProspect(null, null, null, null, $where, null, null, null);

        if (count($existente) > 0)
        {
            $contatos->update('cmmk_lead', ["status_prospect" => 1], " tipo_contato = 3 and codigo = {$codigoLead} ");

            $this->setAlertMsg(retornoProcessoHelper::erro('Atenção', 'Este Lead já foi qualificado'));
            header('Location: ' . $retornoAnterior);
        }
        else
        {
            $entidade = (isset($filtro['revenda'])) ? $filtro['revenda'] : $_SESSION['dataEntidade'][0]['codigoEntidade'];
            $vendedor = (isset($filtro['vendedor'])) ? $filtro['vendedor'] : $_SESSION['userData']['codigo_funcionario'];

            $db = new responsavelProspectModel();
            $db->insert(null, array(
                "codigo" => $responsavelProspect,
                "data_cad" => $this->DataHora(),
                "nome_responsavel" => $listaContato['dados'][0]['nome'],
                "status" => 1,
            ));

            $dbProspect->insert(null, array(
                "codigo" => $codigoProspect,
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "nome_cliente" => $listaContato['dados'][0]['nome'],
                "endereco" => '',
                "numero" => '',
                "cep" => '',
                "bairro" => '',
                "fone" => $listaContato['dados'][0]['telefone'],
                "email" => $listaContato['dados'][0]['email'],
                "cidade_codigo" => $listaContato['dados'][0]['codigo_cidade'],
                "observacao" => '',
                "codigo_ramo_atividade" => '',
                "codigo_responsavel" => $responsavelProspect,
                "codigo_unidade" => $entidade,
                "codigo_entidade_indicador" => $entidade,
                "codigo_status" => 1,
                "codigo_concorrente" => '',
                "codigo_vendedor" => $vendedor,
                "status" => 1,
                "situacao" => 1,
                "tipo_entidade_indicador" => $_SESSION['userData']['tipo_entidade'],
                "codigo_lead" => $codigoLead,
            ));

            $dbProposta = new propostaModel();
            $dbProposta->insert(null, array(
                "codigo" => $codigoProposta,
                "data_cad" => $this->DataHora(),
                "data_alt" => $this->DataHora(),
                "codigo_prospect" => $codigoProspect,
                "codigo_plano_pagamento" => 0,
                "codigo_status" => 1,
                "status" => 1,
                "codigo_percepcao" => 1,
            ));

            $dbEventoProspect = new eventosProspectModel();
            $dbEventoProspect->insert(null, array(
                "data_cad" => $this->DataHora(),
                "codigo_entidade" => $entidade,
                "codigo_usuario" => $_SESSION['userData']['codigo'],
                "codigo_prospect" => $codigoProspect,
                "codigo_pedido" => $codigoProposta,
                "titulo" => "Cliente indicado",
                "descricao" => "Aguardando prospecção da revenda",
                "codigo_status" => 1,
                "data_prevista" => '',
                "tipo_evento" => 1,
                "status" => 1,
            ));

            $contatos->update('cmmk_lead', ["status" => 2, "status_prospect" => 1, "data_alt" => $this->DataHora(),], " tipo_contato = 3 and codigo = {$codigoLead} ");

            $this->setAlertMsg(retornoProcessoHelper::sucesso());
            if (isset($filtro['retorno']) && !empty($filtro['retorno']))
            {
                header('Location: ' . $this->getEstadoUrl('/prospects/home/' . date('Y') . '/24/?statusPanel=1%2C2&'));
            }
            else
            {
                header('Location: ' . $this->getEstadoUrl('/gerenciarContato/index_action'));
            }
        }
    }
}
