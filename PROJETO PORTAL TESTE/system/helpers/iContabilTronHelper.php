<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class iContabilTronHelper
{
    public $nomeArquivo;
    public $conversao;
    public $retorno = ['status' => true, 'msg' => 'Arquivo pronto para download'];
    public $codigoEmpresa;
    public $codigoEstabelecimento;
    public $valorTotal;
    public $periodoInicialArquivos;
    public $periodoFinalArquivos;
    public $cnpjEmpresa;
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

    public function gerar($idArquivoPeriodo, $cnpjEmpresa, $dataInicial, $dataFinal, $configuracaoCliente)
    {

        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 40, 'msg' => 'Aguarde...']));

        $this->codigoEmpresa = $configuracaoCliente[0]['codigo_cliente_sistema_contabil'];
        $this->codigoEstabelecimento = $configuracaoCliente[0]['codigo_estabelecimento_sistema_contabil'];
        $this->periodoInicialArquivos = $dataInicial;
        $this->periodoFinalArquivos = $dataFinal;
        $this->cnpjEmpresa = $cnpjEmpresa;

        $iContabil = new iContabilModel();
        $recebimentos = $iContabil->listaRecebimentos($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $pagamentos = $iContabil->listaPagamentos($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);

        $planoDeContas = $iContabil->listaPlanoContas($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);

        $this->setCabecalho();
        $this->setRecebimento($recebimentos);
        $this->setRodape();

        //$this->setPlanoConta($planoDeContas); // gera o plano de contas do cliente

        $this->controllerPrincipal->paraProgresso();

        return $this->retorno;
    }

    private function setCabecalho()
    {
        $texto = '<?xml version="1.0" encoding="ISO-8859-1"?>';
        $texto .= "\r\n" . '<MOVIMENTACAO>'; //Compreende o arquivo de lançamentos por inteiro
        $this->escreveTxt($texto);
    }

    private function setRecebimento($dados)
    {

        foreach ($dados as $chave => $item)
        {

            $texto = '<LANCAMENTO>'; //identificação do lançamento
            $texto .= "\r\n" . '<CODEMP>' . $this->codigoEmpresa . '</CODEMP>'; //código da empresa
            $texto .= "\r\n" . '<DTALAN>' . $this->conversao->ConvDate($item['DataFato']) . '</DTALAN>'; //data do lançamento. formato DD/MM/AAAA
            $texto .= "\r\n" . '<DOCLAN>' . $item['idLancamento'] . '</DOCLAN>'; //Número/Nome do documento do lançado
            $texto .= "\r\n" . '<CODHIS>' . $item['CodigoHistorico'] . '</CODHIS>'; //Código do histórico do lançamento. Deve existir no cadastro de histórico da empresa.
            $texto .= "\r\n" . '<NATLAN>' . $item['DebitoCredito'] . '</NATLAN>'; //Natureza do lançamento. Deve ser (C)rédito ou (D)ébito.
            $texto .= "\r\n" . '<VLRLAN>' . $item['Valor'] . '</VLRLAN>'; //Valor do lançamento
            $texto .= "\r\n" . '<CODLOT>' . $item['idLancamento'] . '</CODLOT>'; //Código do lote.
            $texto .= "\r\n" . '<CONLAN>N</CONLAN>'; //Lançamento conciliado. Deve ser (C)onciliado ou (N)ão conciliado.
            $texto .= "\r\n" . '<COMLAN>' . $item['Historico'] . '</COMLAN>'; //Complemento do lançamento. Deve ser informado quando o histórico exigir complemento.
            $texto .= "\r\n" . '<GRPSEQLAN>' . $item['idLancamento'] . '</GRPSEQLAN>'; //Grupo de sequência do lançamento. Deve ser 0 (zero) para lançamentos partida simples e um número diferente de 0 (zero) e igual para todos os lançamentos de cada partida múltipla.
            $texto .= "\r\n" . '<CODNORCNT>' . $item['codigoPlanoContaSistemaContabil3'] . '</CODNORCNT>'; //Código normal da conta. Deverá existir no plano de contas da empresa. Pode ser analítica ou
            //sintética. Se for sintética, é obrigatório possuir o sistema de Escrita Fiscal Tron, a
            //empresa da tag “CODEMP” estar integrada (Escrita integrada com a Contabilidade), existir um
            //registro na opção Relação Contabilidade X Escrita compatível entre o CNPJ/CPF e a Conta e ter
            //a tag “CNPJ” e “DESCCLIFORN” preenchida .
            $texto .= "\r\n" . '<VLRLOT>' . $item['Valor'] . '</VLRLOT>'; //Valor do lote.
            $texto .= "\r\n" . '<CNPJ></CNPJ>'; //Informar o CNPJ ou CPF do cliente ou fornecedor quando o código normal (CODNORCNT) for de nível N Sintético
            $texto .= "\r\n" . '<DESCCLIFORN></DESCCLIFORN>'; //Deve informar a descrição do cliente ou fornecedor do CNPJ ou CPF.
            $texto .= "\r\n" . '<INDTITULO>R</INDTITULO>'; //Indicador do tipo de título a ser contabilizado. Informar (P) para Contas a Pagar e - (R) para Contas a Receber.

            $texto .= "\r\n" . '<CENTROS>'; //abre centros
            $texto .= "\r\n" . '<CENTRO>'; //abre centros
            $texto .= "\r\n" . '<CODNIV></CODNIV>'; //Nível de centro de negócios
            $texto .= "\r\n" . '<CODCENNEG></CODCENNEG>'; //Código do centro de negócios
            $texto .= "\r\n" . '<VLRLAN></VLRLAN>'; //Valor do lançamento no centro de negócios
            $texto .= "\r\n" . '</CENTRO>'; //fecha centros
            $texto .= "\r\n" . '</CENTROS>'; //fecha centros

            $texto .= "\r\n" . '</LANCAMENTO>'; //fecha lancamento

            $this->escreveTxt("\r\n" . $texto);
        }

    }

    private function setPlanoConta($dados)
    {

        $texto = '<PLANO>'; //Compreende o arquivo do plano de contas por inteiro

        foreach ($dados as $chave => $item)
        {

            $texto .= "\r\n" . '<CONTA>'; //Abre identificação da conta
            $texto .= "\r\n" . '<CODNORCNT>' . $item['id3'] . '</CODNORCNT>'; //Código normal da conta
            $texto .= "\r\n" . '<DSCCNT>' . $item['DescricaoOriginal3'] . '</DSCCNT>'; //Descrição da conta
            $texto .= "\r\n" . '<BALPATCNT>N</BALPATCNT>'; //Conta presente no balanço patrimonial. Deve ser (S)im ou (N)ão.
            $texto .= "\r\n" . '<CNTRESCNT>N</CNTRESCNT>'; //Conta de resultado. Deve ser (S)im ou (N)ão.
            $texto .= "\r\n" . '<NATCNT>' . $item['DebitoCredito3'] . '</NATCNT>'; //Natureza da conta. Deve ser (C)redora ou (D)evedora.
            $texto .= "\r\n" . '<TIPCNT>N</TIPCNT>'; //Tipo da Conta. Deve ser (N)ormal ou (I)nversa.
            $texto .= "\r\n" . '<CNTCXA>N</CNTCXA>'; //Conta caixa. Deve ser (S)im ou (N)ão.
            $texto .= "\r\n" . '<REFCNT></REFCNT>'; //Referência da conta.
            $texto .= "\r\n" . '<DSCALTCNT></DSCALTCNT>'; //Descrição alternativa da conta.
            $texto .= "\r\n" . '<CNTDFC>N</CNTDFC>'; //Conta DFC. Deve ser (S)im ou (N)ão.
            $texto .= "\r\n" . '<CODREDCNT></CODREDCNT>'; //Código reduzido da conta (informar somente em casos específicos)
            $texto .= "\r\n" . '</CONTA>'; //Fecha identificação da conta

        }

        $texto .= "\r\n" . '</PLANO>'; //fecha plano

        $this->escreveTxt("\r\n" . $texto);

    }

    private function setRodape()
    {
        $texto = '</MOVIMENTACAO>';
        $this->escreveTxt("\r\n" . $texto);
    }

    private function escreveTxt($conteudo)
    {

        $fp = fopen($this->nomeArquivo, 'a');
        fwrite($fp, utf8_encode($conteudo));
        fclose($fp);
    }

}