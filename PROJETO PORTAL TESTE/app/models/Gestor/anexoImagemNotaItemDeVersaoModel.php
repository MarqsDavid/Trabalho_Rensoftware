<?php

class anexoImagemNotaItemDeVersaoModel extends Model
{

    public $_tabela = "anexoImagemNotaItemDeVersao";

    public function uploadAnexoImagem($arquivo)
    {
        $nomeRetorno = false;

        if(!empty($arquivo['arquivo']))
        {
            $diretorio = "uploads/tmp_anexoImagemNotaItemDeVersao";

        if (!is_dir($diretorio))
        {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = date('YmdHis') . rand(11111111111, 99999999999) . md5($this->limpaNomeArquivo($arquivo["arquivo"]['name'])) . '.' . $this->extensaoFile($arquivo["arquivo"]['name']);
        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($arquivo["arquivo"]);
        $upload->setDiretorio($diretorio . '/');
        $upload->uploadFileSimple($novoNome);

        $bucket = model::configuracao();

        try
        {
            $aws = new awsHelper();
            $aws->setNomeBucket($bucket['bucketAction']['bucketPastaGestaoProjeto']."/anexoImagem");
            $aws->setNomeArquivo($novoNome);
            $aws->setFile($caminhoArquivoSalvo);
            $aws->setVisibilidade('public-read');
            $aws->subir();
        }
        catch (Exception $e)
        {
            $novoNome = null;
        }

        unlink($caminhoArquivoSalvo);
        $nomeRetorno = "/anexoImagem" . "/" . $novoNome;

        return $nomeRetorno;
        }
    }

    public function gravar($dados, $link_imagem = null)
    {
        $retorno = false;
        try
        {
            if($dados['codigo'])
            {
                $this->update(null, ["titulo" => $dados['titulo']], "codigo =".$dados['codigo']);
            }
            else
            {
                $dados["link_imagem"] = $link_imagem;
                $dados["codigo_funcionario"] = $_SESSION["dataEntidade"][0]["codigoFuncionario"]; 
                $this->insert(null, $dados);
            }
            $retorno = true;
        }
        catch(\Exception $th)
        {}

        return $retorno;

    }

    public function apagar($codigo)
    {
        $retorno = false;
        try
        {
            $this->delete("codigo =".$codigo);
            $retorno = true;
        }
        catch(\Exception $th)
        {}

        return $retorno;
    }

    private function limpaNomeArquivo($string)
    {
        $search = ['-', ' ',];
        $alter = '';

        return str_replace($search, $alter, strtolower($string));
    }

    private function extensaoFile($fType)
    {
        return substr($fType, strpos($fType, '.') + 1, strlen($fType));
    }
}