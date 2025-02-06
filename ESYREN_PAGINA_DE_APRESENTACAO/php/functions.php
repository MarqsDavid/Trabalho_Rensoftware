<?php

// require_once __DIR__ . "/constante.php";

$urlServidor = $_SERVER['SERVER_NAME'];
$origin = servidorOrigemRequest();



if (strpos($origin, $urlServidor) < 0)
{
    return retorno(400, 'Acesso não permitido de origem externa.');
}

if ('pidcVHuKvq2DHJWwvN9hs' != $_POST['token_app'])
{
    return retorno(400, 'Acesso não permitido.');
}

if (!function_exists($_POST['action']))
{
    return retorno(400, 'Função não encontrada.');
}


$action = $_POST['action'];
$action($_POST);


function slug($text)
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        
        return $text;

    }

function servidorOrigemRequest()
{
    $origin = $_SERVER['REMOTE_ADDR'];

    if (array_key_exists('HTTP_ORIGIN', $_SERVER)) {
        $origin = $_SERVER['HTTP_ORIGIN'];
    } else if (array_key_exists('HTTP_REFERER', $_SERVER)) {
        $origin = $_SERVER['HTTP_REFERER'];
    }

    $origin = explode("//", $origin);
    $origin = $origin[1];

    return $origin;
}

function listaCidades($post = null)
{

    $url = URL_AMBIENTE . "/api/cidade";
    $header = [
        "token_app: A4fol741q9u8g5l6nxl65",
        "codigo_uf: {$post['search']}",
    ];
    $retorno = solicitaApi($url, [], $header, 'GET');
    return retorno(200, 'Lista de cidades', json_decode($retorno, true));
}

function validacaoGoogle($post = null)
{
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $dados = [
        "secret" => "6LfYltQhAAAAAHpmOaiLgAMsEsh9ZC-jWXi2In25",
        "response" => $post['search'],
        "remoteip" => $_SERVER['REMOTE_ADDR']
    ];

    $ret = solicitaApi($url, $dados, [], 'POST');
    return retorno(200, 'Resposta de validação do google obtida com sucesso.', $ret);
}


function validarToken($post)
{

    $numero = $post['valorsoma'];

    $numeroString = (string)$numero;

    $n1 = substr($numeroString, 0, strlen($numeroString) / 2);
    $n2 = substr($numeroString,  strlen($numeroString) / 2);

    $soma = $n1 + $n2;

    if ($soma == $post["validar"]) {
        contato($post);
    } else {

    $code = 203;
    $message = "Resultado incorreto!";

    header('Content-Type: application/json');
    echo json_encode(['code' => $code, 'message' => $message]);
    exit;

    }

}

function pegarIp($urlServidor){

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'http://ip-api.com/json/'.$urlServidor,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);

    $resultado = json_decode($response, true); 

    return $resultado;
}


function contato($post)
{


    $estados = array(1 => "AC",2 => "AL",3 => "AP",4 => "AM",5 => "BA",6 => "CE",7 => "DF",8 => "ES",
        9 => "GO",10 => "MA",11 => "MT",12 => "MS",13 => "MG",14 => "PA",15 => "PB",16 => "PR", 17 => "PE",
        18 => "PI",19 => "RJ",20 => "RS",21 => "RN",22 => "RO",23 => "RR",24 => "SC",25 => "SP",26 => "SE",27 => "TO"
    );

    // foreach ($estados as $value => $estado) {
    //     $post["codigo_estado"] = $estado;
    // }

    // $post["city"] = $post["codigo_cidade"];
    // $post["state"] = $post["codigo_estado"];


    $cidade = $post['codigo_cidade'];

    if ($cidade == 'Selecione' || NULL) {
      
        $code = 203;
        $message = "Cidade não selecionadada";
    
        header('Content-Type: application/json');
        echo json_encode(['code' => $code, 'message' => $message]);
        exit;
    
    }

    $celular = $post['telefone'];

    function verificaCelular(string $celular): bool {

        $celular = preg_replace('/[^0-9]/', '', $celular);
    
        if (strlen($celular) !== 11) { 
            return false;
        }

        $ddd = substr($celular, 0, 2);
        $numero = substr($celular, 2);
    
        if (!preg_match('/^[1-9][0-9]$/', $ddd)) {
            return false;
        }
    
        if (!preg_match('/^9[0-9]{8}$/', $numero)) {
            return false;
        }
    
        return true;
    }

    // validar telefone
    if(!verificaCelular($celular)){
   
        $code = 203;
        $message = "O número informado não é um celular válido!";
    
        header('Content-Type: application/json');
        echo json_encode(['code' => $code, 'message' => $message]);
        exit;
    
    }

    $estadoSelecionado =  $post["codigo_estado"]; 

    foreach ($estados as $codigo => $sigla) {
        if ($codigo == $estadoSelecionado) {
             $sigla;
            break; 
        }
    }

    $post["city"] = $post["codigo_cidade"];
    // $post["state"] = $post["codigo_estado"];
    $post["state"] = $sigla;

    list($idcode, $namecity) = explode(',', $post["codigo_cidade"]);

    $post["citycode"] = $idcode;
    $post["cityname"] = $namecity;
    $post["statecode"] = $estadoSelecionado;




    $header = array(
        "Content-Type:application/x-www-form-urlencoded",
        "token_app:pidcVHuKvq2DHJWwvN9hs"
    );

    $post = http_build_query($post);

    //$url = URL_API_SERVICO . "/leadSite/gravarMensagem";
    //$url = URL_API_SERVICO . "/easyRen/cadastrarLeadDemo";
    // $url = 'http://222.222.1.23:8081/leadSite/gravarMensagem';
    $url = 'http://222.222.1.23:8081/easyRen/cadastrarLeadDemo';
    // $url = 'https://ambiente.servico.rensoftware.com.br/easyRen/cadastrarLeadDemo';
    // $url = 'http://222.222.1.23:8081/easyRen/cadastrarIndicacaoProspect';
    $ret = json_decode(solicitaApi($url, $post, $header, 'POST'), false);

    return retorno($ret->status, $ret->msg);
}


