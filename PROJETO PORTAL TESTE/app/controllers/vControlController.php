<?php

class vControl extends Controller
{
    public function index_Action()
    {
        $email = $this->auth->userData('email');
        $codigo = $this->auth->userData('codigo');

        $usuario = new Model();
        $senhaUsuario = $usuario->read(null, 'senha', 'usuario', null, 'codigo =' . $codigo, null, null, '1');

        foreach ($senhaUsuario as $value)
        {
            $senha = $value['senha'];
        }

        $url = model::configuracao()['urlAppExterna']['vcontrol'];

        echo '<form action="' . $url . '" method="post" name="frm">
                  <input type="hidden" name="usuario.email" value=' . $email . '>
                  <input type="hidden" name="usuario.senha" value=' . $senha . '>
                  <script language="JavaScript"> document.frm.submit(); </script>
                </form>';

        //** Grava registro de logs **//
        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $email, $tipoAcao = 'LOGIN', $acao = 'ACESSOU O SISTEMA VCONTROL');
    }
}
