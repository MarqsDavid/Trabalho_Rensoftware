<?php

class motivoCancelamentoModel extends Model
{

    public $_tabela = "motivoCancelamento";

    public function getMotivoPaginate($where, $limit)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, "motivoCancelamento.codigo asc", $limit);
    }

    public function getMotivo($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    // Este metodo será utilizado no controller de cliente para fins de relatório Ricardo Batista 02/04/2020
    public function getMotivoHitorio($where)
    {
        return $this->read($top, [
            "mc.codigo mcCodigo" => "",
            "mc.descricao mcDescricao" => "",

            "hmc.codigo hmcCodigo" => "",
            "hmc.codigo_cliente hmcCodigo_cliente" => "",
            "hmc.codigo_motivoCancelamento hmcCodigo_motivoCancelamento" => "",
            "month(hmc.dataCancelamento) hmcDataCancelamento" => "",

        ],
            "historicoMotivoCancelamento hmc",
            "INNER JOIN motivoCancelamento mc ON hmc.codigo_motivoCancelamento = mc.codigo",
            $where, $and, $orderby, $limit);
    }
}