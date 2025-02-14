<?php

class downloadRepresentanteModel extends Model
{

    public $_tabela = "download_representante";

    public function downloadRepresentanteApp($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array(
                "permissoesDownload.aplicativo_token" => "",
                "permissoesDownload.codigo_usuario" => "",

                "download_representante.created_at AS dataPublicacao" => "",
                "download_representante.codigo" => "",
                "download_representante.nome" => "",
                "download_representante.observacao" => "",
                "download_representante.imagem" => "",
                "download_representante.tipo_anexo" => "",
                "download_representante.tipo_app" => "",
                "download_representante.token" => "",
                "download_representante.data_arquivo_re AS data_arquivo" => "",

                "download_representante_anexo.codigo AS codVersao" => "",
                "download_representante_anexo.versao" => "",
                "download_representante_anexo.url" => "",
                "download_representante_anexo.nome_arquivo" => "",
                "download_representante_anexo.tamanho" => "",
                "download_representante_anexo.aplicativo_token" => ""

            ), $tabela,
            "INNER JOIN download_representante_anexo ON download_representante.token = download_representante_anexo.aplicativo_token
			INNER JOIN permissoesDownload ON download_representante.token = permissoesDownload.aplicativo_token_representante"
            , $where, $and, $limit, $orderby);
    }

    public function downloadRepresentanteMasterLista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function downloadRepresentanteEntidadesLista($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array(
                "permissoesDownload.aplicativo_token" => "",
                "permissoesDownload.codigo_usuario" => "",

                "download_representante.codigo" => "",
                "download_representante.nome" => "",
                "download_representante.observacao" => "",
                "download_representante.imagem" => "",
                "download_representante.tipo_anexo" => "",
                "download_representante.tipo_app" => "",
                "download_representante.token" => ""

            ), $tabela,
            "INNER JOIN permissoesDownload ON download_representante.token = permissoesDownload.aplicativo_token_representante"
            , $where, $and, $limit, $orderby);
    }
}