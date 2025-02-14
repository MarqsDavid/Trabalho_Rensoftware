<?php

class empresaModel extends Model
{

    public function consultaEmpresa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array(
                "funcionario.codigo_" . $tabela => "",

                $tabela . ".codigo" => "",
                $tabela . ".nome" => "",
                $tabela . ".token" => ""

            ), $tabela, "INNER JOIN funcionario ON funcionario.codigo_{$tabela} = {$tabela}.codigo",
            $where, $and, $limit, $orderby);
    }

    public function consultaEmpresaFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array(

                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.codigo_cliente" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.codigo_parceiro" => "",

                "unidade.nome AS nomeUnidade" => "",

                "cliente.nome AS nomeCliente" => "",

                "contabilidade.nome AS nomeContabilidade" => "",

                "parceiro.nome AS nomeParceiro" => ""

            ), $tabela,
            "INNER JOIN unidade ON funcionario.codigo_unidade = unidade.codigo
				INNER JOIN cliente ON funcionario.codigo_cliente = cliente.codigo
				INNER JOIN contabilidade ON funcionario.codigo_contabilidade = contabilidade.codigo
				INNER JOIN parceiro ON funcionario.codigo_parceiro = parceiro.codigo",
            $where, $and, $limit, $orderby);
    }
}