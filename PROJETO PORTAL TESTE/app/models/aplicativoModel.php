<?php

class aplicativoModel extends Model
{
    public $_tabela = "aplicativo";

    public function consultaAplicativoApp($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby, null);
    }

    public function consultaAplicativoAppOuKit($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $res = $this->Read($top, $colunas, "kitAplicativo", $join, $where, $and, $orderby, 1);
        return $res;
    }


    /*public function consultaAplicativo( $top, $colunas, $tabela, $join, $where, $and, $limit, $orderby ){

        $listaToken = $this->Read(
            null,
            array(
                "aplicativo.token" => ""
            ),
            null,
            "INNER JOIN permissoesDownload ON permissoesDownload.aplicativo_token = aplicativo.token",
            "aplicativo.ativo = 1 ".$where,
            null,
            null,
            null
        );

        foreach($listaToken as $valor){

            $codigoMaxVersao = $this->Read(
                null,
                array(
                    "MAX(codigo) AS codigoVersaoMax" => ""
                ),
                "versao",
                null,
                "aplicativo_token = '".$valor["token"]."'",
                "AND versao.publica = 1",
                null,
                null
            );



            if(isset($codigoMaxVersao[0]["codigoVersaoMax"])){

                $lista[] = $this->Read(
                    $top,
                    array(
                        "a.codigo"       => "",
                        "a.nome"         => "",
                        "a.ativo"         => "",
                        "a.observacao"   => "",
                        "a.token"        => "",
                        "a.imagem"        => "",

                        "v.codigo AS codigoVersao"  => "",
                        "v.codigo_versao AS codVersao"  => "",
                        "v.nome_versao AS versao"       => "",
                        "v.publicada AS dataPublicacao" => "",
                        "v.data_arquivo"                => "",

                        "an.Versao_codigo AS Versao_codigo" => "",
                        "an.tamanho"                        => ""

                    ),
                    'aplicativo a',
                    'INNER JOIN versao v ON a.token = v.aplicativo_token
                     INNER JOIN anexo an ON an.Versao_codigo = v.codigo',
                    "a.token = '".$valor["token"]."' AND an.nome LIKE '%_COMPLETO%' and v.publica = 1 and a.ativo = 1 and v.inativa = 0 AND v.codigo = ".$codigoMaxVersao[0]["codigoVersaoMax"],
                    "group by a.token",
                    $orderby,
                    $limit
                );

            }



        }

        return $lista;

    }*/

    public function consultaAplicativo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $aplicativos = $this->Read(
            null,
            array(
                "ap.codigo" => "",
                "ap.token" => "",
                "ap.nome" => "",
                "ap.observacao" => "",
                "ap.ativo" => "",
                "ap.imagem" => "",
                "MAX(v.nome_versao) as versao" => "",
                "MAX(v.codigo) as codigoVersao" => "",
                "MAX(v.codigo_versao) as codVersao" => "",
                "MAX(v.publicada) as dataPublicacao" => "",
                "MAX(v.data_arquivo)" => "",
                "(SELECT tamanho FROM anexo WHERE anexo.Versao_codigo = MAX(v.codigo) and nome like '%_COMPLETO%' and v.publica = 1 and v.inativa = 0 limit 1) as tamanho" => ""
            ),
            "aplicativo ap",
            "INNER JOIN permissoesDownload pd ON pd.aplicativo_token = ap.token
             LEFT OUTER JOIN versao v on ap.token = v.aplicativo_token",
            "ap.ativo = 1 and v.publica = 1 and v.inativa = 0" . $where,
            "group by ap.codigo",
            null,
            null
        );

        return $aplicativos;
    }

    public function consultaAplicativoLista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        $_ = null;
        $aplicativos = $this->Read(
            $_,
            array(
                "ap.codigo" => "",
                "ap.token" => "",
                "ap.nome" => "",
                "ap.observacao" => "",
                "ap.ativo" => "",
                "ap.imagem" => "",
            ),
            "aplicativo ap",
            "INNER JOIN permissoesDownload pd ON pd.aplicativo_token = ap.token",
            "ap.ativo = 1" . $where,
            "group by ap.codigo",
            $_,
            $_
        );

        if (count($aplicativos) > 0)
        {
            foreach ($aplicativos as $key => $value)
            {
                $whereV = "v.codigo > 0 and v.publica = 1 and v.inativa = 0 and v.aplicativo_token = '{$value[token]}'";
                $res = $this->read($_, [
                    "v.nome_versao as versao" => "",
                    "v.codigo as codigoVersao" => "",
                    "v.codigo_versao as codVersao" => "",
                    "v.publicada as dataPublicacao" => "",
                    "v.data_arquivo" => "",
                    "(SELECT tamanho FROM anexo WHERE anexo.Versao_codigo = v.codigo and nome like '%_COMPLETO%' and v.publica = 1 and v.inativa = 0 limit 1) as tamanho" => ""
                ], 'versao v', $_, $whereV, $_, "v.codigo desc", 1);

                if (count($res) < 1)
                {
                    unset($aplicativos[$key]);
                }
                else
                {
                    $aplicativos[$key]['versao'] = $res[0]['versao'];
                    $aplicativos[$key]['codigoVersao'] = $res[0]['codigoVersao'];
                    $aplicativos[$key]['codVersao'] = $res[0]['codVersao'];
                    $aplicativos[$key]['dataPublicacao'] = $res[0]['dataPublicacao'];
                    $aplicativos[$key]['data_arquivo'] = $res[0]['data_arquivo'];
                    $aplicativos[$key]['tamanho'] = $res[0]['tamanho'];
                }
            }
        }

        return $aplicativos;
    }

    public function consultaAplicativoMaster($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaAplicativoEntidades($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(
                "permissoesDownload.codigo_usuario" => "",

                "aplicativo.created_at" => "",
                "aplicativo.updated_at" => "",
                "aplicativo.codigo" => "",
                "aplicativo.nome" => "",
                "aplicativo.ativo" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.imagem" => ""
            ),
            $tabela,
            "LEFT OUTER JOIN permissoesDownload ON permissoesDownload.aplicativo_token = aplicativo.token",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function arquivoDownloadApp($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(

                "aplicativo.codigo" => "",
                "aplicativo.created_at" => "",
                "aplicativo.updated_at" => "",
                "aplicativo.token AS token" => "",

                "versao.codigo_versao AS codVersao" => "",
                "versao.nome_versao AS versaoApp" => "",
                "versao.aplicativo_token" => "",

                "anexo.url As urlArquivo" => "",
                "anexo.Versao_codigo" => "",
                "anexo.nome AS nomeArquivo" => "",
                "anexo.tamanho AS tamanhoArquivo" => ""

            ),
            $tabela,
            "INNER JOIN versao ON aplicativo.token = versao.aplicativo_token
			INNER JOIN anexo ON versao.codigo = anexo.Versao_codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaAplicativoVenda($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(

                "permissoesDownload.codigo_usuario" => "",
                "permissoesDownload.aplicativo_token" => "",

                "aplicativo.codigo" => "",
                "aplicativo.ativo" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.imagem" => ""

            ),
            $tabela,
            "LEFT OUTER JOIN permissoesDownload ON permissoesDownload.aplicativo_token = aplicativo.token",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaAplicativoVendaNew($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            [
                "aplicativo.token aplicativo_token" => "",
                "aplicativo.codigo" => "",
                "aplicativo.ativo" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.imagem" => "",
                "aplicativo.token" => "",
            ],
            $tabela, $join, $where, $and, $limit, $orderby
        );
    }

    public function consultaClienteAplicativo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(

                "clienteAplicativo.quantidade_maquinas" => "",
                "clienteAplicativo.valor_adesao as adesao" => "",
                "clienteAplicativo.valor_mensalidade as mensalidade" => "",
                "clienteAplicativo.dia_vencimento" => "",

                "aplicativo.codigo" => "",
                "aplicativo.ativo" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.imagem" => ""

            ),
            $tabela,
            "INNER JOIN clienteAplicativo ON clienteAplicativo.codigo_aplicativo = aplicativo.codigo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function consultaAplicativoAdendo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            array(

                "itensAdendo.qt_licenca as quantidade_maquinas" => "",
                "itensAdendo.valor_adesao as adesao" => "",
                "itensAdendo.valor_mensalidade as mensalidade" => "",

                "aplicativo.codigo" => "",
                "aplicativo.ativo" => "",
                "aplicativo.nome" => "",
                "aplicativo.observacao" => "",
                "aplicativo.token" => "",
                "aplicativo.imagem" => ""

            ),
            $tabela,
            "INNER JOIN itensAdendo ON itensAdendo.token_produto = aplicativo.token",
            $where,
            $and,
            $limit,
            $orderby
        );
    }

    public function tabelaDePreco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "aplicativo.nome" => "",
                "precoProduto.codigo" => "",
                "precoProduto.codigo_aplicativo" => "",
                "precoProduto.quantidade" => "",
                "precoProduto.valor" => "",
                "precoProduto.adesao" => "",
            ],
            "precoProduto",
            "inner join aplicativo on aplicativo.codigo = precoProduto.codigo_aplicativo",
            $where,
            $and,
            $limit,
            $orderby
        );
    }


    // Este método verifica na hora de buscar um determinado preço de um aplicativo
    // A consulta deve ser ordenanda por codigo na tabela de preço
    // Into será utilizado nas atividade de prospect
    public function VerificaExitenciatabelaDePreco($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(
            $top,
            [
                "precoProduto.codigo" => "",
                "precoProduto.codigo_aplicativo" => "",
                "precoProduto.quantidade" => "",
                "precoProduto.valor" => "",
                "precoProduto.adesao" => "",
            ],
            $tabela,
            "inner join precoProduto on aplicativo.codigo = precoProduto.codigo_aplicativo",
            $where,
            $and,
            "codigo desc",
            1
        );
    }
}
