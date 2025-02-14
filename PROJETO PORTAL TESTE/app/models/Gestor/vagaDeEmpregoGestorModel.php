<?php

class vagaDeEmpregoGestorModel extends Model
{
    public $_tabela = "vagas_de_empregos_Vagas";

    // public function listar( $where, $paginate = 25 )
    // {
    //     return $this->readPaginate( null, [
    //         'vagaDeEmprego.codigo codigoVaga' => '',
    //         'vagaDeEmprego.nome'              => '',
    //         'vagaDeEmprego.status'            => '',
    //         'vagasEmpregoDepartamento.nome departamento_codigo' => '',
    //     ], null, 
    //     'inner join vagasEmpregoDepartamento on vagasEmpregoDepartamento.codigo = vagaDeEmprego.departamento_codigo'
    //     , $where, null, null, $paginate );
    // }

    // public function selectPorId( $where )
    // {
    //     return $this->read( null, null, null, null, $where, null, null, null );
    // }

    // public function departamentos()
    // {
    //     return $this->read( null, [
    //         'codigo' => '',
    //         'nome'   => '',
    //     ],'vagasEmpregoDepartamento', null, null, null, null, null );
    // }

    // public function departamentosEscolha( $dep )
    // {
    //     if($this->departamentos()[$dep])
    //     {
    //         return $this->departamentos()[$dep];
    //     }
    //     return "Não Informado";
    // }
}