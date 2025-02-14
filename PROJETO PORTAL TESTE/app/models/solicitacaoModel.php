<?php

class solicitacaoModel extends Model
{
    public $_tabela = "gp_solicitacao";

    public function listaSolicitacao($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate(
            $top,
            ["gp_solicitacao.codigo" => "",
                "gp_solicitacao.nome" => "",
                "gp_solicitacao.ativo" => "",
                "gp_solicitacao.fim_previsto" => "",
                "gp_solicitacao.fim_real" => "",
                "gp_solicitacao.data_cadastro" => "",
                "gp_solicitacao.publico" => "",
                "gp_solicitacao.id_evento_solicitacao" => "",

                "gp_categoriaSolicitacao.nome as categoria" => "",

                "gp_moduloSolicitacao.nome as modulo" => "",

                "gp_statusSolicitacao.nome as status" => "",

                "gp_prioridade.nome as prioridade" => "",

                "funcionario.nome as funcionarioF" => "",

                "gp_eventoSolicitaca.descricao as eventosSolicitacao" => "",

                "gp_projeto.codigo as projetoCodigo" => "",

                "gp_release.codigo AS releaseCodigo" => "", 
                "gp_release.nome AS releaseNome" => ""
            ],
            $tabela,
            '
                INNER JOIN gp_categoriaSolicitacao on gp_solicitacao.id_categoria_solicitacao = gp_categoriaSolicitacao.codigo 
                INNER JOIN gp_moduloSolicitacao on gp_solicitacao.id_modulo_solicitacao = gp_moduloSolicitacao.codigo   
                INNER JOIN gp_statusSolicitacao on gp_solicitacao.id_status_solicitacao = gp_statusSolicitacao.codigo                  
                INNER JOIN gp_prioridade on gp_solicitacao.id_prioridade = gp_prioridade.codigo                
                INNER JOIN gp_textoVinculado on gp_solicitacao.id_texto_vinculado = gp_textoVinculado.codigo 
                LEFT JOIN gp_participanteSolicitacao on gp_participanteSolicitacao.id_solicitacao = gp_solicitacao.codigo 
                LEFT JOIN funcionario on funcionario.codigo    = gp_solicitacao.codigo_funcionario 
                LEFT JOIN gp_eventoSolicitaca on gp_eventoSolicitaca.codigo = gp_solicitacao.id_evento_solicitacao 
                LEFT JOIN gp_solicitacaoProjeto on gp_solicitacaoProjeto.codigo_solicitacao = gp_solicitacao.codigo 
                LEFT JOIN gp_projeto on gp_projeto.codigo = gp_solicitacaoProjeto.codigo_projeto 
                LEFT JOIN gp_tarefaGestaoProjeto ON gp_tarefaGestaoProjeto.id_solicitacao = gp_solicitacao.codigo
                LEFT JOIN gp_release ON gp_release.codigo = gp_tarefaGestaoProjeto.id_release
            ',
            $where,
            "GROUP BY gp_solicitacao.codigo",
            $orderby,
            $limit
        );
    }

