<?php

class responsavelClienteModel extends Model
{

    public $_tabela = "responsavelCliente";

    public function getResponsavelCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "responsavelCliente.codigo" => "",
                "responsavelCliente.codigo_cliente" => "",
                "responsavelCliente.nome" => "",
                "responsavelCliente.fone" => "",
                "responsavelCliente.celular" => "",
                "responsavelCliente.email" => "",
                "responsavelCliente.cpf" => "",
                "responsavelCliente.rg" => "",
                "responsavelCliente.ssp" => "",
                "responsavelCliente.exp" => "",
                "responsavelCliente.endereco" => "",
                "responsavelCliente.bairro" => "",
                "responsavelCliente.codigo_cidade" => "",
                "responsavelCliente.cep" => "",
                "responsavelCliente.responsavel" => "",
                "responsavelCliente.acionista" => "",
                "responsavelCliente.cotista" => "",
                "responsavelCliente.socio" => "",
                "date(responsavelCliente.aniversario) aniversario" => "",
                "date(responsavelCliente.data_cad)" => "",
                "responsavelCliente.status" => "",

                "c.codigo codigoCidade" => "",
                "c.codigo_uf codigoEstado" => "",
            ]
            , $tabela,
            "INNER JOIN cidade c ON c.codigo = responsavelCliente.codigo_cidade"
            , $where, $and, $limit, $orderby);
    }

    public function criarResponsavelParaClienteAntigoModel($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}