<?php

class Controller extends System
{
    public $auth;
    public $db;
    public $converteData;
    public $protocolo;
    public $host;
    private $paginasPersonalizadas;
    private $dominiosPersonalizados;
    private $dominioDaRequisicao;

    protected function view($Nome, $Vars = null)
    {
        if (is_array($Vars) && count($Vars) > 0) 
        {
            extract($Vars, EXTR_PREFIX_ALL, 'view');
        }

        $File = VIEWS . $Nome . '.html';

        if (!file_exists($File)) 
        {
            die("View não existe.");
        }

        require_once($File);
    }

    protected function Init()
    {
        $this->dominioDaRequisicao = $this->Host();
        $this->dominiosPersonalizados = model::configuracao()['AcessosPersonalizados'];
        $this->paginasPersonalizadas = model::configuracao()['PaginasPersonalizadas'];

        $this->historicoUrl();
        $this->converteData  = new conversaoHelper();
        $this->converteData->ConvDate($Date = null);

        $this->auth = new authHelper();
        $this->auth->setLoginControllerAction('login', 'index')->checkLogin('redirect');

        $this->validaAcessoPortais();
        $this->VerificaPagina();
        $this->setEstadoUrl();
    }

    private function historicoUrl()
    {
        if (explode('/', $_SERVER['REQUEST_URI'])[1] != 'login') 
        {
            if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest')
            {
                //criar um cookie para armazenamento dessa sessão
                $_SESSION['historicoUrl'] = $_SERVER['REQUEST_URI'];
            }
        }
    }

    protected function VerificaPagina()
    {
        if (!in_array($this->dominioDaRequisicao, array_keys($this->dominiosPersonalizados))) 
        {
            $_SESSION['tipoUsuario'] = $this->auth->userData('tipo_usuario');
            $nomeController = '/' . $this->GetController() . '/index';
            $num            = $this->GetParam(date('Y'));
            $permissaoPagina = 0;

            if (!isset($this->paginasPersonalizadas[$num]) || $this->GetController() != $this->paginasPersonalizadas[$num]) 
            {                
                foreach ($_SESSION['dataPermissoes'] as $codigoPagina) 
                {
                    $codigo = array($codigoPagina['codigo']);
                    $url    = array($codigoPagina['url']);

                    if (in_array($nomeController, $url) and in_array($num, $codigo)) 
                    {
                        $permissaoPagina = 1;
                    }
                }      

                if ($permissaoPagina < 1) 
                {
                    $linkRedirect = '/login/index/ac/2/msg/Acesso negado!/status/0';

                    if (strpos($_SERVER['REDIRECT_URL'], '/Gestor/') > -1) 
                    {
                        $linkRedirect = "/Gestor/inicio/index/" . date('Y') . "/134";
                    }

                    header("Location: {$linkRedirect}");
                    exit;
                }
            }
        }
    }

    protected function VerificaAcao($acao = null, $exibirDescricaoDaAcao = false)
    {
     
        foreach ($_SESSION['dataPermissoesAcoes'] as $codigoAcao) {
            $tipoAcao = array($codigoAcao['tipo_acao']);

            if (in_array($acao, $tipoAcao)) {
                $permissaoAcao = 1;
            }
        }

     

        if ($permissaoAcao != 1) {
            $mensagemErro = "/Voce nao tem permissao para executar essa acao!";

            if ($exibirDescricaoDaAcao && !empty($acao)) {
                $acoesModel = new acoesModel();
                $acaoDB = $acoesModel->consultaAcoes(null, ["*" => ""], null, null, "codigo = {$acao}", null, null, null);

                if ($acaoDB) {
                    $mensagemErro .= " (Ação: {$acaoDB[0]['codigo']} - {$acaoDB[0]['nome']})";
                }
            }
            
            echo $mensagemErro;exit;
        } 
        
        return true;
    }

    public function VerificaAction($acoesVerifica)
    {
        foreach ($_SESSION['dataPermissoesAcoes'] as $codigoAcao) 
        {
            $tipoAcao[] = $codigoAcao['tipo_acao'];
        }

        $permissao = in_array($acoesVerifica, $tipoAcao) ? true : false;
        return $permissao;
    }

    public function VerificaActionGestor($acao)
    {
        foreach ($_SESSION['dataPermissoesAcoesGestor'] as $codigoAcao) 
        {
            $tipoAcao[] = $codigoAcao['codigo_acoes'];
        }

        $permissao = in_array($acao, $tipoAcao) ?  true : false;
        return $permissao;
    }

