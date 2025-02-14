<?php

class eventosProspectModel extends Model
{
    public $_tabela = "eventoProspect";

    public function consultaEventos($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            array(
                'eventoProspect.codigo' => '',
                'eventoProspect.data_cad' => '',
                'eventoProspect.titulo' => '',
                'eventoProspect.descricao' => '',
                'eventoProspect.tipo_evento' => '',
                'eventoProspect.data_prevista' => '',
                'eventoProspect.hora_prevista' => '',

                'statusProspect.codigo AS codStatus' => '',
                'statusProspect.descricao AS status' => '',
                'statusProspect.cor' => '',

                'prospect.codigo AS codProspect' => '',
                'prospect.nome_cliente AS nomeProspect' => '',
                'prospect.fone' => '',
                'prospect.email' => '',

                'unidade.codigo AS codigoUnidade' => '',
                'unidade.nome AS nomeUnidade' => '',

                'funcionario.nome AS nomeFuncionario' => '',

                'usuario.codigo AS codigo_usuario' => '',

                "cidade.nome AS cidade" => "",
                "uf.sigla AS uf" => ""
            ), 
            $tabela,
            "
                INNER JOIN statusProspect ON statusProspect.codigo = eventoProspect.codigo_status
                INNER JOIN prospect ON prospect.codigo = eventoProspect.codigo_prospect
                INNER JOIN unidade ON unidade.codigo = prospect.codigo_unidade
                INNER JOIN cidade ON cidade.codigo = prospect.cidade_codigo
                INNER JOIN uf ON uf.codigo = cidade.codigo_uf
                INNER JOIN funcionario ON funcionario.codigo = prospect.codigo_vendedor
                LEFT JOIN usuario ON usuario.codigo_funcionario = funcionario.codigo
            ",
            $where, 
            $and, 
            $limit, 
            $orderby
        );
    }

    public function consultaEventosPedido($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            array(
                'pedido.codigo AS codigoPedido' => '',
                'pedido.codigo_plano_pagamento' => '',
            ), $tabela,
            "INNER JOIN pedido ON pedido.codigo_prospect = eventoProspect.codigo_prospect",
            $where, $and, $limit, $orderby);

    }

    public function usuarioEvento($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            array(
                'eventoProspect.codigo' => '',
                'eventoProspect.codigo_pedido' => '',
                'funcionario.nome AS nomeFuncionario' => '',
                'usuario.codigo' => '',
            ), $tabela,
            "INNER JOIN usuario ON usuario.codigo = eventoProspect.codigo_usuario
                        INNER JOIN funcionario ON funcionario.codigo = usuario.codigo_funcionario",
            $where, $and, $limit, $orderby);
    }
}