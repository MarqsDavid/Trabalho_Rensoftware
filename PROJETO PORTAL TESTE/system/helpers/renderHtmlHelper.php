<?php

class renderHtmlHelper extends Controller
{

    public function render($template, $dados = null)
    {

        ob_start();

        if (is_array($dados) && count($dados > 0))
        {
            extract($dados, EXTR_PREFIX_ALL, 'view');
        }

        $File = VIEWS . $template . '.html';
        if (!file_exists($File))
        {
            die("View não existe.");
        }

        require($File);

        $var = ob_get_contents();
        ob_end_clean();

        return $var;
    }

}