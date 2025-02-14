<?php

class Model
{
    public $Db;
    public $_tabela;
    public $origemConexao = null;
    public $retornoCodigoErroBanco = null;

    /** CONEXÃO BANCO DE DADOS */
    public function __construct()
    {
        $parametros = $this->configuracao();
        //se o paramtro origem conexao for null conecta no banco do ambiente web
        if (is_null($this->origemConexao)) {
            //* BANCO DE DADOS
            $hostdb = $parametros['conexaoDb']['host'];
            $user = $parametros['conexaoDb']['usuario'];
            $passwordy = $parametros['conexaoDb']['senha'];
        }
        //se nao for null conecta no banco do integrador contabil
        elseif ($this->origemConexao == 'iContabil') {
            //* BANCO DE DADOS
            $hostdb = $parametros['conexaoIContabil']['host'];
            $user = $parametros['conexaoIContabil']['usuario'];
            $passwordy = $parametros['conexaoIContabil']['senha'];
        } elseif ($this->origemConexao == 'sceFocusDataBase') {
            //* BANCO DE DADOS
            $hostdb = $parametros['conexaoSceFocus']['host'];
            $user = $parametros['conexaoSceFocus']['usuario'];
            $passwordy = $parametros['conexaoSceFocus']['senha'];
        } elseif ($this->origemConexao == 'gestao_site_rensoftware') {
            //* BANCO DE DADOS
            $hostdb = $parametros['conexaoSite']['host'];
            $user = $parametros['conexaoSite']['usuario'];
            $passwordy = $parametros['conexaoSite']['senha'];
        } elseif ($this->origemConexao == 'configuracaoCliente') {
            //* BANCO DE DADOS
            $hostdb = $parametros['configuracaoCliente']['host'];
            $user = $parametros['configuracaoCliente']['usuario'];
            $passwordy = $parametros['configuracaoCliente']['senha'];
        } elseif ($this->origemConexao == 'gestaoEvento') {
            //* BANCO DE DADOS
            $hostdb = $parametros['gestaoEvento']['host'];
            $user = $parametros['gestaoEvento']['usuario'];
            $passwordy = $parametros['gestaoEvento']['senha'];
        }

        $meta = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

        try {
            $this->Db = new PDO($hostdb, $user, $passwordy, $meta);
            $this->Db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Ativação de controle de sessão -> Ricardo Batista
            // $this->Db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
            // Esta funcionalidade foi alterada para dar suporte as tranzações foi adicionado no setAttribute essa constante: PDO::ERRMODE_EXCEPTION, e esta foi removida:  PDO::ERRMODE_WARNING,



            // Verifica se a origemConexao é nula
            // if (is_null($this->origemConexao)) {
            //     echo "Conexão bem-sucedida ao banco de dados do ambiente web.";
            // }else {

            //     echo "Erro ao connecta no ambiente web.";

            // }
        } catch (PDOException $e) {
            print_r([
                $e->getMessage(),
                $e->errorInfo
            ]);
        }
    }

    //* GRUD
    public function abreTransacao()
    {
        $this->Db->beginTransaction();
    }

    public function commit()
    {
        $this->Db->commit();
    }

    public function rollBack()
    {
        $this->Db->rollBack();
    }

    //* INSERIR DADOS NO BANCO DE DADOS
    public function insert($tabela = null, array $dados)
    {
        $tabela = ($tabela != null ? "{$tabela}" : "");

        $campos = implode(",", array_keys($dados));

        foreach ($dados as $keys => $values) {
            $itens[] = addslashes($values);
        }

        $valores = "'" . implode("','", $itens) . "'";
        $Query = "INSERT INTO {$tabela} {$this->_tabela} ({$campos}) VALUES ({$valores})";
        $stmt = $this->Db->query($Query);
        return $stmt->rowCount();
    }

