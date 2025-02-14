<?php

class promessaPagamentoGestorModel extends Model
{

    public $_tabela = "promensaPagamento";

    public function getPromessa($where)
    {
        return $this->read(
            null,
            [

                'funcionario.codigo f_codigo' => '',
                'funcionario.nome f_nome' => '',

                'cliente.codigo as cli_codigo' => '',
                'cliente.nome as cli_nome' => '',

                'controleFinanceiro.codigo as cf_codigo' => '',
                'controleFinanceiro.vencimento as cf_vencimento' => '',
                'controleFinanceiro.emissao as cf_emissao' => '',
                'controleFinanceiro.valorRestante as cf_valorRestante' => '',
                'controleFinanceiro.nossoNumero as cf_nossoNumero' => '',

                '(select date_format(pp.data_cobranca,"%d/%m/%Y") from promensaPagamento pp where pp.codigo_titulo = controleFinanceiro.codigo order by pp.codigo desc limit 1) as ultimaCobranca' => '',

                'promensaPagamento.*' => '',
            ],
            null,
            " 
                inner join controleFinanceiro on controleFinanceiro.codigo = promensaPagamento.codigo_titulo
                inner join cliente on cliente.codigo = controleFinanceiro.codigo_cliente
                inner join funcionario on funcionario.codigo = controleFinanceiro.codigo_funcionario_logado
            ",
            $where,
            null,
            'controleFinanceiro.codigo, promensaPagamento.codigo  asc',
            null
        );
    }

    public function getPromessaConsolidado($where)
    {
        $response = $this->read(null, [
            'funcionario.codigo' => '',
            'funcionario.nome' => '',
            'group_concat(distinct promensaPagamento.codigo_titulo) codigosTitulos' => '',
            'count(distinct controleFinanceiro.codigo_cliente) numeroCliente' => '',
            'count(distinct promensaPagamento.codigo_titulo) nTitulos' => '',
        ],
            null,
            'INNER JOIN controleFinanceiro on controleFinanceiro.codigo = promensaPagamento.codigo_titulo
            INNER JOIN funcionario ON funcionario.codigo = promensaPagamento.codigo_usuario',
            $where,
            'group by funcionario.codigo'
        );

        if (count($response) > 0)
        {
            foreach ($response as $key => $value)
            {
                $responseAcumulado = $this->read(
                    null, ['sum(valorRestante) total' => ''], 'controleFinanceiro', null, "codigo in({$value['codigosTitulos']})"
                );
                $response[$key]['acumulado'] = $responseAcumulado[0]['total'];
            }
        }
        return $response;
    }

    public function getClientePromessa($where)
    {
        return $this->read(
            null,
            [
                'cliente.codigo as codigo' => '',
                'cliente.nome as nome' => '',
            ],
            null,
            " 
                inner join controleFinanceiro on controleFinanceiro.codigo = promensaPagamento.codigo_titulo
                inner join cliente on cliente.codigo = controleFinanceiro.codigo_cliente  
            ",
            $where,
            " group by cliente.codigo ",
            null,
            null
        );
    }
}