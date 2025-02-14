<?php

class sistemaLiberadorGestorModel extends Model
{
    public function clientes($tabela, $where)
    {
        return $this->readPaginate(
            $_, ['cliente.*' => '', 'cidade.nome nomeCidade' => '', 'uf.sigla ufSigla' => ''], $tabela,
            "inner join cidade on cidade.codigo = cliente.cidade_codigo
            inner join uf on uf.codigo = cidade.codigo_uf",
            $where, $_, $_, 25
        );
    }

    public function clientesGraficos($tabela,$colunas, $where)
    {
        return $this->readPaginate(
            $_, $colunas, $tabela,
        "LEFT JOIN LOG_LIBERACOES  ON cliente.cnpjcpf = LOG_LIBERACOES.CNPJ",
            $where, "group by dia_vencimento_boleto", $_, 25
        );
    }

    

    public function clienteMes($tabela, $where)
    {
        return $this->readPaginate(
            $_, ['cliente.cnpjCpf' => '','count(*) as qtd' => ''], $tabela,
        null,
            $where, $_, $_, 1000
        );
    }

    public function cliente($tabela, $where)
    {
        return $this->read($_, ['cliente.*' => '', 'cidade.nome nomeCidade' => '', 'uf.sigla ufSigla' => ''], $tabela,
            "inner join cidade on cidade.codigo = cliente.cidade_codigo
        inner join uf on uf.codigo = cidade.codigo_uf",
            $where);
    }

    public function produtos($tabela, $where)
    {
        return $this->read(null, [
            "aplicativo.codigo" => "",
            "aplicativo.nome" => "",
            "clienteAplicativo.quantidade_maquinas" => "",
            "date_format(clienteAplicativo.data_cad,'%d/%m/%Y') data_cad" => "",
            "'Aberto' as regime" => "",
        ], $tabela,
            "INNER JOIN aplicativo ON clienteAplicativo.codigo_aplicativo = aplicativo.codigo
        INNER JOIN cliente ON cliente.codigo = clienteAplicativo.codigo_cliente",
            $where);
    }

    public function finamceiro($tabela, $where)
    {
        return $this->read(null, [
            "codigo" => "",
            "emissao" => "",
            "valor" => "",
            "data_vencimento" => "",
            "CAST(NOW() AS DATE) - CAST(data_vencimento AS DATE) dias" => "",
        ], $tabela, null, $where, null, "data_vencimento desc", null);
    }

    public function get($tabela, $where, $orderBy = null)
    {
        return $this->read(null, null, $tabela, null, $where, null, $orderBy, null);
    }

    public function getGroupAction($tabela, $where)
    {
        return $this->read(null, ["acao" => ""], $tabela, null, $where, " group by ACAO");
    }

    public function getLogs($where)
    {
        return $this->readPaginate(null, [
            "log.CODIGO codigoLog" => "",
            "c.codigo codigoCli" => "",
            "c.nome nomeCli" => "",
            "c.cnpjCpf cnpjCpfCli" => "",
            "log.ORIGEM origem" => "",
            "log.ACAO acao" => "",
            "log.USUARIO usuario" => "",
            "log.DATA data" => "",
            "log.HORA hora" => "",
            "log.IPCLIENTE ipCliente" => "",
        ], "LOG_LIBERACOES log",
            "LEFT JOIN cliente c ON LIMPA_CPF_CNPJ(c.cnpjCpf) = LIMPA_CPF_CNPJ(log.CNPJ)",
            $where, null, "log.DATA desc", 25);
    }
}