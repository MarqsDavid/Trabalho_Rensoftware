<?php

class grupoPaginas extends Controller
{
    // public function index_Action(){}

    public function grupoAtendimento()
    {
        $permitidas = [62, 63, 68, 61,];
        $data['resultado'] = $this->retornarPaginasPermissoes($permitidas, $_SESSION['dataPermissoes']);
        $this->view('grupoPermissao/atendimento', $data);
    }

    public function grupoUsuario()
    {
        $permitidas = [5, 52, 7, 20, 12, 9,];
        $data['resultado'] = $this->retornarPaginasPermissoes($permitidas, $_SESSION['dataPermissoes']);

        $this->view('grupoPermissao/usuarioPermissao', $data);
    }

    public function grupoPedidosProspect()
    {
        $permitidas = [50, 17, 19, 64, 70, 80,];
        $data['resultado'] = $this->retornarPaginasPermissoes($permitidas, $_SESSION['dataPermissoes']);

        $this->view('grupoPermissao/pedidosProspect', $data);
    }
}