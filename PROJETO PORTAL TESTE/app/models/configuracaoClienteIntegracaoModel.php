<?php

class configuracaoClienteIntegracaoModel extends Model
{

    public $_tabela = "configuracaoClienteIntegracao";

    public function consultaConfiguracaoClienteIntegracao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function codigoSistemaContabilClienteExist($codigoContabilidade, $codigoCliente)
    {

        $retorno = false;

        $q = $this->read(null, null, null, null, "codigo_contabilidade = {$codigoContabilidade}", "AND codigo_cliente = {$codigoCliente}", null, null);

        if (count($q) > 0)
        {
            $retorno = true;
        }

        return $retorno;

    }

}