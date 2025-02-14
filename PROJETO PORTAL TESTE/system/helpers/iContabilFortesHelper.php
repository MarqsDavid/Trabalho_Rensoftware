<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class iContabilFortesHelper
{
    public $nomeArquivo;
    public $conversao;
    public $retorno = ['status' => true, 'msg' => 'Arquivo pronto para download'];
    public $codigoEmpresa;
    public $codigoEstabelecimento;
    public $valorTotal;
    public $periodoInicialArquivos;
    public $periodoFinalArquivos;
    public $controllerPrincipal;

    function __construct()
    {
        $this->conversao = new conversaoHelper();
        $this->controllerPrincipal = new Controller();
    }

    public function setNomeArquivo($nomeArquivo)
    {
        $this->nomeArquivo = $nomeArquivo;
    }

    public function setRegistroHeader(
        $idRegistroHeader,
        $versaoLayout,
        $nomeSistemaDestino,
        $nomeSistemaOrigem,
        $codigoEmpresaNoSistemaDestino,
        $codigoEstabelecimentoNoSistemaDestino,
        $dataInicioLancamentos,
        $dataFinalLancamentos,
        $comentarios)
    {
        $texto = $idRegistroHeader . $versaoLayout;
        $texto .= str_pad(substr($nomeSistemaDestino, 0, 10), 10); //nome do sistema de destino
        $texto .= str_pad(substr($nomeSistemaOrigem, 0, 10), 10); //nome do sistema de origem dos arquivos
        $texto .= str_pad(substr($codigoEmpresaNoSistemaDestino, 0, 4), 4, '0', STR_PAD_LEFT); //codigo da empresa no cadastro do sistema fortes
        $texto .= str_pad(substr($this->conversao->soNumero($dataInicioLancamentos), 0, 8), 8, '0', STR_PAD_LEFT); // data de inicio dos lancamentos
        $texto .= str_pad(substr($this->conversao->soNumero($dataFinalLancamentos), 0, 8), 8, '0', STR_PAD_LEFT); // data final dos lancamentos
        $texto .= str_pad(substr($comentarios, 0, 40), 40); //comentarios do arquivo

        $this->escreveTxt($texto);

        $this->codigoEmpresa = str_pad(substr($codigoEmpresaNoSistemaDestino, 0, 4), 4, '0', STR_PAD_LEFT);
        $this->codigoEstabelecimento = str_pad(substr($codigoEstabelecimentoNoSistemaDestino, 0, 4), 4, '0', STR_PAD_LEFT);

        $this->periodoInicialArquivos = $dataInicioLancamentos;
        $this->periodoFinalArquivos = $dataFinalLancamentos;
    }

    public function gerar($idArquivoPeriodo, $cnpjEmpresa)
    {

        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 40, 'msg' => 'Aguarde...']));

        $iContabil = new iContabilModel();
        $recebimentos = $iContabil->listaRecebimentos($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $pagamentos = $iContabil->listaPagamentos($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $historico = $iContabil->listaHistorico($idArquivoPeriodo, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $centroDeCusto = $iContabil->listaCentroCusto($idArquivoPeriodo, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $planoDeContas = $iContabil->listaPlanoContas($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);

        $this->setRegistroDoHistorico($historico);
        $this->setRegistroDoCentroResultado($centroDeCusto);
        $this->setRegistroDoPlanoContas($planoDeContas);
        $this->setRegistroDosLancamentos($recebimentos);
        $this->setRegistroDosLancamentos($pagamentos);

        $this->setRegistroTrailer();

        $this->controllerPrincipal->paraProgresso();
        return $this->retorno;
    }

    private function setRegistroDoHistorico($dados)
    {

        foreach ($dados as $chave => $item)
        {
            $texto = substr('1', 0, 1); //registro de dados
            $texto .= substr('0010', 0, 4); //identificador do registro
            $texto .= str_pad(substr($item['CodigoHistorico'], 0, 10), 10); //codigo do historico
            $texto .= str_pad(substr(($item['Historico'] != '') ? $item['Historico'] : "Não informado", 0, 40), 40); //descricao do historico
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setRegistroDoCentroResultado($dados)
    {

        foreach ($dados as $chave => $item)
        {
            $texto = substr('1', 0, 1); //registro de dados
            $texto .= substr('0020', 0, 4); //identificador do registro 0020
            $texto .= str_pad(substr(str_pad($item['CodigoCentroCusto'], 3, '0', STR_PAD_LEFT), 0, 15), 15); //Código do Centro de Resultados
            $texto .= str_pad(substr($item['DescricaoCentroDeCustos'], 0, 40), 40); //Descrição do Centro de Resultados
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setRegistroDoPlanoContas($dados)
    {

        $texto = substr('1', 0, 1); //registro de dados
        $texto .= substr('0030', 0, 4); //identificador do registro 0030
        $texto .= str_pad(substr('8', 0, 15), 15); //Número extenso da conta
        $texto .= str_pad(substr('Pagamentos gerais', 0, 60), 60); //Descrição da conta
        $texto .= str_pad(substr('0', 0, 10), 10); //Código reduzido da conta
        $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
        $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
        $texto .= str_pad('D', 1); //Natureza do saldo da conta (D,C ou N)
        $texto .= str_pad($this->codigoEstabelecimento, 4); //Estabelecimento padrão
        $texto .= str_pad('   ', 15); //Centro de resultados padrão
        $texto .= str_pad('S', 1); //Analitica (S ou N)
        $this->escreveTxt("\r\n" . $texto);

        $texto = substr('1', 0, 1); //registro de dados
        $texto .= substr('0030', 0, 4); //identificador do registro 0030
        $texto .= str_pad(substr('9', 0, 15), 15); //Número extenso da conta
        $texto .= str_pad(substr('Recebimentos gerais', 0, 60), 60); //Descrição da conta
        $texto .= str_pad(substr('0', 0, 10), 10); //Código reduzido da conta
        $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
        $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
        $texto .= str_pad('C', 1); //Natureza do saldo da conta (D,C ou N)
        $texto .= str_pad($this->codigoEstabelecimento, 4); //Estabelecimento padrão
        $texto .= str_pad('   ', 15); //Centro de resultados padrão
        $texto .= str_pad('S', 1); //Analitica (S ou N)
        $this->escreveTxt("\r\n" . $texto);

        $codigosPai = array_unique(array_column($dados, 'CodigoOriginal1'));
        foreach ($codigosPai as $chave => $item)
        {

            if ($dados[$chave]['codigoPlanoContaSistemaContabil1'] == '')
            {
                $this->retorno = ['status' => false, 'msg' => 'Não foi possível gerar o arquivo. Existem configurações pendentes no plano de contas.'];
            }

            $texto = substr('1', 0, 1); //registro de dados
            $texto .= substr('0030', 0, 4); //identificador do registro 0030
            $texto .= str_pad(substr($dados[$chave]['codigoPlanoContaSistemaContabil1'], 0, 15), 15); //Número extenso da conta
            $texto .= str_pad(substr($dados[$chave]['DescricaoOriginal1'], 0, 60), 60); //Descrição da conta
            $texto .= str_pad(substr($dados[$chave]['codigoPlanoContaSistemaContabil1'], 0, 10), 10); //Código reduzido da conta
            $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
            $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
            $texto .= str_pad($dados[$chave]['DebitoCredito1'], 1); //Natureza do saldo da conta (D,C ou N)
            $texto .= str_pad($this->codigoEstabelecimento, 4); //Estabelecimento padrão
            $texto .= str_pad('   ', 15); //Centro de resultados padrão
            $texto .= str_pad('S', 1); //Analitica (S ou N)
            $this->escreveTxt("\r\n" . $texto);

            //escreve nivel 2
            $temp2[] = null;
            foreach ($dados as $chaveNivel2 => $valorNivel2)
            {

                if ($valorNivel2['codigoPai2'] == $dados[$chave]['CodigoOriginal1'] && !in_array($valorNivel2['CodigoOriginal2'], $temp2))
                {

                    if ($valorNivel2['codigoPlanoContaSistemaContabil2'] == '')
                    {
                        $this->retorno = ['status' => false, 'msg' => 'Não foi possível gerar o arquivo. Existem configurações pendentes no plano de contas.'];
                    }

                    $texto = substr('1', 0, 1); //registro de dados
                    $texto .= substr('0030', 0, 4); //identificador do registro 0030
                    $texto .= str_pad(substr($valorNivel2['codigoPlanoContaSistemaContabil2'], 0, 15), 15); //Número extenso da conta
                    $texto .= str_pad(substr($valorNivel2['DescricaoOriginal2'], 0, 60), 60); //Descrição da conta
                    $texto .= str_pad(substr($valorNivel2['codigoPlanoContaSistemaContabil2'], 0, 10), 10); //Código reduzido da conta
                    $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
                    $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
                    $texto .= str_pad('N', 1); //Natureza do saldo da conta (D,C ou N)
                    $texto .= str_pad($this->codigoEstabelecimento, 4); //Estabelecimento padrão
                    $texto .= str_pad('   ', 15); //Centro de resultados padrão
                    $texto .= str_pad('S', 1); //Analitica (S ou N)
                    $this->escreveTxt("\r\n" . $texto);

                    $temp2[] = $valorNivel2['CodigoOriginal2'];

                    //escreve nivel 3
                    foreach ($dados as $chaveNivel3 => $valorNivel3)
                    {
                        if ($valorNivel3['codigoPai3'] == $valorNivel2['CodigoOriginal2'])
                        {

                            if ($valorNivel3['codigoPlanoContaSistemaContabil3'] == '')
                            {
                                $this->retorno = ['status' => false, 'msg' => 'Não foi possível gerar o arquivo. Existem configurações pendentes no plano de contas.'];
                            }

                            $texto = substr('1', 0, 1); //registro de dados
                            $texto .= substr('0030', 0, 4); //identificador do registro 0030
                            $texto .= str_pad(substr($valorNivel3['codigoPlanoContaSistemaContabil3'], 0, 15), 15); //Número extenso da conta
                            $texto .= str_pad(substr($valorNivel3['DescricaoOriginal3'], 0, 60), 60); //Descrição da conta
                            $texto .= str_pad(substr($valorNivel3['codigoPlanoContaSistemaContabil3'], 0, 10), 10); //Código reduzido da conta
                            $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
                            $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
                            $texto .= str_pad($valorNivel3['DebitoCredito3'], 1); //Natureza do saldo da conta (D,C ou N)
                            $texto .= str_pad($this->codigoEstabelecimento, 4); //Estabelecimento padrão
                            $texto .= str_pad('   ', 15); //Centro de resultados padrão
                            $texto .= str_pad('S', 1); //Analitica (S ou N)
                            $this->escreveTxt("\r\n" . $texto);
                        }
                    }
                }

            }

        }

    }

    private function setRegistroDosLancamentos($dados)
    {
        //versao de teste so suporta importar no maximo 50 registros de cada vez. Na versao produção tem q remover o contador e a condição
        $i = 0;

        foreach ($dados as $chave => $item)
        {

            if ($i <= 20)
            {
                $texto = substr('1', 0, 1); //registro de dados
                $texto .= substr('0040', 0, 4); //identificador do registro 0040
                $texto .= str_pad(substr($this->conversao->soNumero($item['DataFato']), 0, 8), 8); //Data do fato contabil
                $texto .= str_pad(substr($chave, 0, 10), 10); //Seqüencial do lançamento na data
                $texto .= str_pad(substr(count($dados), 0, 10), 10); //Número de arquivo
                $texto .= str_pad(substr($item['arquivo_id'], 0, 10), 10); //Número do lote
                $texto .= str_pad(substr($item['Valor'], 0, 15), 15, ' ', STR_PAD_LEFT); //Valor total movimentado
                $texto .= str_pad($item['CodigoHistorico'], 10); //codigo do historico
                $texto .= str_pad(substr(($item['Historico'] != '') ? $item['Historico'] : "Não informado", 0, 40), 40); //complemento do historico
                $this->escreveTxt("\r\n" . $texto);

                $this->valorTotal[] = $item['Valor'];

                $centroResultado = str_pad($item['CodigoCentroCusto'], 3, '0', STR_PAD_LEFT);

                if ($item['DebitoCredito'] == 'D')
                {
                    $contaDebito = $item['codigoPlanoContaSistemaContabil3'];
                    $contaCredito = '9';
                }
                else
                {
                    $contaDebito = '8';
                    $contaCredito = $item['codigoPlanoContaSistemaContabil3'];
                }
                $this->setRegistroDosComplementaresDoLancamento('C', '', $contaCredito, $this->codigoEstabelecimento, $centroResultado, $item['CodigoHistorico'], $item['Historico'], $item['Valor'], 'Lancamento' . $chave);
                $this->setRegistroDosComplementaresDoLancamento('D', '', $contaDebito, $this->codigoEstabelecimento, $centroResultado, $item['CodigoHistorico'], $item['Historico'], $item['Valor'], 'Lancamento' . $chave);
            }

            $i++;
        }

    }

    private function setRegistroDosComplementaresDoLancamento(
        $creditoDebito,
        $sequencial,
        $numeroConta,
        $estabelecimento,
        $centroResultados,
        $codigoHistorico,
        $complementoHistorico,
        $valor,
        $numeroDoDocumento
    )
    {
        $texto = substr('1', 0, 1); //registro de dados
        $texto .= substr('0050', 0, 4); //identificador do registro 0050
        $texto .= str_pad(substr($creditoDebito, 0, 1), 1); //Credito ou débito (C ou D)
        $texto .= str_pad(substr($sequencial, 0, 10), 10); //Seqüencial
        $texto .= str_pad(substr($numeroConta, 0, 15), 15); //Número da Conta
        $texto .= str_pad(substr($estabelecimento, 0, 4), 4); //Estabelecimento
        $texto .= str_pad(substr($centroResultados, 0, 15), 15); //centro de resultados
        $texto .= str_pad(substr($codigoHistorico, 0, 10), 10); //Código do Histórico
        $texto .= str_pad(substr($complementoHistorico, 0, 40), 40); //complemento do historico
        $texto .= str_pad(substr($valor, 0, 15), 15, ' ', STR_PAD_LEFT); //Valor absoluto movimentado na conta
        $texto .= str_pad(substr($numeroDoDocumento, 0, 20), 20); //Número do Documento
        $this->escreveTxt("\r\n" . $texto);
    }

    private function setRegistroTrailer()
    {

        $total = array_sum($this->valorTotal);
        $total = number_format($total, 2, ".", "");

        $numeroLinhas = 0;

        $fp = fopen($this->nomeArquivo, 'r');
        while (!feof($fp))
        {
            if ($linha = fgets($fp))
            {
                //soma as linhas
                $numeroLinhas++;
            }
        }
        fclose($fp);
        //adiciona a ultima linhas do rodape a variavel que tem o total de linhas
        $numeroLinhas++;

        $texto = substr('9', 0, 1); //Identificação do registro trailer (rodapé)
        $texto .= str_pad(substr($numeroLinhas, 0, 10), 10, '0', STR_PAD_LEFT); //Quantidade de linhas no arquivo (inclusive esta)
        $texto .= str_pad(substr($total, 0, 15), 15, ' ', STR_PAD_LEFT); //Valor total dos lançamentos
        $this->escreveTxt("\r\n" . $texto);
    }

    private function escreveTxt($conteudo)
    {

        $fp = fopen($this->nomeArquivo, 'a');
        fwrite($fp, utf8_encode($conteudo));
        fclose($fp);
    }

}