    public function VerificaPage($pageVerifica)
    {
        foreach ($_SESSION['dataPermissoes'] as $codigoPagina) 
        {
            $paginas[] = $codigoPagina['codigo'];
        }

        $permissao = in_array($pageVerifica, $paginas) ?  true : false;
        return $permissao;
    }

    public function Data()
    {
        TIMEZONE;
        $Data = date("Y-m-d");
        return $Data;
    }

    public function DataAdd($diaAdd)
    {
        TIMEZONE;
        $DataAdd = date("Y-m-d", strtotime("+" . $diaAdd . " day", strtotime("now")));
        return $DataAdd;
    }

    public function DataHora()
    {
        TIMEZONE;
        $DataAtual = date("Y-m-d H:i:s");
        return $DataAtual;
    }

    public function horaAtual()
    {
        TIMEZONE;
        $horaAtual = date("H:i:s");
        return $horaAtual;
    }

    public function DataHoraAgenda()
    {
        TIMEZONE;
        $DataAtualAgenda = date("Y-m-d H:i");
        return $DataAtualAgenda;
    }

    public function DataHoraBr()
    {
        TIMEZONE;
        $DataAtual = date("M d, Y H:i:s A");
        return $DataAtual;
    }

    public function DataPersonal($val)
    {
        $DataPersonal = date("{$val}");
        return $DataPersonal;
    }

    public function retornoDiferencaEntreDatas($dataInicio, $dataFinal)
    {
        if ($dataInicio == $dataFinal) 
        {
            return 0;
        }

        $diferenca = (strtotime($dataFinal) - strtotime($dataInicio));
        return (int)floor($diferenca / (60 * 60 * 24));
    }

    public function IdEntidade()
    {
        foreach ($_SESSION['dataEntidade'] as $entidade) 
        {
            $tipoEntidade    =    $entidade['tipoEntidade'];
            $codigoEntidade  =    $entidade['codigoEntidade'];
            return $codigoEntidade;
        }
    }

    public function TipoEntidade()
    {
        foreach ($_SESSION['dataEntidade'] as $entidadeTipo) 
        {
            $tipoEntidade    =    $entidadeTipo['tipo_entidade'];
            return $tipoEntidade;
        }
    }

    public function tamanhoArquivo($valor)
    {
        $i = 0;
        $tipos = array("B", "KB", "MB", "GB", "TB", "PB", "EB", "ZB", "YB");

        while (($valor / 1024) > 1) 
        {
            $valor = $valor / 1024;
            $i++;
        }

        return substr($valor, 0, strpos($valor, '.') + 4) . $tipos[$i];
    }

    public function comparaData($data1, $data2)
    {
        // se data no formato DD/MM/AAAA então converte para AAAA-MM-DD
        if (strstr($data1, "/")) 
        {
            $aux = explode("/", $data1);
            $data1 = $aux[2] . "-" . $aux[1] . "-" . $aux[0];
        }

        // se data no formato DD/MM/AAAA então converte para AAAA-MM-DD
        if (strstr($data2, "/")) 
        {
            $aux = explode("/", $data2);
            $data2 = $aux[2] . "-" . $aux[1] . "-" . $aux[0];
        }

        // verifica se data1 é maior que data2
        if ($data1 <= $data2) 
        {
            return true;
        } 
        else 
        {
            return false;
        }
    }

    public function limpaPasta($caminhoParaDiretorio)
    {
        $erros = array();
        // definindo o objeto que faz a iteração do diretório
        $diretorio = new RecursiveDirectoryIterator($caminhoParaDiretorio);
        // definindo o objeto que fará a iteração recursiva
        $arquivos = new RecursiveIteratorIterator($diretorio, RecursiveIteratorIterator::CHILD_FIRST);
        // iterando o objeto
        foreach ($arquivos as $arquivo) 
        {
            // verificando permissão, ou seja, se o arquivo pode ser modificado
            if ($arquivo->isWritable()) 
            {
                // verificamos se a iteração atual é de um diretório
                if ($arquivo->isDir()) 
                {
                    // se for, utilizamos rmdir para excluir
                    rmdir($arquivo->getPathname());
                    // senão, testamos se é um arquivo
                } 
                elseif ($arquivo->isFile()) 
                {
                    // para arquivos, utilizamos o unlink
                    unlink($arquivo->getPathname());
                }
                // caso o arquivo não possa ser modificado, gravamos na variável o nome do arquivo e a permissão do arquivo
            }
            else 
            {
                $erros[] = 'O arquivo ' . $arquivo->getPathname() . ' tem permissões ' . $arquivo->getPerms() . ' e não pode ser excluído.';
            }
        }
    }

