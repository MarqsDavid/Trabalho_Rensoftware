<?php

class videosGestorModel extends Model
{
    public $_tabela = "videosTreinamento";

    public function cadastro(array $dados)
    {
        $info = [
            'url_video' => $dados['url_video'],
            'url_imagem' => $dados['url_imagem'],
            'tipo_aplicativo' => 0,
            'descricao' => $dados['descricao'],
            'data_cadastro' => date('Y-m-d H:i:s'),
            'data_alteracao' => date('Y-m-d H:i:s'),
            'codigo_usuario' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        $ret = $this->insert(null, $info);

        if ($ret)
        {
            return ['status' => true, 'msg' => 'Registro cadastrado com sucesso.'];
        }

        return ['status' => false, 'msg' => 'Falhar ao cadastrar o registro.'];
    }

    public function atualizar(array $dados)
    {
        $info = [
            'url_video' => $dados['url_video'],
            'url_imagem' => $dados['url_imagem'],
            'tipo_aplicativo' => 0,
            'descricao' => $dados['descricao'],
            'data_alteracao' => date('Y-m-d H:i:s'),
            'codigo_usuario' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        $ret = $this->update(null, $info, " codigo = {$dados['codigo']} ");

        if ($ret)
        {
            return ['status' => true, 'msg' => 'Registro alterado com sucesso.'];
        }

        return ['status' => false, 'msg' => 'Falhar ao alterar o registro.'];
    }

    public function deletar($codigo)
    {
        $info = [
            'status' => 2,
            'data_alteracao' => date('Y-m-d H:i:s'),
            'codigo_usuario' => $_SESSION['dataEntidade'][0]['codigoFuncionario'],
        ];

        $ret = $this->update(null, $info, " codigo = {$codigo} ");

        if ($ret)
        {
            return ['status' => true, 'msg' => 'Registro deletado com sucesso.'];
        }

        return ['status' => false, 'msg' => 'Falhar ao deletar o registro.'];
    }

    public function codigoNovoRegistro()
    {
        return $this->codigoMax('videosTreinamento');
    }

    public function consulta($where, $join = '', $colunas = null)
    {
        if (!is_null($colunas))
        {
            $cols = $colunas;
        }
        else
        {
            $cols = [
                '*' => '',
            ];
        }

        return $this->read(
            null,
            $cols,
            null,
            $join,
            $where,
            null,
            ' videosTreinamento.data_alteracao ',
            null
        );
    }
}
