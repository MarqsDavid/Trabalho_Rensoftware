<?php

/**
 * class que faz upload de qualquer tipo de arquivo
 */
class uploadArquivoHelper
{
    private $arquivo;
    private $diretorio;

    public function setArquivo($a)
    {
        $this->arquivo = $a;
    }

    public function setDiretorio($d)
    {
        $this->diretorio = $d;
    }

    //este método nao renomeia os arquivos
    public function subirAquivoTemp()
    {
        $i = 0;
        foreach ($this->arquivo['name'] as $key => $value)
        {
            $name = $this->arquivo['name'][$i];
            $tmpName = $this->arquivo['tmp_name'][$i];

            if (!empty($name))
            {
                move_uploaded_file($tmpName, $this->diretorio . $name);
            }

            $i++;
        }
    }

    //este método nao renomeia os arquivos
    public function subirAquivoRenomeia()
    {
        $i = 0;
        foreach ($this->arquivo['name'] as $key => $value)
        {
            $name = $this->arquivo['name'][$i];
            $tmpName = $this->arquivo['tmp_name'][$i];

            $newName[$i] = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $name));

            if (!empty($name))
            {
                move_uploaded_file($tmpName, $this->diretorio . $newName[$i]);

                $i++;
            }
        }

        return $newName;
    }

    public function uploadFileSimple($nameFile = false)
    {
        if ($nameFile)
        {
            $name = $nameFile;
        }
        else
        {
            $name = $this->arquivo['name'];
        }

        $tmpName = $this->arquivo['tmp_name'];

        if (!empty($name))
        {
            move_uploaded_file($tmpName, "{$this->diretorio}{$name}");
        }
    }
}
