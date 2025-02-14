<?php

class subCategoriaItemDriverModel extends Model
{

    public $_tabela = "subCategoriaItemDriver";

    public function consultaSubCategoriaItemDriver($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read(
            $top,
            array(
                "subCategoriaItemDriver.codigo" => "",
                "subCategoriaItemDriver.descricao" => "",
                "subCategoriaItemDriver.status" => "",

                "categoriaItemDrive.codigo AS codigoCategoria" => "",
                "categoriaItemDrive.descricao AS descricaoCategoria" => ""
            ),
            $tabela,
            "INNER JOIN categoriaItemDrive    ON categoriaItemDrive.codigo  = subCategoriaItemDriver.codigo_categoria_item_driver",
            $where,
            $and,
            $limit,
            $orderby
        );

    }
}