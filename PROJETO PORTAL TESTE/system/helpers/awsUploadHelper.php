<?php

require_once("system/lib/amazon/S3.php");

define('CHAVE', 'AKIAIRLMRAJ3Q2Q4BUXA');
define('SENHA', 'qw98OQBNhJKtGcrm1XV84OS+7NqMI16+Gf2y7vD8');

class awsUploadHelper
{

    public $nomeArquivo;
    public $nomeBucket;
    public $localArquivo;
    public $resultado;
    public $modificador;

    public function setNomeArquivo($val)
    {
        $this->nomeArquivo = $val;
        return $this;
    }

    public function setNomeBucket($val)
    {
        $this->nomeBucket = $val;
        return $this;
    }

    public function setLocalArquivo($val)
    {
        $this->localArquivo = $val;
        return $this;
    }

    public function setResultado($val)
    {
        $this->resultado = $val;
        return $this;
    }

    public function setModificador($val)
    {//este é o metodo responsável por setar se o arquivo vai ser publico ou privado
        $this->modificador = $val;
        return $this;
    }

    public function subir()
    {

        $awsAccessKey = CHAVE;
        $awsSecretKey = SENHA;

        $s3 = new S3($awsAccessKey, $awsSecretKey);

        $tmp_name = $this->localArquivo;
        $nome_arquivo = $this->nomeArquivo;

        if ($this->modificador == 'publico')
        {

            if ($s3->putObjectFile($tmp_name, $this->nomeBucket, $nome_arquivo, S3::ACL_PUBLIC_READ))
            {

                $this->resultado;

            }
            else
            {
                echo "não foi possivel fazer o upload";
            }
        }
        else
        {

            //if($s3->putObjectFile($tmp_name, $this->nomeBucket, $nome_arquivo, S3::ACL_PRIVATE) ){
            if ($s3->putObjectFile($tmp_name, $this->nomeBucket, $nome_arquivo, S3::ACL_PRIVATE))
            {
                $this->resultado;
            }
            else
            {
                echo "não foi possivel fazer o upload";
            }

        }

        //$S3->upload($bucket, $nome_arquivo, $tmp_name, 'public-read');
    }

    public static function apagarObjeto($nBucket, $nArquivo, $res)
    {

        $awsAccessKey = CHAVE;
        $awsSecretKey = SENHA;

        $s3 = new S3($awsAccessKey, $awsSecretKey);

        if ($s3->deleteObject($nBucket, $nArquivo))
        {

            $res;
        }
        else
        {
            echo "não foi possivel apagar o objet";
        }
    }

}

//é necessario criar um objeto da classe aqui para que o S3Cliente seja enxergado dentro do ControllerDownload
//$upload = new awsUploadHelper();
//$upload->subir(); 
?>