// função responsavel por enviar o lead2b e cadastrar no portal
function gerarLead($post)
{

    $header = array(
        "Content-Type:application/x-www-form-urlencoded",
        "token_app:pidcVHuKvq2DHJWwvN9hs"
    );


    $post["cidade_codigo"] = "8";
    

    if (empty($post["cnpj_cpf"])) {
        $post["cnpj_cpf"] = "000.000.000-00";
    }

    unset($post["validar"]);

    
    $post = http_build_query($post);

    //$url = URL_API_SERVICO . "/leadSite/gravarMensagem";
    // $url = 'http://222.222.1.23:8081/leadSite/gravarMensagem';
    $url = 'http://222.222.1.23:8081/easyRen/cadastrarIndicacaoProspect';
    // $url = 'https://ambiente.servico.rensoftware.com.br/easyRen/cadastrarIndicacaoProspect';
    $ret = json_decode(solicitaApi($url, $post, $header, 'POST'), false);

    return retorno($ret->status, $ret->msg);

}

function recuperarToken($post)
{

    $header = array(
        "Content-Type:application/x-www-form-urlencoded",
        "token_app:pidcVHuKvq2DHJWwvN9hs"
    );

    unset($post['cpf3']);

    $post = http_build_query($post);

    //$url = URL_API_SERVICO . "/leadSite/gravarMensagem";
    // $url = 'http://222.222.1.23:8081/leadSite/gravarMensagem';
     //$url = 'http://222.222.1.23:8081/easyRen/validarToken';
    $url = 'http://222.222.1.23:8081/easyRen/validarToken';
    // $url = 'https://ambiente.servico.rensoftware.com.br/easyRen/validarToken';
    $ret = json_decode(solicitaApi($url, $post, $header, 'POST'), false);
    
    return retorno($ret->status, $ret->msg);

}



function solicitaApi($url, $data, $header = null, $tipoRequisicao = 'POST')
{
    $options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $tipoRequisicao,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => $header,
    ];

    $curl = curl_init();
    curl_setopt_array($curl, $options);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    return ($err) ? $err : $response;
}

function retorno($code = 200, $message = '', $data = [], $paginacao = null)
{
    header('Content-Type: application/json');
    echo json_encode(['code' => $code, 'message' => $message, 'data' => $data, 'paginacao' => $paginacao]);
    exit;
}

function formataStringEmail($str, $data)
{
    $arr = [
        "{REN_DISTRICT}" => $data["departamento"],
        "{REN_TYPE}" => $data["tipo_contato"],
        "{REN_NAME}" => $data["nome"],
        "{REN_EMAIL}" => $data["email"],
        "{REN_TELEFONE}" => $data["telefone"],
        "{REN_MENSAGEM}" => $data["mensagem"],
        "{REN_CIDADE}" => $data["cidade"],
        "{REN_ESTADO}" => $data["estado"],
        "{REN_YEAR}" => date("Y")
    ];

    return str_replace(array_keys($arr), array_values($arr), $str);
}
