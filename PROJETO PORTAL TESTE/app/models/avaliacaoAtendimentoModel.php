<?php

class avaliacaoAtendimentoModel extends Model
{
    public $_tabela = "avaliacaoAtendimento";

    public function consultaNota($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $avaliacao = $this->Read(
            $top,
            array(
                "avaliacaoAtendimento.nota" => "",
                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => ""
            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = avaliacaoAtendimento.codigoAtendente",
            $where,
            $and,
            $limit,
            $orderby
        );

        foreach ($avaliacao as $key => $value)
        {
            $notas[] = $value['nota'];
        }

        return array_sum($notas) / count($avaliacao);
    }

    public function listaParticipantes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $participantes = $this->Read(
            $top,
            array(
                "avaliacaoAtendimento.nota" => "",
                "avaliacaoAtendimento.codigoAtendimento AS codigo" => "",
                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => "",
                "funcionario.imagem" => ""
            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = avaliacaoAtendimento.codigoAtendente
        LEFT JOIN relAtendimentoFuncionario ON funcionario.codigo = relAtendimentoFuncionario.codigo_funcionario",
            $where,
            $and,
            $limit,
            $orderby
        );

        return $participantes;
    }

    public function listaMeAvaliou($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $participantes = $this->Read(
            $top,
            array(
                "avaliacaoAtendimento.nota" => "",
                "avaliacaoAtendimento.codigoAtendimento AS codigo" => "",
                "funcionario.codigo AS codigoFuncionario" => "",
                "funcionario.nome AS nomeFuncionario" => ""
            ),
            $tabela,
            "INNER JOIN funcionario ON funcionario.codigo = avaliacaoAtendimento.codigoAvaliador
        LEFT JOIN relAtendimentoFuncionario ON funcionario.codigo = relAtendimentoFuncionario.codigo_funcionario",
            $where,
            $and,
            $limit,
            $orderby
        );

        return $participantes;
    }
}
