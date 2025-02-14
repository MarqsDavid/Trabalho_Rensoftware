<?php

class controleDeErroEnvioBoletoClienteGestorModel extends Model
{
    public $_tabela = "logErroFluxoEnvioBoletoCliente";

    public function listaErrosDeLog()
    {
        return $this->read();
    }
}
