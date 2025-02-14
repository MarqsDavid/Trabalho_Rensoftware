<?php

class GestorSession
{
    private $tipo;
    /* */
    private $msg;
    /* */
    private $texto;
    /* */
    private $tempo;
    /* */
    private $redirect = "";
    /* */
    private $camposErros;
    /* */
    private $executarFuncJs = '';

    /*
    **
    */
    public function __construct()
    {
        if (!isset($_SESSION['_gestor']))
        {
            $_SESSION['_gestor'] = array();
        }
    }

    /*
    **
    */
    public function toastAlerta($msg = "", $texto = "", $tempo = 0)
    {
        if ($tempo == 0)
        {
            $this->flash("alerta", $texto);
        }

        return $this->toast('warning', $msg, $texto, $tempo);
    }

    /*
    **
    */
    public function toastSucesso($msg = "", $texto = "", $tempo = 0)
    {
        if ($tempo == 0)
        {
            $this->flash("sucesso", $texto);
        }

        return $this->toast('success', $msg, $texto, $tempo);
    }

    /*
    **
    */
    public function executarFuncJs($func = '', $param = [])
    {
        if ($func != '')
        {
            $this->executarFuncJs['execute'] = $func;
            $this->executarFuncJs['executeParam'] = $param;
        }
        return $this;
    }

    /*
    **
    */
    public function toastErro($msg = "", $texto = "", $tempo = 0)
    {
        if ($tempo == 0)
        {
            $this->flash("erro", $texto);
        }

        return $this->toast('error', $msg, $texto, $tempo);
    }

    /*
    **
    */
    public function redirect($redirect = null)
    {
        $this->redirect = $redirect;

        return $this;
    }

    /*
    **
    */
    public function camposErros($campos = [])
    {
        $this->camposErros = $campos;

        return $this;
    }

    /*
    **
    */
    private function toast($tipo, $msg, $texto, $tempo)
    {
        $this->tipo = $tipo;
        $this->msg = $msg;
        $this->texto = $texto;
        $this->tempo = $tempo;

        return $this;
    }

    /*
    **
    */
    public function toastShow()
    {
        return json_encode([
            "tipo" => $this->tipo,
            "msg" => $this->msg,
            "texto" => $this->texto,
            "tempo" => $this->tempo,
            "redirect" => $this->redirect,
            "camposErros" => $this->camposErros,
            "executarFuncJs" => $this->executarFuncJs,
        ], true);
    }

    /*
    **
    */
    public function flash($tipo, $dados)
    {
        $_SESSION['_gestor'][$tipo] = $dados;

        return $this;
    }

    public function location($redirect = null)
    {
        if ($redirect != null)
        {
            header("Location: " . $redirect);
            exit;
        }
        exit("Retorno inválido para esta URL");
    }

    /*
    **
    */
    public function has($tipo)
    {
        if (isset($_SESSION['_gestor'][$tipo]))
        {
            return true;
        }

        return false;
    }

    /*
    **
    */
    public function get($tipo)
    {
        if ($this->has($tipo))
        {
            return $_SESSION['_gestor'][$tipo];
        }

        return false;
    }

    /*
    **
    */
    public function destroy($tipo = null)
    {
        if (is_array($tipo))
        {
            foreach ($_SESSION['_gestor'] as $key => $value)
            {
                unset($_SESSION['_gestor'][$key]);
            }
        }
        else
        {
            unset($_SESSION['_gestor'][$tipo]);
        }
    }
}
