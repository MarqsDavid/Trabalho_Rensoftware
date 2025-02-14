<?php

class leadEventoGestorEventoModel extends Model
{
    public $origemConexao = "gestaoEvento";
    public $_tabela = "Empresa";
    public $msgRetorno = null;

    public function pegaEmpresasNaoImportadas()
    {
        $where = "Contratos.Situacao = 1 AND Empresa.ImportadoGestor = 'n' AND Contratos.Status = 1";
        $join = "
            INNER JOIN Empresa ON Contratos.IDEmpresa = Empresa.ID
            INNER JOIN Evento ON Contratos.IDEvento = Evento.ID
        ";
        $colunas = [
            "Empresa.*" => "",
            "Evento.Descricao as NomeEvento" => ""
        ];
        return $this->read(null, $colunas, "Contratos", $join, $where, null, null, null);
    }

    public function updateEmpresaImportada(array $dados, $id)
    {
        $where = "ID = '{$id}'";
        try {
            $this->update(null, $dados, $where);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }
}
