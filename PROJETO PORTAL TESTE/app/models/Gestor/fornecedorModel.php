<?php

class fornecedorModel extends Model
{

    public $_tabela = "fornecedor";

    public function getFornecedor($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getFornecedorId($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, [
                'fornecedor.codigo' => '',
                'fornecedor.nome' => '',
                'fornecedor.razao' => '',
                'fornecedor.cnpjCpf' => '',
                'fornecedor.pessoaJuridica' => '',
                'fornecedor.inscricaoMunicipal' => '',
                'fornecedor.rg' => '',
                'fornecedor.endereco' => '',
                'fornecedor.numeroEndereco' => '',
                'fornecedor.bairro' => '',
                'fornecedor.codigo_cidade' => '',
                'fornecedor.cep' => '',
                'fornecedor.contato' => '',
                'fornecedor.fone' => '',
                'fornecedor.celular' => '',
                'fornecedor.email' => '',
                'fornecedor.fone2' => '',
                'fornecedor.fone3' => '',
                'fornecedor.fax' => '',
                'fornecedor.skype' => '',
                'fornecedor.data_cad' => '',
                'fornecedor.data_alt' => '',
                'fornecedor.token' => '',
                'fornecedor.observacao' => '',
                'fornecedor.status' => '',

                'c.codigo codigoCidade' => '',
                'c.codigo_uf codigoUf' => '',
            ]
            , $tabela,
            "inner join cidade c on c.codigo = fornecedor.codigo_cidade"
            , $where, $and, $limit, $orderby);
    }

    // Este método serve para selecionar todos os fornecedores e mostrá-los na view de Conta a Pagar
    public function getFornecedorContasPagar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // Este método serve mostrar os relatorios na aba de relatorios
    public function getRelatoriosFornecedores($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "fornecedor.nome" => "",
                "fornecedor.endereco" => "",
                "c.nome nomeCidade" => "",
                "uf.sigla siglaEstado" => "",
            ], $tabela,
            "INNER JOIN cidade c ON c.codigo = fornecedor.codigo_cidade
         INNER JOIN uf ON uf.codigo = c.codigo_uf
        ", $where, $and, $limit, $orderby);
    }

    // Mostrando a busca de cidade no select dos relatorios de fornecedores
    public function getCidades($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, 'cidade c',
            "inner join uf on uf.codigo = c.codigo_uf"
            , $where, $and, $limit, $orderby);
    }
}