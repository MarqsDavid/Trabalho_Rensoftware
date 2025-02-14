<?php

class downloadRepresentanteAnexoModel extends Model
{

    public $_tabela = "download_representante_anexo";

    public function consultaDownloadRepresentanteAnexo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }

}