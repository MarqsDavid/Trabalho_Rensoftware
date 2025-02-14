<?php

class produtoAplicativoClienteModel extends Model
{

    public $_tabela = "clienteAplicativo";

    public function getAplicativoProdutoCliente($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "aplicativo.nome nomeA" => "",

                "clienteAplicativo.codigo codigoCA" => "",
                "clienteAplicativo.quantidade_maquinas quantidade_maquinasCA" => "",
                "clienteAplicativo.valor_mensalidade valor_mensalidadeCA" => "",
                "clienteAplicativo.dia_vencimento dia_vencimentoCA" => "",
                "clienteAplicativo.data_atualizacao data_atualizacaoCA" => "",
                "clienteAplicativo.chaveLiberacao chaveLiberacaoCA" => "",
                "clienteAplicativo.numeroPedido numPedidoCA" => "",
            ]
            , $tabela,
            "inner join aplicativo  on clienteAplicativo.codigo_aplicativo = aplicativo.codigo"
            , $where, $and, $limit, $orderby);
    }

    public function getAplicativoProdutoClienteEditar($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    // esta funçao serve para que no momento de atualizar os valores do cliente,
    // ela some todas as mensalidade dos aplicativos dos cliente
    public function getSomarMensalidadeClientes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "sum(valor_mensalidade) somatoriaMensalidade" => "",
            ]
            , $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getAplicativoProdutoClienteHistoricoObs($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "clienteAplicativo.*" => "",
                "aplicativo.nome nomeApp" => "",
                "aplicativo.codigo codigoApp" => "",
            ]
            , $tabela,
            "inner join aplicativo  on clienteAplicativo.codigo_aplicativo = aplicativo.codigo
		inner join cliente on clienteAplicativo.codigo_cliente = cliente.codigo"
            , $where, $and, $limit, $orderby);
    }

    public function getAplicativoProdutoClienteHistoricoObsInsert($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                "aplicativo.nome nomeApp" => "",
                "aplicativo.codigo codigoApp" => "",
            ]
            , $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function getAplicativo($where)
    {
        return $this->read($top, ['codigo' => '', 'nome' => ''], "aplicativo", $join, $where, $and, $limit, $orderby);
    }

    public function getClienteAplicativo($where)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }
}