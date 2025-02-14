<?php

//ini_set('display_startup_errors', 1); ini_set('display_errors', 1); error_reporting(1);

class gerarBoletoSceGestorModel extends Model
{
    public $_tabela = "titulos";
    public $titulos = [];
    public $msgRetorno = 'Boletos gerados com sucesso!';
    public $retorno = false;

    public function gerarBoletosPeriodo($mesGeracao, $anoGeracao)
    {
        $this->consultarTituloSemBoleto($mesGeracao, $anoGeracao);

        $this->solicitaEmissaoBoleto();

        return $this->retorno;
    }

    public function gerarUnicoBoleto($codigoTitulo)
    {
        $this->consultarTituloSemBoletoPorCodigo($codigoTitulo);
        $this->solicitaEmissaoBoleto();

        return $this->retorno;
    }

    private function consultarTituloSemBoleto($mesGeracao, $anoGeracao)
    {
        $where = "month(titulos.data_vencimento) = {$mesGeracao} and year(titulos.data_vencimento) = $anoGeracao and (titulos.tem_boleto is null || titulos.tem_boleto != 1) and pagamento <= 0 and titulos.Origem = 'A'";

        $colunas = [
            "titulos.codigo codigoTitulo" => "",
            "titulos.valor" => "",
            "titulos.data_vencimento" => "",
            "cliente.codigo codigoCliente" => "",
            "cliente.nome" => "",
            "cliente.razao" => "",
            "cliente.endereco" => "",
            "cliente.cep" => "",
            "cliente.cnpjCpf" => "",
            "cliente.bairro" => "",
            "cliente.numeroEndereco" => "",
            "cliente.codigo_contaBancaria" => "",
            "cidade.nome cidadeNome" => "",
            "uf.sigla siglaEstado" => ""
        ];

        $join = "inner join cliente on cliente.codigo = titulos.codigo_cliente
        inner join cidade on cidade.codigo = cliente.cidade_codigo
        inner join uf on uf.codigo = cidade.codigo_uf";

        $this->titulos = $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, null);
    }

    private function consultarTituloSemBoletoPorCodigo($codigoTitulo)
    {
        $where = "titulos.codigo = {$codigoTitulo}";

        $colunas = [
            "titulos.codigo codigoTitulo" => "",
            "titulos.valor" => "",
            "titulos.data_vencimento" => "",
            "cliente.codigo codigoCliente" => "",
            "cliente.nome" => "",
            "cliente.razao" => "",
            "cliente.endereco" => "",
            "cliente.cep" => "",
            "cliente.cnpjCpf" => "",
            "cliente.bairro" => "",
            "cliente.numeroEndereco" => "",
            "cliente.codigo_contaBancaria" => "",
            "cidade.nome cidadeNome" => "",
            "uf.sigla siglaEstado" => ""
        ];

        $join = "inner join cliente on cliente.codigo = titulos.codigo_cliente
        inner join cidade on cidade.codigo = cliente.cidade_codigo
        inner join uf on uf.codigo = cidade.codigo_uf";

        $this->titulos = $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, null);
    }

    private function solicitaEmissaoBoleto()
    {
        if (count($this->titulos) < 1) {
            $this->msgRetorno = 'Não encontramos títulos sem boleto!';
            return $this->retorno = false;
        }

        $boletoSceGestor = new boletosceGestorModel();
        $boletoSceGestor->atualizarContaBancariaClienteSce();

        foreach ($this->titulos as $titulo) {
            $arrayDadosBoleto = $this->montaArrayDadosBoleto($titulo);
            $dadosRetornoBoleto = $this->emitirBoleto($arrayDadosBoleto, $titulo["codigo_contaBancaria"]);
            $this->atualizarTitulo($dadosRetornoBoleto, $titulo);
            $this->atualizaDatetimeUltimaEmissao(date("Y-m-d H:i:s"));
        }
    }

    private function montaArrayDadosBoleto($dadosTitulo)
    {
        $DataVencimentoBoleto = date('d/m/Y', strtotime($dadosTitulo['data_vencimento']));
        $dadosBoleto = [
            "codigo_titulo" => $dadosTitulo["codigoTitulo"],
            "Valor" => number_format($dadosTitulo['valor'], 2, ',', '.'),
            "NomeCliente" => (($dadosTitulo['razao']) == '' ? $dadosTitulo['nome'] : $dadosTitulo['razao']),
            "LogradouroCliente" => conversaoHelper::removerStringInformacao($dadosTitulo['endereco'], " "),
            "CepCliente" => ($dadosTitulo['cep']) ? $dadosTitulo['cep'] : '99999999',
            "NumeroCpfcnpjCliente" => $dadosTitulo['cnpjCpf'],
            "BairroCliente" => $dadosTitulo['bairro'],
            "MunicipioCliente" => $dadosTitulo['cidadeNome'],
            "UfCliente" => $dadosTitulo['siglaEstado'],
            "NumeroLogradouroCliente" => ($dadosTitulo['numeroEndereco'] != "") ? $dadosTitulo['numeroEndereco'] : '1',
            "ComplementoLogradouroCliente" => "",
            "QuantidadeDiasVencimento" => 0,
            "MsgDemonstrativoPadrao" => "PAGAVEL SOMENTE NO DINHEIRO",
            "MsgInstrucaoPagamento" => "Pagável em qualquer agência bancaria.",
            "DataVencimento" => $DataVencimentoBoleto,
            "codigoCliente" => $dadosTitulo['codigoCliente'],
            "PercentualMulta" => "1,99",
            "PercentualJuros" => "0,085",
            "PrazoDiasProtesto" => "0",
        ];

        return $dadosBoleto;
    }

    private function emitirBoleto($dadosBoleto, $codigoConta)
    {
        if ($codigoConta == null || $codigoConta == "" || $codigoConta == 0) {
            $retornoApi['msgRetorno'] = "Conta bancária não configurada!";
        } else {
            $contaReceber = new contasReceberGestorModel();

            
            $retornoApi = $contaReceber->consumirApiBoletoEasyRen($dadosBoleto, $codigoConta);
        }

        return $retornoApi;
    }

    private function atualizarTitulo($dadosRetornoBoleto, $dadosTitulo)
    {


        $dadosAtualizaTitulos = [
            "boleto" => $dadosRetornoBoleto['urlBoleto'],
            "nosso_numero" => $dadosRetornoBoleto['nossoNumero'],
            "origem_geracao_boleto" => "Rensoftware",
            "plataforma" => "Rensoftware",
            "codigo_contaBancaria" => $dadosTitulo['codigo_contaBancaria']
        ];

        // echo json_encode($dadosRetornoBoleto);
        // exit;



        if ($dadosRetornoBoleto['status'] == 201) {
            $dadosAtualizaTitulos["tem_boleto"] = 1;
            $dadosAtualizaTitulos["msg_retorno_geracao_boleto"] = '';
            $this->retorno = true;
        }

        if ($dadosRetornoBoleto['msgRetorno'] != null && $dadosRetornoBoleto['msgRetorno'] != '' && !empty($dadosRetornoBoleto['msgRetorno'])) {
            $dadosAtualizaTitulos["msg_retorno_geracao_boleto"] = $dadosRetornoBoleto['msgRetorno'];
            $this->retorno = false;
        }

        $codigoTitulo = $dadosTitulo['codigoTitulo'];
        $modelAtualiza = new Model();
        $modelAtualiza->update('titulos', $dadosAtualizaTitulos, "codigo={$codigoTitulo}");
    }

    public function atualizaDatetimeUltimaEmissao($dateTime)
    {
        $model = new configuracaoGestorModel();
        $model->update(null, ["EmissaoUltimoBoletoSceIn" => $dateTime], "codigo = 1");
    }
}
