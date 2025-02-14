<?php

class uploadHelper
{
    private $files;
    public $diretorio;

    public function getFiles($p)
    {
        $this->files = $p;
    }

    public function start($tabela, $dir = '', array $campos, $imgGrande = 800, $imgPequena = 200, $crop_width = 200, $crop_height = 150)
    {
        $condFor = count($this->files);

        for ($i = 0; $i < $condFor; ++$i)
        {
            $name = $this->files['name'][$i];
            $tmpName = $this->files['tmp_name'][$i];

            if (!empty($name))
            {
                $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $name));

                move_uploaded_file($tmpName, $dir . $newName);
                //Redimencionar para miniatura para depois cortar
                $diretorio = $dir . $newName;//diretorio onde tem as imagens grandes. PASTA UPLOADS
                $diretorioMini = $dir . 'thumb/' . $newName;//diretorio das miniaturas. PASTA THUMB DENTRO DA PASTA UPLOAD
                $imagemjpg = $diretorio;

                if (exif_imagetype($diretorio) == IMAGETYPE_JPEG)
                {
                    $img = imagecreatefromjpeg($imagemjpg);
                }

                if (exif_imagetype($diretorio) == IMAGETYPE_GIF)
                {
                    $img = imagecreatefromgif($imagemjpg);
                }

                if (exif_imagetype($diretorio) == IMAGETYPE_PNG)
                {
                    $img = imagecreatefrompng($imagemjpg);
                }

                $cont = 1;
                while ($cont <= 2)
                {
                    if ($cont == 1)
                    {
                        $largura_alvo = $imgGrande;
                        $local = $diretorio;
                    }
                    else
                    {
                        $largura_alvo = $imgPequena;
                        $local = $diretorioMini;
                        $filename = $diretorioMini;
                    }//redimenciona a imagem usando os paramentros passados na condição do if else
                    // $img = imagecreatefromjpeg($imagemjpg); //jpeg file
                    //verifica o tipo para criar a nova imagem com a mesma extensão
                    $largura_original = imagesX($img);
                    $altura_original = imagesY($img);
                    $altura_nova = (int)($altura_original * $largura_alvo) / $largura_original;
                    $nova = ImageCreateTrueColor($largura_alvo, $altura_nova);
                    $color = imagecolorallocate($nova, 255, 255, 255);
                    imagefill($nova, 0, 0, $color);
                    imagecopyresampled($nova, $img, 0, 0, 0, 0, $largura_alvo, $altura_nova, $largura_original, $altura_original);
                    imagejpeg($nova, $local);
                    $cont++;
                }
                //Redimencionar para miniatura para depois cortar
                if ($cont == 2)
                {
                    list($current_width, $current_height) = getimagesize($filename);
                    $left = 0;
                    $top = 0;

                    $canvas = imagecreatetruecolor($crop_width, $crop_height);
                    $colorMini = imagecolorallocate($canvas, 255, 255, 255);
                    imagefill($canvas, 0, 0, $colorMini);
                    $current_image = $img;
                    imagecopy($canvas, $current_image, 0, 0, $left, $top, $current_width, $current_height);
                    imagejpeg($canvas, $dir . 'thumb/' . $newName, 100);
                }

                $db = new Model;
                $NomeImg = array("imagem" => $newName);
                $db->insert($tabela, array_merge($campos, $NomeImg));
            }
            else
            {
                $db = new Model;
                $db->insert($tabela, $campos);
            }
        }
    }

    public function update($tabela, $dir = '', array $campos, $where, $imgGrande = 800, $imgPequena = 200, $crop_width = 200, $crop_height = 150)
    {
        $condFor = count($this->files);

        for ($i = 0; $i < $condFor; ++$i)
        {
            $name = $this->files['name'][$i];
            $tmpName = $this->files['tmp_name'][$i];

            if (!empty($name))
            {
                $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $name));

                move_uploaded_file($tmpName, $dir . $newName);
                //Redimencionar para miniatura para depois cortar
                $diretorio = $dir . $newName;//diretorio onde tem as imagens grandes. PASTA UPLOADS
                $diretorioMini = $dir . 'thumb/' . $newName;//diretorio das miniaturas. PASTA THUMB DENTRO DA PASTA UPLOAD
                $imagemjpg = $diretorio;

                if (exif_imagetype($diretorio) == IMAGETYPE_JPEG)
                {
                    $img = imagecreatefromjpeg($imagemjpg);
                }

                if (exif_imagetype($diretorio) == IMAGETYPE_GIF)
                {
                    $img = imagecreatefromgif($imagemjpg);
                }

                if (exif_imagetype($diretorio) == IMAGETYPE_PNG)
                {
                    $img = imagecreatefrompng($imagemjpg);
                }

                $cont = 1;
                while ($cont <= 2)
                {
                    if ($cont == 1)
                    {
                        $largura_alvo = $imgGrande;
                        $local = $diretorio;
                    }
                    else
                    {
                        $largura_alvo = $imgPequena;
                        $local = $diretorioMini;
                        $filename = $diretorioMini;
                    }//redimenciona a imagem usando os paramentros passados na condição do if else
                    // $img = imagecreatefromjpeg($imagemjpg); //jpeg file
                    //verifica o tipo para criar a nova imagem com a mesma extensão
                    $largura_original = imagesX($img);
                    $altura_original = imagesY($img);
                    $altura_nova = (int)($altura_original * $largura_alvo) / $largura_original;
                    $nova = ImageCreateTrueColor($largura_alvo, $altura_nova);
                    $color = imagecolorallocate($nova, 255, 255, 255);
                    imagefill($nova, 0, 0, $color);
                    imagecopyresampled($nova, $img, 0, 0, 0, 0, $largura_alvo, $altura_nova, $largura_original, $altura_original);
                    imagejpeg($nova, $local);
                    $cont++;
                }
                //Redimencionar para miniatura para depois cortar
                if ($cont == 2)
                {
                    list($current_width, $current_height) = getimagesize($filename);
                    $left = 0;
                    $top = 0;

                    $canvas = imagecreatetruecolor($crop_width, $crop_height);
                    $colorMini = imagecolorallocate($canvas, 255, 255, 255);
                    imagefill($canvas, 0, 0, $colorMini);
                    $current_image = $img;
                    imagecopy($canvas, $current_image, 0, 0, $left, $top, $current_width, $current_height);
                    imagejpeg($canvas, $dir . 'thumb/' . $newName, 100);
                }

                $db = new Model;
                $NomeImg = array("imagem" => $newName);
                $db->update($tabela, array_merge($campos, $NomeImg), $where);
            }
            else
            {
                $db = new Model;
                $db->update($tabela, $campos, $where);
            }
        }
    }

    public function delete($arquivo)
    {
        $arquivoGrande = "uploads/img/funcionario/" . $arquivo;
        $arquivoPequena = "uploads/img/funcionario/thumb/" . $arquivo;
        unlink($arquivoGrande);
        unlink($arquivoPequena);
    }

    //método que move arquivo para pasta temporaria
    public function subirArquivoTemp($dir = '')
    {
        $condFor = count($this->files);

        for ($i = 0; $i < $condFor; ++$i)
        {
            $name = $this->files['name'][$i];
            $tmpName = $this->files['tmp_name'][$i];

            if (!empty($name))
            {
                $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $name));

                move_uploaded_file($tmpName, $dir . $newName);
            }
        }
    }
}
