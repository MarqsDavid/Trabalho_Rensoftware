<?php

// 08/06/2020 - Thiago Barros - Implementação de notas fiscal de serviço
class prestadorNotaFiscalServicoModel extends Model
{
    public $_tabela = "nfse_config_prestador";

    public function retornaPrestadores($where)
    {
        return $this->readPaginate(
            null,
            [
                'nfse_config_prestador.codigo' => '',
                'nfse_config_prestador.razao_social' => '',
                'nfse_config_prestador.nome_fantasia' => '',
                'nfse_config_prestador.cpf_cnpj' => '',
                'nfse_config_prestador.inscricao_municipal' => '',
                'nfse_config_prestador.email' => '',
                'nfse_config_prestador.email_contador' => '',
                'nfse_config_prestador.endereco' => '',
                'nfse_config_prestador.numero' => '',
                'nfse_config_prestador.bairro' => '',
                'nfse_config_prestador.codigo_cidade' => '',
                'nfse_config_prestador.cep' => '',
                'nfse_config_prestador.codigo_ibge' => '',
                'nfse_config_prestador.codigo_regime_tributario' => '',
                'nfse_config_prestador.senha_certificado_digital' => '',
                'nfse_config_prestador.certificado_digital' => '',
                'nfse_config_prestador.cnae' => '',
                'nfse_config_prestador.codigo_uf' => '',

                'nfse_config_nota_fiscal.codigo as nfse_codigo' => '',
                'nfse_config_nota_fiscal.tipo_ambiente as nfse_tipo_ambiente' => '',
                'nfse_config_nota_fiscal.sequencia_rps as nfse_sequencia_rps' => '',
            ],
            null,
            " inner join nfse_config_nota_fiscal on nfse_config_nota_fiscal.codigo_prestador = nfse_config_prestador.codigo ",
            $where,
            null,
            null,
            20
        );
    }

    public function retornaPrestador($where)
    {
        return $this->read(
            $top = null,
            [
                'nfse_config_prestador.*' => '',

                'nfse_config_nota_fiscal.codigo as nfse_codigo' => '',
                'nfse_config_nota_fiscal.tipo_ambiente as nfse_tipo_ambiente' => '',
                'nfse_config_nota_fiscal.sequencia_rps as nfse_sequencia_rps' => '',
                'nfse_config_nota_fiscal.sequencia_lote as nfse_sequencia_lote' => '',
                'nfse_config_nota_fiscal.possue_insentivo_fiscal as nfse_possue_insentivo_fiscal' => '',
                'nfse_config_nota_fiscal.opitante_simples_nacional as nfse_opitante_simples_nacional' => '',
                'nfse_config_nota_fiscal.codigo_tributacao_municipal as nfse_codigo_tributacao_municipal' => '',
                'nfse_config_nota_fiscal.regime_especial_tributacao as nfse_regime_especial_tributacao' => '',
                'nfse_config_nota_fiscal.exigibilidade_iss as nfse_exigibilidade_iss' => '',
                'nfse_config_nota_fiscal.numero_processo as nfse_numero_processo' => '',
                'nfse_config_nota_fiscal.iss_retido as nfse_iss_retido' => '',
                'nfse_config_nota_fiscal.responsavel_retencao as nfse_responsavel_retencao' => '',
                'nfse_config_nota_fiscal.token as nfse_token' => '',
                'nfse_config_nota_fiscal.aliquota_iss as nfse_aliquota_iss' => '',
                'nfse_config_nota_fiscal.codigo_servico as nfse_codigo_servico' => '',
                'nfse_config_nota_fiscal.descricao_servico as nfse_descricao_servico' => '',
                'nfse_config_nota_fiscal.codigo_prestador as nfse_codigo_prestador' => '',
            ],
            null,
            " inner join nfse_config_nota_fiscal on nfse_config_nota_fiscal.codigo_prestador = nfse_config_prestador.codigo ",
            $where,
            null,
            null,
            1
        );
    }
}