    public function readConfig($modulo, $keyValor)
    {
        $config = file_get_contents(DIR_APLICACAO . '/app/conf/config.json');
        $arquivo = json_decode($config, true);

        foreach ($arquivo as $key => $value) 
        {
            $itens[] = json_decode($value['parametro'], true);
        }

        foreach ($itens as $key2 => $value2)
        {
            foreach ($value2[$modulo] as $key3 => $value3) 
            {
                print($value3[$keyValor]);
            }
        }
    }

    public function protocolo()
    {
        return 'http://';
    }


    protected function Host($key = 'HTTP_HOST')
    {
        return $this->host = $_SERVER[$key];
    }

    public function getHost(array $val)
    {
        $indicesServer = array(
            'PHP_SELF',
            'argv',
            'argc',
            'GATEWAY_INTERFACE',
            'SERVER_ADDR',
            'SERVER_NAME',
            'SERVER_SOFTWARE',
            'SERVER_PROTOCOL',
            'REQUEST_METHOD',
            'REQUEST_TIME',
            'REQUEST_TIME_FLOAT',
            'QUERY_STRING',
            'DOCUMENT_ROOT',
            'HTTP_ACCEPT',
            'HTTP_ACCEPT_CHARSET',
            'HTTP_ACCEPT_ENCODING',
            'HTTP_ACCEPT_LANGUAGE',
            'HTTP_CONNECTION',
            'HTTP_HOST',
            'HTTP_REFERER',
            'HTTP_USER_AGENT',
            'HTTPS',
            'REMOTE_ADDR',
            'REMOTE_HOST',
            'REMOTE_PORT',
            'REMOTE_USER',
            'REDIRECT_REMOTE_USER',
            'SCRIPT_FILENAME',
            'SERVER_ADMIN',
            'SERVER_PORT',
            'SERVER_SIGNATURE',
            'PATH_TRANSLATED',
            'SCRIPT_NAME',
            'REQUEST_URI',
            'PHP_AUTH_DIGEST',
            'PHP_AUTH_USER',
            'PHP_AUTH_PW',
            'AUTH_TYPE',
            'PATH_INFO',
            'ORIG_PATH_INFO'
        );

        foreach ($indicesServer as $arg) 
        {
            if (isset($_SERVER[$arg])) 
            {
                echo '<tr><td>' . $arg . '</td><td>' . $_SERVER[$arg] . '</td></tr>';
            } 
            else 
            {
                echo '<tr><td>' . $arg . '</td><td>-</td></tr>';
            }
        }
    }

    public function testaURL($url)
    {
        /*$ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        //$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        //$info = curl_info( $url );
        //$code = curl_info($ch,http_code);
        curl_close($ch);*/

        $h = get_headers($url);
        $status = array();
        preg_match('/HTTP\/.* ([0-9]+) .*/', $h[0], $status);
        $code = $status[1];

        return !in_array($code, [500, 405, 404, 403]) ? true : false;
    }

    public function criptografaParametro($parametro)
    {
        return base64_encode($parametro);
    }

    public function descriptografaParametro($parametro)
    {
        $codigoParametro = base64_decode($parametro);
        return $codigoParametro;
    }

    public function verificaTipoEntidade($tipoEntidade)
    {
        if ($tipoEntidade == 1) 
        {
            $tipoEntidade = 'unidade';
        } 
        elseif ($tipoEntidade == 2) 
        {
            $tipoEntidade = 'cliente';
        } 
        elseif ($tipoEntidade == 3) 
        {
            $tipoEntidade = 'contabilidade';
        } 
        elseif ($tipoEntidade == 4) 
        {
            $tipoEntidade = 'parceiro';
        } 
        elseif ($tipoEntidade == 5) 
        {
            $tipoEntidade = 'outraEntidade';
        }

        return $tipoEntidade;
    }

