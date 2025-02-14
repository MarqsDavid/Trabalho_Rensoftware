<?php

class cadenciaDegustacaoEasyrenModel extends Model
{
  public $_tabela = "CadenciaDegustacaoEasyren";

  // Função para listar banners paginados
  public function listaBannerSce($top, $colunas, $tabela, $join, $where, $and, $orderby, $registroPorPagina)
  {
    $colunasConsulta = [
      "gestorBannerSce.*" => "",
    ];
    return $this->readPaginate($top, $colunasConsulta, $tabela, $join, $where, $and,  $orderby, $registroPorPagina);
  }

  // Função para obter dados para edição
  public function dadosEditar($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
  {
    return $this->read(
      $top,
      $colunas,
      $tabela,
      $join,
      $where,
      $and,
      $orderby,
      $limit
    );
  }


  public function Atualizar($dados, $codigo)
  {
    //$dados["data_alteracao"] = date("Y-m-d H:i:s");

    $where = " Codigo = {$codigo} ";

    try {
      return $this->update(null, $dados, $where);
    } catch (\PDOException $e) {
      return $this->ErrorDB($e);
    }
  }
}
