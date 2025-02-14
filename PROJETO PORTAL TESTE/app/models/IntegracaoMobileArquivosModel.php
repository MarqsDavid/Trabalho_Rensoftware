<?php

class IntegracaoMobileArquivosModel extends Model
{

    public $_tabela = "IntegracaoMobile_arquivos";

    public function carregaArquivoIntegracao($where)
    {
        return $this->read(
            null,
            [
                "*" => "",
            ],
            $tabela,
            null,
            $where,
            null,
            null,
            null
        );
    }

    public function consultaArquivosDeIntegracao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->readPaginate($top, [
            "IntegracaoMobile_arquivos.codigo" => "",
            "IntegracaoMobile_arquivos.cnpjCliente" => "",
            "IntegracaoMobile_arquivos.tokenCliente" => "",
            "IntegracaoMobile_arquivos.statusSincronizacao" => "",
            "IntegracaoMobile_arquivos.nomeArquivo" => "",
            "IntegracaoMobile_arquivos.dataCadastro" => "",
            "IntegracaoMobile_arquivos.dataEmissao" => "",
            "IntegracaoMobile_arquivos.tipoArquivo" => "",
            "IntegracaoMobile_arquivos.dataIntegracao" => "",
            "IntegracaoMobile_arquivos.codigoVendedor" => "",
            "IntegracaoMobile_arquivos.nomeVendedor" => "",
            "IntegracaoMobile_arquivos.dispositivo" => "",
            "IntegracaoMobile_arquivos.nomeCliente" => "",
            "IntegracaoMobile_arquivos.observacao" => "",
            "IntegracaoMobile_arquivos.totalPedido" => "",
            "IntegracaoMobile_arquivos.versao" => "",
            "IntegracaoMobile_arquivos.codigoVenda" => "",
            "IntegracaoMobile_arquivos.vendaSimOuNao" => "",
            "IntegracaoMobile_arquivos.codigo as codigoErro" => "",
            "(select count(*) from logIntegracaoMobile_arquivos lia where IntegracaoMobile_arquivos.codigo = lia.codigoIntegracaoMobile_arquivos) as qtdLog" => "",
        ], $tabela, $join, $where, "group by IntegracaoMobile_arquivos.codigo", $limit, $orderby);

    }

    public function consultaUltimaAtualizacaoSce($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);

    }
}