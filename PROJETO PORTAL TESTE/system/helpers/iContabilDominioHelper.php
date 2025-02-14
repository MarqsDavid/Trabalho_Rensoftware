<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class iContabilDominioHelper
{
    public $nomeArquivo;
    public $conversao;
    public $retorno = ['status' => true, 'msg' => 'Arquivo pronto para download'];
    public $codigoEmpresa;
    public $codigoEstabelecimento;
    public $valorTotal;
    public $periodoInicialArquivos;
    public $periodoFinalArquivos;
    public $tiposArquivosExporta;

    function __construct()
    {
        $this->conversao = new conversaoHelper();
        $this->controllerPrincipal = new Controller();
    }

    public function setTiposArquivos($tipos)
    {
        $this->tiposArquivosExporta = $tipos;
    }

    public function setNomeArquivo($nomeArquivo)
    {
        $this->nomeArquivo = $nomeArquivo;
    }

    public function gerar($idArquivoPeriodo, $cnpjEmpresa, $dataInicial, $dataFinal, $configuracaoCliente)
    {

        $this->codigoEstabelecimento = $configuracaoCliente[0]['codigo_estabelecimento_sistema_contabil'];
        $this->periodoInicialArquivos = $dataInicial;
        $this->periodoFinalArquivos = $dataFinal;

        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 40, 'msg' => 'Consultando informações...']));
        $iContabil = new iContabilModel();
        $listaCliente = $iContabil->listaParticipante($cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos, 1);
        $listaFornecedor = $iContabil->listaParticipante($cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos, 0);
        $planoDeContas = $iContabil->listaPlanoContas($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $historico = $iContabil->listaHistorico($idArquivoPeriodo, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $centroDeCusto = $iContabil->listaCentroCusto($idArquivoPeriodo, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $equipamentosEcf = $iContabil->listaEquipamentoEcf($cnpjEmpresa);
        $notaFiscalEntrada = $iContabil->listaNotaFiscal($cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos, 0);
        $notaFiscalSaida = $iContabil->listaNotaFiscal($cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos, 1);

        $reducaoZ = $iContabil->listaReducaoZ($cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);

        $pagamentosComNota = $iContabil->listaPagamentoComNota($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $recebimentosComNota = $iContabil->listaRecebimentosComNota($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $recebimentosCupomFiscal = $iContabil->listaRecebimentosCupomFiscal($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $lancamentosContabeis = $iContabil->listaLancamentosContabeis($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);

        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 80, 'msg' => 'Preparando arquivo...']));

        $this->setIdentificacaoEmpresa($cnpjEmpresa);
        $this->setCadastroCliente($listaCliente);
        $this->setCadastroFornecedor($listaFornecedor);
        $this->setContasContabeis($planoDeContas);
        $this->setHistoricosContabeis($historico);
        $this->setDepartamento();
        $this->setCentroDeCustos($centroDeCusto);
        $this->setEquipamentosEcf($equipamentosEcf);

        //verifica quais dados o cliente deseja exportar
        if (in_array('Nota fiscal de entrada', $this->tiposArquivosExporta))
        {
            $this->setNotasFiscaisEntrada($notaFiscalEntrada);
        }
        if (in_array('Nota fiscal de saída', $this->tiposArquivosExporta))
        {
            $this->setNotasFiscaisSaida($notaFiscalSaida);
        }
        if (in_array('Redução Z e cupom', $this->tiposArquivosExporta))
        {
            $this->setReducoesZ($reducaoZ);
        }
        if (in_array('Baixa parcela nota de entrada', $this->tiposArquivosExporta))
        {
            $this->setPagamentosNotasFiscaisEntrada($pagamentosComNota);
        }
        if (in_array('Baixa parcela nota de saída', $this->tiposArquivosExporta))
        {
            $this->setRecebimentosNotasFiscaisSaida($recebimentosComNota);
        }

        //$this->setLancamentosCuponsFiscais($recebimentosCupomFiscal);
        /*$this->setLancamentosEmLote($lancamentosContabeis);*/
        /*
        $recebimentos = $iContabil->listaRecebimentos($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);
        $pagamentos = $iContabil->listaPagamentos($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);


        $planoDeContas = $iContabil->listaPlanoContas($idArquivoPeriodo, $cnpjEmpresa, $this->periodoInicialArquivos, $this->periodoFinalArquivos);

        $this->setRegistroDoHistorico($historico);
        $this->setRegistroDoCentroResultado($centroDeCusto);
        $this->setRegistroDoPlanoContas($planoDeContas);

        $this->setRegistroDosLancamentos($recebimentos);
        $this->setRegistroDosLancamentos($pagamentos);

        $this->setRegistroTrailer();*/
        $this->controllerPrincipal->paraProgresso();
        return $this->retorno;
    }

    private function setIdentificacaoEmpresa($cnpjEmpresa)
    {
        $texto = "|0000"; //Fixo 0000 – Identificação do registro
        $texto .= '|' . $cnpjEmpresa . '|'; //CNPJ/CPF/ CEI da empresa. Informar apenas números.
        $this->escreveTxt($texto);
    }

    private function setCadastroCliente($dados)
    {
        foreach ($dados as $item)
        {
            $texto = "|0010"; //Fixo 0010 – Identificação do registro
            $texto .= '|' . (($item['CNPJ'] != '') ? $item['CNPJ'] : $item['CPF']); //Inscrição fornecedor. Se não tiver CNPJ informa o CPF
            $texto .= '|' . $item['NOME']; //Razão Social
            $texto .= '|' . $item['NOME']; //Apelido. Nome reduzido. Máximo de 10 caracteres.
            $texto .= '|' . $item['END']; //Endereço
            $texto .= '|' . $item['NUM']; //Numero do Endereço
            $texto .= '|' . $item['COMPL']; //Complemento
            $texto .= '|' . $item['BAIRRO']; //Bairro
            $texto .= '|' . $item['COD_MUN']; //Codigo do municipio. Informar o código do município: estadual, federal ou IBGE/RAIS.
            $texto .= '|' . $item['UF']; //Uf. Quando exterior, informar EX.
            $texto .= '|' . $item['COD_PAIS']; //Código do país. Informar apenas quando for exterior. Informar código de cadastro do países cfme Domínio Escrita Fiscal
            $texto .= '|'; //Cep
            $texto .= '|' . $item['IE']; //Inscrição estadual
            $texto .= '|'; //Inscricao municipal
            $texto .= '|'; //Inscrição suframa
            $texto .= '|'; //DDD
            $texto .= '|'; //Telefone
            $texto .= '|'; //FAX
            $texto .= '|'; //Data do cadastro
            $texto .= '|'; //Conta contabil
            $texto .= '|'; //Conta contabil do fornecedor. Informar a conta contábil como fornecedor, para quando ocorrer devolução de vendas.
            $texto .= '|N'; //Agropecuário. Informar S=Sim ou N=Não.
            $texto .= '|7'; //Natureza jurícia. Informar 1=Órgão Público Federal,
            //2=Órgão Público Estadual,
            //3=Órgão Público Municipal,
            //4=Empresa Pública Federal,
            //5=Empresa Pública Estadual,
            //6=Empresa Pública Municipal,
            //7=Empresa Privada ou
            //8=Sociedade Cooperativa
            $texto .= '|N'; //Regime de apuração. Informar N=Normal, M=Microempresa, E=Empresa de pequeno porte ou O=Outros
            $texto .= '|N'; //Contribuinte ICMS. Informar S=Sim ou N=Não.
            $texto .= '|'; //Alíquota do ICMS. Quando contribuinte do ICMS=Sim, informar a alíquota de ICMS aplicável ao cliente.
            $texto .= '|'; //Categoria do estabelecimento. Informar apenas se a empresa gera o informativo SCANC-CTB.
            //Informar ARM=Armazenador,
            //CNF=Consumidor Final, CPQ=Central Petroquímica,
            //DIS=Distribuidor, FOR=Formulador,
            //IMP=Importador, PRV=Posto Varejista, REF=Refinaria,
            //TRR=Transportador e Revendedor Retalhista,
            //USI=Usina ou VGL=Varejista de GLP.
            $texto .= '|';
            $texto .= '|';
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setCadastroFornecedor($dados)
    {
        foreach ($dados as $item)
        {
            $texto = "|0020"; //Fixo 0020 – Identificação do registro
            $texto .= '|' . (($item['CNPJ'] != '') ? $item['CNPJ'] : $item['CPF']); //Inscrição fornecedor. Se não tiver CNPJ informa o CPF
            $texto .= '|' . $item['NOME']; //Razão Social
            $texto .= '|' . $item['NOME']; //Apelido. Nome reduzido. Máximo de 10 caracteres.
            $texto .= '|' . $item['END']; //Endereço
            $texto .= '|' . $item['NUM']; //Numero do Endereço
            $texto .= '|' . $item['COMPL']; //Complemento
            $texto .= '|' . $item['BAIRRO']; //Bairro
            $texto .= '|' . $item['COD_MUN']; //Codigo do municipio. Informar o código do município: estadual, federal ou IBGE/RAIS.
            $texto .= '|' . $item['UF']; //Uf. Quando exterior, informar EX.
            $texto .= '|' . $item['COD_PAIS']; //Código do país. Informar apenas quando for exterior. Informar código de cadastro do países cfme Domínio Escrita Fiscal
            $texto .= '|'; //Cep
            $texto .= '|' . $item['IE']; //Inscrição estadual
            $texto .= '|'; //Inscricao municipal
            $texto .= '|'; //Inscrição suframa
            $texto .= '|'; //DDD
            $texto .= '|'; //Telefone
            $texto .= '|'; //FAX
            $texto .= '|'; //Data do cadastro
            $texto .= '|'; //Conta contabil
            $texto .= '|'; //Conta contabil do fornecedor. Informar a conta contábil como fornecedor, para quando ocorrer devolução de vendas.
            $texto .= '|N'; //Agropecuário. Informar S=Sim ou N=Não.
            $texto .= '|7'; //Natureza jurícia. Informar 1=Órgão Público Federal,
            //2=Órgão Público Estadual,
            //3=Órgão Público Municipal,
            //4=Empresa Pública Federal,
            //5=Empresa Pública Estadual,
            //6=Empresa Pública Municipal,
            //7=Empresa Privada ou
            //8=Sociedade Cooperativa
            $texto .= '|N'; //Regime de apuração. Informar N=Normal, M=Microempresa, E=Empresa de pequeno porte ou O=Outros
            $texto .= '|N'; //Contribuinte ICMS. Informar S=Sim ou N=Não.
            $texto .= '|'; //Alíquota do ICMS. Quando contribuinte do ICMS=Sim, informar a alíquota de ICMS aplicável ao cliente.
            $texto .= '|'; //Categoria do estabelecimento. Informar apenas se a empresa gera o informativo SCANC-CTB.
            //Informar ARM=Armazenador,
            //CNF=Consumidor Final, CPQ=Central Petroquímica,
            //DIS=Distribuidor, FOR=Formulador,
            //IMP=Importador, PRV=Posto Varejista, REF=Refinaria,
            //TRR=Transportador e Revendedor Retalhista,
            //USI=Usina ou VGL=Varejista de GLP.
            $texto .= '|'; //Inscrição Estadual ST
            $texto .= '|'; //Email
            $texto .= '|';
            $texto .= '|';
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setContasContabeis($dados)
    {

        $texto = "|0200"; //Fixo 0200 – Identificação do registro
        $texto .= '|888'; //codigo reduzido
        $texto .= '|8'; //classificação contabil
        $texto .= '|A'; //tipo se é analitica ou sintetica A ou S
        $texto .= '|Pagamentos gerais'; //descricao da conta
        $texto .= '|' . date('d/m/Y'); //data do cadastro
        $texto .= '|A'; //situação A=Ativa ou I=Inativa
        $texto .= '|'; //data inativação. Só informar se tiver inativa
        $texto .= '|'; //Código relacionamento DLPA
        $texto .= '|'; //Código relacionamento DOAR
        $texto .= '|'; //Código relacionamento DRE
        $texto .= '|';
        $texto .= '|';
        $this->escreveTxt("\r\n" . $texto);

        $texto = "|0200"; //Fixo 0200 – Identificação do registro
        $texto .= '|999'; //codigo reduzido
        $texto .= '|9'; //classificação contabil
        $texto .= '|A'; //tipo se é analitica ou sintetica A ou S
        $texto .= '|Recebimentos gerais'; //descricao da conta
        $texto .= '|' . date('d/m/Y'); //data do cadastro
        $texto .= '|A'; //situação A=Ativa ou I=Inativa
        $texto .= '|'; //data inativação. Só informar se tiver inativa
        $texto .= '|'; //Código relacionamento DLPA
        $texto .= '|'; //Código relacionamento DOAR
        $texto .= '|'; //Código relacionamento DRE
        $texto .= '|';
        $texto .= '|';
        $this->escreveTxt("\r\n" . $texto);

        $codigosPai = array_unique(array_column($dados, 'CodigoOriginal1'));
        foreach ($codigosPai as $chave => $item)
        {

            if ($dados[$chave]['codigoPlanoContaSistemaContabil1'] == '')
            {
                $this->retorno = ['status' => false, 'msg' => 'Não foi possível gerar o arquivo. Existem configurações pendentes no plano de contas.'];
            }

            $texto = "|0200"; //Fixo 0200 – Identificação do registro
            $texto .= '|' . $dados[$chave]['codigoPlanoContaSistemaContabil1']; //codigo reduzido
            $texto .= '|' . $dados[$chave]['codigoPlanoContaSistemaContabil1']; //classificação contabil
            $texto .= '|A'; //tipo se é analitica ou sintetica A ou S
            $texto .= '|' . $dados[$chave]['DescricaoOriginal1']; //descricao da conta
            $texto .= '|' . $this->conversao->ConvDate($dados[$chave]['DataCadastro1']); //data do cadastro
            $texto .= '|A'; //situação A=Ativa ou I=Inativa
            $texto .= '|'; //data inativação. Só informar se tiver inativa
            $texto .= '|'; //Código relacionamento DLPA
            $texto .= '|'; //Código relacionamento DOAR
            $texto .= '|'; //Código relacionamento DRE
            $texto .= '|';
            $texto .= '|';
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

                    $texto = "|0200"; //Fixo 0200 – Identificação do registro
                    $texto .= '|' . $valorNivel2['codigoPlanoContaSistemaContabil2']; //codigo reduzido
                    $texto .= '|' . $valorNivel2['codigoPlanoContaSistemaContabil2']; //classificação contabil
                    $texto .= '|A'; //tipo se é analitica ou sintetica A ou S
                    $texto .= '|' . $valorNivel2['DescricaoOriginal2']; //descricao da conta
                    $texto .= '|' . $this->conversao->ConvDate($valorNivel2['DataCadastro2']); //data do cadastro
                    $texto .= '|A'; //situação A=Ativa ou I=Inativa
                    $texto .= '|'; //data inativação. Só informar se tiver inativa
                    $texto .= '|'; //Código relacionamento DLPA
                    $texto .= '|'; //Código relacionamento DOAR
                    $texto .= '|'; //Código relacionamento DRE
                    $texto .= '|';
                    $texto .= '|';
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

                            $texto = "|0200"; //Fixo 0200 – Identificação do registro
                            $texto .= '|' . $valorNivel3['codigoPlanoContaSistemaContabil3']; //codigo reduzido
                            $texto .= '|' . $valorNivel3['codigoPlanoContaSistemaContabil3']; //classificação contabil
                            $texto .= '|A'; //tipo se é analitica ou sintetica A ou S
                            $texto .= '|' . $valorNivel3['DescricaoOriginal3']; //descricao da conta
                            $texto .= '|' . $this->conversao->ConvDate($valorNivel3['DataCadastro3']); //data do cadastro
                            $texto .= '|A'; //situação A=Ativa ou I=Inativa
                            $texto .= '|'; //data inativação. Só informar se tiver inativa
                            $texto .= '|'; //Código relacionamento DLPA
                            $texto .= '|'; //Código relacionamento DOAR
                            $texto .= '|'; //Código relacionamento DRE
                            $texto .= '|';
                            $texto .= '|';
                            $this->escreveTxt("\r\n" . $texto);
                        }
                    }
                }

            }

        }

    }

    private function setHistoricosContabeis($dados)
    {

        foreach ($dados as $item)
        {
            $texto = "|0220"; //Fixo 0220 – Identificação do registro
            $texto .= '|' . $item['CodigoHistorico']; //codigo do historico
            $texto .= '|' . $item['Historico'] . '|'; //descricao do historico
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setDepartamento()
    {

        $texto = "|0230"; //Fixo 0240 – Identificação do registro
        $texto .= '|1'; //codigo do centro de custo
        $texto .= '|Departamento Geral|'; //descricao do centro de custo
        $this->escreveTxt("\r\n" . $texto);
    }

    private function setCentroDeCustos($dados)
    {

        foreach ($dados as $item)
        {
            $texto = "|0240"; //Fixo 0240 – Identificação do registro
            $texto .= '|' . $item['CodigoCentroCusto']; //codigo do centro de custo
            $texto .= '|' . $item['DescricaoCentroDeCustos']; //descricao do centro de custo
            $texto .= '|1'; //Código do departamento
            $texto .= '|'; //Data cadastro
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setEquipamentosEcf($dados)
    {

        foreach ($dados as $item)
        {
            $texto = "|0300"; //Fixo 0300 – Identificação do registro
            $texto .= '|' . $item['ECF_FAB']; //Número de série do equipamento
            $texto .= '|' . $item['ECF_MOD']; //Descrição
            $texto .= '|3'; //Tipo
            $texto .= '|' . $item['ECF_MOD']; //Modelo
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setNotasFiscaisEntrada($dados)
    {

        $iContabil = new iContabilModel();
        foreach ($dados as $item)
        {

            $texto = "|1000"; //Fixo 1000 – Identificação do registro
            $texto .= '|36';//Código da Espécie da nota
            $texto .= '|' . (($item['CNPJ'] != '') ? $item['CNPJ'] : $item['CPF']); //Inscrição fornecedor. Se não tiver CNPJ informa o CPF
            $texto .= '|'; //Código de exclusão da DIEF
            $texto .= '|2'; //Código do acumulador
            $texto .= '|' . $item['CFOP']; //CFOP
            $texto .= '|'; //Segmento
            $texto .= '|' . $item['NUM_DOC']; //Número do documento
            $texto .= '|' . $item['SER']; //Série
            $texto .= '|'; //Numero do documento final
            $texto .= '|' . $this->conversao->ConvDate($item['DT_E_S']); //Data da entrada
            $texto .= '|' . $this->conversao->ConvDate($item['DT_DOC']); //Data emissão
            $texto .= '|' . str_replace('.', ',', $item['VL_DOC']); //Valor contábil
            $texto .= '|'; //Valor da exclusão da DIEF
            $texto .= '|'; //Observação
            $texto .= '|' . (($item['IND_FRT'] == 0) ? "C" : "F"); //Modalidade do frete. Qualquer dúvida olhar documentação do registro C100 no item "Indicador do tipo do frete"
            $texto .= '|' . (($item['IND_EMIT'] == 0) ? "P" : "T"); //Emitente da nota fiscal
            $texto .= '|'; //CFOP estendido/detalhamento
            $texto .= '|'; //Código da transferência de crédito
            $texto .= '|'; //Código do Recolhimento do ISS Retido
            $texto .= '|'; //Código do Recolhimento do IRRF
            $texto .= '|'; //Código da observação
            $texto .= '|'; //Data do visto notas de transf. Crédito ICMS
            $texto .= '|'; //Fato gerador da CRF
            $texto .= '|'; //Fato gerador da IRRF
            $texto .= '|' . str_replace('.', ',', $item['VL_FRT']); //Valor do frete
            $texto .= '|' . str_replace('.', ',', $item['VL_SEG']); //Valor do seguro
            $texto .= '|' . str_replace('.', ',', $item['VL_OUT_DA']); //Valor da despesas
            $texto .= '|' . str_replace('.', ',', $item['VL_PIS']); //Valor do PIS
            $texto .= '|'; //Código que Identifica o tipo de Antecipação Tributária
            $texto .= '|' . str_replace('.', ',', $item['VL_COFINS']); //Valor do COFINS
            $texto .= '|'; //Valor calculado referente a DARE da nota
            $texto .= '|'; //Alíquota do valor calculado referente a DARE da nota
            $texto .= '|' . $item['VL_BC_ICMS_ST']; //Valor da base de cálculo do ICMS ST
            $texto .= '|'; //Entradas cuja saídas é isenta
            $texto .= '|'; //Outras entradas isentas
            $texto .= '|'; //Valor transporte incluído na base
            $texto .= '|'; //Código de ressarcimento
            $texto .= '|' . str_replace('.', ',', $item['VL_MERC']); //Valor produtos
            $texto .= '|'; //Código do município
            $texto .= '|'; //. str_replace('.',',',$item['COD_MOD']); //Código do modelo do documento fiscal
            $texto .= '|' . $item['COD_SIT']; //Código da situação tributária
            $texto .= '|'; //Sub serie
            $texto .= '|' . str_replace('.', ',', $item['IE']); //Inscrição estadual do fornecedor
            $texto .= '|'; //Inscrição municipal do fornecedor
            $texto .= '|'; //Código da operação e prestação
            $texto .= '|'; //Valor a ser deduzido da receita tributável
            $texto .= '|'; //Competência
            $texto .= '|'; //Operação
            $texto .= '|'; //Número do parecer fiscal
            $texto .= '|'; //Data do parecer fiscal
            $texto .= '|'; //Número da declaração de Importação
            $texto .= '|N'; //Possui benefício fiscal
            $texto .= '|' . $item['CHV_NFE']; //Chave da nota fiscal eletrônica
            $texto .= '|'; //Código de recolhimento do FETHAB
            $texto .= '|'; //Responsável pelo recolhimento do FETHAB
            $texto .= '|'; //CFOP documento fiscal
            $texto .= '|'; //Tipo de CT-e
            $texto .= '|'; //CT-e referência
            $texto .= '|'; //Modalidade da importação
            $texto .= '|'; //Código da informação complementar
            $texto .= '|'; //Informação complementar
            $texto .= '|'; //Classe de consumo
            $texto .= '|'; //Tipo de ligação
            $texto .= '|'; //Grupo de tensão
            $texto .= '|'; //Tipo de assinante
            $texto .= '|'; //KWH consumido
            $texto .= '|'; //Valor fornecido / consumido de gás ou energia elétrica
            $texto .= '|'; //Valor cobrado de terceiros
            $texto .= '|'; //Tipo do documento de importação
            $texto .= '|'; //Número do Ato Concessório do regime Drawback
            $texto .= '|'; //Natureza do frete PIS/COFINS
            $texto .= '|'; //CST – PIS/COFINS
            $texto .= '|'; //Base do crédito PIS/COFINS
            $texto .= '|'; //Valor serviços / itens PIS/COFINS
            $texto .= '|'; //Base de cálculo PIS/COFINS
            $texto .= '|'; //Alíquota de PIS
            $texto .= '|'; //Alíquota de COFINS
            $texto .= '|'; //Chave de NFSe
            $texto .= '|'; //Número do processo ou ato concessório
            $texto .= '|'; //Origem do processo
            $texto .= '|'; //Data da escrituração
            $texto .= '|'; //CFPS
            $texto .= '|'; //Natureza da receita – PIS/COFINS
            $texto .= '|'; //CST IPI – Código da Situação Tributária do IPI
            $texto .= '|'; //Lançamentos de SCP
            $texto .= '|';
            $texto .= '|';
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);

            //lista parcelas da nota
            $listaParcelas = $iContabil->listaParcelasNotaFiscal($item['Codigo']);
            foreach ($listaParcelas as $parcela)
            {
                $texto = "|1500"; //Fixo 1500 – Identificação do registro
                $texto .= '|' . $this->conversao->ConvDate($parcela['DT_VCTO']);; //Vencimento
                $texto .= '|' . str_replace('.', ',', $parcela['VL_PARC']); //Valor
                $texto .= '|'; //Alíquota da CRF
                $texto .= '|'; //Valor da CRF
                $texto .= '|'; //Valor da IRRF
                $texto .= '|'; //Valor ISS Retido
                $texto .= '|'; //Valor INSS Retido
                $texto .= '|'; //Valor do FUNRURAL
                $texto .= '|'; //Valor do PIS Retido
                $texto .= '|'; //Valor do COFINS Retido
                $texto .= '|'; //Valor da CSOC Retido
                $texto .= '|'; //Valor do IRRF Pessoa Física
                $texto .= '|' . $parcela['NUM_TIT']; //Número do Título
                $this->escreveTxt("\r\n" . $texto);
            }
        }
    }

    private function setNotasFiscaisSaida($dados)
    {

        $iContabil = new iContabilModel();
        foreach ($dados as $item)
        {

            $texto = "|2000"; //Fixo 2000 – Identificação do registro
            $texto .= '|36';//Código da Espécie da nota
            $texto .= '|' . (($item['CNPJ'] != '') ? $item['CNPJ'] : $item['CPF']); //Inscrição cliente. Se não tiver CNPJ informa o CPF
            $texto .= '|2'; //Código do acumulador
            $texto .= '|' . $item['CFOP']; //CFOP
            $texto .= '|'; //Código de exclusão da DIEF
            $texto .= '|'; //Sigla do estado do cliente
            $texto .= '|'; //Segmento
            $texto .= '|' . $item['NUM_DOC']; //Número do documento
            $texto .= '|' . $item['SER']; //Série
            $texto .= '|'; //Numero do documento final
            $texto .= '|' . $this->conversao->ConvDate($item['DT_E_S']); //Data da saida
            $texto .= '|' . $this->conversao->ConvDate($item['DT_DOC']); //Data emissão
            $texto .= '|' . str_replace('.', ',', $item['VL_DOC']); //Valor contábil
            $texto .= '|'; //Valor da exclusão da DIEF
            $texto .= '|'; //Observação
            $texto .= '|'; //Codigo do Município
            $texto .= '|' . (($item['IND_FRT'] == 0) ? "C" : "F"); //Modalidade do frete. Qualquer dúvida olhar documentação do registro C100 no item "Indicador do tipo do frete"
            $texto .= '|'; //CFOP estendido/detalhamento. Apenas para o Estado de SE
            $texto .= '|'; //Código da transferência de crédito. Apenas para o Estado de RS
            $texto .= '|'; //Código da observação
            $texto .= '|'; //Data do visto notas de transf. Crédito ICMS
            $texto .= '|'; //Código da antecipação tributária
            $texto .= '|'; //Fato gerador da CRF
            $texto .= '|'; //Fato gerador da COSIRF
            $texto .= '|'; //Fato gerador da IRRFP
            $texto .= '|'; //Tipo de receita
            $texto .= '|' . str_replace('.', ',', $item['VL_FRT']); //Valor do frete
            $texto .= '|' . str_replace('.', ',', $item['VL_SEG']); //Valor do seguro
            $texto .= '|' . str_replace('.', ',', $item['VL_OUT_DA']); //Valor da despesas acessórias
            $texto .= '|' . str_replace('.', ',', $item['VL_MERC']); //Valor produtos
            $texto .= '|' . $item['VL_BC_ICMS_ST']; //Valor da base de cálculo do ICMS ST
            $texto .= '|'; //Outras Saídas. Apenas para o estado de MG
            $texto .= '|'; //Outras Isentas. Apenas para o estado de MG
            $texto .= '|'; //Saídas Isentas (Cupom Fiscal). Apenas para o estado de MG
            $texto .= '|'; //Saídas Isentas (NF MOd 02). Apenas para o estado de MG
            $texto .= '|'; //. str_replace('.',',',$item['COD_MOD']); //Código do modelo do documento fiscal
            $texto .= '|'; //Código fiscal da prestação de serviço
            $texto .= '|' . $item['COD_SIT']; //Código da situação tributária
            $texto .= '|'; //Sub serie
            $texto .= '|'; //Tipo do título
            $texto .= '|'; //Identificação do título
            $texto .= '|' . str_replace('.', ',', $item['IE']); //Inscrição estadual do cliente
            $texto .= '|'; //Inscrição municipal do cliente
            $texto .= '|' . $item['CHV_NFE']; //Chave da nota fiscal eletrônica. Informar apenas caracteres numéricos
            $texto .= '|'; //Código de recolhimento do FETHAB
            $texto .= '|'; //Responsável pelo recolhimento do FETHAB. Informar: E=Empresa/C=Cliente
            $texto .= '|'; //Tipo de CT-e
            $texto .= '|'; //CT-e referência
            $texto .= '|'; //Código da informação complementar
            $texto .= '|'; //Informações complementares
            $texto .= '|'; //CST – PIS/COFINS
            $texto .= '|'; //Natureza da receita
            $texto .= '|'; //Valor serviços/itens - PIS/COFINS
            $texto .= '|'; //Base de cálculo PIS/COFINS
            $texto .= '|'; //Alíquota de PIS
            $texto .= '|'; //Alíquota de COFINS
            $texto .= '|'; //Quantidade KWH
            $texto .= '|'; //CST IPI – Código da Situação Tributária do IPI
            $texto .= '|'; //Tipo de assinante
            $texto .= '|'; //Tipo de crédito acumulado. Apenas para o Estado de SP. Informar código da tabela - Enquadramento Legal - Crédito Acumulado.
            $texto .= '|'; //Lançamentos de SCP
            $texto .= '|'; //Período da prestação do serviço. Apenas para o estado de SP.
            $texto .= '|'; //Data inicial da prestação do serviço. Apenas para o estado de SP.
            $texto .= '|'; //Data final da prestação do serviço. Apenas para o estado de SP.
            $texto .= '|';
            $texto .= '|';
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);

            //lista parcelas da nota
            $listaParcelas = $iContabil->listaParcelasNotaFiscal($item['Codigo']);
            foreach ($listaParcelas as $parcela)
            {
                $texto = "|2500"; //Fixo 2500 – Identificação do registro
                $texto .= '|' . $this->conversao->ConvDate($parcela['DT_VCTO']);; //Vencimento
                $texto .= '|' . str_replace('.', ',', $parcela['VL_PARC']); //Valor
                $texto .= '|'; //Alíquota da CRF
                $texto .= '|'; //Valor da CRF
                $texto .= '|'; //Valor da IRRF
                $texto .= '|'; //Valor ISS Retido
                $texto .= '|'; //Valor INSS Retido
                $texto .= '|'; //Aliquota do PIS da COSIRF
                $texto .= '|'; //Valor do PIS da COSIRF
                $texto .= '|'; //Aliquota do COFINS da COSIRF
                $texto .= '|'; //Valor da COFINS da COSIRF
                $texto .= '|'; //Aliquota do CSLL da COSIRF
                $texto .= '|'; //Valor da CSLL da COSIRF
                $texto .= '|'; //Aliquota do IRPJ da COSIRF
                $texto .= '|'; //Valor da IRPJ da COSIRF
                $texto .= '|'; //Valor da IRRFP
                $texto .= '|'; //Valor do PIS Retido
                $texto .= '|'; //Valor do COFINS Retido
                $texto .= '|'; //Valor da CSOC Retido
                $texto .= '|'; //Valor do FUNRURAL
                $texto .= '|' . $parcela['NUM_TIT']; //Número do Título
                $texto .= '|';
                $this->escreveTxt("\r\n" . $texto);
            }
        }
    }

    private function setReducoesZ($dados)
    {

        $iContabil = new iContabilModel();
        foreach ($dados as $item)
        {

            $texto = "|4000"; //Fixo 4000 – Identificação do registro
            $texto .= '|' . $item['ECF_FAB'];//Número de série da máquina ECF
            $texto .= '|' . $item['CRO']; //Contador de reinício
            $texto .= '|' . $this->conversao->ConvDate($item['DT_DOC']);; //Data da redução Z
            $texto .= '|' . $item['CRZ']; //Contador redução Z
            $texto .= '|'; //COO - Contador de ordem de operação inicial
            $texto .= '|' . $item['NUM_COO_FIN']; //COO - Contador de ordem de operação final
            $texto .= '|'; //Quantidade de cupons cancelados
            $texto .= '|' . $item['ECF_CX']; //Número do caixa
            $texto .= '|'; //Número do mapa resumo
            $texto .= '|'; //Grande total anterior
            $texto .= '|' . str_replace('.', ',', $item['GT_FIN']); //Grande total atual
            $texto .= '|'; //Código da observação
            $texto .= '|'; //Observação. Quando a Redução - Z importada possuir observação, a mesma deverá ser gerada na guia na Complementar subguia Observações no grupo Observação de interrese do fisco.
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);

            //4700 - Reduções Z - Cupons fiscais
            $listaCupom = $iContabil->listaCupomFiscal($item['Codigo']);
            foreach ($listaCupom as $cupom)
            {
                $texto = "|4700"; //Fixo 4700 – Identificação do registro
                $texto .= '|' . $this->conversao->soNumero($cupom['CPF_CNPJ']); //Inscrição cliente. Se não tiver CNPJ informa o CPF
                $texto .= '|' . str_replace('.', ',', $cupom['VL_DOC']); //Valores de produtos e serviços
                $texto .= '|'; //Valores de descontos
                $texto .= '|' . str_replace('.', ',', $cupom['VL_DOC']); //Valor liquido
                $texto .= '|' . $cupom['COD_SIT']; //Informar: 0=Documento regular, 1=Documento extemporâneo ou 2=Documento cancelado.
                $this->escreveTxt("\r\n" . $texto);
            }

        }
    }

    private function setPagamentosNotasFiscaisEntrada($dados)
    {

        foreach ($dados as $item)
        {

            $texto = "|5100"; //Fixo 5100 – Identificação do registro
            $texto .= '|36';// . $item['CodigoEspecieNota']; //Código da Espécie da nota
            $texto .= '|' . $item['Serie']; //Série da nota
            $texto .= '|' . $item['Subserie']; //Sub-Série da nota
            $texto .= '|' . $item['NumeroDocumento']; //Número documento
            $texto .= '|' . $this->conversao->ConvDate($item['VencimentoParcela']); //Data de vencimento da parcela
            $texto .= '|' . $this->conversao->ConvDate($item['Pagamento']); //Data do pagamento
            $texto .= '|' . str_replace('.', ',', $item['ValorPago']); //Valor recebido
            $texto .= '|' . str_replace('.', ',', $item['Juros']); //Valor juros
            $texto .= '|' . str_replace('.', ',', $item['Multa']); //Valor multa
            $texto .= '|' . str_replace('.', ',', $item['Desconto']); //Valor desconto
            $texto .= '|' . str_replace('.', ',', $item['Devolução']); //Valor devolução
            $texto .= '|' . str_replace('.', ',', $item['PIS']); //Valor PIS
            $texto .= '|' . str_replace('.', ',', $item['COFINS']); //Valor COFINS
            $texto .= '|' . str_replace('.', ',', $item['CSOC']); //Valor CSOC
            $texto .= '|' . str_replace('.', ',', $item['CRF']); //Valor CRF
            $texto .= '|' . str_replace('.', ',', $item['IRRF']); //Valor IRRF
            $texto .= '|' . str_replace('.', ',', $item['IRRFP']); //Valor IRRFP
            $texto .= '|' . str_replace('.', ',', $item['Outras']); //Valor Outras
            $texto .= '|' . $this->conversao->soNumero($item['CpfCnpj']); //CNPJ fornecedor
            $texto .= '|'; //Segmento
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);

            $texto = "|5110"; //Fixo 5110 – Identificação do registro. Registro filho do registro 5100
            $texto .= '|' . $this->conversao->ConvDate($item['DataEmissao']); //Data do lancamento
            $texto .= '|' . $item['codigoPlanoContaSistemaContabil3']; //conta contabil debito
            $texto .= '|8';//conta contabil credito
            $texto .= '|' . str_replace('.', ',', $item['ValorPago']); //valor do lancamento
            $texto .= '|' . $item['CodigoHistorico']; //Código do histórico contábil
            $texto .= '|' . $item['Historico']; //descricao do histórico contábil
            $texto .= '|'; //Informar o nome do usuário responsável pelo lançamento. Deixar em branco para utilizar o usuário que realizar a importação.
            $texto .= '|'; //. $this->codigoEstabelecimento; //Caso seja empresa filial, informar o código da filial conforme cadastro no Domínio Contabilidade
            $texto .= '|';
            $this->escreveTxt("\r\n" . $texto);

            /*$texto = "|5120"; //Fixo 5120 – Identificação do registro. Registro filho do registro 5110
            $texto .= '|' . $item['CodigoCentroCusto']; //Código do centro de custos a débito
            $texto .= '|'; //Código do centro de custos a crédito
            $texto .= '|' . str_replace('.',',',$item['ValorPago']); //valor do rateio
            $this->escreveTxt("\r\n" . $texto);*/
        }
    }

    private function setRecebimentosNotasFiscaisSaida($dados)
    {

        foreach ($dados as $item)
        {

            $texto = "|5200"; //Fixo 5200 – Identificação do registro
            $texto .= '|36';// . $item['CodigoEspecieNota']; //Código da Espécie da nota
            $texto .= '|' . $item['Serie']; //Série da nota
            $texto .= '|0'; //. $item['Subserie']; //Sub-Série da nota
            $texto .= '|' . $item['NumeroDocumento']; //Número documento
            $texto .= '|' . $this->conversao->ConvDate($item['VencimentoParcela']); //Data de vencimento da parcela
            $texto .= '|' . $this->conversao->ConvDate($item['Recebimento']); //Data do pagamento
            $texto .= '|' . str_replace('.', ',', $item['ValorRecebido']); //Valor recebido
            $texto .= '|' . str_replace('.', ',', $item['Juros']); //Valor juros
            $texto .= '|' . str_replace('.', ',', $item['Multa']); //Valor multa
            $texto .= '|' . str_replace('.', ',', $item['Desconto']); //Valor desconto
            $texto .= '|' . str_replace('.', ',', $item['Devolucao']); //Valor devolução
            $texto .= '|' . str_replace('.', ',', $item['PIS']); //Valor PIS
            $texto .= '|' . str_replace('.', ',', $item['COFINS']); //Valor COFINS
            $texto .= '|' . str_replace('.', ',', $item['CSOC']); //Valor CSOC
            $texto .= '|' . str_replace('.', ',', '0,00'); //Valor IRRF
            $texto .= '|' . str_replace('.', ',', '0,00'); //Valor do PIS da COSIRF
            $texto .= '|' . str_replace('.', ',', '0,00'); //Valor do COFINS da COSIRF
            $texto .= '|' . str_replace('.', ',', '0,00'); //Valor CSOC da COSIRF
            $texto .= '|' . str_replace('.', ',', '0,00'); //Valor do IRPJ da COSIRF
            $texto .= '|' . str_replace('.', ',', '0,00'); //Valor IRRFP
            $texto .= '|' . str_replace('.', ',', $item['Outras']); //Valor outras
            $texto .= '||'; //Seguimento tipo numerico. Informar o segmento que se refere a baixa da parcela
            $this->escreveTxt("\r\n" . $texto);

            $texto = "|5210"; //Fixo 5210 – Identificação do registro. Registro filho do registro 5100
            $texto .= '|' . $this->conversao->ConvDate($item['Recebimento']); //Data do lancamento
            $texto .= '|999'; //conta contabil debito
            $texto .= '|' . $item['codigoPlanoContaSistemaContabil3'];;//conta contabil credito
            $texto .= '|' . str_replace('.', ',', $item['ValorRecebido']); //valor do lancamento
            $texto .= '|' . $item['CodigoHistorico']; //Código do histórico contábil
            $texto .= '|' . $item['Historico']; //descricao do histórico contábil
            $texto .= '|'; //Informar o nome do usuário responsável pelo lançamento. Deixar em branco para utilizar o usuário que realizar a importação.
            $texto .= '||'; //. $this->codigoEstabelecimento; //Caso seja empresa filial, informar o código da filial conforme cadastro no Domínio Contabilidade
            $this->escreveTxt("\r\n" . $texto);

            /*$texto = "|5220"; //Fixo 5220 – Identificação do registro. Registro filho do registro 5110
            $texto .= '|' . $item['CodigoCentroCusto']; //Código do centro de custos a débito
            $texto .= '|'; //Código do centro de custos a crédito
            $texto .= '|' . str_replace('.',',',$item['ValorPago']); //valor do rateio
            $this->escreveTxt("\r\n" . $texto);*/
        }
    }

    private function setLancamentosContabeis($dados)
    {

        foreach ($dados as $item)
        {
            $texto = "|0451"; //Fixo 0451 – Identificação do registro.
            $texto .= '|' . $item['codigoPlanoContaSistemaContabil3']; //conta debito
            $texto .= '|119'; //conta credito
            $texto .= '|' . $this->conversao->soNumero($item['Valor']);; //valor
            $texto .= '|' . $item['CodigoHistorico']; //Código do histórico contábil
            $texto .= '|' . $item['Historico'] . '|'; //descricao do histórico contábil
            $this->escreveTxt("\r\n" . $texto);
        }

        /*$texto = "|2300"; //Fixo 0451 – Identificação do registro.
        $texto .= '|29/09/2016'; //conta debito
        $texto .= '|11'; //conta debito
        $texto .= '|119'; //conta credito
        $texto .= '|25,39'; //valor
        $texto .= '|1'; //Código do histórico contábil
        $texto .= '|DINHEIRO|'; //descricao do histórico contábil
        $texto .= '|'; //usuario
        $texto .= '|'; //codigo filial
        $this->escreveTxt("\r\n" . $texto);*/
    }

    private function setLancamentosCuponsFiscais($dados)
    {

        foreach ($dados as $item)
        {
            $texto = "|5400"; //Fixo 5400 – Identificação do registro.
            $texto .= '|V'; //Número de série da máquina ECF
            $texto .= '|V'; //Contador de reinício
            $texto .= '|V'; //Contador de redução Z
            $texto .= '|V'; //Número do cupom fiscal
            $texto .= '|V'; //Data de vencimento da parcela
            $texto .= '|V'; //Data do pagamento
            $texto .= '|V'; //Desconto concebido
            $texto .= '|V'; //Juros
            $texto .= '|V'; //Multa
            $texto .= '|V'; //Valor desconto
            $texto .= '|V'; //Código do acumulador
            $texto .= '|V'; //Código do acumulador. Informar código de cadastro de acumuladoresconforme Domínio Escrita Fiscal, que se refere a receita deste recebimento
            $texto .= '|V'; //Valor Outras
            $this->escreveTxt("\r\n" . $texto);

            if ($item['DebitoCredito'] == 'D')
            {
                $contaDebito = $item['codigoPlanoContaSistemaContabil3'];
                $contaCredito = '888';
            }
            else
            {
                $contaDebito = '999';
                $contaCredito = $item['codigoPlanoContaSistemaContabil3'];
            }

            $texto = "|5410"; //Fixo 5410 – Identificação do registro. Registro filho do registro 5400.
            $texto .= '|' . $this->conversao->ConvDate($item['DataFato']); //Data do lançamento
            $texto .= '|' . $contaDebito; //Conta contábil a débito. Informar o código reduzido da conta contábil
            $texto .= '|'; //Conta contábil a crédito. Informar o código reduzido da conta contábil
            $texto .= '|' . str_replace('.', ',', $item['Valor']); //Valor do lançamento
            $texto .= '|'; //Código do histórico contábil. Informar código conforme registro 0220
            $texto .= '|' . $item['Historico']; //Descrição do histórico contábil. Informar a descrição do histórico. Se for informado o código do histórico, preencher apenas o complemento.
            $texto .= '|'; //Usuário. Informar o nome do usuário responsável pelo lançamento. Deixar em branco para utilizar o usuário que realizar a importação
            $texto .= '|'; //Codigo filial. Caso seja empresa filial, informar o código da filial conforme cadastro no Domínio Contabilidade
            $this->escreveTxt("\r\n" . $texto);
        }

    }

    private function setLancamentosEmLote($dados)
    {

        foreach ($dados as $item)
        {
            $texto = "|6000"; //Fixo 6000 – Identificação do registro.
            $texto .= '|V'; //Tipo do lançamento: D=Um débito p/ vários créditos;C=Um crédito p/ vários débitos;X=Um débito p/ um crédito;V=Vários débitos p/ vários créditos.
            $texto .= '|'; //Código do lançamento padrão. Informar somente se houver vinculado a um lançamento padrão.
            $texto .= '|'; //Localizador
            $texto .= '|'; //RTT do FCONT. Informar somente se a empresa gera o informativo FCONT.
            $this->escreveTxt("\r\n" . $texto);

            if ($item['DebitoCredito'] == 'D')
            {
                $contaDebito = $item['codigoPlanoContaSistemaContabil3'];
                $contaCredito = '888';
            }
            else
            {
                $contaDebito = '999';
                $contaCredito = $item['codigoPlanoContaSistemaContabil3'];
            }

            $texto = "|6100"; //Fixo 6100 – Identificação do registro. Registro filho do registro 6000.
            $texto .= '|' . $this->conversao->ConvDate($item['DataFato']); //Data do lançamento
            $texto .= '|' . $contaDebito; //Conta contábil a débito. Informar o código reduzido da conta contábil
            $texto .= '|'; //Conta contábil a crédito. Informar o código reduzido da conta contábil
            $texto .= '|' . str_replace('.', ',', $item['Valor']); //Valor do lançamento
            $texto .= '|'; //Código do histórico contábil. Informar código conforme registro 0220
            $texto .= '|' . $item['Historico']; //Descrição do histórico contábil. Informar a descrição do histórico. Se for informado o código do histórico, preencher apenas o complemento.
            $texto .= '|'; //Usuário. Informar o nome do usuário responsável pelo lançamento. Deixar em branco para utilizar o usuário que realizar a importação
            $texto .= '|'; //Codigo filial. Caso seja empresa filial, informar o código da filial conforme cadastro no Domínio Contabilidade
            $texto .= '|'; //Lançamentos de SCP Informar correspondente ao código SCP
            $this->escreveTxt("\r\n" . $texto);

            $texto = "|6100"; //Fixo 6100 – Identificação do registro. Registro filho do registro 6000.
            $texto .= '|' . $this->conversao->ConvDate($item['DataFato']); //Data do lançamento
            $texto .= '|'; //Conta contábil a débito. Informar o código reduzido da conta contábil
            $texto .= '|' . $contaCredito; //Conta contábil a crédito. Informar o código reduzido da conta contábil
            $texto .= '|' . str_replace('.', ',', $item['Valor']); //Valor do lançamento
            $texto .= '|'; //Código do histórico contábil. Informar código conforme registro 0220
            $texto .= '|' . $item['Historico']; //Descrição do histórico contábil. Informar a descrição do histórico. Se for informado o código do histórico, preencher apenas o complemento.
            $texto .= '|'; //Usuário. Informar o nome do usuário responsável pelo lançamento. Deixar em branco para utilizar o usuário que realizar a importação
            $texto .= '|'; //Codigo filial. Caso seja empresa filial, informar o código da filial conforme cadastro no Domínio Contabilidade
            $texto .= '|'; //Lançamentos de SCP Informar correspondente ao código SCP
            $this->escreveTxt("\r\n" . $texto);
        }


        //foreach($dados as $item) {
        /*$texto = "|6000"; //Fixo 6000 – Identificação do registro.
        $texto .= '|V'; //Tipo do lançamento: D=Um débito p/ vários créditos;C=Um crédito p/ vários débitos;X=Um débito p/ um crédito;V=Vários débitos p/ vários créditos.
        $texto .= '|'; //Código do lançamento padrão. Informar somente se houver vinculado a um lançamento padrão.
        $texto .= '|'; //Localizador
        $texto .= '|'; //RTT do FCONT. Informar somente se a empresa gera o informativo FCONT.
        $this->escreveTxt("\r\n" . $texto);

        $texto = "|6100"; //Fixo 6100 – Identificação do registro. Registro filho do registro 6000.
        $texto .= '|6'; //Código de centro de custo a débito
        $texto .= '|'; //Código de centro de custo a crédito
        $texto .= '|711'; //valor do rateio
        $texto .= '|07/10/2016'; //Data do lançamento
        $texto .= '|'; //Conta contábil a débito. Informar o código reduzido da conta contábil
        $texto .= '|'; //Conta contábil a crédito. Informar o código reduzido da conta contábil
        $texto .= '|'; //Valor do lançamento
        $texto .= '|45'; //Código do histórico contábil. Informar código conforme registro 0220
        $texto .= '|teste Jornilson'; //Descrição do histórico contábil. Informar a descrição do histórico. Se for informado o código do histórico, preencher apenas o complemento.
        $texto .= '|'; //Usuário. Informar o nome do usuário responsável pelo lançamento. Deixar em branco para utilizar o usuário que realizar a importação
        $texto .= '|'; //Codigo filial. Caso seja empresa filial, informar o código da filial conforme cadastro no Domínio Contabilidade
        $texto .= '|'; //Lançamentos de SCP Informar correspondente ao código SCP
        $this->escreveTxt("\r\n" . $texto);*/
        //}

        /*$texto = "|2300"; //Fixo 0451 – Identificação do registro.
        $texto .= '|29/09/2016'; //conta debito
        $texto .= '|11'; //conta debito
        $texto .= '|119'; //conta credito
        $texto .= '|25,39'; //valor
        $texto .= '|1'; //Código do histórico contábil
        $texto .= '|DINHEIRO|'; //descricao do histórico contábil
        $texto .= '|'; //usuario
        $texto .= '|'; //codigo filial
        $this->escreveTxt("\r\n" . $texto);*/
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

        /*$texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0020', 0 ,4); //identificador do registro 0020
        $texto .= str_pad(substr('001', 0 ,15), 15); //Código do Centro de Resultados
        $texto .= str_pad(substr('Geral',0 ,40), 40); //Descrição do Centro de Resultados
        $this->escreveTxt("\r\n".$texto);

        $texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0020', 0 ,4); //identificador do registro 0020
        $texto .= str_pad(substr('002', 0 ,15), 15); //Código do Centro de Resultados
        $texto .= str_pad(substr('Custo de Produção',0 ,40), 40); //Descrição do Centro de Resultados
        $this->escreveTxt("\r\n".$texto);

        $texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0020', 0 ,4); //identificador do registro 0020
        $texto .= str_pad(substr('00201', 0 ,15), 15); //Código do Centro de Resultados
        $texto .= str_pad(substr('Setor de Camisa',0 ,40), 40); //Descrição do Centro de Resultados
        $this->escreveTxt("\r\n".$texto);*/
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


            /*if($item['codigoPai1'] == 0){
                print_r($item);
            }*/


            /*$texto = substr('1', 0 ,1); //registro de dados
            $texto .= substr('0030', 0 ,4); //identificador do registro 0030
            $texto .= str_pad(substr('610', 0 ,15), 15); //Número extenso da conta
            $texto .= str_pad(substr($item['DescricaoPlanoContas'],0 ,60), 60); //Descrição da conta
            $texto .= str_pad(substr($item['CodigoPlanoContas'],0 ,10), 10); //Código reduzido da conta
            $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
            $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
            $texto .= str_pad($item['DebitoCredito'], 1); //Natureza do saldo da conta (D,C ou N)
            $texto .= str_pad('0001', 4); //Estabelecimento padrão
            $texto .= str_pad('001', 15); //Centro de resultados padrão
            $texto .= str_pad('S', 1); //Analitica (S ou N)
            $this->escreveTxt("\r\n".$texto);*/
        }
        //exit;

        /*$texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0030', 0 ,4); //identificador do registro 0030
        $texto .= str_pad(substr('1', 0 ,15), 15); //Número extenso da conta
        $texto .= str_pad(substr('Ativo',0 ,60), 60); //Descrição da conta
        $texto .= str_pad(substr('0',0 ,10), 10); //Código reduzido da conta
        $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
        $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
        $texto .= str_pad('D', 1); //Natureza do saldo da conta (D,C ou N)
        $texto .= str_pad('0001', 4); //Estabelecimento padrão
        $texto .= str_pad('001', 15); //Centro de resultados padrão
        $texto .= str_pad('S', 1); //Analitica (S ou N)
        $this->escreveTxt("\r\n".$texto);

        $texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0030', 0 ,4); //identificador do registro 0030
        $texto .= str_pad(substr('2', 0 ,15), 15); //Número extenso da conta
        $texto .= str_pad(substr('Caixa',0 ,60), 60); //Descrição da conta
        $texto .= str_pad(substr('22',0 ,10), 10); //Código reduzido da conta
        $texto .= str_pad('S', 1); //Conta patrimonial (S ou N)
        $texto .= str_pad('N', 1); //Resumir movimentação (S ou N)
        $texto .= str_pad('D', 1); //Natureza do saldo da conta (D,C ou N)
        $texto .= str_pad('0001', 4); //Estabelecimento padrão
        $texto .= str_pad('001', 15); //Centro de resultados padrão
        $texto .= str_pad('S', 1); //Analitica (S ou N)
        $this->escreveTxt("\r\n".$texto);*/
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
                $texto .= str_pad(substr($this->conversao->soNumero($item['DataEmissao']), 0, 8), 8); //Data do fato contabil
                $texto .= str_pad(substr($chave, 0, 10), 10); //Seqüencial do lançamento na data
                $texto .= str_pad(substr(count($dados), 0, 10), 10); //Número de arquivo
                $texto .= str_pad(substr($item['arquivo_id'], 0, 10), 10); //Número do lote
                $texto .= str_pad(substr($item['Valor'], 0, 15), 15, ' ', STR_PAD_LEFT); //Valor total movimentado
                $texto .= str_pad($item['CodigoHistorico'], 10); //codigo do historico
                $texto .= str_pad(substr($item['Historico'], 0, 40), 40); //complemento do historico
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

        /*$texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0040', 0 ,4); //identificador do registro 0040
        $texto .= str_pad(substr('20080805', 0 ,8), 8); //Data do fato contabil
        $texto .= str_pad(substr('1', 0 ,10), 10); //Seqüencial do lançamento na data
        $texto .= str_pad(substr('2', 0 ,10), 10); //Número de arquivo
        $texto .= str_pad(substr('5', 0 ,10), 10); //Número do lote
        $texto .= str_pad(substr('100.00', 0 ,15), 15, ' ', STR_PAD_LEFT); //Valor total movimentado
        $texto .= str_pad('3', 10); //codigo do historico
        $texto .= str_pad(substr('Ref. Pgto em historico 2 teste', 0 ,40), 40); //complemento do historico*/

        //$this->escreveTxt("\r\n".$texto);
        //$this->setRegistroDosComplementaresDoLancamento();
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

        /*$texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0050', 0 ,4); //identificador do registro 0050
        $texto .= str_pad(substr('C', 0 ,1), 1); //Credito ou débito (C ou D)
        $texto .= str_pad(substr('1', 0 ,10), 10); //Seqüencial
        $texto .= str_pad(substr('1', 0 ,15), 15); //Número da Conta
        $texto .= str_pad(substr('0001', 0 ,4), 4); //Estabelecimento
        $texto .= str_pad(substr('001', 0 ,15), 15); //centro de resultados
        $texto .= str_pad(substr('3', 0 ,10), 10); //Código do Histórico
        $texto .= str_pad(substr('Ref. Pgto em', 0 ,40), 40); //complemento do historico
        $texto .= str_pad(substr('100.00', 0 ,15), 15, ' ', STR_PAD_LEFT); //Valor absoluto movimentado na conta
        $texto .= str_pad(substr('NF1', 0 ,20), 20); //Número do Documento
        $this->escreveTxt("\r\n".$texto);

        $texto = substr('1', 0 ,1); //registro de dados
        $texto .= substr('0050', 0 ,4); //identificador do registro 0050
        $texto .= str_pad(substr('D', 0 ,1), 1); //Credito ou débito (C ou D)
        $texto .= str_pad(substr('1', 0 ,10), 10); //Seqüencial
        $texto .= str_pad(substr('2', 0 ,15), 15); //Número da Conta
        $texto .= str_pad(substr('0001', 0 ,4), 4); //Estabelecimento
        $texto .= str_pad(substr('001', 0 ,15), 15); //centro de resultados
        $texto .= str_pad(substr(' ', 0 ,10), 10); //Código do Histórico
        $texto .= str_pad(substr('Ref. Pgto em', 0 ,40), 40); //complemento do historico
        $texto .= str_pad(substr('100.00', 0 ,15), 15, ' ', STR_PAD_LEFT); //Valor absoluto movimentado na conta
        $texto .= str_pad(substr('NF1', 0 ,20), 20); //Número do Documento
        $this->escreveTxt("\r\n".$texto);*/
    }

    private function escreveTxt($conteudo)
    {

        $fp = fopen($this->nomeArquivo, 'a');
        fwrite($fp, utf8_encode($conteudo));
        fclose($fp);
    }

}