    public function verificaTipoEntidadeCor($tipoEntidade)
    {
        if ($tipoEntidade == 1) 
        {
            $cor = '#14d1ab';
        } 
        elseif ($tipoEntidade == 2) 
        {
            $cor = '#1889d9';
        } 
        elseif ($tipoEntidade == 3) 
        {
            $cor = '#fd0e13';
        } 
        elseif ($tipoEntidade == 4)
        {
            $cor = '#f1c202';
        } 
        elseif ($tipoEntidade == 5) 
        {
            $cor = '#21a20a';
        }

        return $cor;
    }

    public function queryUnique($query, $parametro)
    {
        $cont = count($query);
        $start = [];

        for ($i = 0; $i < $cont; $i++) 
        {
            if (!in_array($query[$i][$parametro], $start)) 
            {
                $resultado[] = $query[$i];
            }

            $start[] = $query[$i][$parametro];
        }

        return $resultado;
    }

    public function codigoMax($tabela)
    {
        $dbM    = new model();
        $result = $dbM->read(null, array('MAX(codigo)' => ''), $tabela, null, null, null, null, null);

        $valor = $result[0]["MAX(codigo)"];

        if ($valor <= 1) 
        {
            $max = 1;
        } 
        else 
        {
            $max = $valor;
        }

        return $max;
    }

    public function codigoMaxTable($tabela, $coluna)
    {
        $dbM    = new model();
        $result = $dbM->read(null, array("MAX({$coluna})" => ""), $tabela, null, null, null, null, null);

        $valor = $result[0]["MAX($coluna)"];

        if ($valor <= 1) 
        {
            $max = 1;
        } 
        else 
        {
            $max = $valor;
        }

        return $max;
    }

    public function setCookie($chave, $valor, $local)
    {
        $time = time() + (60 * 60 * 24 * 30);
        setcookie($chave, $valor, $time, $local);
    }

    public function getCookie($chave)
    {
        return isset($_COOKIE[$chave]) ? $_COOKIE[$chave] : 0;
    }

    public function delCookie($chave)
    {
        unset($_COOKIE[$chave]);
        setcookie($chave, null, (time() - 1), '/');
    }

    public function removeAcento($texto)
    {
        $map = array(
            'á' => 'a',
            'à' => 'a',
            'ã' => 'a',
            'â' => 'a',
            'é' => 'e',
            'ê' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ú' => 'u',
            'ü' => 'u',
            'ç' => 'c',
            'Á' => 'A',
            'À' => 'A',
            'Ã' => 'A',
            'Â' => 'A',
            'É' => 'E',
            'Ê' => 'E',
            'Í' => 'I',
            'Ó' => 'O',
            'Ô' => 'O',
            'Õ' => 'O',
            'Ú' => 'U',
            'Ü' => 'U',
            'Ç' => 'C'
        );

        $textoLimpo = str_replace(array_keys($map), array_values($map), $texto);

        return $textoLimpo;
    }

    public function getQueryStrinParametro($requestUrl)
    {
        $Source = array('%5B', '%5D');
        $Replace = array('[', ']');

        $requestStr = str_replace($Source, $Replace, $requestUrl);

        $getString = str_replace('?', '', strstr($requestStr, "?"));

        parse_str($getString, $getArray);

        return $getArray;
    }

    public function setAlertMsg(array $array)
    {
        if ($array) 
        {
            if (!$_SESSION['setAlertMsg']) 
            {
                $_SESSION['setAlertMsg'] = $array;
            } 
            else 
            {
                unset($_SESSION['setAlertMsg']);
                $_SESSION['setAlertMsg'] = $array;
            }

            $setDados = $_SESSION['setAlertMsg'];
        } 
        else 
        {
            $setDados = null;
        }

        return  $setDados;
    }

    public function selected($a, $b)
    {
        if ($a == $b) 
        {
            echo 'selected';
        }
    }

    public function selectedMultiplo($param, $arr)
    {
        return (in_array($param, $arr)) ? 'selected' : '';
    }

    public function valorTempObjt($rota, $componente, $valor)
    {
        $retorno = false;

        if (isset($_SESSION["flash"][$rota][$componente])) 
        {
            $session = $_SESSION["flash"][$rota][$componente];

            if ($session == $valor) 
            {
                $retorno = true;
            }
        }
        return $retorno;
    }

    //sempre que acessar uma url o ultimo estado dela será gravado na sessao para ser possivel redirecionar p lá e permanecer o mesmo estado
    public function setEstadoUrl()
    {
        $_SESSION['situacaoUrl']['/' . $this->getController() . '/' . $this->getAction()] = $_SERVER['REQUEST_URI'];
    }

