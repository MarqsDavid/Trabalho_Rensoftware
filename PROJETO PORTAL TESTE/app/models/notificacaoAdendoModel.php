<?php

class notificacaoAdendoModel extends Model
{

    public $_tabela = "notificacaoAdendo";

    public function consultaNotificacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            ['notificacaoAdendo.codigo' => '',
                'notificacaoAdendo.data_cad' => '',
                'notificacaoAdendo.codigo_adendo' => '',
                'notificacaoAdendo.tipo_notificacao' => '',
                'notificacaoAdendo.descricao' => '',
                'notificacaoAdendo.codigo_funcionario' => '',

                'funcionario.nome' => '',
                'funcionario.imagem' => ''
            ]
            , $tabela,
            'inner join funcionario on funcionario.codigo = notificacaoAdendo.codigo_funcionario',
            $where, $and, $limit, $orderby);

    }
}