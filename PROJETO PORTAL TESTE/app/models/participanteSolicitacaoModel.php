<?php

class participanteSolicitacaoModel extends Model
{

    public $_tabela = "gp_participanteSolicitacao";

    public function listaParticipantes($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $funcionario = $this->read($top,
            [
                'gp_participanteSolicitacao.codigo as codigoParticipacao' => '',
                'funcionario.nome as nomeFuncionario' => '',
                'funcionario.codigo as codigFuncionario' => ''

            ]
            , $tabela,
            'inner join funcionario on funcionario.codigo = gp_participanteSolicitacao.id_pessoa and tipo = 6'
            , $where, $and, $orderby, $limit);

        $cliente = $this->read($top,
            [
                'gp_participanteSolicitacao.codigo as codigoParticipacao' => '',
                'cliente.nome as nomeCliente' => '',
            ]
            , $tabela,
            'inner join cliente on cliente.codigo = gp_participanteSolicitacao.id_pessoa and tipo = 2'
            , $where, $and, $orderby, $limit);

        $revenda = $this->read($top,
            [
                'gp_participanteSolicitacao.codigo as codigoParticipacao' => '',
                'unidade.nome as nomeRevenda' => '',
            ]
            , $tabela,
            'inner join unidade on unidade.codigo = gp_participanteSolicitacao.id_pessoa and tipo = 1'
            , $where, $and, $orderby, $limit);

        return ['funcionario' => $funcionario, 'cliente' => $cliente, 'revenda' => $revenda];
    }

    public function listaParticipanteCliente($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $cliente = $this->read($top,
            [
                'gp_participanteSolicitacao.codigo as codigoParticipacao' => '',
                'gp_participanteSolicitacao.id_solicitacao' => '',
                'cliente.nome as nomeCliente' => '',
            ]
            , $tabela,
            'inner join cliente on cliente.codigo = gp_participanteSolicitacao.id_pessoa and tipo = 2'
            , $where, $and, $orderby, $limit);

        return $cliente;
    }

    public function listaParticipanteRevenda($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {

        $revenda = $this->read($top,
            [
                'gp_participanteSolicitacao.codigo as codigoParticipacao' => '',
                'gp_participanteSolicitacao.id_solicitacao' => '',
                'unidade.nome as nomeRevenda' => '',
            ]
            , $tabela,
            'inner join unidade on unidade.codigo = gp_participanteSolicitacao.id_pessoa and tipo = 1'
            , $where, $and, $orderby, $limit);

        return $revenda;
    }

}