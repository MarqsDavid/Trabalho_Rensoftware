<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class iContabilJbSoftHelper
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
    public $tiposArquivosExporta;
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

    public function setTiposArquivos($tipos)
    {
        $this->tiposArquivosExporta = $tipos;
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

        //verifica quais dados o cliente deseja exportar
        if (in_array('Lançamentos contábeis', $this->tiposArquivosExporta))
        {
            $this->setMestreLancamentoContabilRecebimento($recebimentos);
            $this->setMestreLancamentoContabilPagamento($pagamentos);
        }
        if (in_array('Duplicatas', $this->tiposArquivosExporta))
        {
            $this->setDetalheDuplicatas($recebimentos);
            $this->setDetalheDuplicatas($pagamentos);
        }

        $this->controllerPrincipal->paraProgresso();
        return $this->retorno;
    }

    private function setMestreLancamentoContabilRecebimento($dados)
    {
        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 60, 'msg' => 'Aguarde... Exportando recebimentos']));
        foreach ($dados as $chave => $item)
        {

            if ($item['DebitoCredito'] == 'D')
            {
                $cnpjDebito = $this->cnpjEmpresa;
                $cnpjCredito = $item['CpfCnpj'];
                $tipoConta = '2';
            }
            else
            {
                $cnpjDebito = $item['CpfCnpj'];
                $cnpjCredito = $this->cnpjEmpresa;
                $tipoConta = '1';
            }

            $texto = "00"; //Fixo 00 – Identificação do registro
            $texto .= ';' . $this->codigoEmpresa; //Código de identificação da Empresa no JB Cepil para a qual pertence o lançamento contábil.
            $texto .= ';' . $this->codigoEstabelecimento; //Código de identificação do estabelecimento (filial/matriz)
            $texto .= ';' . $this->conversao->soNumero($this->conversao->ConvDate($item['DataFato'])); //Data do lançamento contábil no formato DDMMAAAA
            $texto .= ';' . $item['idLancamento']; //NRLCTOERP. Número do Lançamento na aplicação de Origem (sistema de ERP).
            $texto .= ';"D"'; //TP. Indicador se o lançamento deverá ser realizado a Débito ou a Crédito: D - Débito; C - Crédito
            $texto .= ';127'; //CONTA. Código da conta contábil que deverá receber o lançamento.
            $texto .= ';'; //SUBCONTA. Sub conta: se a conta indicada possuir cadastro de sub contas no plano de contas da empresa, indicar a sub conta relativa a conta.
            $texto .= ';' . str_replace('.', ',', $item['Valor']); //VALOR. Valor do lançamento contábil (sempre em valor absolutos, sem sinais de positivo ou negativo)
            $texto .= ';0'; //Acao. Valores válidos: 0 – Incluir; 1 – Alterar; 2 – Excluir
            $texto .= ';2'; //PRIMEIROHISTCTA. Valores: 1 - Sim 2 – Não. Quando informado 1 será pesquisar na aplicação JB o primeiro histórico configurado na conta contábil. Informar 2 quando for enviado histórico no campo 13 ou o código no campo 12.
            $texto .= ';'; //CODHISTORICO. Se o campo PRIMEIROHISTCTA=2-Não e /ou o campo COMPLHISTORICO estiver vazio pode-se enviar o código do histórico de acordo com a tabela de histórico da JB. Neste caso precisa ter a lista dos códigos que o usuário JB utiliza na aplicação JB CEPIL.
            $texto .= ';' . $item['Historico']; //COMPLHISTORICO. Indicar o texto do histórico da operação.
            $texto .= ';' . $chave; //GRUPOLCTO. Indica o código de agrupamento dos lançamentos.
            $texto .= ';';// . $cnpjDebito; //CNPJ. Este campo serve para que o sistema JBSepil relacione automaticamente as contas
            $texto .= ';'; //IESTADUAL. Quando o mesmo CNPJ possuir mais de uma Inscrição enviar a Inscrição Estadual do respectivo CNPJ. Caso contrário deixa em branco.
            $texto .= ';' . $tipoConta; //TPCNPJ. Indica se o CNPJ corresponde à conta contábil de Clientes (Ativo) ou Fornecedor (Passivo), para direcionar a pesquisa pelo CNPJ para o grupo de contas específico onde deverá ser realizado o lançamento. 1 – Cliente 2 – Fornecedor
            $texto .= ';'; //CONTAORIGEM. Neste campo deve ser indicada a conta do sistema de origem quando os códigos dele não fecham com os códigos do plano de contas da empresa que está sendo importada.
            $texto .= ';'; //CNPJEMPRESA. Código do CNPJ de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $texto .= ';;'; //IEEMPRESA. Código da Inscrição estadual de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $this->escreveTxt("\r\n" . $texto);

            $texto = "00"; //Fixo 00 – Identificação do registro
            $texto .= ';' . $this->codigoEmpresa; //Código de identificação da Empresa no JB Cepil para a qual pertence o lançamento contábil.
            $texto .= ';' . $this->codigoEstabelecimento; //Código de identificação do estabelecimento (filial/matriz)
            $texto .= ';' . $this->conversao->soNumero($this->conversao->ConvDate($item['DataFato'])); //Data do lançamento contábil no formato DDMMAAAA
            $texto .= ';' . $item['idLancamento']; //NRLCTOERP. Número do Lançamento na aplicação de Origem (sistema de ERP).
            $texto .= ';"C"'; //TP. Indicador se o lançamento deverá ser realizado a Débito ou a Crédito: D - Débito; C - Crédito
            $texto .= ';127'; //CONTA. Código da conta contábil que deverá receber o lançamento.
            $texto .= ';'; //SUBCONTA. Sub conta: se a conta indicada possuir cadastro de sub contas no plano de contas da empresa, indicar a sub conta relativa a conta.
            $texto .= ';' . str_replace('.', ',', $item['Valor']); //VALOR. Valor do lançamento contábil (sempre em valor absolutos, sem sinais de positivo ou negativo)
            $texto .= ';0'; //Acao. Valores válidos: 0 – Incluir; 1 – Alterar; 2 – Excluir
            $texto .= ';2'; //PRIMEIROHISTCTA. Valores: 1 - Sim 2 – Não. Quando informado 1 será pesquisar na aplicação JB o primeiro histórico configurado na conta contábil. Informar 2 quando for enviado histórico no campo 13 ou o código no campo 12.
            $texto .= ';'; //CODHISTORICO. Se o campo PRIMEIROHISTCTA=2-Não e /ou o campo COMPLHISTORICO estiver vazio pode-se enviar o código do histórico de acordo com a tabela de histórico da JB. Neste caso precisa ter a lista dos códigos que o usuário JB utiliza na aplicação JB CEPIL.
            $texto .= ';' . $item['Historico']; //COMPLHISTORICO. Indicar o texto do histórico da operação.
            $texto .= ';' . $chave; //GRUPOLCTO. Indica o código de agrupamento dos lançamentos.
            $texto .= ';';// . $cnpjCredito; //CNPJ. Este campo serve para que o sistema JBSepil relacione automaticamente as contas
            $texto .= ';'; //IESTADUAL. Quando o mesmo CNPJ possuir mais de uma Inscrição enviar a Inscrição Estadual do respectivo CNPJ. Caso contrário deixa em branco.
            $texto .= ';' . $tipoConta; //TPCNPJ. Indica se o CNPJ corresponde à conta contábil de Clientes (Ativo) ou Fornecedor (Passivo), para direcionar a pesquisa pelo CNPJ para o grupo de contas específico onde deverá ser realizado o lançamento. 1 – Cliente 2 – Fornecedor
            $texto .= ';'; //CONTAORIGEM. Neste campo deve ser indicada a conta do sistema de origem quando os códigos dele não fecham com os códigos do plano de contas da empresa que está sendo importada.
            $texto .= ';'; //CNPJEMPRESA. Código do CNPJ de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $texto .= ';;'; //IEEMPRESA. Código da Inscrição estadual de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setMestreLancamentoContabilPagamento($dados)
    {
        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 80, 'msg' => 'Aguarde... Exportando pagamentos']));
        foreach ($dados as $chave => $item)
        {

            if ($item['DebitoCredito'] == 'C')
            {
                $cnpjDebito = $this->cnpjEmpresa;
                $cnpjCredito = $item['CpfCnpj'];
                $tipoConta = '1';
            }
            else
            {
                $cnpjDebito = $item['CpfCnpj'];
                $cnpjCredito = $this->cnpjEmpresa;
                $tipoConta = '2';
            }

            $texto = "00"; //Fixo 00 – Identificação do registro
            $texto .= ';' . $this->codigoEmpresa; //Código de identificação da Empresa no JB Cepil para a qual pertence o lançamento contábil.
            $texto .= ';' . $this->codigoEstabelecimento; //Código de identificação do estabelecimento (filial/matriz)
            $texto .= ';' . $this->conversao->soNumero($this->conversao->ConvDate($item['DataFato'])); //Data do lançamento contábil no formato DDMMAAAA
            $texto .= ';' . $item['idLancamento']; //NRLCTOERP. Número do Lançamento na aplicação de Origem (sistema de ERP).
            $texto .= ';"D"'; //TP. Indicador se o lançamento deverá ser realizado a Débito ou a Crédito: D - Débito; C - Crédito
            $texto .= ';597'; //CONTA. Código da conta contábil que deverá receber o lançamento.
            $texto .= ';'; //SUBCONTA. Sub conta: se a conta indicada possuir cadastro de sub contas no plano de contas da empresa, indicar a sub conta relativa a conta.
            $texto .= ';' . str_replace('.', ',', $item['Valor']); //VALOR. Valor do lançamento contábil (sempre em valor absolutos, sem sinais de positivo ou negativo)
            $texto .= ';0'; //Acao. Valores válidos: 0 – Incluir; 1 – Alterar; 2 – Excluir
            $texto .= ';2'; //PRIMEIROHISTCTA. Valores: 1 - Sim 2 – Não. Quando informado 1 será pesquisar na aplicação JB o primeiro histórico configurado na conta contábil. Informar 2 quando for enviado histórico no campo 13 ou o código no campo 12.
            $texto .= ';'; //CODHISTORICO. Se o campo PRIMEIROHISTCTA=2-Não e /ou o campo COMPLHISTORICO estiver vazio pode-se enviar o código do histórico de acordo com a tabela de histórico da JB. Neste caso precisa ter a lista dos códigos que o usuário JB utiliza na aplicação JB CEPIL.
            $texto .= ';' . $item['Historico']; //COMPLHISTORICO. Indicar o texto do histórico da operação.
            $texto .= ';' . $chave; //GRUPOLCTO. Indica o código de agrupamento dos lançamentos.
            $texto .= ';';// . $cnpjDebito; //CNPJ. Este campo serve para que o sistema JBSepil relacione automaticamente as contas
            $texto .= ';'; //IESTADUAL. Quando o mesmo CNPJ possuir mais de uma Inscrição enviar a Inscrição Estadual do respectivo CNPJ. Caso contrário deixa em branco.
            $texto .= ';' . $tipoConta; //TPCNPJ. Indica se o CNPJ corresponde à conta contábil de Clientes (Ativo) ou Fornecedor (Passivo), para direcionar a pesquisa pelo CNPJ para o grupo de contas específico onde deverá ser realizado o lançamento. 1 – Cliente 2 – Fornecedor
            $texto .= ';'; //CONTAORIGEM. Neste campo deve ser indicada a conta do sistema de origem quando os códigos dele não fecham com os códigos do plano de contas da empresa que está sendo importada.
            $texto .= ';'; //CNPJEMPRESA. Código do CNPJ de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $texto .= ';;'; //IEEMPRESA. Código da Inscrição estadual de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $this->escreveTxt("\r\n" . $texto);

            $texto = "00"; //Fixo 00 – Identificação do registro
            $texto .= ';' . $this->codigoEmpresa; //Código de identificação da Empresa no JB Cepil para a qual pertence o lançamento contábil.
            $texto .= ';' . $this->codigoEstabelecimento; //Código de identificação do estabelecimento (filial/matriz)
            $texto .= ';' . $this->conversao->soNumero($this->conversao->ConvDate($item['DataFato'])); //Data do lançamento contábil no formato DDMMAAAA
            $texto .= ';' . $item['idLancamento']; //NRLCTOERP. Número do Lançamento na aplicação de Origem (sistema de ERP).
            $texto .= ';"C"'; //TP. Indicador se o lançamento deverá ser realizado a Débito ou a Crédito: D - Débito; C - Crédito
            $texto .= ';597'; //CONTA. Código da conta contábil que deverá receber o lançamento.
            $texto .= ';'; //SUBCONTA. Sub conta: se a conta indicada possuir cadastro de sub contas no plano de contas da empresa, indicar a sub conta relativa a conta.
            $texto .= ';' . str_replace('.', ',', $item['Valor']); //VALOR. Valor do lançamento contábil (sempre em valor absolutos, sem sinais de positivo ou negativo)
            $texto .= ';0'; //Acao. Valores válidos: 0 – Incluir; 1 – Alterar; 2 – Excluir
            $texto .= ';2'; //PRIMEIROHISTCTA. Valores: 1 - Sim 2 – Não. Quando informado 1 será pesquisar na aplicação JB o primeiro histórico configurado na conta contábil. Informar 2 quando for enviado histórico no campo 13 ou o código no campo 12.
            $texto .= ';'; //CODHISTORICO. Se o campo PRIMEIROHISTCTA=2-Não e /ou o campo COMPLHISTORICO estiver vazio pode-se enviar o código do histórico de acordo com a tabela de histórico da JB. Neste caso precisa ter a lista dos códigos que o usuário JB utiliza na aplicação JB CEPIL.
            $texto .= ';' . $item['Historico']; //COMPLHISTORICO. Indicar o texto do histórico da operação.
            $texto .= ';' . $chave; //GRUPOLCTO. Indica o código de agrupamento dos lançamentos.
            $texto .= ';';// . $cnpjCredito; //CNPJ. Este campo serve para que o sistema JBSepil relacione automaticamente as contas
            $texto .= ';'; //IESTADUAL. Quando o mesmo CNPJ possuir mais de uma Inscrição enviar a Inscrição Estadual do respectivo CNPJ. Caso contrário deixa em branco.
            $texto .= ';' . $tipoConta; //TPCNPJ. Indica se o CNPJ corresponde à conta contábil de Clientes (Ativo) ou Fornecedor (Passivo), para direcionar a pesquisa pelo CNPJ para o grupo de contas específico onde deverá ser realizado o lançamento. 1 – Cliente 2 – Fornecedor
            $texto .= ';'; //CONTAORIGEM. Neste campo deve ser indicada a conta do sistema de origem quando os códigos dele não fecham com os códigos do plano de contas da empresa que está sendo importada.
            $texto .= ';'; //CNPJEMPRESA. Código do CNPJ de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $texto .= ';;'; //IEEMPRESA. Código da Inscrição estadual de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function setDetalheDuplicatas($dados)
    {
        $this->controllerPrincipal->setProgresso(json_encode(['percentual' => 90, 'msg' => 'Aguarde... Exportando detalhes de duplicatas']));
        foreach ($dados as $chave => $item)
        {
            $texto = "02"; //Fixo 02 – Identificação do registro
            $texto .= ';' . $this->codigoEmpresa; //Código de identificação da Empresa no JB Cepil para a qual pertence o lançamento contábil.
            $texto .= ';' . $this->codigoEstabelecimento; //Código de identificação do estabelecimento (filial/matriz)
            $texto .= ';' . $item['idLancamento']; //NRLCTOERP. Número do Lançamento na aplicação de Origem (sistema de ERP).
            $texto .= ';' . $item['DebitoCredito']; //TP. Indicador se o lançamento deverá ser realizado a Débito ou a Crédito: D - Débito; C - Crédito
            $texto .= ';597'; //*NRTITULO. Número do título. Deve coincidir com a informação enviada no registro C140/C141 da integração fiscal para facilitar o processo de conciliação automatizada da aplicação JB Cepil.
            $texto .= ';' . $this->conversao->soNumero($this->conversao->ConvDate($item['vencimento']));; //*VENCTOTITULO. Vencimento do título.
            $texto .= ';' . str_replace('.', ',', $item['Valor']); //VALOR. Valor do título para entrar no controle de contas a pagar/receber para realizar controle de conciliação de clientes e fornecedores.
            $texto .= ';99'; //TPTITULO. Indicação do tipo de títulos emitidos.;
            //00 – Duplicata;
            //01 – Cheque;
            //02 – Promissória;
            //03 – Recibo;
            //99 – Outros (descrever no item abaixo);
            //Necessário para o SPED Fiscal, quando o lançamento contábil estiver ligado a um documentos fiscal.
            $texto .= ';' . $item['Historico']; //DESCTITULO. Descrição complementar do título de crédito.
            $texto .= ';'; //CNPJEMPRESA. Código do CNPJ de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $texto .= ';;'; //IEEMPRESA. Código da Inscrição estadual de identificação da Empresa que pertence o documento fiscal. Quando existir informação neste campo, os campos EMPRESA e FILIAL devem, obrigatoriamente, ter sido gerada no arquivo texto zerada
            $this->escreveTxt("\r\n" . $texto);
        }
    }

    private function escreveTxt($conteudo)
    {

        $fp = fopen($this->nomeArquivo, 'a');
        fwrite($fp, utf8_encode($conteudo));
        fclose($fp);
    }

}