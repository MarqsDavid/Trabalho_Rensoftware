<?php

class configuracaoGestorModel extends Model
{
    public $_tabela = "configuracaoGestor";

    // Retornando as configurações padrões do sistema
    public function getConfiguracaoGestor()
    {
        return $this->read();
    }
}