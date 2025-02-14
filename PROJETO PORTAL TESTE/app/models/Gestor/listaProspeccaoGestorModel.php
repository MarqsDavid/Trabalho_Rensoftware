<?php

class listaProspeccaoGestorModel extends Model
{
    public $_tabela = "listaProspeccaoParceiro";

    public function getListas($where)
    {
        return $this->readPaginate(
            null,
            [
                'listaProspeccaoParceiro.*' => '',

                '(select count(i.codigo) total from itemListaProspeccaoParceiro i where i.codigoListaProspeccao = listaProspeccaoParceiro.codigo) totalRegistos' => '',

                'tipoEntidade.codigo tipoEntidadeCodigo' => '',
                'tipoEntidade.nome tipoEntidadeNome' => '',
            ],
            $tabela,
            ' inner join tipoEntidade on tipoEntidade.codigo = listaProspeccaoParceiro.tipoEntidade ',
            $where,
            null,
            " listaProspeccaoParceiro.codigo ",
            15
        );
    }

    public function getLista($where)
    {
        return $this->read(
            null,
            [
                'listaProspeccaoParceiro.*' => '',

                'tipoEntidade.codigo tipoEntidadeCodigo' => '',
                'tipoEntidade.nome tipoEntidadeNome' => '',
            ],
            $tabela,
            ' inner join tipoEntidade on tipoEntidade.codigo = listaProspeccaoParceiro.tipoEntidade ',
            $where,
            null,
            null,
            1
        );
    }

    public function gravar($dados)
    {
        $vNomeLista = $this->getLista(" listaProspeccaoParceiro.nome = '{$dados['nome']}' and listaProspeccaoParceiro.statusCadastro = '1' ");

        if (is_array($vNomeLista) && !empty($vNomeLista))
        {
            return ['status' => 'false', 'msg' => 'Existe uma lista com o nome informado.',];
        }

        $dados['codigo'] = ($this->codigoMax($this->_tabela) + 1);
        $v = $this->insert(null, $dados);

        if ($v)
        {
            return ['status' => 'true', 'msg' => 'Registro gravado com sucesso.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar gravar registro.',];
    }

    public function atualizar($dados)
    {
        $codigoLista = $dados['codigo'];
        unset($dados['codigo']);

        $where = " listaProspeccaoParceiro.codigo = {$codigoLista} ";

        $vNomeLista = $this->getLista(" listaProspeccaoParceiro.nome = '{$dados['nome']}' and listaProspeccaoParceiro.statusCadastro = '1' and listaProspeccaoParceiro.codigo != '{$codigoLista}' ");

        if (is_array($vNomeLista) && !empty($vNomeLista))
        {
            return ['status' => 'false', 'msg' => 'Existe uma lista com o nome informado.',];
        }

        $vStatusLista = $this->getLista(" listaProspeccaoParceiro.codigo = '{$codigoLista}' ")[0];

        try
        {
            if ($vStatusLista['tipoEntidade'] == $dados['tipoEntidade'])
            {
                $v = $this->update(null, $dados, $where);
            }
            else
            {
                $v = $this->update(null, $dados, $where);
                $itens = new itemListaProspeccaoGestorModel();
                $val = $itens->atualizaBaseadoNaLista(['codigoTipoEntidade' => $dados['tipoEntidade'],], $codigoLista);
            }

            if ($v)
            {
                return ['status' => 'true', 'msg' => 'Registro editado com sucesso.',];
            }
        }
        catch (PDOException $e)
        {
            return ['status' => 'false', 'msg' => 'Falha ao tentar inserir registro na base de dados, fale com a administração do sistema.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar atualizar registro.',];
    }

    public function deletar($codigo)
    {
        try
        {
            $v = $this->update(null, ['statusCadastro' => '2',], " codigo = {$codigo} ");

            $itens = new itemListaProspeccaoGestorModel();
            $val = $itens->atualizaBaseadoNaLista(['statusCadastro' => '2'], $codigo);

            if ($v && $val)
            {
                return ['status' => 'true', 'msg' => 'Registro editado com sucesso.',];
            }
        }
        catch (PDOException $e)
        {
            return ['status' => 'false', 'msg' => 'Falha ao tentar excluir lista de prospecção, tente novamente.',];
        }

        return ['status' => 'false', 'msg' => 'Falha ao tentar atualizar registro.',];
    }
}
