<?php

class Gestor extends Controller
{
    public function index_Action()
    {
        return "Gestor de dados para o novo módulo";
    }

    public function novo()
    {
        $this->view('moduloSceIn/funcionario/novo');
    }
}
