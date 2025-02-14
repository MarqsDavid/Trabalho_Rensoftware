<?php

class notaItemDeVersaoModel extends Model
{
    public $_tabela = "gp_itemNotaVersao";

    public function listaItemNota($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate(
            $top,
            [
                'nota.titulo as tituloNota' => '',

                'gp_itemNotaVersao.codigo as codigo' => '',
                'gp_itemNotaVersao.titulo as titulo' => '',
                'gp_itemNotaVersao.data_publicacao as data_publicacao' => '',
                'gp_itemNotaVersao.data_atualizacao as data_atualizacao' => '',
                'gp_itemNotaVersao.data_cadastro as data_cadastro' => '',
                'gp_itemNotaVersao.Id_nota_versao as Id_nota_versao' => '',
                'gp_itemNotaVersao.Id_texto_vinculado as Id_texto_vinculado' => '',
            ],
            $tabela,
            "join gp_notaVersao nota on nota.codigo = gp_itemNotaVersao.Id_nota_versao",
            $where,
            $and,
            "codigo desc",
            25
        );
    }

    public function listaItemNotaVersao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $listaItemNotaVersao = $this->readPaginate(
            $top,
            [
                'notaV.titulo as tituloNota' => '',

                'item.codigo as codigo' => '',
                'item.titulo as titulo' => '',
                'item.data_publicacao as data_publicacao' => '',
                'item.data_atualizacao as data_atualizacao' => '',
                'item.data_cadastro as data_cadastro' => '',
                'item.Id_nota_versao as Id_nota_versao' => '',
                'item.Id_texto_vinculado as Id_texto_vinculado' => '',
            ],
            "gp_notaVersao notaV", //TABELA DO BANCO DE DADOS
            "left join gp_itemNotaVersao item on item.Id_nota_versao = notaV.codigo",
            $where,
            $and,
            "codigo desc",
            $limit
        );

        if ($listaItemNotaVersao['dados'][0]['codigo']) 
        {
            foreach ($listaItemNotaVersao['dados'] as $key => $value) 
            {
                $aplicativosApp = $this->Read(
                    $top,
                    ['gp_projeto.nome as nomeApp' => ''],
                    'gp_projeto',
                    "right join gp_relProjetoItemVersao gpAux on gpAux.codigo_projeto = gp_projeto.codigo",
                    "gpAux.codigo_item_nota_versao = {$value['codigo']}",
                    $and,
                    null,
                    $orderby
                );
                $listaItemNotaVersao['dados'][$key]['aplicativos'] = $aplicativosApp;
            }
        }

        return $listaItemNotaVersao;
    }


    public function listaItemNotaEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "gp_itemNotaVersao.codigo as                   codigo" => "",
                "gp_itemNotaVersao.titulo as                   titulo" => "",
                "gp_itemNotaVersao.data_publicacao as data_publicacao" => "",
                "gp_itemNotaVersao.data_cadastro as data_cadastro" => "",

                'tVinc.codigo as codigotexto' => "",
                "tVinc.texto as texto" => "",

                "nv.codigo as nvCodigo" => ""
            ],
            $tabela,
            "
                join gp_notaVersao nv on nv.codigo = gp_itemNotaVersao.Id_nota_versao
                left join gp_textoVinculado tVinc on tVinc.codigo = gp_itemNotaVersao.Id_texto_vinculado
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function listaItemNotaDelete($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

   

    public function listaItensNotaBuscar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
{
   
    return $this->readPaginate(
        $top,
        [
            "gp_itemNotaVersao.titulo as titulo" => "",
            "gp_itemNotaVersao.codigo as codigo" => "",
            "gp_textoVinculado.texto as texto" => "",
            "gp_textoVinculado.texto_sem_formatacao as texto_sem_formatacao" => "",
            "gp_itemNotaVersao.data_cadastro as data_cadastro" => "",
            "projeto.nome as aplicativo" => "",
            "gp_notaVersao.titulo as titulo_versao" => "" // Adicionando o nome da nota de versão
        ],
        $tabela,
        "
        INNER JOIN gp_relProjetoItemVersao projetoParticipante ON projetoParticipante.codigo_item_nota_versao = gp_itemNotaVersao.codigo
        INNER JOIN gp_projeto projeto ON projeto.codigo = projetoParticipante.codigo_projeto
        INNER JOIN gp_notaVersao ON gp_notaVersao.codigo = gp_itemNotaVersao.id_nota_versao
        LEFT JOIN gp_textoVinculado ON gp_itemNotaVersao.Id_texto_vinculado = gp_textoVinculado.codigo
        ", // Modificando a cláusula INNER JOIN para incluir a tabela notaDeVersao
        $where,
        $and, // Ordenação mantida
        $limit,
        $orderby
    );

    
}


    public function listaItemNotaBuscar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "ntVe.titulo as nvTitulo" => "",
                "ntVe.data_publicacao as nvDataPublicacao" => "",

                "gp_itemNotaVersao.titulo as nvItemTitulo" => "",

                "texto.texto as textoNome" => "",

                "projeto.nome as nomeProjeto" => ""
            ],
            $tabela,
            "
                INNER JOIN gp_notaVersao ntVe ON ntVe.codigo =  gp_itemNotaVersao.Id_nota_versao
                INNER JOIN gp_relProjetoItemVersao projetoParticipante ON projetoParticipante.codigo_item_nota_versao = gp_itemNotaVersao.codigo
                INNER JOIN gp_projeto projeto ON projeto.codigo = projetoParticipante.codigo_projeto
                LEFT JOIN gp_textoVinculado texto ON texto.codigo = gp_itemNotaVersao.Id_texto_vinculado
            ",
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}
