<?php

class grupoEmpresaModel extends Model
{

    public $_tabela = "grupoEmpresa";

    public function consultaGrupoEmpresa($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaGrupoEmpresaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

    public function consultaEmpresaRelacionada($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "grupoEmpresa.codigo as codigoGrupo" => "",
                "grupoEmpresa.descricao" => "",

                "relGrupoEmpresa.token_empresa" => "",

                "cliente.codigo as codigoCliente" => "",
                "cliente.nome" => "",
                "cliente.razao" => "",
                "cliente.cnpjCpf" => "",

                "cidade.nome AS nomeCidadecliente" => "",
                "uf.sigla    AS siglaUfcliente" => ""
            ),
            $tabela,
            "INNER JOIN relGrupoEmpresa ON relGrupoEmpresa.codigo_grupo = grupoEmpresa.codigo
             INNER JOIN cliente ON relGrupoEmpresa.token_empresa = cliente.token
             INNER JOIN cidade ON cidade.codigo = cliente.cidade_codigo
             INNER JOIN uf     ON uf.codigo     = cidade.codigo_uf",
            $where,
            $and,
            $limit,
            $orderby
        );

    }
}