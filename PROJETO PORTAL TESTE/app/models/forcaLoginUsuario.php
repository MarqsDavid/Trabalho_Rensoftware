<?php

class forcaLoginUsuario extends Model
{
    public $_tabela = "forcaLoginUsuario";

    public function consulta()
    {
        $where = "forcaLoginUsuario.status = 0 AND usuario.codigo_funcionario = " . $_SESSION["dataEntidade"][0]["codigoFuncionario"];
        $join = "inner join usuario on usuario.codigo = forcaLoginUsuario.codigo_usuario";
        return $this->read(null, ["forcaLoginUsuario.*" => ""], null, $join, $where, null, null, null); 
    }
}
