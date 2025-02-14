<?php

class parcelamentoHelper
{
    public $TabelaSet = null,
        $CodigoTituloSet = null,
        $ValorParcelaSet = null,
        $NParcelasSet = null,
        $DataPrimeiraParcelaSet = null,
        $CodigoPlanoSet = null,
        $CodigoFormaPagamentoSet = null;

    public function setTabela($val)
    {
        $this->TabelaSet = $val;
        return $this;
    }

    public function setCodigoTitulo($val)
    {
        $this->CodigoTituloSet = $val;
        return $this;
    }

    public function setValorParcela($val)
    {
        $this->ValorParcelaSet = $val;
        return $this;
    }

    public function setNParcelas($val)
    {
        $this->NParcelasSet = $val;
        return $this;
    }

    public function setDataPrimeiraParcela($val)
    {
        $this->DataPrimeiraParcelaSet = $val;
        return $this;
    }

    public function setCodigoPlano($val)
    {
        $this->CodigoPlanoSet = $val;
        return $this;
    }

    public function setCodigoFormaPagamento($val)
    {
        $this->CodigoFormaPagamentoSet = $val;
        return $this;
    }


    public function calcularParcelas()
    {
        $DataAtual = date("Y-m-d H:i:s");

        if ($this->DataPrimeiraParcelaSet != null)
        {
            $this->DataPrimeiraParcelaSet = explode("/", $this->DataPrimeiraParcelaSet);
            $dia = $this->DataPrimeiraParcelaSet[0];
            $mes = $this->DataPrimeiraParcelaSet[1];
            $ano = $this->DataPrimeiraParcelaSet[2];
        }
        else
        {
            $dia = date("d");
            $mes = date("m");
            $ano = date("Y");
        }

        for ($x = 0, $Parcela = 1; $x < $this->NParcelasSet, $Parcela <= $this->NParcelasSet; $x++, $Parcela++)
        {

            $DataVencimento = date("Y/m/d", strtotime("+" . $x . " month", mktime(0, 0, 0, $mes, $dia, $ano)));
            $ValorParcela = $this->ValorParcelaSet / $this->NParcelasSet;

            $Db = new model();
            $Db->Insert(
                $this->TabelaSet,
                array(
                    "data_cad" => $DataAtual,
                    "data_alt" => "",
                    "numero_parcela" => $Parcela,
                    "codigo_plano_pagamento" => $this->setCodigoPlano,
                    "codigo_forma_pagamento" => $this->setCodigoFormaPagamento,
                    "status" => 1
                )
            );
        }
    }
}
