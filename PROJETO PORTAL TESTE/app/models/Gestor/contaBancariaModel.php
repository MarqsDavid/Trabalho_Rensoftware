<?php

class contaBancariaModel extends Model
{
    public $_tabela = "contaBancaria";

    public function consultaContaBancaria($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $limit = null, $orderby = null)
    {
        return $this->readPaginate(
            $top,
            [
                "contaBancaria.codigo" => "",
                "contaBancaria.codigo_banco" => "",
                "contaBancaria.conta" => "",
                "contaBancaria.agencia" => "",
                "contaBancaria.titular" => "",
                "contaBancaria.cpf_cnpj" => "",
                "contaBancaria.carteira_bancaria" => "",
                "contaBancaria.tipo_produto_faturamento" => "",
                "contaBancaria.numeroConvenio" => "",
                "contaBancaria.sequenciaNossoNumero" => "",
                "contaBancaria.status" => "",
                "contaBancaria.senhaCertificado" => "",
                "contaBancaria.nomeCertificado" => "",

                "b.nome nomeBanco" => "",
            ],
            $tabela,
            "inner join banco b on b.codigo = contaBancaria.codigo_banco",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function contaBancariaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaBanco($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, "banco", $join, $where, $and, $orderby, $limit);
    }

    // Este método será consumido por Ajax. Esta funcionalidade será consumida na tela de Contas a Pagar
    public function selecinaContaBancaria($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function ListaContasBancarias($where)
    {
        $colunas = [
            "contaBancaria.*" => "",
            "banco.numero as bancoNumero" => "",
            "banco.nome as bancoNome" => "",
        ];
        $join = "INNER JOIN banco ON banco.codigo = contaBancaria.codigo_banco";

        return $this->read(
            null,
            $colunas,
            null,
            $join,
            $where,
            null,
            null,
            null
        );
    }
}
