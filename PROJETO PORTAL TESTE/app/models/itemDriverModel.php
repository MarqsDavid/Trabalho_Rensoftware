<?php

class itemDriverModel extends Model
{

    public $_tabela = "itemDriver";

    public function consultaItemDriver($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, array(
            "id.codigo" => "",
            "id.arquivo" => "",
            "id.descricao" => "",
            "id.preview" => "",
            "id.status" => "",
            "id.tipo_midia" => "",

            "c.descricao AS descCategoria" => "",
            "c.cor" => "",

            "sc.codigo AS codigoSubCat" => "",
            "sc.descricao AS descSubCat" => "",
            "sc.codigo_categoria_item_driver" => ""
        ),
            'itemDriver id',
            'INNER JOIN subCategoriaItemDriver sc ON sc.codigo = id.codigo_sub_cat_item_driver
                             INNER JOIN categoriaItemDrive c ON c.codigo = sc.codigo_categoria_item_driver',
            $where, $and, $limit, $orderby);
    }
}