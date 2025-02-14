<?php

class uploadImagemHelper
{
    public $files;

    public function __construct()
    {
        //require(DIR_APLICACAO.'/system/helpers/apiAwsHelper.php');
    }

    public function getDimensao($limite, $imagem, $referencia)
    {
        if ($referencia == 'w')
        {
            $valorReferencia = $this->getInfoImg($imagem)['largura'];
        }
        elseif ($referencia == 'h')
        {
            $valorReferencia = $this->getInfoImg($imagem)['altura'];
        }

        $altura = $this->getInfoImg($imagem)['altura'];
        $largura = $this->getInfoImg($imagem)['largura'];

        if ($valorReferencia > $limite)
        {
            $calcDiferenca = ($valorReferencia - $limite) / $valorReferencia * 100;

            $percentual = $calcDiferenca / 100.0; // o resultado é o percentual de diferença%

            $largura_final = $largura - ($percentual * $largura);
            $altura_final = $altura - ($percentual * $altura);
        }
        else
        {
            $largura_final = $this->getInfoImg($imagem)['largura'];
            $altura_final = $this->getInfoImg($imagem)['altura'];
        }


        return array("altura" => $altura_final, "largura" => $largura_final);
    }

    /*public function getDimensaoMultiplo($limite, $imagem, $referencia){

        for(){
            if ($referencia == 'w') {
                $valorReferencia = $this->getInfoImg($imagem)['largura'];
            }
            elseif ($referencia == 'h') {
                $valorReferencia = $this->getInfoImg($imagem)['altura'];
            }

            $altura = $this->getInfoImg($imagem)['altura'];
            $largura = $this->getInfoImg($imagem)['largura'];

            if ($valorReferencia > $limite) {

                $calcDiferenca = ($valorReferencia - $limite) / $valorReferencia * 100;

                $percentual = $calcDiferenca / 100.0; // o resultado é o percentual de diferença%

                $largura_final = $largura - ($percentual * $largura);
                $altura_final = $altura - ($percentual * $altura);
            }

            else{
                $largura_final = $this->getInfoImg($imagem)['largura'];
                $altura_final = $this->getInfoImg($imagem)['altura'];
            }
        }

        return array("altura" => $altura_final, "largura" => $largura_final);
    }*/

    public function getInfoImg($imagem)
    {
        $imnfo = getimagesize($imagem['tmp_name']);
        $largura = $imnfo[0];   // largura
        $altura = $imnfo[1];   // altura
        $extensao = $imnfo['mime']; // mime-type

        return array("largura" => $largura, "altura" => $altura, "extensao" => $extensao);
    }

    // public function enviar($arquivo, $dir = '', $nw = null, $nh = null)
    // {
    //     $this->files = $arquivo;
    //     $valid_exts = array('jpeg', 'jpg', 'png', 'gif');
    //     $max_file_size = 5000 * 5000;
    //     //$nw = 220; #with
    //     //$nh = 220; #height

    //     if (isset($this->files))
    //     {
    //         if (!$this->files['error'] && $this->files['size'] < $max_file_size)
    //         {
    //             $ext = strtolower(pathinfo($this->files['name'], PATHINFO_EXTENSION));

    //             if (in_array($ext, $valid_exts))
    //             {
    //                 $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $ext));
    //                 $path = $dir . $newName;
    //                 $size = getimagesize($this->files['tmp_name']);

    //                 $x = (int)$_POST['x1'];
    //                 $y = (int)$_POST['y1'];
    //                 $w = (int)$_POST['w'] ? $_POST['w'] : $size[0];
    //                 $h = (int)$_POST['h'] ? $_POST['h'] : $size[1];

    //                 $data = file_get_contents($this->files['tmp_name']);
    //                 $vImg = imagecreatefromstring($data);
    //                 $dstImg = imagecreatetruecolor($nw, $nh);

    //                 $this->setTransparency($vImg, $dstImg, $ext);
    //                 imagecopyresampled($dstImg, $vImg, 0, 0, $x, $y, $nw, $nh, $w, $h);
    //                 imagejpeg($dstImg, $path, 100);
    //                 imagedestroy($dstImg);

    //                 $nome = $newName;
    //                 $local = $dir . $newName;

