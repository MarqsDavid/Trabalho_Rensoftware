<?php

class categoriaCadenciaGestorModel extends Model
{
  public $_tabela = "categoriaCadencia";





  public function Consulta($where)
  {
      return $this->read(
          null,
          [
              '*' => '',
          ],
          null,
          null,
          $where,
          null,
          "categoriaCadencia.codigo ASC",
          null
      );
  }




}