    //recuperar o estado da pagina atual. OBS: nesse caso estado significa a situação atual da pagina
    public function getEstadoUrl($rota)
    {
        if (is_null($_SESSION['situacaoUrl'][$rota])) 
        {
            $itens = array_column($_SESSION['dataPermissoes'], 'url');
            $id    = array_search('/sugestaoMelhoria/index', $itens);
            return $rota . '/' . date('Y') . '/' . $_SESSION['dataPermissoes'][$id]['codigo'];
        } 
        else 
        {
            return $_SESSION['situacaoUrl'][$rota];
        }
    }

    public function statusGridCompromisso($status)
    {
        $dbStatus = new statusProspectModel();
        $listastatus = $dbStatus->consultaStatusAll(null, null, null, null, "tipo_status = 4", null, null, null);

        foreach ($listastatus as $valor) 
        {
            if ($valor['descricao'] == $status) 
            {
                $res = $valor['cor'];
            }
        }

        return $res;
    }

    public function listaAnoFiltro($qtdAno = 3, $ordem = 'asc', $anoMinimo = null)
    {
        for ($i = date("Y") - $qtdAno; $i <= date("Y"); $i++) 
        {
            if (!is_null($anoMinimo)) 
            {
                if ($i >= $anoMinimo) 
                {
                    $lista[] = $i;
                }
            } 
            else 
            {
                $lista[] = $i;
            }
        }

        if ($ordem == 'desc') 
        {
            $lista = array_reverse($lista);
        }

        return $lista;
    }

    public function listaAnoFiltroFrente($qtdAno = 3, $ordem = 'asc', $anoMinimo = null)
    {
        for ($i = date("Y") + $qtdAno; $i >= date("Y"); $i--) 
        {
            if (!is_null($anoMinimo)) 
            {
                if ($i >= $anoMinimo) 
                {
                    $lista[] = $i;
                }
            } 
            else 
            {
                $lista[] = $i;
            }
        }

        if ($ordem == 'desc') 
        {
            $lista = array_reverse($lista);
        }

        return $lista;
    }

    public function retornarMesExtenso(int $mes)
    {
        return [
            "1" => "JANEIRO",
            "2" => "FEVEREIRO",
            "3" => "MARÇO",
            "4" => "ABRIL",
            "5" => "MAIO",
            "6" => "JUNHO",
            "7" => "JULHO",
            "8" => "AGOSTO",
            "9" => "SETEMBRO",
            "10" => "OUTUBRO",
            "11" => "NOVEMBRO",
            "12" => "DEZEMBRO",
        ];
    }

    public function retornaMesFiltro()
    {
        return [
            "1" => "JANEIRO",
            "2" => "FEVEREIRO",
            "3" => "MARÇO",
            "4" => "ABRIL",
            "5" => "MAIO",
            "6" => "JUNHO",
            "7" => "JULHO",
            "8" => "AGOSTO",
            "9" => "SETEMBRO",
            "10" => "OUTUBRO",
            "11" => "NOVEMBRO",
            "12" => "DEZEMBRO",
        ];
    }

    public function setProgresso($conteudo)
    {
        $ipCliente = str_replace('.', '', $_SERVER["REMOTE_ADDR"]);
        $arquivoProcesso = DIR_APLICACAO . '/uploads/' . $_SESSION['userData']['codigo'] . $ipCliente . 'progresso.json';
        file_put_contents($arquivoProcesso, $conteudo);
    }

    public function paraProgresso()
    {
        $ipCliente = str_replace('.', '', $_SERVER["REMOTE_ADDR"]);
        $arquivoProcesso = DIR_APLICACAO . '/uploads/' . $_SESSION['userData']['codigo'] . $ipCliente . 'progresso.json';
        unlink($arquivoProcesso);
    }

    public function addParametroUrlGet($parametro)
    {
        //parametro da url
        $Source = array('%5B', '%5D');
        $Replace = array('[', ']');
        $requestStr = str_replace($Source, $Replace, $_SERVER["REQUEST_URI"]);
        $getString = str_replace('?', '', strstr($requestStr, "?"));
        $url = explode('?', $requestStr)[0];
        parse_str($getString, $getArray);

        foreach ($parametro as $chave => $valor) 
        {
            $getArray[$chave] = $valor;
        }

        $parametroUrl = http_build_query($getArray);
        return ['url' => $url, 'parametros' => $parametroUrl];
    }

