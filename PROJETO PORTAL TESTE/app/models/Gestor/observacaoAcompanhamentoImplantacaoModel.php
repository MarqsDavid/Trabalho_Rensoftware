<?php

class observacaoAcompanhamentoImplantacaoModel extends Model
{
    public $_tabela = "observacaoAcompanhamentoImplantacao";

    public function listaObservacao($where, $ordenacao = "data_cad")
    {
        return $this->read(
            null,
            [
                "observacaoAcompanhamentoImplantacao.*" => "",

                "acompanhamentoImplantacao.codigo_status AS acompanhamentoImplantacaoCodigo_status" => "",
                "acompanhamentoImplantacao.data_habilitacao_implantacao AS acompanhamentoImplantacaoData_habilitacao_implantacao" => "",

                "cliente.codigo AS clienteCodigo" => "",
                "cliente.nome AS clienteNome" => "",
                "cliente.cnpjCpf AS clienteCnpjCpf" => "",

                "funcionario.codigo AS funcionarioCodigo" => "",
                "funcionario.nome AS funcionarioNome" => ""
            ],
            null,
            "
                INNER JOIN acompanhamentoImplantacao ON acompanhamentoImplantacao.codigo = observacaoAcompanhamentoImplantacao.codigo_implantacao
                INNER JOIN cliente ON cliente.codigo = acompanhamentoImplantacao.codigo_cliente
                INNER JOIN funcionario ON funcionario.codigo = observacaoAcompanhamentoImplantacao.codigo_usuario
            ",
            $where,
            null,
            $ordenacao . " DESC",
            null
        );
    }

    public function contadorObservacao($where)
    {
        return $this->read(
            null,
            [
                "count(1) AS quantidade" => "",

                "cliente.codigo AS codigo" => "",
            ],
            null,
            "
                INNER JOIN acompanhamentoImplantacao ON acompanhamentoImplantacao.codigo = observacaoAcompanhamentoImplantacao.codigo_implantacao
                INNER JOIN cliente ON cliente.codigo = acompanhamentoImplantacao.codigo_cliente
                INNER JOIN funcionario ON funcionario.codigo = observacaoAcompanhamentoImplantacao.codigo_usuario
            ",
            $where,
            " GROUP BY cliente.codigo ",
            null,
            null
        );
    }
}