    //                 return array("nomeImg" => $newName, "caminhoImgTemp" => $local);
    //             }
    //             else
    //             {
    //                 echo 'problema desconhecido!';
    //             }
    //         }
    //         else
    //         {
    //             echo 'arquivo muito grande';
    //         }
    //     }
    //     else
    //     {
    //         echo 'arquivo nao encontrado';
    //     }
    // }



    //novo codigo enviar imagem

    public function enviar($arquivo, $dir = '', $nw = null, $nh = null)
{
 
    $this->files = $arquivo;
    $valid_exts = array('jpeg', 'jpg', 'png', 'gif');
    $max_file_size = 5000 * 5000;

    if (isset($this->files))
    {
        if (!$this->files['error'] && $this->files['size'] < $max_file_size)
        {
            $ext = strtolower(pathinfo($this->files['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $valid_exts))
            {
                $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $ext));
                $path = $dir . $newName;
                $size = getimagesize($this->files['tmp_name']);

                // // ajuste de proporção da imagem 
                // $proporcao = 700 / 400;
                // $proporcaoImagem = $size[0] / $size[1];
                // $tolerancia = 0.4;

                // if (abs($proporcaoImagem - $proporcao) > $tolerancia) {
                //     return array('status' => 'erro');   
                // }
              
                $x = (int)$_POST['x1'];
                $y = (int)$_POST['y1'];
                $w = (int)$_POST['w'] ? $_POST['w'] : $size[0];
                $h = (int)$_POST['h'] ? $_POST['h'] : $size[1];

                $data = file_get_contents($this->files['tmp_name']);
                $vImg = imagecreatefromstring($data);

                // Verificar se um novo tamanho foi especificado
                if ($nw !== null && $nh !== null) {
                    $dstImg = imagecreatetruecolor($nw, $nh);
                    $this->setTransparency($vImg, $dstImg, $ext);
                    imagecopyresampled($dstImg, $vImg, 0, 0, $x, $y, $nw, $nh, $w, $h);
                } else {
                    $dstImg = $vImg;
                }

                imagejpeg($dstImg, $path, 100);

                if ($dstImg !== $vImg) {
                    imagedestroy($dstImg);
                }

                $nome = $newName;
                $local = $dir . $newName;

                return array("nomeImg" => $newName, "caminhoImgTemp" => $local);
            }
            else
            {
                echo 'problema desconhecido!';
            }
        }
        else
        {
            echo 'arquivo muito grande';
        }
    }
    else
    {
        echo 'arquivo nao encontrado';
    }
}




public function enviarPdf($arquivo, $dir = '')
{
    $this->files = $arquivo;
    $valid_exts = array('pdf'); // Permitimos apenas arquivos PDF
    $max_file_size = 5000 * 5000; // Defina o tamanho máximo para o arquivo

    if (isset($this->files)) {
        if (!$this->files['error'] && $this->files['size'] < $max_file_size) {
            $ext = strtolower(pathinfo($this->files['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $valid_exts)) {
                $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $ext));
                $path = $dir . $newName;

                // Move o arquivo PDF para o diretório de destino
                move_uploaded_file($this->files['tmp_name'], $path);

                $nome = $newName;
                $local = $dir . $newName;

                return array("nomePdf" => $newName, "caminhoPdfTemp" => $local);
            } else {
                echo 'Tipo de arquivo inválido! Apenas PDFs são permitidos.';
            }
        } else {
            echo 'Arquivo muito grande ou erro no envio';
        }
    } else {
        echo 'Arquivo não encontrado';
    }
}




public function imgNoticias($arquivo, $dir = '', $nw = null, $nh = null)
{
 
    $this->files = $arquivo;
    $valid_exts = array('jpeg', 'jpg', 'png', 'gif','jfif');
    $max_file_size = 5000 * 5000;

    if (isset($this->files))
    {
        if (!$this->files['error'] && $this->files['size'] < $max_file_size)
        {
            $ext = strtolower(pathinfo($this->files['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $valid_exts))
            {
                $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $ext));
                $path = $dir . $newName;
                $size = getimagesize($this->files['tmp_name']);

                // // ajuste de proporção da imagem 
                // $proporcao = 700 / 400;
                // $proporcaoImagem = $size[0] / $size[1];
                // $tolerancia = 0.4;

                // if (abs($proporcaoImagem - $proporcao) > $tolerancia) {
                //     return array('status' => 'erro');   
                // }
              
                $x = (int)$_POST['x1'];
                $y = (int)$_POST['y1'];
                $w = (int)$_POST['w'] ? $_POST['w'] : $size[0];
                $h = (int)$_POST['h'] ? $_POST['h'] : $size[1];

                $data = file_get_contents($this->files['tmp_name']);
                $vImg = imagecreatefromstring($data);

                // Verificar se um novo tamanho foi especificado
                if ($nw !== null && $nh !== null) {
                    $dstImg = imagecreatetruecolor($nw, $nh);
                    $this->setTransparency($vImg, $dstImg, $ext);
                    imagecopyresampled($dstImg, $vImg, 0, 0, $x, $y, $nw, $nh, $w, $h);
                } else {
                    $dstImg = $vImg;
                }

                imagejpeg($dstImg, $path, 100);

                if ($dstImg !== $vImg) {
                    imagedestroy($dstImg);
                }

                $nome = $newName;
                $local = $dir . $newName;

                return array("nomeImg" => $newName, "caminhoImgTemp" => $local);
            }
            else
            {
                echo 'problema desconhecido!';
            }
        }
        else
        {
            echo 'arquivo muito grande';
        }
    }
    else
    {
        echo 'arquivo nao encontrado';
    }
}

    public function uploadMultiplo($arquivo, $dir = '', $nw = 220, $nh = 220)
    {
        $this->files = $arquivo;
        $valid_exts = array('jpeg', 'jpg', 'png', 'gif');
        $max_file_size = 6000 * 6000;

        if (isset($this->files['name']))
        {
            $cont = count($this->files['name']);
            for ($i = 0; $i <= $cont; $i++)
            {
                $imgAtual['name'] = $this->files['name'][$i];
                $imgAtual['type'] = $this->files['type'][$i];
                $imgAtual['tmp_name'] = $this->files['tmp_name'][$i];
                $imgAtual['error'] = $this->files['error'][$i];
                $imgAtual['size'] = $this->files['size'][$i];

                $dimensao = $this->getDimensao('900', $imgAtual, 'w');
                $nw = $dimensao['largura'];
                $nh = $dimensao['altura'];

                if (!$this->files['error'][$i] && $this->files['size'][$i] < $max_file_size)
                {
                    $ext = strtolower(pathinfo($this->files['name'][$i], PATHINFO_EXTENSION));

                    if (in_array($ext, $valid_exts))
                    {
                        $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $ext));
                        $path = $dir . $newName;
                        $size = getimagesize($this->files['tmp_name'][$i]);

                        $x = (int)$_POST['x1'];
                        $y = (int)$_POST['y1'];
                        $w = (int)$_POST['w'] ? $_POST['w'] : $size[0];
                        $h = (int)$_POST['h'] ? $_POST['h'] : $size[1];

                        $data = file_get_contents($this->files['tmp_name'][$i]);
                        $vImg = imagecreatefromstring($data);
                        $dstImg = imagecreatetruecolor($nw, $nh);

                        $this->setTransparency($vImg, $dstImg, $ext);
                        imagecopyresampled($dstImg, $vImg, 0, 0, $x, $y, $nw, $nh, $w, $h);
                        imagejpeg($dstImg, $path, 100);
                        imagedestroy($dstImg);

                        $nome = $newName;
                        $local = $dir . $newName;

                        $dados[] = array("nomeImg" => $newName, "caminhoImgTemp" => $local);
                    }
                }
            }

            return $dados;
        }
    }

