<?php

class permissoesDownloadModel extends Model
{
    public $_tabela = "permissoesDownload";

    public function consultaPermissaoDownload($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}
