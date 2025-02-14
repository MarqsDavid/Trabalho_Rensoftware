<?php

/*
  Esta classe serve como uma ponte entre o controller e o awsHelper pelo fato de que se instanciar o awsHelper direto no controller
  ocorre um conflito no autoload.
  Para qualquer operação que necessite da API AWS o controller passa os parametros para esta classe e daqui é passado para o helper, assim
  funciona.
 */

include('system/lib/dompdf/dompdf_config.inc.php');

class geraPdfHelper
{
    public function gerar($conteudo, $nomeArquivo, $tipoSaida = 0, $papel = 'A4', $orientacaoFolha = 'portrait')
    {
        $dompdf = new DOMPDF();
        $dompdf->load_html($conteudo);
        $dompdf->set_paper($papel, $orientacaoFolha);
        $dompdf->render();

        $dompdf->stream($nomeArquivo, ["Attachment" => $tipoSaida]);
    }

    public function getConteudo($conteudo, $nomeArquivo, $tipoSaida = 0, $papel = 'A4', $orientacaoFolha = 'portrait')
    {
        $dompdf = new DOMPDF();
        $dompdf->load_html($conteudo);
        $dompdf->set_paper($papel, $orientacaoFolha);
        $dompdf->render();

        $output = $dompdf->output();
        return $output;
    }
}