    //* CONSULTAR DADOS DO BANCO DE DADOS
    public function read($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
    {
        $camposColunas = implode(",", array_keys($colunas));

        $top = ($top != null ? "{$top}" : "");
        $camposColunas = ($camposColunas != null ? "{$camposColunas} FROM" : "* FROM");
        $tabela = ($tabela != null ? "{$tabela}" : "");
        $where = ($where != null ? "WHERE {$where}" : "");
        $join = ($join != null ? "{$join}" : "");
        $and = ($and != null ? "{$and}" : "");
        $orderby = ($orderby != null ? "ORDER BY {$orderby}" : "");
        $limit = ($limit != null ? "LIMIT {$limit}" : "");

        if ($tabela == null) {
            $tabelaT = $this->_tabela;
        } else {
            $tabelaT = $tabela;
        }

        $queryExec = "SELECT {$top} {$camposColunas} {$tabelaT} {$join} {$where} {$and} {$orderby} {$limit}";
        $q = $this->Db->query($queryExec);

        $q->setFetchMode(PDO::FETCH_ASSOC);
        return $q->fetchAll();
    }

    //* UPDATE DADOS DO BANCO DE DADOS
    public function update($tabela, array $dados, $where)
    {
        $tabela = ($tabela != null ? "{$tabela}" : "");

        foreach ($dados as $indice => $value) {
            $valueR = addslashes($value);
            $campos[] = "{$indice} = '$valueR' ";
        }

        $campos = implode(",", $campos);

        $sqlUpdate = " UPDATE {$tabela} {$this->_tabela} SET {$campos} WHERE {$where} ";

        return $this->Db->query($sqlUpdate);
    }

    //* DELETE REGISTRO DO BANCO DE DADOS
    public function delete($Where)
    {
        return $this->Db->query(" DELETE FROM {$this->_tabela} WHERE {$Where} ");
    }
    //chamando procedure
    public function procedure($procedureName, $itemCodigo)
    {

        $sqlCall = " CALL $procedureName($itemCodigo)";
        // Executa a chamada do procedimento e armazena o resultado em $stmt
        $stmt = $this->Db->query($sqlCall);
        if ($stmt) {
            // A chamada do procedimento foi bem-sucedida
            return true;
        } else {
            // Ocorreu um erro ao executar o procedimento
            return false;
        }
    }

    public function readPaginate($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $registroPorPagina)
    {
        $camposColunas = implode(",", array_keys($colunas));

        $top = ($top != null ? "{$top}" : "");
        $camposColunas = ($camposColunas != null ? "{$camposColunas} FROM" : "* FROM");
        $tabela = ($tabela != null ? "{$tabela}" : "");
        $where = ($where != null ? "WHERE {$where}" : "");
        $join = ($join != null ? "{$join}" : "");
        $and = ($and != null ? "{$and}" : "");
        $orderby = ($orderby != null ? "ORDER BY {$orderby}" : "");

        if ($tabela == null) {
            $tabelaT = $this->_tabela;
        } else {
            $tabelaT = $tabela;
        }

        //chama paginação
        $paginas = $this->listaNumPaginacao($tabelaT, $join, $where, $and, $registroPorPagina);

        if (!is_null($paginas['limite'])) {
            $limit = "LIMIT {$paginas['limite']},{$registroPorPagina}";
        }

        $iQuery = "SELECT {$top} {$camposColunas} {$tabelaT} {$join} {$where} {$and} {$orderby} {$limit}";
        // echo $iQuery;exit;
        $q = $this->Db->query($iQuery);

        $q->setFetchMode(PDO::FETCH_ASSOC);
        $resultado = $q->fetchAll();

        $resultado = ['dados' => $resultado, 'paginacao' => $paginas['paginaNumero']];

        /** Thiago Barros - 13/10/2021 */
        if (empty($resultado["paginacao"])) {
            $totalRegistro = count($resultado["dados"]);
            $labelRegistro = ($totalRegistro > 1) ? "registros" : "registro";
            $resultado["paginacao"] = "<nav><small class='pull-right'>Mostrando {$totalRegistro} de {$totalRegistro} {$labelRegistro}</small></nav>";
        }

        return $resultado;
    }

    public function listaNumPaginacao($tabela = null, $join = null, $where = null, $and = null, $registroPorPagina)
    {
        //parametro da url
        $Source = array('%5B', '%5D');
        $Replace = array('[', ']');
        $requestStr = str_replace($Source, $Replace, $_SERVER['REQUEST_URI']);
        $getString = str_replace('?', '', strstr($requestStr, "?"));
        parse_str($getString, $getArray);

        if (!isset($getArray['pag']) || $getArray['pag'] == 1) {
            $limite = 0;
        } else {
            $a = $getArray['pag'] - 1;
            $limite = $a * $registroPorPagina;
        }

        $url = $_SERVER['REDIRECT_URL'];

        $query = "SELECT (1) FROM {$tabela} {$join} {$where} {$and}";
        $total = $this->Db->query("SELECT COUNT(1) FROM ($query) x")->fetchColumn();

        $paginas = $total / $registroPorPagina;
        $paginas = ceil($paginas);

        if ($paginas > 1) {
            $primeiro = $getArray;
            $primeiro['pag'] = 1;

            $html = '<nav>
                     <ul class="pagination" style="margin-top: 0 !important;">
                     <li>
                     <a href="' . $url . '?' . http_build_query($primeiro) . '" aria-label="Primeiro">
                     <span aria-hidden="true">&laquo;</span>
                     </a>
                     </li>';

            $pagAtual = $getArray['pag'];

            //esta condição serve para controlar que o contador de paginas exibia no maximo 8 contagens de paginas
            //se a posicao atuao for menor ou igual a quatro é montrado 8 contagens apartir da pagina 1
            if ($pagAtual <= 4) {
                $iniPaginate = 1;
                $fimPaginate = $pagAtual + 8;
            }
            //se for maior que 4 é exibido 4 paginas a mais e 4 a menos apartir da pagina atual
            else {
                $iniPaginate = $pagAtual - 4;
                $fimPaginate = $pagAtual + 4;
            }

            for ($i = $iniPaginate; $i <= $paginas && $i <= $fimPaginate; $i++) {
                //altera valor do parametro get para a numeração da paginação
                $getArray['pag'] = $i;
                //gera a querystring do array
                $parametroUrl = http_build_query($getArray);
                //remota a url
                $link = $url . '?' . $parametroUrl;

                //se for igual ao da url marca como active
                if ($pagAtual == $i) {
                    $ativo = 'active';
                } else {
                    $ativo = '';
                }

                $html .= '<li class="' . $ativo . '"><a href="' . $link . '">' . $i . '</a></li>';
            }

            $ultimo = $getArray;
            $ultimo['pag'] = $paginas;
            $html .= '<li>
                     <a href="' . $url . '?' . http_build_query($ultimo) . '" aria-label="Último">
                     <span aria-hidden="true">&raquo;</span>
                     </a>
                     </li>
                     <li>
                     </ul>
                     <small class="pull-right">Mostrando ' . $registroPorPagina . ' de ' . $total . ' registros</small>
                     </nav>';
        }

        return ['limite' => $limite, 'paginaNumero' => $html];
    }

    public function raw($instrucao)
    {
        $q = $this->Db->query($instrucao);
        return $q;
    }

    public function selectRaw($instrucao)
    {
        $q = $this->Db->query($instrucao);

        $q->setFetchMode(PDO::FETCH_ASSOC);
        return $q->fetchAll();
    }

    //* CONSULTAR DADOS DO BANCO DE DADOS COM INTERVALOS DE PAGINAÇÃO
    public function readPaginateServico($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null, $registroPorPagina = null, $paginaAtual = null, $queryCont = null)
    {
        $camposColunas = implode(",", array_keys($colunas));

        $top = ($top != null ? "{$top}" : "");
        $camposColunas = ($camposColunas != null ? "{$camposColunas} FROM" : "* FROM");
        $tabela = ($tabela != null ? "{$tabela}" : "");
        $where = ($where != null ? "WHERE {$where}" : "");
        $join = ($join != null ? "{$join}" : "");
        $and = ($and != null ? "{$and}" : "");
        $orderby = ($orderby != null ? "ORDER BY {$orderby}" : "");
        $limit = ($limit != null ? "LIMIT {$limit}" : "");

        if ($tabela == null) {
            $tabelaT = $this->_tabela;
        } else {
            $tabelaT = $tabela;
        }

        if ($paginaAtual == 1 or $paginaAtual == null) {
            $paginaAtual = 1;
            $inicio = 0;
            $fim = $registroPorPagina;
            $limit = "LIMIT {$inicio},{$fim}";
        } else {
            $inicio = $paginaAtual * $registroPorPagina - $registroPorPagina;
            $fim = $registroPorPagina;
            $limit = "LIMIT {$inicio},{$fim}";
        }

        $q = $this->Db->query("SELECT {$top} {$camposColunas} {$tabelaT} {$join} {$where} {$and} {$orderby} {$limit}");
        $q->setFetchMode(PDO::FETCH_ASSOC);

        $query = "SELECT (1) FROM {$tabelaT} {$join} {$where} {$and}";
        $total = $this->Db->query("SELECT COUNT(1) FROM ($query) x")->fetchColumn();

        $paginas = $total / $registroPorPagina;
        $paginas = ceil($paginas);

        $resultado = ['dados' => $q->fetchAll(), 'totalRegistro' => intval($total), 'totalPaginas' => $paginas, 'paginaAtual' => $paginaAtual, 'proximaPagina' => $paginaAtual + 1, 'qtdPorPagina' => $registroPorPagina];
        return $resultado;
    }

    public function codigoMax($tabela)
    {
        $result = $this->read(null, array('MAX(codigo)' => ''), $tabela, null, null, null, null, null);
        $valor = $result[0]["MAX(codigo)"];

        if ($valor <= 1) {
            $max = 1;
        } else {
            $max = $valor;
        }

        return $max;
    }

    public function retornaCodigoDeErroBanco($registro)
    {
        switch ($registro) {
            case 1062:
                $this->retornoCodigoErroBanco = "Este registro já existe na base de dados. Não é permitida duplicidade!";
                break;

            case 1451:
                $this->retornoCodigoErroBanco = "Não foi possível excluir este registro porque ele está relacionado a outros que não foram excluídos!";
                break;

            case 1054:
                $this->retornoCodigoErroBanco = "A coluna especificada não existe no banco de dados!";
                break;

            default:
                $this->retornoCodigoErroBanco = "Operação inválida!";
                break;
        }
    }

    public static function configuracao()
    {
        $conf = array(
            0 => array(
                // Banco de dados para teste
                'conexaoDb' => array(
                    'host' => 'mysql:host=222.222.1.21;dbname=rensoftware_portal',
                    'usuario' => 'portalrennovo',
                    'senha' => '1',
                ),
                // 'conexaoDb' => array(
                //     'host'    => 'mysql:host=ambiente.cywyf1a1eaq1.sa-east-1.rds.amazonaws.com;dbname=rensoftware_portal',
                //     'usuario' => 'portalren',
                //     'senha'   => 'w0Q2DZcG6w0u2024',
                // ),

                'conexaoIContabil' => array(
                    'host' => 'mysql:host=222.222.1.21;dbname=apiIntegrador',
                    'usuario' => 'root',
                    'senha' => '1',
                ),

                // 'conexaoIContabil' =>
                //   array (
                //       'host' => 'mysql:host=sifiscal.cywyf1a1eaq1.sa-east-1.rds.amazonaws.com;dbname=integradorProducao',
                //       'usuario' => 'sifiscal02',
                //       'senha' => 'bcxrnlRp7G',
                //   ),

                // Local
                'conexaoSceFocus' => [
                    'host' => 'mysql:host=222.222.1.21;dbname=rensoftwarePortal_sceFocus',
                    'usuario' => 'root',
                    'senha' => '1',
                ],
                // Produção
                // 'conexaoSceFocus' => [
                // 'host'    => 'mysql:host=222.222.1.21;dbname=rensoftwarePortal_sceFocus',
                // 'usuario' => 'root',
                // 'senha'   => '1',
                // ],

                // Local
                'configuracaoCliente' => [
                    'host' => 'mysql:host=222.222.1.21;dbname=configuracaoCliente',
                    'usuario' => 'root',
                    'senha' => '1',
                ],
                // Produção
                // 'configuracaoCliente' => [
                //     'host'    => 'mysql:host=sifiscal.cywyf1a1eaq1.sa-east-1.rds.amazonaws.com;dbname=configuracaoCliente',
                //      'usuario' => 'portalrennovo',
                //      'senha'   => 'Hn4kbg@L283kavW',
                // ],


                // Local
                'conexaoSite' => [
                    'host' => 'mysql:host=222.222.1.21;dbname=gestao_site_rensoftware',
                    'usuario' => 'root',
                    'senha' => '1',
                ],

                'NotaDeVersao' => array(
                    'host' => 'mysql:host=222.222.1.21;dbname=NotaDeVersao',
                    'usuario' => 'root',
                    'senha' => '1',
                ),

                // 'gestaoEvento' => array(
                //     'host' => 'mysql:host=34.199.25.87;dbname=gestaoEvento',
                //     'usuario' => 'root',
                //     'senha' => 'scdfe@2143',
                // ),

                'gestaoEvento' => array(
                    'host' => 'mysql:host=222.222.1.21;dbname=gestaoEvento',
                    'usuario' => 'root',
                    'senha' => '1',
                ),

                'versaoSistema' => array(
                    'tipo' => 0,
                    'v' => '1.0.1.1',
                    'descricao' => 'Desenvolvimento',
                ),
                'autenticacaoControllers' => array(
                    'email' => 'supadmin@rensoftware.com.br',
                    'senha' => '1',
                ),
                'solicitacaoBoleto' => array(
                    'email' => 'jornilson.menezes@rensoftware.com.br',
                ),
                'urlAppExterna' => array(
                    'vcontrol' => 'http://vcontrol.rensoftware.com.br/vcontrol/logincript',
                    'sendSms' => 'http://vcontrol.rensoftware.com.br/portalsendsms/logincript',
                    'icontabil' => 'http://sifiscal.rensoftware.com.br/integracao/',
                ),
                'urlLogautApps' => array(
                    'vcontrol' => 'http://vcontrol.rensoftware.com.br/vcontrol/logout',
                    'sendSms' => 'http://vcontrol.rensoftware.com.br/portalsendsms/logout',
                    'icontabil' => 'http://sifiscal.rensoftware.com.br/integracao/sair',
                ),
                'notificaAPIwhats' =>
                array(
                    'url' => 'http://apiwhatsappwqertunvsasdfnova.rensoftware.com.br:8036/sendText',
                ),
                'urlApi' => array(
                    'sms' => 'http://vcontrol.rensoftware.com.br/portalsendsms/api/v1/envio/enviar',
                    'email' => 'http://vcontrol.rensoftware.com.br/portalsendsms/api/v1/email/enviar',
                    'sceFocus' => 'http://scefocus.rensoftware.com.br/api/Device/',

                    // 'solicitaChaveLiberacaoClienteE' => 'http://apis-e.rensoftware.com.br:1099/api/LiberarPorRenegociacao',
                    // 'solicitaChaveLiberacaoClienteA' => 'http://apis-a.rensoftware.com.br:1099/api/LiberarPorRenegociacao',

                    'solicitaChaveLiberacaoClienteE' => 'http://222.222.3.203:8085/api/LiberarPorRenegociacao',
                    'solicitaChaveLiberacaoClienteA' => 'http://222.222.3.203:8085/api/LiberarPorRenegociacao',

                    // 'solicitaChaveLiberacaoGeralE' => 'http://apis-e.rensoftware.com.br:1099/api/ChaveLiberacao/',
                    // 'solicitaChaveLiberacaoGeralA' => 'http://apis-a.rensoftware.com.br:1099/api/ChaveLiberacao/',

                    'solicitaChaveLiberacaoGeralE' => 'http://222.222.3.203:8085/api/ChaveLiberacao/',
                    'solicitaChaveLiberacaoGeralA' => 'http://222.222.3.203:8085/api/ChaveLiberacao/',

                    'solicitaAlteracaoMacE' => 'http://222.222.3.203:8085/api/IDServidor/',
                    'solicitaAlteracaoMacA' => 'http://222.222.3.203:8085/api/IDServidor/',
                    // 'solicitaAlteracaoMacE' => 'http://apis-e.rensoftware.com.br:1099/api/IDServidor/',
                    // 'solicitaAlteracaoMacA' => 'http://apis-a.rensoftware.com.br:1099/api/IDServidor/',

                    'apiServico' => 'http://222.222.1.23:8081',
                    'apiServicoliberacaoSCE' => 'http://222.222.1.23:8081/liberacaoSCE/',
                    // 'apiCobranca' => 'http://222.222.3.32:49209/api/boleto/',
                    // 'apiCobranca' => 'http://222.222.3.203:8082/api/boleto/',
                    'apiCobranca' => 'http://apicobrancarennovasegura.rensoftware.com.br/api/boleto/',

                    'easyren' => 'https://app.easyren.com.br',
                    //'easyren' => 'http://222.222.3.203:8083',
                    // 'easyren'     => '222.222.3.32:52114',

                    // 'easyrenApp2'     => 'https://app2.easyren.com.br',
                    'easyrenApp2' => 'http://222.222.3.203:8083',

                    // 'easyrenApp2'     => '222.222.3.32:52114',

                    'ApiNFSeRensoftware' => 'http://222.222.1.24:8085/api/',
                    // 'ApiNFSeRensoftware' => 'http://apinfeinsegurasdd79644fravb125.rensoftware.com.br:8080/',

                    // 'ApiEcliente' => 'http://222.222.1.27/api/getcliente',
                    'ApiEcliente' => 'http://ecliente.rensoftware.com.br/api/getcliente',
                    "ApiIntegraSistemaContabil" => "http://54.233.80.215:8081",
                ),

                //verifica se o envio de email com boleto é para o cliente ou para teste Rensofware
                "envioEmailBoleto" => "teste",

                "ambienteApiCobranca" => "1",

                'autenticaApiSms' => array(
                    'token_app' => 'A4fol741q9u8g5l6nxl65',
                ),
                'autenticaApiEmail' => array(
                    'token_app' => 'A4fol741q9u8g5l6nxl65',
                ),
                'autenticaApiSceFocus' => array(
                    'token_app' => 'Token Ah37o18t538pkah1vs9qx',
                ),
                'credencialAws' => array(
                    'key' => 'AKIAJXHTYZUORAQAPV5Q',
                    'secret' => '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',
                    'region' => 'sa-east-1',
                ),
                'bucketLocal' => array(
                    'imgPadrao' => '/public/img/padrao.jpg',
                ),
                'bucketAction' => array(
                    'protocolo' => 'http://',
                    'urlPublica' => 's3-sa-east-1.amazonaws.com',
                    'urlS3' => 'https://s3-sa-east-1.amazonaws.com/',
                    'downloadApp' => 'vcontrol.producao',
                    'downloadAppPasta' => 'anexos/arquivos/',
                    'arquivoApp' => 'vcontrol.producao/anexos/arquivos',
                    'iconeApp' => 'portal.test.br/imgaplicativo',
                    'pastaIcone' => 'imgaplicativo',
                    'bucketIcone' => 'portal.test.br',
                    'perfilUsuario' => 'portal.test.br/perfil',
                    'bucketPerfil' => 'portal.test.br',
                    'pastaPerfil' => 'perfil',
                    'noticia' => 'portal.producao/imgnoticia',
                    'bucketNoticia' => 'portal.producao',
                    'pastaNoticia' => 'imgnoticia',
                    'anexoPedido' => 'portal.privado',
                    'modeloDocumento' => 'portal.test.br',
                    'bucketModeloDocumento' => 'portal.test.br',
                    'pastaModeloDocumento' => 'modelosdocumentos',
                    'materiaisGraficos' => 'portal.test.br/materiaisGraficos',
                    'bucketMateriaisGraficos' => 'portal.test.br',
                    'pastaMateriaisGraficos' => 'materiaisGraficos',
                    'cabecalhoDocumentos' => 'portal.test.br',
                    'pastaCabecalhoDocumentos' => 'modelosdocumentos/headerFooterDocs',
                    'arquivosDicasSolucoes' => 'arquivosDicasSolucoes',
                    'anexoAtendimento' => 'anexoAtendimento',
                    'bucketBoleto' => 'portal.test.br',
                    'pastaBoleto' => 'boletos',
                    'bucketPastaBoleto' => 'portal.test.br/boletos',
                    'sugestaoMelhorias' => 'portal.test.br',
                    'pastaSugestaoMelhorias' => 'sugestaoMelhorias',
                    'bucketPastaSugestaoMelhorias' => 'portal.test.br/sugestaoMelhorias',

                    'iContabil' => 'portal.test.br',
                    'pastaIContabil' => 'arquivos',
                    'bucketPastaIContabil' => 'portal.test.br/arquivos',

                    'bucketPastaGestaoProjeto' => 'portal.producao/gestaoProjetos',
                    'contatoLead' => 'portal.producao/anexoLead',
                    'notaVersao' => 'portal.producao/notaVersao',
                    'videosTreinamento' => 'portal.producao/videosTreinamento/img',
                    'documentosFuncionarios' => 'portal.producao/documentosFuncionarios',
                    'documentosFinanceiros' => 'portal.producao/documentosFinanceiros',
                    'arquivosSiteRensoftware' => 'portal.producao/arquivosSiteRensoftware',
                    'imagemPaginaRensoftware' => 'portal.producao/imagemPaginaRensoftware',
                    'videoPaginaRensoftware' => 'portal.producao/videoPaginaRensoftware',

                    // Acessar arquivos do Força de Vendas
                    'integracaoMobile' => 'integracao.mobile',

                    // 08/06/2020 - Thiago Barros - Implementação de notas fiscal de serviço
                    'rensoftware.nfse' => 'rensoftware.nfse',
                ),
                'webSocket' => array(
                    'socketStart' => false,
                    'socketKey' => 'zHcqFeghl5c0abPC5Hku81qGklyliFUiwdlv3M2z',
                    'socketHostCliente' => '222.222.3.80',
                    'socketHost' => '127.0.0.1',
                    'socketDir' => 'system/helpers/webSocketServeHelper.php',
                    'portaNotificacao' => 4444,
                    'portaChat' => 4441,
                ),
                'habilitarNotificacao' => array(
                    'email' => false,
                    'sms' => false,
                ),
                'startNotificacaoAuto' => array(
                    'onOff' => false,
                ),
                'startNotificacaoEmailSms' => array(
                    'enviarEmailSms' => false,
                ),
                'msgNovaIndicacaoProspect' => array(
                    'titulo' => 'Olá <b>RnomeRevendaR<b>',
                    'assunto' => 'Nova indicação de prospect para você',
                    'msgEmail' => 'Você recebeu uma nova indicação de prospect por <b>RnomeParceiroR.</b>Favor acesse seu ambiente Rensoftware para aceitar ou recusar.',
                    'msgSms' => 'Rensoftware informa: Olá RnomeRevendaR. Você recebeu uma nova indicação de prospect por parte do parceiro RnomeParceiroR.',
                    'msgPopUp' => 'RnomeParceiroR realizou uma indicação de prospect.',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgRespostaIndicacaoProspect' => array(
                    'titulo' => 'Olá <b>RnomeParceiroR</b>',
                    'assunto' => 'A revenda RrespostaR a indicação de prospect',
                    'msgEmail' => 'A revenda <b>RnomeRevendaR RrespostaR</b> a indicação do prospect <b>RclienteR</b>. Acesse seu ambiente Rensoftware e saiba mais.',
                    'msgSms' => 'Rensoftware informa: Olá RnomeParceiroR. A revenda RnomeRevendaR RrespostaR a indicação do prospect RclienteR.',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgNovoProspect' => array(
                    'titulo' => 'Novo <b>prospect</b>',
                    'assunto' => 'A revenda RnomeRevendaR cadastrou um novo prospect',
                    'msgEmail' => 'A revenda <b>RnomeRevendaR</b> realizou o cadastro do prospect <b>RclienteR</b>. Acesse seu ambiente Rensoftware e saiba mais.',
                    'msgSms' => 'Rensoftware informa: A revenda RnomeRevendaR realizou o cadastro do prospect RclienteR',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgPedidoGerado' => array(
                    'titulo' => '<b>Pedido RacaoR</b>',
                    'assunto' => 'Pedido aguardando validação',
                    'msgEmail' => 'O pedido nº <b>RpedidoR</b> foi RacaoR e está aguardando validação. Acesse seu ambiente Rensoftware e saiba mais.',
                    'msgSms' => 'Rensoftware informa: O pedido nº RpedidoR foi RacaoR e está aguardando validação',
                ),
                'msgValidaPedido' => array(
                    'titulo' => 'Pedido <b>RstatusR</b>',
                    'assunto' => 'Pedido RstatusR pela matriz',
                    'msgEmail' => 'O pedido referente ao cliente <b>RclienteR</b> foi RstatusR pela matriz. Acesse seu ambiente Rensoftware e saiba mais.<br><b>Nº Pedido: RnumeroPedidoR</b>',
                    'msgSms' => 'Rensoftware informa: O pedido referente ao cliente RclienteR foi RstatusR pela matriz.',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgValidaAnexo' => array(
                    'titulo' => 'Olá <b>RnomeRevendaR<b>',
                    'assunto' => 'Contrato RstatusR pela matriz',
                    'msgEmail' => 'O contrato referente ao pedido <b>RnumeroPedidoR</b> foi <b>RstatusR</b> pela matriz. <b>RmotivoReprovaR</b>',
                    'msgSms' => 'Rensoftware informa: O contrato referente ao pedido RnumeroPedidoR foi RstatusR pela matriz.',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgNovoAtendimento' => array(
                    'titulo' => 'Olá',
                    'assunto' => 'Existe um novo atendimento protocolo: RprotocoloR. RpessoaSolicitanteR',
                    'msgEmail' => 'Existe um novo atendimento protocolo: RprotocoloR. <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                    'msgSms' => 'Rensoftware informa: Existe um novo atendimento protocolo: RprotocoloR, solicitante: RpessoaSolicitanteR, atendente: RatendenteR',
                    'msgPopUp' => 'Novo atendimento protocolo: RprotocoloR. <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgEncaminharAtendimento' => array(
                    'titulo' => 'Olá',
                    'assunto' => 'Atendimento protocolo: RprotocoloR. RpessoaSolicitanteR Encaminhado',
                    'msgEmail' => 'Atendimento protocolo: RprotocoloR. Encaminhado  <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                    'msgSms' => 'Rensoftware informa: Atendimento Encaminhado protocolo: RprotocoloR, solicitante: RpessoaSolicitanteR, atendente: RatendenteR',
                    'msgPopUp' => 'Atendimento Encaminhado. <br> protocolo: RprotocoloR. <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'msgNovoDicaSolucao' => array(
                    'titulo' => 'Olá',
                    'assunto' => 'Nova dica e solução de problema aguardando aprovação',
                    'msgEmail' => 'Existe uma nova dica ou solução de problema aguardando aprovação: RproblemaR',
                    'msgSms' => 'Rensoftware informa: Nova dica e solução de problema aguardando aprovação: RproblemaR',
                    'msgPopUp' => 'Nova dica e solução de problema aguardando aprovação. RproblemaR',
                    'enviarEmail' => false,
                    'enviarSms' => false,
                ),
                'GatewayPagPagarme' => array(
                    'apiKey' => 'asdasdasd',
                    'postBackRetorno' => '',
                ),

                'd4sign' => [
                    // Rensoftware Produção
                    'urlBase' => 'https://secure.d4sign.com.br/api/v1/',
                    'getParameterToken' => '?tokenAPI=live_5f74de9ac8b6e4317a6c14c672d3509a7ccd89c42c9707f02e8ff4f4b72e002c&cryptKey=live_crypt_sEMQffPdha6e7xeu77VG5imEngQ2iqVX',

                    'contratoDigital' => [
                        'cofrePadrao' => '13809c0d-3489-4539-afc6-2c10928bb6ec',
                        'nomeDocumento' => 'Contrato EasyRen',
                        'codigoTemplate' => 'NzU2NA==',
                    ]
                ],

                // 'd4sign' => [
                //     // Rensoftware Teste
                //     'urlBase'            => 'https://secure.d4sign.com.br/api/v1/',
                //     'getParameterToken'  => '?tokenAPI=live_1c58491187c593ffd7e9d16e2e77c062db1c84126cc6a32a4e8b780253aa0f3f&cryptKey=live_crypt_SMlf0PIEsjgPhS7IFPkFCraP2NsP3SZV',

                //     'contratoDigital' => [

                //         'cofrePadrao'    => 'bce00831-843c-4ed3-959b-3f633303482d',
                //         'nomeDocumento'  => 'Contrato EasyRen',
                //         'codigoTemplate' => 'NzU2NA==',
                //     ]
                // ],

                'configBancosEasyRen' => [
                    //'bancoPadraoEasyRenContador' => 'CONTADOR',
                    'bancoPadraoEasyRenContador' => 'BANCO1',
                    'bancoPadraoEasyRenCliente' => 'BANCO1',
                    'bancoPadraoEasyRenClienteHibrido' => 'BANCO1',
                    'bancoPadraoDemoLeadEvento' => 'DEMONSTRACAOCLIENTE',
                    'bancoPadraoDemostracao' => 'DEGUSTACAO',
                ],
                'folderBannerConfig' => [
                    'diretorioDestino' => 'public/banner/',
                    'url' => 'https://ambiente.rensoftware.com.br/public/banner/',
                    'bannerName' => 'BannerApp.png',

                ],



                'AcessosPersonalizados' => [
                    'interno.vendas.rensoftware.com.br:8080' => [
                        [
                            'forcaDeVendas' => 140,
                        ],
                    ],
                    'interno.treinamento.rensoftware.com.br:8080' => [
                        [
                            'treinamento' => 144,
                        ],
                    ],
                    'interno.scefocus.rensoftware.com.br:8080' => [
                        [
                            'SceFocus' => 155,
                        ],
                    ],


                    // 'vendas.rensoftware.com.br' => [
                    //     [
                    //         'forcaDeVendas' => 140,
                    //     ],
                    // ],
                    // 'treinamento.rensoftware.com.br' => [
                    //     [
                    //         'treinamento' => 144,
                    //     ],
                    // ],
                    // 'scefocus.rensoftware.com.br' => [
                    //     [
                    //         'SceFocus' => 155,
                    //     ],
                    // ],
                ],

                'PaginasPersonalizadas' => [
                    157 => 'meusDocumentos',
                ],
            ),
        );

        if (is_null($conf[0])) {
            echo "Não foi possível ler o arquivo webConfig";
        } else {
            return $conf[0];
  