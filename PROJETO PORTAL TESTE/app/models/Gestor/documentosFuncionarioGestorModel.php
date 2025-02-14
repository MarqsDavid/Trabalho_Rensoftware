<?php

class documentosFuncionarioGestorModel extends Model
{
    public $_tabela = "documentosFuncionarios";

    public function consulta($where)
    {
        return $this->readPaginate(
            null,
            [
                'usuario.codigo as usuario_codigo' => '',
                'usuario.nome as usuario_nome' => '',

                'funcionario.codigo as funcionario_codigo' => '',
                'funcionario.nome as funcionario_nome' => '',

                'tipoDocumentoFuncionario.codigo as tipo_codigo' => '',
                'tipoDocumentoFuncionario.nome as tipo_nome' => '',

                'documentosFuncionarios.*' => '',
            ],
            null,
            "
                LEFT JOIN funcionario on funcionario.codigo = documentosFuncionarios.codigo_funcionario
                LEFT JOIN funcionario usuario on usuario.codigo = documentosFuncionarios.codigo_usuario 
                LEFT JOIN tipoDocumentoFuncionario on tipoDocumentoFuncionario.codigo = documentosFuncionarios.tipo 
            ",
            $where,
            null,
            "documentosFuncionarios.ano DESC, documentosFuncionarios.mes DESC, documentosFuncionarios.codigo DESC",
            30
        );
    }
}