<?php

class itemListaProspeccaoGestorModel extends Model
{
    public $_tabela = "itemListaProspeccaoParceiro";

    public function getItensRelatorio($where)
    {
        return $this->read(
            null,
            [
                'itemListaProspeccaoParceiro.*' => '',

                'tipoEntidade.codigo tipoEntidadeCodigo' => '',
                'tipoEntidade.nome tipoEntidadeNome' => '',

                'statusProspect.codigo statusCodigo' => '',
                'statusProspect.descricao statusNome' => '',

                'uf.codigo estadoCodigo' => '',
                'uf.nome estadoNome' => '',
                'uf.sigla estadoSigla' => '',

                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',

                "(SELECT concat( date_format(data_cadastro,'%d/%m/%Y'),' - ', LEFT(observacao, 190))  FROM situacaoItemListaProspeccaoParceiro WHERE codigoItem = itemListaProspeccaoParceiro.codigo  ORDER BY codigo desc LIMIT 1) as ultimoHistorico" => '',
            ],
            $tabela,
            "
                LEFT JOIN statusProspect ON statusProspect.codigo = itemListaProspeccaoParceiro.codigoStatus 
                LEFT JOIN uf ON uf.codigo = itemListaProspeccaoParceiro.codigoUF  
                LEFT JOIN funcionario ON funcionario.codigo = itemListaProspeccaoParceiro.consultorCodigo 
                LEFT JOIN situacaoItemListaProspeccaoParceiro ON situacaoItemListaProspeccaoParceiro.codigoItem = itemListaProspeccaoParceiro.codigo 
                INNER JOIN listaProspeccaoParceiro ON listaProspeccaoParceiro.codigo = itemListaProspeccaoParceiro.codigoListaProspeccao 
                INNER JOIN tipoEntidade ON tipoEntidade.codigo = listaProspeccaoParceiro.tipoEntidade 
            ",
            $where . " and itemListaProspeccaoParceiro.codigo > 0 ",
            " group by itemListaProspeccaoParceiro.codigo ",
            null,
            null
        );
    }

    public function getItens($where, $limit = 15)
    {
        return $this->readPaginate(
            null,
            [
                'itemListaProspeccaoParceiro.*' => '',

                'tipoEntidade.codigo tipoEntidadeCodigo' => '',
                'tipoEntidade.nome tipoEntidadeNome' => '',

                'statusProspect.codigo statusCodigo' => '',
                'statusProspect.descricao statusNome' => '',

                'uf.codigo estadoCodigo' => '',
                'uf.nome estadoNome' => '',
                'uf.sigla estadoSigla' => '',

                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',

                "(SELECT concat( date_format(data_cadastro,'%d/%m/%Y'),' - ', LEFT(observacao, 190))  FROM situacaoItemListaProspeccaoParceiro WHERE codigoItem = itemListaProspeccaoParceiro.codigo  ORDER BY codigo desc LIMIT 1) as ultimoHistorico" => '',
            ],
            $tabela,
            "
                LEFT JOIN statusProspect ON statusProspect.codigo = itemListaProspeccaoParceiro.codigoStatus 
                LEFT JOIN uf ON uf.codigo = itemListaProspeccaoParceiro.codigoUF  
                LEFT JOIN funcionario ON funcionario.codigo = itemListaProspeccaoParceiro.consultorCodigo 
                LEFT JOIN situacaoItemListaProspeccaoParceiro ON situacaoItemListaProspeccaoParceiro.codigoItem = itemListaProspeccaoParceiro.codigo 
                INNER JOIN listaProspeccaoParceiro ON listaProspeccaoParceiro.codigo = itemListaProspeccaoParceiro.codigoListaProspeccao 
                INNER JOIN tipoEntidade ON tipoEntidade.codigo = listaProspeccaoParceiro.tipoEntidade 
            ",
            $where . " and itemListaProspeccaoParceiro.codigo > 0 ",
            " group by itemListaProspeccaoParceiro.codigo ",
            null,
            $limit
        );
    }

