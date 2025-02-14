<?php

class ticketModel extends Model
{
    public $_tabela = "ticketAtendimento";

    public function consultaAtendimentoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        
        $colunasConsulta = [
            "ticketAtendimento.*" => "",
        ];

        return $this->readPaginate($top, $colunasConsulta, $tabela, $join, $where, $and, $limit, $orderby);
        
    }

    public function countTicketsByStatus($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, $status) {
        
        
        $colunasConsulta = [
            "count(statusTicket) as total" => "",
        ];
        $contagem = "statusTicket = $status";
        return $this->read($top, $colunasConsulta, $tabela, $join, $contagem, $and, $limit, $orderby);
    }

    public function countTicketAguadando($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby) {
        $colunasConsulta = [
            "count(statusTicket) as total" => "",
        ];
        $contagem = "statusTicket = 1";
        return $this->read($top, $colunasConsulta, $tabela, $join, $contagem, $and, $limit, $orderby);
    }
    public function countTicketATriagem($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby) {
        $colunasConsulta = [
            "count(statusTicket) as total" => "",
        ];
        $contagem = "statusTicket = 2";
        return $this->read($top, $colunasConsulta, $tabela, $join, $contagem, $and, $limit, $orderby);
    }

    
    public function dadosEditar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit){
        return $this->read($top,$colunas,
        $tabela,
        $join,$where, $and, $orderby, $limit);
    }

    // Este método será responsável por buscar valores na View_Utilizante
    public function getUsuario($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    

    

   

    

    
}