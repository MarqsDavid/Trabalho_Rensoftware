<?php

    class Model
    {
        protected $Db;
        public $_tabela;
        public $origemConexao = null;

        //* CONEXÃO BANCO DE DADOS
        
        public function __construct()
        {
            $parametros = $this->configuracao();

            //se o paramtro origem conexao for null conecta no banco do ambiente web
            if (is_null($this->origemConexao)) {
                //* BANCO DE DADOS
                $hostdb    	 = $parametros['conexaoDb']['host'];
                $user 	   	 = $parametros['conexaoDb']['usuario'];
                $passwordy 	 = $parametros['conexaoDb']['senha'];
            }
            //se nao for null conecta no banco do integrador contabil
            elseif ($this->origemConexao == 'iContabil') {
                //* BANCO DE DADOS
                $hostdb    	 = $parametros['conexaoIContabil']['host'];
                $user 	   	 = $parametros['conexaoIContabil']['usuario'];
                $passwordy 	 = $parametros['conexaoIContabil']['senha'];
            }
            
            $meta = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');
            try {
                $this->Db = new PDO($hostdb, $user, $passwordy, $meta);
                $this->Db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
            } catch (PDOException $e) {
                echo $e->getMessage();
                echo $e->errorInfo();
            }
        }

        
        //* GRUD

        //* INSERIR DADOS NO BANCO DE DADOS
        public function insert($tabela = null, array $dados)
        {
            $tabela = ($tabela != null ? "{$tabela}" : "");

            $campos = implode(",", array_keys($dados));

            foreach ($dados as $keys => $values) {
                $itens[] = addslashes($values);
            }

            $valores = "'".implode("','", $itens)."'";

            return $this->Db->query("INSERT INTO {$tabela} {$this->_tabela} ({$campos}) VALUES ({$valores})");
        }

        //* CONSULTAR DADOS DO BANCO DE DADOS
        public function read($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $limit = null)
        {
            $camposColunas = implode(",", array_keys($colunas));

            $top             = ($top           != null ? "{$top}"                    : "");
            $camposColunas   = ($camposColunas != null ? "{$camposColunas} FROM"     : "* FROM");
            $tabela          = ($tabela        != null ? "{$tabela}"                 : "");
            $where           = ($where         != null ? "WHERE {$where}"            : "");
            $join            = ($join          != null ? "{$join}"                   : "");
            $and             = ($and           != null ? "{$and}"                    : "");
            $orderby         = ($orderby       != null ? "ORDER BY {$orderby}"       : "");
            $limit           = ($limit         != null ? "LIMIT {$limit}"            : "");

            if ($tabela == null) {
                $tabelaT = $this->_tabela;
            } else {
                $tabelaT = $tabela;
            }

            $q = $this->Db->query("SELECT {$top} {$camposColunas} {$tabelaT} {$join} {$where} {$and} {$orderby} {$limit}");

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
            return $this->Db->query(" UPDATE {$tabela} {$this->_tabela} SET {$campos} WHERE {$where} ");
        }

        //* DELETE REGISTRO DO BANCO DE DADOS
        public function delete($Where)
        {
            return $this->Db->query(" DELETE FROM {$this->_tabela} WHERE {$Where} ");
        }

        public function readPaginate($top = null, $colunas = null, $tabela = null, $join = null, $where = null, $and = null, $orderby = null, $registroPorPagina)
        {
            $camposColunas = implode(",", array_keys($colunas));
            $top             = ($top           != null ? "{$top}"                    : "");
            $camposColunas   = ($camposColunas != null ? "{$camposColunas} FROM"     : "* FROM");
            $tabela          = ($tabela        != null ? "{$tabela}"                 : "");
            $where           = ($where         != null ? "WHERE {$where}"            : "");
            $join            = ($join          != null ? "{$join}"                   : "");
            $and             = ($and           != null ? "{$and}"                    : "");
            $orderby         = ($orderby       != null ? "ORDER BY {$orderby}"       : "");

            if ($tabela == null) 
            {
                $tabelaT = $this->_tabela;
            } 
            else 
            {
                $tabelaT = $tabela;
            }

            //chama paginação
            $paginas = $this->listaNumPaginacao($tabelaT, $join, $where, $and, $registroPorPagina);
            
            if (!is_null($paginas['limite'])) 
            {
                $limit = "LIMIT {$paginas['limite']},{$registroPorPagina}";
            }

            $q = $this->Db->query("SELECT {$top} {$camposColunas} {$tabelaT} {$join} {$where} {$and} {$orderby} {$limit}");
            $q->setFetchMode(PDO::FETCH_ASSOC);
            $resultado = $q->fetchAll();
            $resultado = ['dados' => $resultado, 'paginacao' => $paginas['paginaNumero']];
            return $resultado;
        }

        public function listaNumPaginacao($tabela = null, $join = null, $where = null, $and = null, $registroPorPagina)
        {

            //parametro da url
            $Source = array('%5B', '%5D');
            $Replace = array('[', ']');
            $requestStr = str_replace($Source, $Replace, $_SERVER[REQUEST_URI]);
            $getString = str_replace('?', '', strstr($requestStr, "?"));
            parse_str($getString, $getArray);

            if (!isset($getArray['pag']) || $getArray['pag'] == 1) {
                $limite = 0;
            } else {
                $a = $getArray['pag']-1;
                $limite = $a*$registroPorPagina;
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
                     <a href="'.$url.'?'.http_build_query($primeiro).'" aria-label="Primeiro">
                     <span aria-hidden="true">&laquo;</span>
                     </a>
                     </li>';

                $pagAtual = $getArray['pag'];

                //esta condição serve para controlar que o contador de paginas exibia no maximo 8 contagens de paginas
                //se a posicao atuao for menor ou igual a quatro é montrado 8 contagens apartir da pagina 1
                if ($pagAtual <= 4) {
                    $iniPaginate = 1;
                    $fimPaginate = $pagAtual+8;
                }
                //se for maior que 4 é exibido 4 paginas a mais e 4 a menos apartir da pagina atual
                else {
                    $iniPaginate = $pagAtual-4;
                    $fimPaginate = $pagAtual+4;
                }

                for ($i = $iniPaginate; $i <= $paginas && $i <= $fimPaginate; $i++) 
                {
                    //altera valor do parametro get para a numeração da paginação
                    $getArray['pag'] = $i;
                    //gera a querystring do array
                    $parametroUrl = http_build_query($getArray);
                    //remota a url
                    $link = $url.'?'.$parametroUrl;

                    //se for igual ao da url marca como active
                    if ($pagAtual == $i) 
                    {
                        $ativo = 'active';
                    } else 
                    {
                        $ativo = '';
                    }

                    $html .= '<li class="'.$ativo.'"><a href="'.$link.'">'.$i.'</a></li>';
                }

                $ultimo = $getArray;
                $ultimo['pag'] = $paginas;
                $html .= '
                        <li>
                            <a href="'.$url.'?'.http_build_query($ultimo).'" aria-label="Último">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <li>
                    </ul>
                        <small class="pull-right">Mostrando '.$registroPorPagina.' de '.$total.' registros</small>
                </nav>
                ';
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

        public static function configuracao()
        {
            $conf = array(
                0 =>
                    array(
                        'conexaoDb' =>
                            array(
                                'host' => 'mysql:host=ambiente.cywyf1a1eaq1.sa-east-1.rds.amazonaws.com;dbname=rensoftware_portal',
                                'usuario' => 'portalren',
                                'senha' => 'w0Q2DZcG6w0u',
                            ),
                        'conexaoIContabil' =>
                            array(
                                'host' => 'mysql:host=sifiscal.cywyf1a1eaq1.sa-east-1.rds.amazonaws.com;dbname=apiIntegrador',
                                'usuario' => 'sifiscal02',
                                'senha' => 'bcxrnlRp7G',
                            ),
                        'versaoSistema' =>
                            array(
                                'tipo' => 1,
                                'v' => '1.0.1.1',
                                'descricao' => 'Produção',
                            ),
                        'autenticacaoControllers' =>
                            array(
                                'email' => 'supadmin@rensoftware.com.br',
                                'senha' => '1',
                            ),
                        'solicitacaoBoleto' =>
                            array(
                                'email' => 'financeiro@rensoftware.com.br',
                            ),
                        'urlAppExterna' =>
                            array(
                                'vcontrol' => 'http://vcontrol.rensoftware.com.br/vcontrol/logincript',
                                'sendSms' => 'http://vcontrol.rensoftware.com.br/portalsendsms/logincript',
                                'icontabil' => 'http://sifiscal.rensoftware.com.br/integracao/',
                            ),
                        'notificaAPIwhats' =>
                            array(
                                'url' => 'http://apiwhatsappwqertunvsasdfnova.rensoftware.com.br:8036/sendText',
                            ),
                        'urlApi' =>
                            array(
                                'sms' => 'http://vcontrol.rensoftware.com.br/portalsendsms/api/v1/envio/enviar',
                                'email' => 'http://vcontrol.rensoftware.com.br/portalsendsms/api/v1/email/enviar',
                                'sceFocus' => 'http://scefocus.rensoftware.com.br/api/Device/',
                                'solicitaChaveLiberacaoClienteE' => 'http://apis-e.rensoftware.com.br:1099/api/LiberarPorRenegociacao',
                                'solicitaChaveLiberacaoClienteA' => 'http://apis-a.rensoftware.com.br:1099/api/LiberarPorRenegociacao',
                                'solicitaChaveLiberacaoGeralE' => 'http://apis-e.rensoftware.com.br:1099/api/ChaveLiberacao/',
                                'solicitaChaveLiberacaoGeralA' => 'http://apis-a.rensoftware.com.br:1099/api/ChaveLiberacao/',

                                'solicitaAlteracaoMacE' => 'http://apis-e.rensoftware.com.br:1099/api/IDServidor/',
                                'solicitaAlteracaoMacA' => 'http://apis-a.rensoftware.com.br:1099/api/IDServidor/',
                            ),
                        'autenticaApiSms' =>
                            array(
                                'token_app' => 'A4fol741q9u8g5l6nxl65',
                            ),
                        'autenticaApiEmail' =>
                            array(
                                'token_app' => 'A4fol741q9u8g5l6nxl65',
                            ),
                        'autenticaApiSceFocus' =>
                            array(
                                'token_app' => 'Token Ah37o18t538pkah1vs9qx',
                            ),
                        'credencialAws' =>
                            array(
                                'key' => 'AKIAIRLMRAJ3Q2Q4BUXA',
                                'secret' => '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',
                                'region' => 'sa-east-1',
                            ),
                        'bucketAction' =>
                            array(
                                'protocolo' => 'http://',
                                'urlPublica' => 's3-sa-east-1.amazonaws.com',
                                'urlS3' => 'https://s3-sa-east-1.amazonaws.com/',
                                'downloadApp' => 'vcontrol.producao',
                                'downloadAppPasta' => 'anexos/arquivos/',
                                'arquivoApp' => 'vcontrol.producao/anexos/arquivos',
                                'iconeApp' => 'portal.producao/imgaplicativo',
                                'pastaIcone' => 'imgaplicativo',
                                'bucketIcone' => 'portal.producao',
                                'perfilUsuario' => 'portal.producao/perfil',
                                'bucketPerfil' => 'portal.producao',
                                'pastaPerfil' => 'perfil',
                                'noticia' => 'portal.producao/imgnoticia',
                                'bucketNoticia' => 'portal.producao',
                                'pastaNoticia' => 'imgnoticia',
                                'anexoPedido' => 'portal.privado',
                                'modeloDocumento' => 'portal.producao',
                                'bucketModeloDocumento' => 'portal.producao',
                                'pastaModeloDocumento' => 'modelosdocumentos',
                                'materiaisGraficos' => 'portal.producao/materiaisGraficos',
                                'bucketMateriaisGraficos' => 'portal.producao',
                                'pastaMateriaisGraficos' => 'materiaisGraficos',
                                'cabecalhoDocumentos' => 'portal.producao',
                                'pastaCabecalhoDocumentos' => 'modelosdocumentos/headerFooterDocs',
                                'bucketBoleto' => 'portal.producao',
                                'pastaBoleto' => 'boletos',
                                'bucketPastaBoleto' => 'portal.producao/boletos',
                                'sugestaoMelhorias' => 'portal.producao',
                                'pastaSugestaoMelhorias' => 'sugestaoMelhorias',
                                'bucketPastaSugestaoMelhorias' => 'portal.producao/sugestaoMelhorias',
                                'iContabil' => 'sifiscal',
                                'pastaIContabil' => 'arquivos',
                                'bucketPastaIContabil' => 'sifiscal/arquivos',
                            ),
                        'webSocket' =>
                            array(
                                'socketStart' => false,
                                'socketKey' => 'zHcqFeghl5c0abPC5Hku81qGklyliFUiwdlv3M2z',
                                'socketHostCliente' => 'ambiente.rensoftware.com.br',
                                'socketHost' => '127.0.0.1',
                                'socketDir' => 'system/helpers/webSocketServeHelper.php',
                                'portaNotificacao' => 4444,
                                'portaChat' => 4441,
                            ),
                        'habilitarNotificacao' =>
                            array(
                                'email' => true,
                                'sms' => true,
                            ),
                        'startNotificacaoAuto' =>
                            array(
                                'onOff' => true,
                            ),
                        'startNotificacaoEmailSms' =>
                            array(
                                'enviarEmailSms' => true,
                            ),
                        'msgNovaIndicacaoProspect' =>
                            array(
                                'titulo' => 'Olá <b>RnomeRevendaR<b>',
                                'assunto' => 'Nova indicação de prospect para você',
                                'msgEmail' => 'Você recebeu uma nova indicação de prospect por <b>RnomeParceiroR.</b>Favor acesse seu ambiente Rensoftware para aceitar ou recusar.',
                                'msgSms' => 'Rensoftware informa: Olá RnomeRevendaR. Você recebeu uma nova indicação de prospect por parte do parceiro RnomeParceiroR.',
                                'msgPopUp' => 'RnomeParceiroR realizou uma indicação de prospect.',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'msgRespostaIndicacaoProspect' =>
                            array(
                                'titulo' => 'Olá <b>RnomeParceiroR</b>',
                                'assunto' => 'A revenda RrespostaR a indicação de prospect',
                                'msgEmail' => 'A revenda <b>RnomeRevendaR RrespostaR</b> a indicação do prospect <b>RclienteR</b>. Acesse seu ambiente Rensoftware e saiba mais.',
                                'msgSms' => 'Rensoftware informa: Olá RnomeParceiroR. A revenda RnomeRevendaR RrespostaR a indicação do prospect RclienteR.',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'msgNovoProspect' =>
                            array(
                                'titulo' => 'Novo <b>prospect</b>',
                                'assunto' => 'A revenda RnomeRevendaR cadastrou um novo prospect',
                                'msgEmail' => 'A revenda <b>RnomeRevendaR</b> realizou o cadastro do prospect <b>RclienteR</b>. Acesse seu ambiente Rensoftware e saiba mais.',
                                'msgSms' => 'Rensoftware informa: A revenda RnomeRevendaR realizou o cadastro do prospect RclienteR',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'msgPedidoGerado' =>
                            array(
                                'titulo' => '<b>Pedido RacaoR</b>',
                                'assunto' => 'Pedido aguardando validação',
                                'msgEmail' => 'O pedido nº <b>RpedidoR</b> foi RacaoR e está aguardando validação. Acesse seu ambiente Rensoftware e saiba mais.',
                                'msgSms' => 'Rensoftware informa: O pedido nº RpedidoR foi RacaoR e está aguardando validação',
                            ),
                        'msgValidaPedido' =>
                            array(
                                'titulo' => 'Pedido <b>RstatusR</b>',
                                'assunto' => 'Pedido RstatusR pela matriz',
                                'msgEmail' => 'O pedido referente ao cliente <b>RclienteR</b> foi RstatusR pela matriz. Acesse seu ambiente Rensoftware e saiba mais.<br><b>Nº Pedido: RnumeroPedidoR</b>',
                                'msgSms' => 'Rensoftware informa: O pedido referente ao cliente RclienteR foi RstatusR pela matriz.',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'msgValidaAnexo' =>
                            array(
                                'titulo' => 'Olá <b>RnomeRevendaR<b>',
                                'assunto' => 'Contrato RstatusR pela matriz',
                                'msgEmail' => 'O contrato referente ao pedido <b>RnumeroPedidoR</b> foi <b>RstatusR</b> pela matriz. <b>RmotivoReprovaR</b>',
                                'msgSms' => 'Rensoftware informa: O contrato referente ao pedido RnumeroPedidoR foi RstatusR pela matriz.',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'msgNovoAtendimento' =>
                            array(
                                'titulo' => 'Olá',
                                'assunto' => 'Existe um novo atendimento protocolo: RprotocoloR. RpessoaSolicitanteR',
                                'msgEmail' => 'Existe um novo atendimento protocolo: RprotocoloR. <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                                'msgSms' => 'Rensoftware informa: Existe um novo atendimento protocolo: RprotocoloR, solicitante: RpessoaSolicitanteR, atendente: RatendenteR',
                                'msgPopUp' => 'Novo atendimento protocolo: RprotocoloR. <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'msgEncaminharAtendimento' =>
                            array(
                                'titulo' => 'Olá',
                                'assunto' => 'Atendimento protocolo: RprotocoloR. RpessoaSolicitanteR Encaminhado',
                                'msgEmail' => 'Atendimento protocolo: RprotocoloR. Encaminhado  <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                                'msgSms' => 'Rensoftware informa: Atendimento Encaminhado protocolo: RprotocoloR, solicitante: RpessoaSolicitanteR, atendente: RatendenteR',
                                'msgPopUp' => 'Atendimento Encaminhado. <br> protocolo: RprotocoloR. <br> Solicitante: RpessoaSolicitanteR <br> Atendente: RatendenteR',
                                'enviarEmail' => false,
                                'enviarSms' => false,
                            ),
                        'msgNovoDicaSolucao' =>
                            array(
                                'titulo' => 'Olá',
                                'assunto' => 'Nova dica e solução de problema aguardando aprovação',
                                'msgEmail' => 'Existe uma nova dica ou solução de problema aguardando aprovação: RproblemaR',
                                'msgSms' => 'Rensoftware informa: Nova dica e solução de problema aguardando aprovação: RproblemaR',
                                'msgPopUp' => 'Nova dica e solução de problema aguardando aprovação. RproblemaR',
                                'enviarEmail' => true,
                                'enviarSms' => true,
                            ),
                        'GatewayPagPagarme' =>
                            array(
                                'apiKey' => 'asdasdasd',
                                'postBackRetorno' => '',
                            ),
                            'folderBannerConfig' => [
                            'diretorioDestino' => 'public/banner/',
                            'url' => 'https://ambiente.rensoftware.com.br/public/banner/',
                            'bannerName' => 'BannerApp.png',

                            ],
                    ),
            );

            if (is_null($conf[0])) {
                echo "Não foi possível ler o arquivo webConfig";
            } else {
                return $conf[0];
            }
        }
    }
