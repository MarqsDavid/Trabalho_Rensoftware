<?php

class lancamentoChequeClienteGestor extends Model
{
    public $_tabela = "lancamentoChequeCliente";

    public function getChequeAll($where, $limit)
    {
        return $this->readPaginate($top,
            [
                "lancamentoChequeCliente.*" => "",

                "c.codigo_uf codigoUf" => "",
                "c.codigo codigoCidade" => "",

                "cli.codigo codigoCliente" => "",
                "cli.nome nomeCliente" => "",

                "b.codigo codigoBanco" => "",

                "sc.local_lancamento" => "",
                "sc.descricao descricaoChe" => "",
            ],
            $tabela,
            "INNER JOIN cidade c ON c.codigo = lancamentoChequeCliente.codigo_cidade
        INNER JOIN cliente cli on cli.codigo = lancamentoChequeCliente.codigo_cliente
        INNER JOIN banco b on b.codigo = lancamentoChequeCliente.banco
        INNER JOIN statusCheque sc ON lancamentoChequeCliente.codigo_status_cheque = sc.codigo",
            $where, $and, $orderby, $limit);
    }

    public function getChequeAllBaixa($where, $limit)
    {
        return $this->readPaginate($top,
            [
                "lancamentoChequeCliente.*" => "",

                "c.codigo_uf codigoUf" => "",
                "c.codigo codigoCidade" => "",

                "cli.codigo codigoCliente" => "",
                "cli.nome nomeCliente" => "",

                "b.codigo codigoBanco" => "",

                "sc.local_lancamento" => "",
            ],
            $tabela,
            "INNER JOIN cidade c ON c.codigo = lancamentoChequeCliente.codigo_cidade
        INNER JOIN cliente cli on cli.codigo = lancamentoChequeCliente.codigo_cliente
        INNER JOIN banco b on b.codigo = lancamentoChequeCliente.banco
        INNER JOIN statusCheque sc ON lancamentoChequeCliente.codigo_status_cheque = sc.codigo
        INNER JOIN baixaCheque ON baixaCheque.codigo_cheque = lancamentoChequeCliente.codigo
        ",
            $where, $and, $orderby, $limit);
    }

    public function getCheque($where)
    {
        return $this->read($top,
            [
                "lancamentoChequeCliente.*" => "",
                "c.codigo_uf codigoUf" => "",
                "c.codigo codigoCidade" => "",
                "cli.codigo codigoCliente" => "",
                "cli.nome nomeCliente" => "",
                "b.codigo codigoBanco" => "",
            ],
            $tabela,
            "INNER JOIN cidade c ON c.codigo = lancamentoChequeCliente.codigo_cidade
        INNER JOIN cliente cli on cli.codigo = lancamentoChequeCliente.codigo_cliente
        INNER JOIN banco b on b.codigo = lancamentoChequeCliente.banco",
            $where, $and, $orderby, $limit);
    }

    public function totalizadores($dataInicial, $dataFinal)
    {

        $dataAtual = date('Y-m-d');

        return $this->read($top,
            [
                "coalesce(sum(valor),0) as valorAberto" => "",
                "( select coalesce(sum(valor),0) from lancamentoChequeCliente where (pagamento is null or pagamento = '0000-00-00 00:00:00') and date(vencimento) = '{$dataAtual}' ) as vencimentoHoje" => "",
                "( select coalesce(sum(valor),0) from lancamentoChequeCliente where (pagamento is null or pagamento = '0000-00-00 00:00:00') and date(vencimento) < '$dataAtual' ) as emAtraso" => "",
                "( select coalesce(sum(valor),0) from lancamentoChequeCliente where date(pagamento) between '{$dataInicial}' and '{$dataFinal}') as recebidos" => "",
                "( select coalesce(sum(valor),0) from lancamentoChequeCliente where pagamento is not null and date(pagamento) = '$dataAtual' ) as recebidosHoje" => "",
            ],
            $tabela, $join,
            "pagamento IS NULL and date(vencimento) between '{$dataInicial}' and '{$dataFinal}'"
            , $and, $orderby, 1);
    }

    public function vencimentoMinimoCheque()
    {
        return $this->read($top, ["date(MIN(vencimento)) as vencimento" => ""], $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getChequeRelatorio($where)
    {
        return $this->read($top,
            [
                "date_format(lancamentoChequeCliente.emissao,'%d/%m/%Y') emissao" => "",
                "date_format(lancamentoChequeCliente.vencimento,'%d/%m/%Y') vencimento" => "",
                "date_format(lancamentoChequeCliente.pagamento,'%d/%m/%Y') pagamento" => "",
                "lancamentoChequeCliente.codigo_status_cheque" => "",
                "lancamentoChequeCliente.valor" => "",
                "sc.descricao descricaoStatus" => "",
                "cli.nome nomeCliente" => "",
                "uf.sigla ufSigla" => "",
                "cid.nome nomeCidade" => "",
            ],
            $tabela,
            "INNER JOIN statusCheque sc on sc.codigo = lancamentoChequeCliente.codigo_status_cheque
        INNER JOIN cliente cli ON cli.codigo = lancamentoChequeCliente.codigo_cliente
        INNER JOIN cidade cid ON cid.codigo = lancamentoChequeCliente.codigo_cidade
        INNER JOIN uf ON uf.codigo = cid.codigo_uf",
            $where, $and, $orderby, $limit);
    }

}