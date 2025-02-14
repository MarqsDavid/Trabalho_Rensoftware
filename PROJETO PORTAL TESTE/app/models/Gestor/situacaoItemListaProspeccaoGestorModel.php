<?php

class situacaoItemListaProspeccaoGestorModel extends Model
{
    public $_tabela = "situacaoItemListaProspeccaoParceiro";

    public function lista($where, $orderBy = null, $limit = 25)
    {
        return $this->read(
            null,
            [
                'situacaoItemListaProspeccaoParceiro.*' => '',

                'statusProspect.cor as cor' => '',
            ],
            $tabela,
            " 
                INNER JOIN itemListaProspeccaoParceiro ON itemListaProspeccaoParceiro.codigo = situacaoItemListaProspeccaoParceiro.codigoItem 
                INNER JOIN statusProspect ON statusProspect.codigo = situacaoItemListaProspeccaoParceiro.statusItem 

            ",
            $where,
            null,
            $orderBy,
            $limit
        );
    }

    public function listaPorEstatus($colunas, $where)
    {
        return $this->read(
            null,
            $colunas,
            $tabela,
            " 
                INNER JOIN itemListaProspeccaoParceiro ON itemListaProspeccaoParceiro.codigo = situacaoItemListaProspeccaoParceiro.codigoItem 

            ",
            $where,
            null,
            null,
            null
        );
    }

    public function gravar($dados)
    {
        $dados['codigo'] = ($this->codigoMax($this->_tabela) + 1);
        $v = $this->insert(null, $dados);

        if ($v)
        {
            return ['status' => 'true', 'msg' => 'Registro gravado com sucesso.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar gravar registro.',];
    }
}
