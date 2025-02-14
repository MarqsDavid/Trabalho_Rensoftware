<?php

class categoriaSolicitacao extends Controller
{

    public function getCategorias()
    {

        $codigoPessoaEntidadeAtendente = $_SESSION['dataEntidade'][0]["codigoPessoaEmpresa"];
        $where = "id_entidade =" . $codigoPessoaEntidadeAtendente;

        $categoriaSolicitacao = new categoriaSolicitacaoModel();
        $lista = $categoriaSolicitacao->lista(null, null, null, null, $where, null, 'nome asc', null);

    }
}