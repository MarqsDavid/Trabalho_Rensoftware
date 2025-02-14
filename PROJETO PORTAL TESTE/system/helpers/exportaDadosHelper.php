<?php

include('system/lib/geraPDF/html2pdf.class.php');

class exportaDadosHelper
{
    public function paraDOC($html, $nome = null, $destino = null)
    {
        if (!$destino)
        {
            header("Content-type: application/vnd.ms-word");
            header("Content-type: application/force-download");
            header("Content-Disposition: attachment; filename=\"{$nome}\"");
            header("Pragma: no-cache");

            echo $html;
            exit();
        }
        else
        {
            file_put_contents($destino . '/' . $nome, $html);
            exit();
        }
    }

    public function paraEXCEL($html, $nome = null, $destino = null)
    {
        if (!$destino)
        {
            header("Content-Type: application/xml; charset=utf-8");
            header("Content-type: application/vnd.ms-excel");
            header("Content-type: application/force-download");
            header("Content-Disposition: attachment; filename=\"{$nome}\"");
            header("Pragma: no-cache");

            echo $html;
            exit();
        }
        else
        {
            file_put_contents($destino . '/' . $nome, $html);
            exit();
        }
    }

    public function paraPDF($html, $nome, $formato = 'P', $folha = 'A4', $idioma = 'pt', $unicode = true, $codificacao = 'UTF-8', $margem = 2, $fonte = 'arial', $tipoSaida = 'I')
    {
        $strContentxx = '
            <page style="font-size: 14px">
                test0
                <br>
                Aqui é um texto de teste
                <br>
                <!-- Este tipo de quebra de página não funciona
                <p style="page-break-before: sempre">
                Aqui é a página 2 talvez
                </p>
                -->

                O fim da página 1
            </page>

            <page backtop="15mm" backbottom="15mm" backleft="15mm" backright="15mm" style="font-size:10px">
                <page_header>
                    <b><div style="font-size:10px; color:silver;">Aqui é o cabeçalho da página</div></b>
                </page_header>

                Aqui é a página 2
                  Eu posso fazer uma outra página desta forma?
                  <br> Sim, eu posso
                <page_footer>
                    <b><i><div style="font-size:10px; color:silver;">Este é o rodapé da página</div></i></b>
                </page_footer>
            </page>

            <page pageset="old">
                Agora aqui é a página 3
            </page>
        ';

        try
        {
            /* Aqui estamos instanciando um novo objeto que irá criar o
             * pdf. Então vamos aos parametros passados:
             * 1º parâmetro: Utilize “P” para exibir o documento no
             *               formato retrato e “L” para o formato
             *               paisagem.
             * 2º parâmetro: Formato da folha A4, A5.......
             * 3º parâmetro: Caso ocorra alguma exceção durante a
             *               conversão. Em qual idioma é para
             *               exibir o erro. No caso o idioma escolhido
             *               foi o português “pt”.
             * 4º parâmetro: Informe TRUE caso o html de entrada esteja
             *               no formato unicode e FALSE caso negativo.
             * 5º parâmetro: Codificação a ser utilizada. ISO-8859-15, UTF-8 ......
             * 6º parâmetro: Margem do documento. Você pode informa um
             *               único valor como no exemplo acima.
             *               Outra forma é informa um array setando as
             *               margens separadamente.: Exemplo:
             * $html2pdf = new HTML2PDF(
             *   'P',
             *   'A4',
             *   'pt',
             *   false,
             *   'ISO-8859-15',
             *   array(5,5,5,8));
             * Sendo que a primeira posição do array representa a margem esquerda depois
             * topo, direita e rodapé. */
            $html2pdf = new HTML2PDF($formato, $folha, $idioma, $unicode, $codificacao, $margem);
            $html2pdf->setDefaultFont($fonte, '', '', '', false);
            # Passamos o html que queremos converte.
            $html2pdf->writeHTML($html);
            /* Exibe o pdf:
             * 1º parãmetro: Nome do arquivo pdf. O nome que você quer dar ao pdf gerado.
             * 2º parâmetro: Tipo de saída:
                             I: Abre o pdf gerado no navegador.
                             D: Abre a janela para você realizar o download do pdf.
                             F: Salva o pdf em alguma pasta do servidor. */
            $html2pdf->Output($nome, $tipoSaida);
        }
        catch (HTML2PDF_exception $e)
        {
            echo $e;
        }
    }

    public function zip($path = 'arquivo.zip', $files = array(), $deleleOriginal = false)
    {
        /**
         * Cria o arquivo .zip
         */
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE);

        /**
         * Checa se o array não está vazio e adiciona os arquivos
         */
        if (!empty($files))
        {
            /**
             * Loop do(s) arquivo(s) enviado(s)
             */
            foreach ($files as $file)
            {
                /**
                 * Adiciona os arquivos ao zip criado
                 */
                $zip->addFile($file, basename($file));

                /**
                 * Verifica se $deleleOriginal está setada como true,
                 * se sim, apaga os arquivos
                 */
                if ($deleleOriginal === true)
                {
                    /**
                     * Apaga o arquivo
                     */
                    unlink($file);

                    /**
                     * Seta o nome do diretório
                     */
                    $dirname = dirname($file);
                }
            }

            /**
             * Verifica se $deleleOriginal está setada como true,
             * se sim, apaga a pasta dos arquivos
             */
            if ($deleleOriginal === true && !empty($dirname))
            {
                rmdir($dirname);
            }
        }

        /**
         * Fecha o arquivo zip
         */
        $zip->close();
    }
}
