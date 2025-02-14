<?php

ini_set("memory_limit", -1);

require(DIR_APLICACAO . "/system/lib/email/phpmailer/class.phpmailer.php");
require(DIR_APLICACAO . "/system/lib/email/phpmailer/class.smtp.php");
require(DIR_APLICACAO . "/system/lib/email/phpmailer/class.pop3.php");

class EmailHelper
{
    public $destinatariosH, $destinatariosHCopiaOculta, $usuarioH, $senhaH, $nomeDestinatarioH, $nomeRemetenteH, $remetenteH, $assuntoH, $mensagemH, $resultado;
    private $anexoRemotos = [];

    public function setDestinatarios($val)
    {
        $this->destinatariosH = $val;
        return $this;
    }

    public function setDestinatariosCopiaOculta($val)
    {
        $this->destinatariosHCopiaOculta = $val;
        return $this;
    }

    public function setUsuarioEnvio($val)
    {
        $this->usuarioH = $val;
        return $this;
    }

    public function setSenha($val)
    {
        $this->senhaH = $val;
        return $this;
    }

    public function setNomeDestinatario($val)
    {
        $this->destinatariosH = $val;
        return $this;
    }

    public function setNomeRemetente($val)
    {
        $this->nomeRemetenteH = $val;
        return $this;
    }

    public function setRemetente($val)
    {
        $this->remetenteH = $val;
        return $this;
    }

    public function setAssunto($val)
    {
        $this->assuntoH = $val;
        return $this;
    }

    public function setMensagem($val)
    {
        $this->mensagemH = $val;
        return $this;
    }

    public function setAnexo($val)
    {
        foreach ($val as $anexosEmail)
        {
            // $file = file_get_contents($anexosEmail);
            $arquivo = pathinfo($anexosEmail);

            array_push($this->anexoRemotos, [
                "nome" => "{$arquivo['filename']}.{$arquivo['extension']}",
                "arquivo" => $anexosEmail
            ]);

            // faz uma matriz de bytes
            // $string_array = str_split($file);

            // foreach ($string_array as $key => $valu)
            // {
            // 	//convert as strings em inteiros
            // 	$byteArr[$key] = ord($valu);
            // }

            // $anexoArquivo = json_encode($byteArr);
            // $arrayAnexoPronto[] = array(
            // 	"name"         =>  $arquivo['basename'],
            // 	"content"      =>  $byteArr,
            // 	"contentType"  =>  "application/" . $arquivo['extension']
            // );
        }

        // $this->anexoH = $arrayAnexoPronto;

        return $this;
    }

    public function setResultado($val)
    {
        $this->resultado = $val;
        return $this;
    }

    public function getResultado()
    {
        return $this->resultado;
    }

    //funcao de enviar o email
    public function enviar()
    {
        return $this->enviarSmtp();

        // $url_send = model::configuracao()['urlApi']['email'];
        // $token = model::configuracao()['autenticaApiEmail']['token_app'];
        // $parametros = array(
        // 	"from"        => $this->remetenteH,
        // 	"to"          => $this->destinatariosH,
        // 	"subject"     => $this->assuntoH,
        // 	"htmlBody"    => $this->mensagemH,
        // 	"textBody"    => "",
        // 	"attachments" => $this->anexoH
        // );

        // $data = json_encode($parametros);
        // $ch = curl_init($url_send);

        // curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt(
        // 	$ch,
        // 	CURLOPT_HTTPHEADER,
        // 	array(
        // 		"Content-Type: application/json",
        // 		"Content-Length: " . strlen($data),
        // 		"token_app:" . $token
        // 	)
        // );

        // return curl_exec($ch);
    }

    public function enviarSmtp()
    {
        try
        {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->SMTPDebug = 0;
            $mail->Host = "email-smtp.us-west-2.amazonaws.com";
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            $mail->SMTPAuth = true;
            $mail->Username = "AKIARA2WQF4GIUWFOHDC";
            $mail->Password = "BJnZWg7wgekbPGXH06qdWyS8Gq/oBrjKFubJv+YxCzMS";
            $mail->isHTML(true);

            $listEmail = is_array($this->destinatariosH) ? $this->destinatariosH : [$this->destinatariosH];
            $listEmailErros = [];
            $listEmailCopy = is_array($this->destinatariosHCopiaOculta) ? $this->destinatariosHCopiaOculta : [$this->destinatariosHCopiaOculta];

            foreach ($listEmail as $value)
            {
                // $res = $this->buscarEmail( $value );
                $res = false;
                if ($res != true)
                {
                    $mail->addAddress($value);
                }
                else
                {
                    $listEmailErros[] = $value;
                }
            }

            foreach ($listEmailCopy as $valueC)
            {
                // $res = $this->buscarEmail( $valueC );
                $res = false;
                if ($valueC != null && $res != true)
                {
                    $mail->addBCC($valueC);
                }
                else
                {
                    $listEmailErros[] = $valueC;
                }
            }

            set_time_limit(0);

            $mail->setFrom($this->remetenteH);
            $mail->Subject = $this->assuntoH;
            $mail->Body = $this->mensagemH;
            $mail->CharSet = 'UTF-8';

            if (!empty($this->anexoRemotos))
            {
                foreach ($this->anexoRemotos as $anexo)
                {
                    $arquivoAnexo = file_get_contents($anexo["arquivo"]);
                    $mail->AddStringAttachment($arquivoAnexo, $anexo["nome"]);
                }
            }
            $mail->send();

            return true;

            // if( count($listEmailErros) > 0 )
            // {
            // 	foreach ( $listEmailErros as $mailError ) {
            // 		$this->addEmail([
            // 			"email"  => $mailError,
            // 			"origem" => "",
            // 		]);
            // 	}
            // }

            return true;

        }
        catch (Exception $e)
        {
            return false;
        }
    }

    private function buscarEmail($email = "")
    {
        $_ = null;
        $model = new Model();
        $res = [];

        if ($email != "")
        {
            $res = $model->read(
                $_, $_, "erroEnvioEmailInvalido", $_, "email = '{$email}'"
            );

            if (count($res) > 0)
            {
                return true;
            }
            return false;
        }
        else
        {
            return false;
        }
    }

    private function addEmail($dados = [])
    {
        $_ = null;
        $model = new Model();

        if (count($dados) > 0)
        {
            $model->insert("erroEnvioEmailInvalido", $dados);
            return false;
        }
        else
        {
            return false;
        }
    }
}
