<?php
include(DIR_APLICACAO . '/system/lib/lerPdf/File/PDFreader.class.php');

class importaDadosHelper
{
    public function importaPdf($arquivo)
    {

        $PDF = new PDFreader();

        try
        {
            $PDF->open($arquivo);

            $totalPaginas = $PDF->getPages();

            for ($i = 1; $i <= $totalPaginas; $i++)
            {

                $text = $PDF->readTextByPage($i);

                foreach ($text as $row)
                {
                    $linhas .= $row;
                }
            }

            return $linhas;

        }

        catch (PDFexception $e)
        {
            echo '<p style="color: #FF0000; font-weight: bold; text-align: center;">';
            echo "$e</p>\n";
        }

    }

}

?>