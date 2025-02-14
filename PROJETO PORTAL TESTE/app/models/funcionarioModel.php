<?php

class funcionarioModel extends Model
{
    public $_tabela = "funcionario";

    public function consultaFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "funcionario.codigo" => "",
                "funcionario.codigo_cargo" => "",
                "funcionario.imagem" => "",
                "funcionario.nome" => "",
                "funcionario.nascimento" => "",
                "funcionario.email" => "",
                "funcionario.endereco" => "",
                "funcionario.bairro" => "",
                "funcionario.cep" => "",
                "funcionario.cnpj_cpf" => "",
                "funcionario.codigo_cidade AS codigocidade" => "",
                "funcionario.fone" => "",
                "funcionario.celular" => "",
                "funcionario.codigo_cliente" => "",
                "funcionario.codigo_unidade" => "",
                "funcionario.codigo_contabilidade" => "",
                "funcionario.crc" => "",
                "funcionario.percentual_comissao" => "",
                "funcionario.observacao" => "",
                "funcionario.status" => "",
                "funcionario.tipo_entidade" => "",
                "funcionario.vendedor" => "",

                "cliente.representante_codigo" => "",

                "cargo.codigo AS codigocargo" => "",
                "cargo.nome AS nomecargo" => "",

                "cidade.nome AS nomecidade" => "",
                "cidade.codigo_uf" => "",

                "uf.sigla" => ""
            ),
            $tabela,
            "
                INNER JOIN cliente ON cliente.codigo = funcionario.codigo_cliente
                INNER JOIN cargo ON cargo.codigo = funcionario.codigo_cargo
                INNER JOIN cidade ON cidade.codigo = funcionario.codigo_cidade
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function geraToken($tamanho = 21, $maiusculas = true, $numeros = true, $simbolos = false)
    {
        $lmin = 'abcdefghijklmnopqrstuvwxyz';
        $lmai = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $num = '1234567890';
        $simb = '!@#$%*-';
        $retorno = '';
        $caracteres = '';

        $caracteres .= $lmin;

        if ($maiusculas)
        {
            $caracteres .= $lmai;
        }

        if ($numeros)
        {
            $caracteres .= $num;
        }

        if ($simbolos)
        {
            $caracteres .= $simb;
        }

        $len = strlen($caracteres);

        for ($n = 1; $n <= $tamanho; $n++)
        {
            $rand = mt_rand(1, $len);

            $retorno .= $caracteres[$rand - 1];
        }

        return $retorno;
    }

    public function consultaUnicoFuncionario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método serve para listar todos os funcionarios que são do tipo vendedores
    // para mostrar no controle do prospect.
    // nesse caso, isto servirar para indicação
    public function getFuncionario($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $limit = null, $orderby = null)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function selecionarFuncionarioFluxoEasyRen($where)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaTotalizadorAtendimentoPorTecnicoPeriodo($where)
    {
        return $this->read(
            null,
            [
                "funcionario.codigo " => "",
                "funcionario.nome" => "",
                "count(funcionario.codigo) total" => ""
            ],
            "funcionario",
            "INNER JOIN atendimento ON atendimento.cod_funcionario = funcionario.codigo ",
            $where, 
            "GROUP BY funcionario.codigo", 
            "total DESC",
            null
        );
    }
}
