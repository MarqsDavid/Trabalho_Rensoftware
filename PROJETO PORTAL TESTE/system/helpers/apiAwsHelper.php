<?php

/*
Esta classe serve como uma ponte entre o controller e o awsHelper pelo fato de que se instanciar o awsHelper direto no controller
ocorre um conflito no autoload.
Para qualquer operação que necessite da API AWS o controller passa os parametros para esta classe e daqui é passado para o helper, assim
funciona.
 */

require(DIR_APLICACAO . '/system/helpers/awsHelper.php');

class apiAws
{
    public function download($arquivo, $bucket, $tempo)
    {
        if (is_null($tempo))
        {
            $tempo = 1;
        }

        $awsDownload = new awsHelper();
        $awsDownload->setNomeArquivo($arquivo);
        $awsDownload->setNomeBucket($bucket);
        $awsDownload->baixar($tempo);
    }

    public function pegaLink($arquivo, $bucket)
    {
        $awsDownload = new awsHelper();
        $awsDownload->setNomeArquivo($arquivo);
        $awsDownload->setNomeBucket($bucket);
        $link = $awsDownload->linkArquivo();
        return $link;
    }

    public function upload($file, $nome, $bucket, $visao)
    {
        if ($visao == 'publico')
        {
            $permissao = 'public-read';

        }
        else
        {
            $permissao = 'private';
        }

        $this->awsUpload = new awsHelper();
        $this->awsUpload->setNomeArquivo($nome);
        $this->awsUpload->setNomeBucket($bucket);
        $this->awsUpload->setFile($file);
        $this->awsUpload->setVisibilidade($permissao);
        $this->awsUpload->subir();
    }

    public function uploadPasta($file, $bucket, $visao)
    {
        if ($visao == 'publico')
        {
            $permissao = 'public-read';
        }
        else
        {
            $permissao = 'private';
        }

        $this->awsUpload = new awsHelper();
        $this->awsUpload->setNomeBucket($bucket);
        $this->awsUpload->setFile($file);
        $this->awsUpload->setVisibilidade($permissao);
        $this->awsUpload->enviarPasta();
    }

    public function delete($nome, $bucket)
    {
        $this->awsDelete = new awsHelper();
        $this->awsDelete->setNomeArquivo($nome);
        $this->awsDelete->setNomeBucket($bucket);
        $this->awsDelete->apagar();
    }

    public function mudaPermissao($file, $bucket, $visao)
    {
        if ($visao == 'publico')
        {
            $permissao = 'public-read';
        }
        else
        {
            $permissao = 'private';
        }

        $this->awsPermissao = new awsHelper();
        $this->awsPermissao->setNomeBucket($bucket);
        $this->awsPermissao->setNomeArquivo($file);
        $this->awsPermissao->setVisibilidade($permissao);
        $this->awsPermissao->mudaAcl();
    }
}
