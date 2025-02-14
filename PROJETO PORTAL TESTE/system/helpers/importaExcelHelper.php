<?php

require DIR_APLICACAO . "/system/lib/simplexlsx/SimpleXLSX.php";
require DIR_APLICACAO . "/system/lib/simplexls/SimpleXLS.php";

class importaExcelHelper
{
    public $file;

    public function __construct($file, $extensao = 'XLSX')
    {
        $extensao = strtolower($extensao);

        if ($extensao == 'xls')
        {
            $this->file = SimpleXLS::parse($file);
        }
        else
        {
            $this->file = SimpleXLSX::parse($file);
        }
    }

    public function importar()
    {
        $dados = [];

        foreach ($this->file->rows() as $key => $linha)
        {
            $qtd_colunas = count($linha);

            for ($j = 0; $j <= $qtd_colunas; $j++)
            {
                if (isset($linha[$j]))
                {
                    $dados[$key][] = $linha[$j];
                }
            }
        }

        return $dados;
    }
}
