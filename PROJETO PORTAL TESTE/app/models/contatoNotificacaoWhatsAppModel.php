<?php

class contatoNotificacaoWhatsAppModel extends Model
{
    public $_tabela = "contatoNotificacaoWhatsApp";

    
    public function consultaContatosWhats($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getContatoNotificacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getTiposNotificacao() {
        $query = "SHOW COLUMNS FROM contatoNotificacaoWhatsApp LIKE 'tipoNotificacao'";
        $result = $this->Db->query($query);
        $row = $result->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            preg_match("/^set\('(.*)'\)$/", $row['Type'], $matches);
            return explode("','", $matches[1]);
        }
        
        return [];
    }
    
}
