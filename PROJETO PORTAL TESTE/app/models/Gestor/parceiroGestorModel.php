<?php

class parceiroGestorModel extends Model
{
    public $_tabela = "parceiro";

    public function getParceiros($where)
    {
        return $this->readPaginate(
            $top = null,
            [
                'parceiro.codigo' => '',
                'parceiro.nome' => '',
                'parceiro.cnpjCpf' => '',
                'parceiro.email' => '',
                'parceiro.fone' => '',
                'parceiro.status' => '',
            ],
            $tabela,
            null,
            $where . " and parceiro.codigo > 0 ",
            null,
            null,
            15
        );
    }

    public function getParceiro($where)
    {
        return $this->read(
            null,
            [
                'parceiro.*' => '',

                'funcionario.codigo funcionarioCodigo' => '',
                'usuario.codigo usuarioCodigo' => '',
                'usuario.email usuarioEmail' => '',
                'usuario.senha usuarioSenha' => '',

                'funcionario.codigo funcionarioCodigo' => '',

                'cidade.codigo cidadeCodigo' => '',
                'cidade.nome cidadeNome' => '',

                'uf.codigo ufCodigo' => '',
                'uf.nome ufNome' => '',
            ],
            $tabela,
            "
                left join funcionario on funcionario.codigo_parceiro = parceiro.codigo
                left join usuario on usuario.email = parceiro.email 
                inner join cidade on cidade.codigo = parceiro.codCidade
                inner join uf on uf.codigo = cidade.codigo_uf
            ",
            $where . " and parceiro.codigo > 0 ",
            ' limit 1 ',
            $orderby,
            $limit
        );
    }

    public function inserir($dados)
    {
        return $this->insert($tabela, $dados);
    }
}