    public function update($tabela, $arquivo, $dir = '', array $campos, $where, $bucket, $nomeAntigo)
    {
        $this->files = $arquivo;
        $valid_exts = array('jpeg', 'jpg', 'png', 'gif');
        $max_file_size = 1000 * 4096;
        $nw = 220; # with
        $nh = 227; # height

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            if (isset($this->files))
            {
                if (!$this->files['error'] && $this->files['size'] < $max_file_size)
                {
                    $ext = strtolower(pathinfo($this->files['name'], PATHINFO_EXTENSION));

                    if (in_array($ext, $valid_exts))
                    {
                        $newName = substr(md5(uniqid(rand(), true)), 3, 6) . '.' . end(explode('.', $ext));
                        $path = $dir . $newName;
                        $size = getimagesize($this->files['tmp_name']);

                        $x = (int)$_POST['x1'];
                        $y = (int)$_POST['y1'];
                        $w = (int)$_POST['w'] ? $_POST['w'] : $size[0];
                        $h = (int)$_POST['h'] ? $_POST['h'] : $size[1];

                        $data = file_get_contents($this->files['tmp_name']);
                        $vImg = imagecreatefromstring($data);
                        $dstImg = imagecreatetruecolor($nw, $nh);

                        imagecopyresampled($dstImg, $vImg, 0, 0, 0, 0, $x, $y, $nw, $nh, $w, $h);
                        imagejpeg($dstImg, $path);
                        imagedestroy($dstImg);

                        $db = new Model;
                        $NomeImg = array("imagem" => $newName);
                        $db->update($tabela, array_merge($campos, $NomeImg), $where);

                        $nome = $pastaBucket . '/' . $newName;
                        $local = $dir . $newName;

                        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

                        $aws = new apiAws();
                        $aws->upload($local, $newName, 'portal.producao/imgaplicativo', 'publico');
                        //metodo de apagar o arquivo
                        $aws->delete($nomeAntigo, 'portal.producao/imgaplicativo');

                        $arquivoTemporario = $dir . $newName;
                        unlink($arquivoTemporario);
                    }
                    else
                    {
                        $db = new Model;
                        $NomeImg = array();
                        $db->update($tabela, array_merge($campos, $NomeImg), $where);
                        //echo 'problema desconhecido!';
                    }
                }
                else
                {
                    $db = new Model;
                    $NomeImg = array();
                    $db->update($tabela, array_merge($campos, $NomeImg), $where);
                    //echo 'file is too small or large';
                }
            }
            else
            {
                $db = new Model;
                $NomeImg = array();
                $db->update($tabela, array_merge($campos, $NomeImg), $where);
                //echo 'file not set';
            }
        }
        else
        {
            $db = new Model;
            $NomeImg = array();
            $db->update($tabela, array_merge($campos, $NomeImg), $where);
            //echo 'bad request!';
        }
    }


    public function crop($codigoFuncionarioH, $nomeImgH, $extenH, $bucketH, $imgAntiga)
    {
        $codigoFuncionario = $codigoFuncionarioH;
        $nomeImg = $nomeImgH;

        $string = substr($_POST["imageSource"], 0, 22);
        $resString = end(explode('/', $string));
        $res = explode(';', $resString);
        $extbase64 = $res[0];

        $imgBase64 = $_POST["imageSource"];
        $imgBase64 = str_replace('data:image/' . $extenH . ';base64,', '', $imgBase64);
        $imgBase64 = str_replace(' ', '+', $imgBase64);
        $data = base64_decode($imgBase64);

        $inforImg = getimagesize("data://text/plain;base64," . base64_encode($data));


        $viewPortW = $_POST["viewPortW"];
        $viewPortH = $_POST["viewPortH"];
        $pWidth = $_POST["imageW"];
        $pHeight = $_POST["imageH"];
        $ext = $extbase64;
        $function = $this->returnCorrectFunction($ext);

        $image = $function($_POST["imageSource"]);
        $width = imagesx($image);
        $height = imagesy($image);

        $image_p = imagecreatetruecolor($pWidth, $pHeight);
        $this->setTransparency($image, $image_p, $ext);
        imagecopyresampled($image_p, $image, 0, 0, 0, 0, $pWidth, $pHeight, $width, $height);
        imagedestroy($image);
        $widthR = imagesx($image_p);
        $hegihtR = imagesy($image_p);

        $selectorX = $_POST["selectorX"];
        $selectorY = $_POST["selectorY"];

        if ($_POST["imageRotate"])
        {
            $angle = 360 - $_POST["imageRotate"];
            $image_p = imagerotate($image_p, $angle, 0);

            $pWidth = imagesx($image_p);
            $pHeight = imagesy($image_p);

            $diffW = abs($pWidth - $widthR) / 2;
            $diffH = abs($pHeight - $hegihtR) / 2;

            $_POST["imageX"] = ($pWidth > $widthR ? $_POST["imageX"] - $diffW : $_POST["imageX"] + $diffW);
            $_POST["imageY"] = ($pHeight > $hegihtR ? $_POST["imageY"] - $diffH : $_POST["imageY"] + $diffH);
        }


        $dst_x = $src_x = $dst_y = $src_y = 0;

        if ($_POST["imageX"] > 0)
        {
            $dst_x = abs($_POST["imageX"]);
        }
        else
        {
            $src_x = abs($_POST["imageX"]);
        }
        if ($_POST["imageY"] > 0)
        {
            $dst_y = abs($_POST["imageY"]);
        }
        else
        {
            $src_y = abs($_POST["imageY"]);
        }


        $viewport = imagecreatetruecolor($_POST["viewPortW"], $_POST["viewPortH"]);
        $this->setTransparency($image_p, $viewport, $ext);

        imagecopy($viewport, $image_p, $dst_x, $dst_y, $src_x, $src_y, $pWidth, $pHeight);
        imagedestroy($image_p);


        $selector = imagecreatetruecolor($_POST["selectorW"], $_POST["selectorH"]);
        $this->setTransparency($viewport, $selector, $ext);
        imagecopy($selector, $viewport, 0, 0, $selectorX, $selectorY, $_POST["viewPortW"], $_POST["viewPortH"]);

        $file = DIR_APLICACAO . "/uploads/img/temp/" . $nomeImg;
        $this->parseImage($ext, $selector, $file);
        imagedestroy($viewport);

        require(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');

        $aws = new apiAws();
        $aws->upload($file, $nomeImg, $bucketH, 'publico');

        if (isset($imgAntiga))
        {
            $aws->delete($imgAntiga, $bucketH);
        }

        unlink($file);
    }

    //* Funções Crop

    public function determineImageScale($sourceWidth, $sourceHeight, $targetWidth, $targetHeight)
    {
        $scalex = $targetWidth / $sourceWidth;
        $scaley = $targetHeight / $sourceHeight;
        return min($scalex, $scaley);
    }

    public function returnCorrectFunction($ext)
    {
        $function = "";
        switch ($ext)
        {
            case "png":
                $function = "imagecreatefrompng";
                break;
            case "jpeg":
                $function = "imagecreatefromjpeg";
                break;
            case "jpg":
                $function = "imagecreatefromjpeg";
                break;
            case "gif":
                $function = "imagecreatefromgif";
                break;
        }
        return $function;
    }

    public function parseImage($ext, $img, $file = null)
    {
        switch ($ext)
        {
            case "png":
                imagepng($img, ($file != null ? $file : ''));
                break;
            case "jpeg":
                imagejpeg($img, ($file ? $file : ''), 90);
                break;
            case "jpg":
                imagejpeg($img, ($file ? $file : ''), 90);
                break;
            case "gif":
                imagegif($img, ($file ? $file : ''));
                break;
        }
    }

    public function setTransparency($imgSrc, $imgDest, $ext)
    {
        if ($ext == "png" || $ext == "gif")
        {
            $trnprt_indx = imagecolortransparent($imgSrc);
            // If we have a specific transparent color
            if ($trnprt_indx >= 0)
            {
                // Get the original image's transparent color's RGB values
                $trnprt_color = imagecolorsforindex($imgSrc, $trnprt_indx);
                // Allocate the same color in the new image resource
                $trnprt_indx = imagecolorallocate($imgDest, $trnprt_color['red'], $trnprt_color['green'], $trnprt_color['blue']);
                // Completely fill the background of the new image with allocated color.
                imagefill($imgDest, 0, 0, $trnprt_indx);
                // Set the background color for new image to transparent
                imagecolortransparent($imgDest, $trnprt_indx);
            }
            // Always make a transparent background color for PNGs that don't have one allocated already
            elseif ($ext == "png")
            {
                // Turn off transparency blending (temporarily)
                imagealphablending($imgDest, true);
                // Create a new transparent color for image
                $color = imagecolorallocatealpha($imgDest, 255, 255, 255, 0);
                // Completely fill the background of the new image with allocated color.
                imagefill($imgDest, 0, 0, $color);
                // Restore transparency blending
                imagesavealpha($imgDest, true);
            }
        }
    }


    public function delete($arquivo, $dir = '')
    {
        $arquivoGrande = $dir . $arquivo;
        unlink($arquivoGrande);
    }
}
