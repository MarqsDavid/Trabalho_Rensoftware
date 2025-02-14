<?php

class versaoAplicativoMobileModel extends Model
{
    public $_tabela = "versaoAplicativoMobile";
    public static $msgRetorno = null;

    public function salvar($arquivo, $form)
    {
        $retorno = false;

        if (empty($form["versao"]))
        {
            self::$msgRetorno = "Não informado versão do aplicativo.";
            return $retorno;
        }

        $conversor = new conversaoHelper();
        $versao = $conversor->soNumero($form["versao"]);
        $ultimaVersao = $this->read(null, null, null, null, "replace(versao, '.', '') >= {$versao} AND status = 1", null, null, null);

        if (!empty($ultimaVersao))
        {
            self::$msgRetorno = "A versão informada é inferior a última versão do aplicativo.";
            return $retorno;
        }

        if (empty($arquivo["arquivo"]["name"]))
        {
            self::$msgRetorno = "Nenhum arquivo informado.";
            return $retorno;
        }

        $resultado = $this->upload($arquivo["arquivo"]);

        if (empty($resultado))
        {
            self::$msgRetorno = "Falha no upload de arquivo.";
            return $retorno;
        }

        try
        {
            $dados["nome"] = $arquivo["arquivo"]["name"];
            $dados["codigo_aplicativo"] = $form["codigo_aplicativo"];
            $dados["versao"] = $form["versao"];
            $dados["link"] = $resultado;

            if (empty($form["codigo"]))
            {
                $dados["nome"] = $dados["arquivo"]["name"];
                $dados["usuario_upload"] = $_SESSION["dataEntidade"][0]["codigoFuncionario"];
                $dados["data_cad"] = date("Y-m-d H:i:s");
                $dados["data_alt"] = date("Y-m-d H:i:s");

                $this->insert(null, $dados);
            }
            else
            {
                $dados["data_alt"] = date("Y-m-d H:i:s");
                $this->update(null, $dados, "codigo = {$form['codigo']}");
            }

            self::$msgRetorno = "Versão aplicativo atualizada com sucesso.";
            $retorno = true;
        }
        catch (Exception $e)
        {
            self::$msgRetorno = "Falha ao tentar atualizar versão aplicativo.";
            $retorno = false;
        }

        return $retorno;
    }

    private function upload($fileUploaod)
    {
        $diretorio = "uploads/tmp_apk";

        if (!is_dir($diretorio))
        {
            mkdir($diretorio, 0777, true);
        }

        $novoNome = "apk_" . date('YmdHis') . rand(11111111111, 99999999999) . md5($this->limpaNomeArquivo($fileUploaod['name'])) . '.' . $this->extensaoFile($fileUploaod['name']);
        $caminhoArquivoSalvo = "{$diretorio}/{$novoNome}";

        $upload = new uploadArquivoHelper();
        $upload->setArquivo($fileUploaod);
        $upload->setDiretorio($diretorio . '/');
        $upload->uploadFileSimple($novoNome);

        $bucket = model::configuracao()['bucketAction']['arquivoApp'];

        try
        {
            $bucket .= "/" . date("Y");
            $bucket .= "/" . date("m");
            $aws = new awsHelper();
            $aws->setNomeBucket($bucket);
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
        $nomeRetorno = date("Y") . "/" . date("m") . "/" . $novoNome;

        return $nomeRetorno;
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