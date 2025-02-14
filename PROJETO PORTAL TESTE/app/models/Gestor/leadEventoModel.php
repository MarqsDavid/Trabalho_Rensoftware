<?php

class leadEventoModel extends Model
{
    public $_tabela = "LeadsClientesEventos";
    public $msgRetorno = null;

    public function salvar($dados)
    {
        self::validaIsecaoIEArray($dados);

        try {
            $this->insert(NULL, $dados);
            return true;
        } catch (PDOException $e) {
            $this->retornaCodigoDeErroBanco($e->errorInfo[1]);
            $this->msgRetorno = "Falha ao gravar registro.<br>" . $this->retornoCodigoErroBanco;
            return false;
        }
    }

    public static function validaIsecaoIEArray(array &$dados)
    {
        $dados["Isento"] = empty($dados["Isento"]) ? "0" : "1";
        $dados["IE"] = $dados["Isento"] == "0" ? $dados["IE"] : "";
    }

    public function criarAmbienteEasyRen(array $dados)
    {
        try {
            $conversor = new conversaoHelper();
            $clienteDB = $this->recuperarPeloCodigo($dados['codigo']);
            $bancoDeDadosCLiente = model::configuracao()['configBancosEasyRen']['bancoPadraoDemoLeadEvento'];
            
            if (empty($clienteDB)) {
                return false;
            }
            
            $cliente = $clienteDB[0];
            $cnpj = $conversor->soNumero($cliente['Cnpj']);

            $clinteExistentePortal = 1; // 1 = Cliente não existe, 2 = Cliente existe e está ativo, 3 = Cliente existe e está inativo
            $clintePortal = $this->consultaRegistroDeClientePortalPeloCpnj($cnpj);

            if ($clintePortal) {
                $clinteExistentePortal = ($clintePortal["ativo"] == 1 && $clintePortal["status"] == 1) ? 2 : 3;
            }

            $senha = $cliente['NomeFantasia'][0] . $cnpj;
            $email = $cliente['EmailFinanceiro'];
            $dadosApiEasyren = [
                'Nome' => $cliente['NomeFantasia'],
                'Razao' => $cliente['RazaoSocial'],
                'PFJ' => 'J',
                'CPF' => $cnpj,
                'Telefone' => ($cliente['TelefoneFixo'] != '' ? $cliente['TelefoneFixo'] : '(00) 0000-0000'),
                'Logradouro' => ($cliente['Logradouro'] != '' ? $cliente['Logradouro'] : 'Não informado'),
                'Numero' => ($cliente['Numero'] != '' ? $cliente['Numero'] : 'S/N'),
                'IDClienteGestorWeb' => $cliente['ID'],
                'CEP' => ($cliente['Cep'] != '' ? $cliente['Cep'] : '99.999-999'),
                'Email' => $email,
                'CRT' => '1',
                'LojaMatriz' => 'S',
                'SenhaAcesso' => $senha,
                "DescricaoCidade" => $cliente['nomeCidade'],
                "SiglaUF" => $cliente['siglaUf'],
                "clienteContador" => 0,
                "ConexaoBanco" => $bancoDeDadosCLiente,
                "NaoValidaFinanceiro" => "1",
                "chaveUrlApi" => "easyrenApp2",
                "situacaoClienteExistente" => $clinteExistentePortal
            ];
            $campoVazio = null;

            foreach ($dadosApiEasyren as $key => $value) {
                if (empty($value) && $key !== "clienteContador") {
                    $campoVazio[] = $key;
                }
            }

            if (!empty($campoVazio)) {
                $this->msgRetorno = "Falha ao criar loja.<br/>Campos vazios: " . implode(", ", $campoVazio);
                return false;
            }

            $contasReceber = new contasReceberGestorModel();
            $resultado = $contasReceber->cadastrarNovaLojaEasyren($dadosApiEasyren);
            $this->msgRetorno =  $contasReceber->msgRetornoApiEasyren;

            if ($resultado) {
                $dadosAtualizacao = [
                    "EmailInicialEasyren" => $email,
                    "SenhaInicialEasyren" => $senha,	
                    "RetornoApiCadastroEasyren" => $contasReceber->msgRetornoApiEasyren
                ];
                $this->update(null, $dadosAtualizacao, "ID = {$cliente['ID']}");
            }
            
            return $resultado;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function importarEmpresas()
    {
        $conversor = new conversaoHelper();
        $leadEventoGestorEventoModel = new leadEventoGestorEventoModel();
        $listaEmpresas = $leadEventoGestorEventoModel->pegaEmpresasNaoImportadas();
        $resultado = [];

        foreach ($listaEmpresas as $empresa) {
            $dados = $empresa;
            unset($dados["ID"], $dados["Sequencia"], $dados["ImportadoGestor"]);

            if (!empty($dados['Cnpj'])) {
                $cliente = $this->recuperarPeloCnpj($conversor->soNumero($dados['Cnpj']), $dados["NomeEvento"]);
                if (!empty($cliente)) continue;
            }
            
            if ($this->salvar($dados)) $resultado[] = $leadEventoGestorEventoModel->updateEmpresaImportada(["ImportadoGestor" => "s"], $empresa["ID"]);
        }

        return $resultado;
    }

    private function recuperarPeloCodigo($codigo)
    {
        $where = "ID = {$codigo}";
        $join = "
            LEFT JOIN cidade ON cidade.codigo = LeadsClientesEventos.IDCidade
            LEFT JOIN uf ON uf.codigo = cidade.codigo_uf
        ";
        $columns = [
            "LeadsClientesEventos.*" => "",
            "cidade.nome as nomeCidade" => "",
            "uf.sigla as siglaUf" => ""
        ];
        return $this->read(null, $columns, $this->_tabela, $join, $where, null, null, 1);
    }

    private function recuperarPeloCnpj($cnpj, $nomeEvento = null)
    {
        $where = "LIMPA_CPF_CNPJ(LeadsClientesEventos.Cnpj) = '{$cnpj}'";
        if ($nomeEvento) $where .= " AND LeadsClientesEventos.NomeEvento = '{$nomeEvento}'";

        $join = "
            LEFT JOIN cidade ON cidade.codigo = LeadsClientesEventos.IDCidade
            LEFT JOIN uf ON uf.codigo = cidade.codigo_uf
        ";
        $columns = [
            "LeadsClientesEventos.*" => "",
            "cidade.nome as nomeCidade" => "",
            "uf.sigla as siglaUf" => ""
        ];
        return $this->read(null, $columns, $this->_tabela, $join, $where, null, null, 1);
    }

    private function consultaRegistroDeClientePortalPeloCpnj($cnpj)
    {
        $where = "LIMPA_CPF_CNPJ(cnpjCpf) = '{$cnpj}'";

        $clietneModel = new clientesModel();
        $cliente = $clietneModel->read(null, null, null, null, $where, null, null, 1);

        return ($cliente) ? $cliente : null;
    }
}