    public function getItem($where)
    {
        return $this->read(
            null,
            [
                'itemListaProspeccaoParceiro.*' => '',

                'tipoEntidade.codigo tipoEntidadeCodigo' => '',
                'tipoEntidade.nome tipoEntidadeNome' => '',

                'statusProspect.codigo statusCodigo' => '',
                'statusProspect.descricao statusNome' => '',

                'uf.codigo estadoCodigo' => '',
                'uf.nome estadoNome' => '',
                'uf.sigla estadoSigla' => '',

                'funcionario.codigo funcionarioCodigo' => '',
                'funcionario.nome funcionarioNome' => '',
            ],
            $tabela,
            "
                left join statusProspect on statusProspect.codigo = itemListaProspeccaoParceiro.codigoStatus 
                left join uf on uf.codigo = itemListaProspeccaoParceiro.codigoUF 
                left join funcionario on funcionario.codigo = itemListaProspeccaoParceiro.consultorCodigo 
                inner join listaProspeccaoParceiro on listaProspeccaoParceiro.codigo = itemListaProspeccaoParceiro.codigoListaProspeccao 
                inner join tipoEntidade on tipoEntidade.codigo = listaProspeccaoParceiro.tipoEntidade 
            ",
            $where . " and itemListaProspeccaoParceiro.codigo > 0 ",
            null,
            null,
            1
        );
    }

    public function listaPorEstatus($where)
    {
        return $this->read(
            null,
            [
                'count(*) total' => '',
                'codigoStatus statusItem' => '',
            ],
            $tabela,
            "
                inner join listaProspeccaoParceiro on listaProspeccaoParceiro.codigo = itemListaProspeccaoParceiro.codigoListaProspeccao 
            ",
            $where . " AND itemListaProspeccaoParceiro.statusCadastro = '1' ",
            " GROUP BY itemListaProspeccaoParceiro.codigoStatus ",
            null,
            null
        );
    }

    public function gravar($dados)
    {
        $dados['sequencia'] = $this->read(null, ['max(itemListaProspeccaoParceiro.sequencia) sequencia' => '',], $tabela, null, " itemListaProspeccaoParceiro.codigoListaProspeccao = '{$dados['codigoListaProspeccao']}' and itemListaProspeccaoParceiro.codigo > 0 ", null, null, 1)[0]['sequencia'];
        $dados['sequencia'] = (empty($dados['sequencia']) ? 1 : ($dados['sequencia'] + 1));
        $dados['codigo'] = ($this->codigoMax($this->_tabela) + 1);
        $dados['codigoStatus'] = '38';

        $v = $this->insert(null, $dados);

        if ($v)
        {
            $situacao = new situacaoItemListaProspeccaoGestorModel();
            $dadosSitucao['codigoItem'] = $this->codigoMax($this->_tabela);
            $dadosSitucao['statusItem'] = '38';
            $dadosSitucao['titulo'] = 'Prospecção';
            $dadosSitucao['observacao'] = 'Adicionado a lista';
            $sv = $situacao->gravar($dadosSitucao);

            if ($sv['status'] == 'true')
            {
                return ['status' => 'true', 'msg' => 'Registro gravado com sucesso.',];
            }
            else
            {
                return ['status' => 'false', 'msg' => 'Falha ao tentar gravar registro.',];
            }
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar gravar registro.',];
    }

    public function atualizar($dados)
    {
        $where = " codigo = '{$dados['codigo']}' and codigoListaProspeccao = '{$dados['codigoListaProspeccao']}' ";

        unset($dados['codigo']);
        unset($dados['codigoListaProspeccao']);

        $v = $this->update(null, $dados, $where);

        if ($v)
        {
            return ['status' => 'true', 'msg' => 'Registro editado com sucesso.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar editar registro.',];
    }

    public function atualizaBaseadoNaLista($dados, $codigoLista)
    {
        $v = $this->update(null, $dados, " codigoListaProspeccao =  {$codigoLista} ");

        if ($v)
        {
            return ['status' => 'true', 'msg' => 'Registro editado com sucesso.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar editar registro.',];
    }

    public function deletar($codigo)
    {
        $v = $this->update(null, ['statusCadastro' => '2'], " codigo = {$codigo} ");

        if ($v)
        {
            return ['status' => 'true', 'msg' => 'Registro gravado com sucesso.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar gravar registro.',];
    }
}
