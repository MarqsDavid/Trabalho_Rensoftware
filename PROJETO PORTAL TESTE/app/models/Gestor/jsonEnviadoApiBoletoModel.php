<?php

class jsonEnviadoApiBoletoModel extends Model
{
    public $_tabela = "jsonEnviadoApiBoleto";

    public function salvar($dados)
    {
        $dados["data_cad"] = date("Y-m-d H:i:s");
        $dados["data_alt"] = date("Y-m-d H:i:s");
        $this->insert(null, $dados);
    }

    public function atualizar($dados)
    {
        $codigo = $dados["codigo"];
        
        unset($dados["codigo"]);

        $dados["data_alt"] = date("Y-m-d H:i:s");
        
        $this->update(null, $dados, "codigo = {$codigo}");
    }

    public function getJsonPorCodigoTituloControleFinanceiro($codigo)
    {
        $where = "codigo_titulo = {$codigo} OR codigo_controleFinanceiro = {$codigo}";
        return $this->read(null, null, null, null, $where, null, null, 1);
    }
}