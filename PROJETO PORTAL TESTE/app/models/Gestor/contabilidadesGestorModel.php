<?php

class contabilidadesGestorModel extends Model
{

    public $_tabela = "contabilidade";

    public function getcontabilidades($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getcontabilidade($where)
    {
        return $this->read(
            null,
            [
                "contabilidade.*" => "",
                "cidade.nome nomeCidade" => "",
                "uf.sigla siglaUf" => ""
            ],
            null,
            "	
				INNER JOIN cidade ON cidade.codigo = contabilidade.codCidade
				INNER JOIN uf ON uf.codigo = cidade.codigo_uf
			",
            $where,
            null,
            null,
            null
        );
    }

    public function getcontabilidadeEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                'contabilidade.codigo' => '',
                'contabilidade.data_cad' => '',
                'contabilidade.data_alt' => '',
                'contabilidade.nome' => '',
                'contabilidade.razao' => '',
                'contabilidade.tipo_pessoa' => '',
                'contabilidade.imagem_pessoa' => '',
                'contabilidade.bairro' => '',
                'contabilidade.celular' => '',
                'contabilidade.cep' => '',
                'contabilidade.cnpjCpf' => '',
                'contabilidade.codCidade' => '',
                'contabilidade.contato' => '',
                'contabilidade.email' => '',
                'contabilidade.endereco' => '',
                'contabilidade.fone' => '',
                'contabilidade.status' => '',
                'contabilidade.token' => '',
                'contabilidade.codigo_loja' => '',
                'contabilidade.sequencia' => '',
                'contabilidade.site' => '',
                'contabilidade.ins_estadual' => '',
                'contabilidade.ins_municipal' => '',
                'contabilidade.data_abertura_empresa' => '',
                'contabilidade.contato_nome' => '',
                'contabilidade.contato_email' => '',
                'contabilidade.contato_celular' => '',
                'contabilidade.contato_data_nascimento' => '',
                'contabilidade.responsavel_nome' => '',
                'contabilidade.responsavel_rg' => '',
                'contabilidade.responsavel_cpf' => '',
                'contabilidade.responsavel_crc' => '',
                'contabilidade.responsavel_data_nascimento' => '',
                'contabilidade.responsavel_email' => '',
                'contabilidade.responsavel_celular' => '',
                'contabilidade.observacao' => '',
                'contabilidade.codigoSistemaContabil' => '',
                'contabilidade.data_sincronizacao' => '',

                'cidade.codigo cidadeCodigo' => '',
                'uf.codigo estadoCodigo' => '',
                'f.codigo funcionarioCodigo' => '',
                'f.rg' => '',
                'f.pessoaJuridica pessoaJuridica' => '',

            ]
            , $tabela,
            "LEFT JOIN funcionario f on (f.codigo_contabilidade = contabilidade.codigo)
		 INNER JOIN cidade    ON cidade.codigo  = contabilidade.codCidade
		 INNER JOIN uf        ON uf.codigo      = cidade.codigo_uf"
            , $where, "group by contabilidade.codigo", $limit, $orderby);
    }

    public function getContabilidadeListar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->readPaginate($top,
            [
                'contabilidade.codigo' => '',
                'contabilidade.data_cad' => '',
                'contabilidade.data_alt' => '',
                'contabilidade.nome' => '',
                'contabilidade.razao' => '',
                'contabilidade.tipo_pessoa' => '',
                'contabilidade.imagem_pessoa' => '',
                'contabilidade.bairro' => '',
                'contabilidade.celular' => '',
                'contabilidade.cep' => '',
                'contabilidade.cnpjCpf' => '',
                'contabilidade.codCidade' => '',
                'contabilidade.contato' => '',
                'contabilidade.email' => '',
                'contabilidade.endereco' => '',
                'contabilidade.fone' => '',
                'contabilidade.status' => '',
                'contabilidade.token' => '',
                'contabilidade.codigo_loja' => '',
                'contabilidade.sequencia' => '',
                'contabilidade.site' => '',
                'contabilidade.ins_estadual' => '',
                'contabilidade.ins_municipal' => '',
                'contabilidade.data_abertura_empresa' => '',
                'contabilidade.contato_nome' => '',
                'contabilidade.contato_email' => '',
                'contabilidade.contato_celular' => '',
                'contabilidade.contato_data_nascimento' => '',
                'contabilidade.responsavel_nome' => '',
                'contabilidade.responsavel_rg' => '',
                'contabilidade.responsavel_cpf' => '',
                'contabilidade.responsavel_crc' => '',
                'contabilidade.responsavel_data_nascimento' => '',
                'contabilidade.responsavel_email' => '',
                'contabilidade.responsavel_celular' => '',
                'contabilidade.observacao' => '',
                'contabilidade.codigoSistemaContabil' => '',
                'contabilidade.data_sincronizacao' => '',
                'contabilidade.acessoEasyRen' => '',
                'contabilidade.senhaEasyRen' => '',
                'contabilidade.token_portal_xml' => '',

                'cidade.codigo cidadeCodigo' => '',
                'uf.codigo estadoCodigo' => '',
                'f.codigo funcionarioCodigo' => '',
                'f.rg' => '',
                'f.pessoaJuridica pessoaJuridica' => '',

            ]
            , $tabela,
            "LEFT JOIN funcionario f on (f.codigo_contabilidade = contabilidade.codigo)
		 INNER JOIN cidade    ON cidade.codigo  = contabilidade.codCidade
		 INNER JOIN uf        ON uf.codigo      = cidade.codigo_uf"
            , $where, "group by contabilidade.codigo", $orderby, $limit);
    }

    public function cadastrarTokenPortalXml($codigo) {
        try {
            $dados = $this->gerarObjetoTokenContabilidade($codigo);
            $status = $this->update(null, $dados, "codigo = {$codigo}");
            return $status;
        } catch (\Exception $e) {
            if ($e->errorInfo[1] == 1062) { // Duplicado
                return $this->cadastrarTokenPortalXml($codigo);
            }
            
            return false;
        }
    }

    private function gerarObjetoTokenContabilidade($codigoContabilidade) {
        $token = $this->gerarTokenRandomContabilidade($codigoContabilidade);
        $data = date("Y-m-d H:i:s");
        $dadosTokenContabilidade = [
            "token_portal_xml" => $token,
            "data_criacao_token_portal_xml" => $data,
            "data_alt" => $data
        ];
        return $dadosTokenContabilidade;
    }

    private function gerarTokenRandomContabilidade($codigoContabilidade) {
        $numeroRandomico = rand(111111, 999999);
        $token = substr(md5("REN{$codigoContabilidade}{$numeroRandomico}XML"), 0, 20);
        return $token;
    }
}