    public function addParametroUrlCustomizado($parametro, $urlLink)
    {
        //parametro da url
        $Source = array('%5B', '%5D');
        $Replace = array('[', ']');
        $requestStr = str_replace($Source, $Replace, $urlLink);
        $getString = str_replace('?', '', strstr($requestStr, "?"));
        $url = explode('?', $requestStr)[0];

        parse_str($getString, $getArray);

        foreach ($parametro as $chave => $valor) 
        {
            $getArray[$chave] = $valor;
        }

        $parametroUrl = http_build_query($getArray);
        return ['url' => $url, 'parametros' => $parametroUrl];
    }

    /**
     * Thiago Barros 24/02/2020
     * Metodo para controllar acesso do portal força de vendas
     */
    public function validaAcessoPortais()
    {
        $dominiosPersonalizados = model::configuracao()['AcessosPersonalizados'];

        if (in_array($this->dominioDaRequisicao, array_keys($dominiosPersonalizados))) 
        {
            $controllerDaRequisicao = $this->_Controller;
            $listaControllersDominio = $dominiosPersonalizados[$this->dominioDaRequisicao];

            $mapaControlllers = array_filter(
                array_map(function ($a, $cRequisicao) 
                {
                    if (array_keys($a)[0] == $cRequisicao) 
                    {
                        return array_keys($a)[0];
                    }
                }, (array) $listaControllersDominio, array_fill(0, count((array) $listaControllersDominio), $controllerDaRequisicao))
            );

            if (empty($mapaControlllers)) 
            {
                $controllerPrincipalPermitido = trim(array_keys((array) $listaControllersDominio[0])[0]);
                $codigoPaginaPrincipalPermitido = trim($listaControllersDominio[0][$controllerPrincipalPermitido]);

                $urlRedirect = "/{$controllerPrincipalPermitido}/index/" . date('Y') . "/{$codigoPaginaPrincipalPermitido}";

                header("Location: {$urlRedirect}");
                exit;
            }
        }
    }

    /**
     * Valida se o usuario é da entidade especificada, caso não redireciona para origem e mostra notificação
     * Thiago Barros 08/04/2020
     */
    public function verificaEntidade($tipo_entidade)
    {
        $tipo = $this->TipoEntidade();

        if ($tipo != $tipo_entidade) 
        {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            return $this->setAlertMsg(retornoProcessoHelper::erro('Mensagem', 'Você não tem permissão para acesso!', $_SERVER['HTTP_REFERER']));
        }
    }

    // Ricardo Santos
    // esta função serve para realizar as classificação de grupos, ou seja, as páginas de grupos de usuários na qual ele tem permissão
    public function retornarPaginasPermissoes($permitidas, $sesaoPaginas)
    {
        $arrayPagina = [];

        foreach ($sesaoPaginas as $keyPag => $valPag) 
        {
            if (in_array($valPag['codigo'], $permitidas)) 
            {
                $arrayPagina[] = $valPag;
            }
        }

        return $arrayPagina;
    }

    public function authUserData($key)
    {
        if (array_key_exists($key, $_SESSION['dataEntidade'][0])) 
        {
            return $_SESSION['dataEntidade'][0][$key];
        }

        return null;
    }

    /**
     * @method Verifica se usuario tem permissão para executar para recurso
     * @param $permisao a ser validada
     * @param $options configurações a serem customizadas na função (ambiente, url, msg)
     */
    public function ValidaPermissaoDeAcesso($permissao, $options = ['ambiente' => 'gestor'])
    {
        $DataAno = date('Y');
        $url = "/Gestor/inicio/index/{$DataAno}/134";
        $msg = "Você não tem acesso a este recurso";

        if (isset($options['url'])) 
        {
            $url = $options['url'];
        }

        if (isset($options['msg'])) 
        {
            $msg = $options['msg'];
        }

        $gestorsession = new GestorSession();

        if (strtolower($options['ambiente']) == 'gestor') 
        {
            if ($this->VerificaActionGestor($permissao) == false) 
            {
                $gestorsession->toastAlerta("erro", $msg)->location($url)->toastShow();
                exit;
            }
        } 
        else 
        {
            if ($this->VerificaAction($permissao) == false) 
            {
                if (!isset($options['url'])) 
                {
                    $url = "/principal/index/{$DataAno}/1";
                }

                $gestorsession->toastAlerta("erro", $msg)->location($url)->toastShow();
                exit;
            }
        }
    }
}
