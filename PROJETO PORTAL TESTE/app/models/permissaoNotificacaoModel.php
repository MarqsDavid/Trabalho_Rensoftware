<?php

class permissaoNotificacaoModel extends Model
{

    public $_tabela = "permissaoNotificacao";

    public function consultaPermissaoNotificacao($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            array(
                "permissaoNotificacao.codigo" => "",
                "permissaoNotificacao.envio_email" => "",
                "permissaoNotificacao.envio_sms" => "",
                "permissaoNotificacao.mostrar_popup" => "",
                "permissaoNotificacao.codigo_usuario" => "",
                "permissaoNotificacao.codigo_acao_notificacao" => "",
                "permissaoNotificacao.codigo_entidade" => "",

                "usuario.codigo AS codigoUsuario" => "",
                "usuario.email" => "",
                "funcionario.celular" => "",
                "funcionario.nome" => ""
            )

            , $tabela,
            "INNER JOIN usuario ON usuario.codigo = permissaoNotificacao.codigo_usuario
            	 INNER JOIN funcionario ON funcionario.codigo = usuario.codigo_funcionario"
            , $where, $and, $limit, $orderby);

    }


}