<?php

class relatoriosController extends Controller
{
    public function listarClientesMigracaoEasyRen()
    {
        $where = "cliente.ativo = true and cliente.status = 1";

        $cliente = new clienteModel();
        $returnoCliente = $cliente->consultaClienteMigracaoEasyRen();
    }
}