    public function listaSolicitacaoAdicionarNaPaginaDeSolicitacoes($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read(
            $top,
            ["gp_solicitacao.codigo" => "",
                "gp_solicitacao.nome" => "",
                "gp_solicitacao.ativo" => "",
                "gp_solicitacao.fim_previsto" => "",
                "gp_solicitacao.fim_real" => "",
                "gp_solicitacao.data_cadastro" => "",
                "gp_solicitacao.publico" => "",
                "gp_categoriaSolicitacao.nome as categoria" => "",
                "gp_moduloSolicitacao.nome as modulo" => "",
                "gp_statusSolicitacao.nome as status" => "",
                "gp_prioridade.nome as prioridade" => "",
                "gp_solicitacao.id_evento_solicitacao" => "",
                "funcionario.nome as funcionarioF" => "",
                "gp_eventoSolicitaca.descricao as eventosSolicitacao" => "",
            ],
            $tabela,
            '
                
                inner join gp_categoriaSolicitacao on gp_solicitacao.id_categoria_solicitacao = gp_categoriaSolicitacao.codigo
                inner join gp_moduloSolicitacao on gp_solicitacao.id_modulo_solicitacao = gp_moduloSolicitacao.codigo
                inner join gp_statusSolicitacao on gp_solicitacao.id_status_solicitacao = gp_statusSolicitacao.codigo
                inner join gp_prioridade on gp_solicitacao.id_prioridade = gp_prioridade.codigo
                inner join gp_textoVinculado on gp_solicitacao.id_texto_vinculado = gp_textoVinculado.codigo

                inner join gp_participanteSolicitacao on gp_participanteSolicitacao.id_solicitacao = gp_solicitacao.codigo

                left join  funcionario on funcionario.codigo    = gp_solicitacao.codigo_funcionario
                left join  gp_eventoSolicitaca on gp_eventoSolicitaca.codigo = gp_solicitacao.id_evento_solicitacao 

                left join gp_solicitacaoProjeto on gp_solicitacaoProjeto.codigo_solicitacao = gp_solicitacao.codigo 
                left join gp_projeto on gp_projeto.codigo = gp_solicitacaoProjeto.codigo_projeto 
            ',
            $where,
            $and,
            $orderby,
            $limit
        );
    }

    public function dadosEditar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read(
            $top,
            [
                "gp_solicitacao.codigo as codigo" => "",
                "gp_solicitacao.id_entidade as id_entidade" => "",
                "gp_solicitacao.id_categoria_solicitacao as id_categoria_solicitacao" => "",
                "gp_solicitacao.id_modulo_solicitacao as id_modulo_solicitacao" => "",
                "gp_solicitacao.id_status_solicitacao as id_status_solicitacao" => "",
                "gp_solicitacao.id_prioridade as id_prioridade" => "",
                "gp_solicitacao.id_evento_solicitacao as id_evento_solicitacao" => "",
                "gp_solicitacao.id_texto_vinculado as id_texto_vinculado" => "",
                "gp_solicitacao.nome as nome" => "",
                "gp_solicitacao.ativo as ativo" => "",
                "gp_solicitacao.fim_previsto as fim_previsto" => "",
                "gp_solicitacao.fim_real as fim_real" => "",
                "gp_solicitacao.data_cadastro as data_cadastro" => "",
                "gp_solicitacao.publico as publico" => "",
                "gp_solicitacao.codigo_funcionario as codigo_funcionario" => "",
                "gp_release.nome as nomeRelease" => "", //Ricardo Batista 19/03/2020
                "funcionario.nome as funcionarioF" => "",

                "gp_solicitacaoProjeto.codigo_projeto as codigoProjeto" => "",
            ],
            $tabela,
            '
            left join funcionario on funcionario.codigo = gp_solicitacao.codigo_funcionario
            left join gp_solicitacaoProjeto on gp_solicitacaoProjeto.codigo_solicitacao = gp_solicitacao.codigo
            left join gp_tarefaGestaoProjeto on gp_tarefaGestaoProjeto.id_solicitacao = gp_solicitacao.codigo
            left join gp_release on gp_release.codigo = gp_tarefaGestaoProjeto.id_release
            ',
            $where,
            "group by gp_solicitacao.codigo",
            $orderby,
            $limit
        );
    }

    public function dadosListar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read(
            $top,
            [
                'gp_solicitacao.codigo as codigo' => '',
                'gp_solicitacao.id_status_solicitacao as status' => '',
                'gp_solicitacao.nome' => '',
                'gp_textoVinculado.texto' => ''
            ],
            $tabela,
            'INNER JOIN gp_textoVinculado ON gp_solicitacao.id_texto_vinculado = gp_textoVinculado.codigo',
            $where,
            $and,
            $orderby,
            $limit
        );
    }
}
