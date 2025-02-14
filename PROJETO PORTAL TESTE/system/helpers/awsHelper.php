<?php
require_once("system/lib/aws/aws-autoloader.php");

use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception as S3;

class awsHelper
{
    public $nomeArquivo;
    public $nomeBucket;
    public $file;
    public $visibilidade;
    public static $result = null;
    public static $exception = null;

    //aqui é setado as credenciais da amazon
    private function credencial()
    {
        $autenticacao = model::configuracao();

        $client = S3Client::factory(array(
            'key' => $autenticacao['credencialAws']['key'],
            'secret' => $autenticacao['credencialAws']['secret'],
            'region' => $autenticacao['credencialAws']['region'],
            'debug' => true
        ));

        return $client;
    }

    public function setNomeArquivo($val)
    { //nome do arquivo
        $this->nomeArquivo = $val;
        return $this;
    }

    public function setNomeBucket($val)
    { //nome do bucket
        $this->nomeBucket = $val;
        return $this;
    }

    public function setFile($val)
    { //caminho do arquivo no caso dos uploads
        $this->file = $val;
        return $this;
    }

    public function setVisibilidade($val)
    { //visibilidade se o arquivo é público ou privado
        $this->visibilidade = $val;
        return $this;
    }

    //metodo que faz download de arquivos privados
    public function baixar($tempoExpira = 1)
    {
        //aqui é chamado o metodo de autenticação onde o mesmo contem as funções
        $metodo = $this->credencial();

        $link_criptografado = $metodo->getObjectUrl($this->nomeBucket, $this->nomeArquivo, '+' . $tempoExpira . ' minutes');
        $url = $link_criptografado;
        header("Location:" . $url);
    }

    //baixa o objeto e ja cria em uma pasta local da maquina
    public function baixarCriarArquivoDireto($nomeArquivoLocal)
    {
        //aqui é chamado o metodo de autenticação onde o mesmo contem as funções
        $metodo = $this->credencial();

        try
        {
            $result = $metodo->getObject(array(
                'Bucket' => $this->nomeBucket,
                'Key' => $this->nomeArquivo,
                'SaveAs' => $nomeArquivoLocal
            ));

            return $result['Body']->getUri();
        }
        catch (S3 $e)
        {
            return ['status' => false, 'msg' => $e->getMessage()];
        }
    }

    //retorna apenas o link do objeto que foi updado
    public function linkArquivo($tempo = 5)
    {
        try
        {
            //aqui é chamado o metodo de autenticação onde o mesmo contem as funções
            $metodo = $this->credencial();

            $link_criptografado = $metodo->getObjectUrl($this->nomeBucket, $this->nomeArquivo, "+{$tempo} minutes");
            return $link_criptografado;
        }
        catch (Exception $e)
        {
            return $e;
        }
    }

    //retorna url pre assinada
    public function urlPreAssinada()
    {
        //aqui é chamado o metodo de autenticação onde o mesmo contem as funções
        $metodo = $this->credencial();

        /*$cmd = $metodo->createPresignedUrl(array(
            'Bucket' => $this->nomeBucket,
            'Key' => $this->nomeArquivo
        ));

        print_r($cmd);*/

        /*$request = $metodo->createPresignedRequest($cmd, '+20 minutes');
        return $request;*/

        $key = 'data.txt';
        $url = "{$this->nomeBucket}/{$this->nomeArquivo}";

        // get() returns a Guzzle\Http\Message\Request object
        $request = $metodo->get($url);

        // Create a signed URL from a completely custom HTTP request that
        // will last for 10 minutes from the current time
        //$signedUrl = $metodo->createPresignedUrl($request, '+60 minutes');

        try
        {
            $signedUrl = $metodo->createPresignedUrl($request, '+60 minutes');
            return $signedUrl;
        }
        catch (S3 $e)
        {
            return ['status' => false, 'msg' => $e->getMessage()];
        }
    }

    //metodo que faz upload de arquivos
    public function subir()
    {
        try
        {
            //aqui é chamado o metodo de autenticação onde o mesmo contem as funções
            $metodo = $this->credencial();
            $data = [
                'Bucket' => $this->nomeBucket,
                'Key' => $this->nomeArquivo,
                'SourceFile' => $this->file,
                'Body' => $this->file,
                'ACL' => $this->visibilidade
            ];

            $result = $metodo->putObject($data);
            self::$exception = $result;
        }
        catch (S3 $e)
        {
            self::$exception = $e;
            print_r($e->getMessage());
            exit;
            //return ['status' => false, 'msg' => $e->getMessage()];
        }
    }

    public function enviarPasta()
    {
        $metodo = $this->credencial();

        $dir = $this->file;
        $bucket = $this->nomeBucket;
        $keyPrefix = '';
        $options = array(
            'params' => array('ACL' => $this->visibilidade),
            'concurrency' => 20,
            'debug' => true
        );

        $result = $metodo->uploadDirectory($dir, $bucket, $keyPrefix, $options);
    }

    //excluir arquivo do bucket
    public function apagar()
    {
        $metodo = $this->credencial();

        $result = $metodo->deleteObject(array(
            'Bucket' => $this->nomeBucket, //os parametros bucket e Key sao obrigatorios
            'Key' => $this->nomeArquivo
        ));
    }

    //metodo que muda permissao de visibilidade do objeto
    public function mudaAcl()
    {
        //aqui é chamado o metodo de autenticação onde o mesmo contem as funções
        $metodo = $this->credencial();

        $result = $metodo->putObjectAcl(array(
            'Bucket' => $this->nomeBucket,
            'Key' => $this->nomeArquivo,
            'ACL' => $this->visibilidade
        ));
    }
}
