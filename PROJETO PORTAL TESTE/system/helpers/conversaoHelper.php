<?php

class conversaoHelper
{
    public function getMes($abreviado = false)
    {
        $listaMes = [
            "janeiro",
            "fevereiro",
            "março",
            "abril",
            "maio",
            "junho",
            "julho",
            "agosto",
            "setembro",
            "outubro",
            "novembro",
            "dezembro"
        ];

        $listaAbreviado = [
            "jan",
            "fev",
            "mar",
            "abr",
            "maio",
            "jun",
            "jul",
            "ago",
            "set",
            "out",
            "nov",
            "dez"
        ];

        $retorno = $listaMes;

        if ($abreviado)
        {
            $retorno = $listaAbreviado;
        }

        return $retorno;
    }

    public function retornarMesExtenso($mes)
    {
        $mesExtenso = [
            "1" => "JANEIRO",
            "2" => "FEVEREIRO",
            "3" => "MARçO",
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

        return ucfirst(strtolower($mesExtenso[$mes]));
    }

    public function retornarMesAbreviado($mes)
    {
        $mesExtenso = [
            "1" => "JAN",
            "2" => "FEV",
            "3" => "MAR",
            "4" => "ABR",
            "5" => "MAI",
            "6" => "JUN",
            "7" => "JUL",
            "8" => "AGO",
            "9" => "SET",
            "10" => "OUT",
            "11" => "NOV",
            "12" => "DEZ",
        ];

        return ucfirst(strtolower($mesExtenso[$mes]));
    }

    public static function retornaDiaExtenso($dia)
    {
        $arrDateDay = [
            1 => 'Segunda Feira',
            2 => 'Terça Feira',
            3 => 'Quarta Feira',
            4 => 'Quinta Feira',
            5 => 'Sexta Feira',
            6 => 'Sábado',
            7 => 'Domingo',
        ];

        if (isset($arrDateDay[$dia]))
        {
            return $arrDateDay[$dia];
        };

        return 'Dia desconhecido';
    }

    public static function mostrarMesesAno($param)
    {
        $meses = [];
        try
        {

            $start = new DateTime(date('Y-m-d'));
            $end = new DateTime(date('Y-m-d'));
            if ($param == date('Y'))
            {
                $start = new DateTime(date("Y-01-01"));
                $end = new DateTime(date('Y-m-d'));
            }
            else
            {
                $start = new DateTime(date("{$param}-01-01"));
                $end = new DateTime(date("{$param}-12-31"));
            }
            $interval = DateInterval::createFromDateString('1 month');
            $period = new DatePeriod($start, $interval, $end);

            foreach ($period as $dt)
            {
                $meses[] = $dt->format("m");
            }

            return $meses;
        }
        catch (Exception $e)
        {

            return [];
        }
    }

    public function ConvDate($data)
    {
        if (substr($data, 2, 1) == "/")
        {
            $dd = substr($data, 0, 2);
            $mm = substr($data, 3, 2);
            $aa = substr($data, 6, 4);
            $time = substr($data, 11, 8);

            if ($time != "")
            {
                $data = $aa . "-" . $mm . "-" . $dd . " " . $time;
            }
            else
            {
                $data = $aa . "-" . $mm . "-" . $dd;
            }
        }
        else
        {
            $dd = substr($data, 8, 2);
            $mm = substr($data, 5, 2);
            $aa = substr($data, 0, 4);
            $time = substr($data, 11, 8);
            $data = $dd . "/" . $mm . "/" . $aa;
        }

        if ($data == '//')
        {
            $data = '';
        }

        return $data;
    }

    // Retorna da data no formato americando YYYY-mm-dd
    public function convDataAmericano($data)
    {
        $nova_data = implode("-", array_reverse(explode("/", $data)));
        return $nova_data;
    }

    public function ConvDateTime($dataTime)
    {
        $array_dataTime = explode(" ", $dataTime);
        $data = $array_dataTime[0];
        if (substr($data, 2, 1) == "/")
        {
            $dd = substr($data, 0, 2);
            $mm = substr($data, 3, 2);
            $aa = substr($data, 6, 4);
            $time = substr($data, 11, 8);
            if ($time != "")
            {
                $data = $aa . "-" . $mm . "-" . $dd . " " . $time;
            }
            else
            {
                $data = $aa . "-" . $mm . "-" . $dd;
            }
        }
        else
        {
            $dd = substr($data, 8, 2);
            $mm = substr($data, 5, 2);
            $aa = substr($data, 0, 4);
            $time = substr($data, 11, 8);
            if ($time != "")
            {
                $data = $dd . "/" . $mm . "/" . $aa . " " . $time;
            }
            else
            {
                $data = $dd . "/" . $mm . "/" . $aa;
            }
        }
        if ($data == '//')
        {
            $data = '';
        }

        return $data . " " . $array_dataTime[1];
    }

    public function addTime($data)
    {
        $data = "{$data} 00:00:00";

        return $data;
    }

    public function Mes($num)
    {
        if ($num == 1)
        {
            $descricao = "Janeiro";
        }
        elseif ($num == 2)
        {
            $descricao = "Fevereiro";
        }
        elseif ($num == 3)
        {
            $descricao = "Março";
        }
        elseif ($num == 4)
        {
            $descricao = "Abril";
        }
        elseif ($num == 5)
        {
            $descricao = "Maio";
        }
        elseif ($num == 6)
        {
            $descricao = "Junho";
        }
        elseif ($num == 7)
        {
            $descricao = "Julho";
        }
        elseif ($num == 8)
        {
            $descricao = "Agosto";
        }
        elseif ($num == 9)
        {
            $descricao = "Setembro";
        }
        elseif ($num == 10)
        {
            $descricao = "Outubro";
        }
        elseif ($num == 11)
        {
            $descricao = "Novembro";
        }
        elseif ($num == 12)
        {
            $descricao = "Dezembro";
        }

        return $descricao;
    }

    public function DataMilisegundos($formato, $utimestamp = null)
    {
        if (is_null($utimestamp))
        {
            $utimestamp = microtime(true);
        }

        $timestamp = floor($utimestamp);
        $milliseconds = round(($utimestamp - $timestamp) * 1000000);

        return date(preg_replace('`(?<!\\\\)u`', $milliseconds, $formato), $timestamp);
    }

    public function DataAddDias($GetValor)
    {
        date_default_timezone_set('America/Belem');
        $DataAdd = date("Y-m-d", strtotime("+" . $GetValor . " day", strtotime("now")));
        return $DataAdd;
    }

    public function tempoPercorrido($dataInicio, $dataFim)
    {

        # Split para dia, mes, ano, hora, minuto e segundo da data inicial
        $_split_datehour = explode(' ', $dataInicio);
        $_split_data = explode("/", $_split_datehour[0]);
        $_split_hour = explode(":", $_split_datehour[1]);
        # Coloquei o parse (integer) caso o timestamp nao tenha os segundos, dai ele fica como 0
        $dtini = mktime($_split_hour[0], $_split_hour[1], (int)$_split_hour[2], $_split_data[1], $_split_data[0], $_split_data[2]);

        # Split para dia, mes, ano, hora, minuto e segundo da data final
        $_split_datehour = explode(' ', $dataFim);
        $_split_data = explode("/", $_split_datehour[0]);
        $_split_hour = explode(":", $_split_datehour[1]);
        $dtfim = mktime($_split_hour[0], $_split_hour[1], (int)$_split_hour[2], $_split_data[1], $_split_data[0], $_split_data[2]);

        # Diminui a datafim que é a maior com a dataini
        $time = ($dtfim - $dtini);

        # Recupera os dias
        $days = floor($time / 86400);
        # Recupera as horas
        $hours = floor(($time - ($days * 86400)) / 3600);
        # Recupera os minutos
        $mins = floor(($time - ($days * 86400) - ($hours * 3600)) / 60);
        # Recupera os segundos
        $secs = floor($time - ($days * 86400) - ($hours * 3600) - ($mins * 60));

        # Monta o retorno no formato
        # 5d 10h 15m 20s
        # somente se os itens forem maior que zero

        if ($days == 1)
        {
            $rDays = "";
        }
        if ($days == 1)
        {
            $rDays = $days . " dia, ";
        }
        if ($days > 1)
        {
            $rDays = $days . " dias ";
        }

        if ($hours == 1)
        {
            $rHours = "";
        }
        if ($hours >= 1)
        {
            $rHours = $hours . "H ";
        }

        if ($mins == 1)
        {
            $rMins = "";
        }
        if ($mins >= 1)
        {
            $rMins = $mins . "Min ";
        }

        if ($secs == 1)
        {
            $rSecs = "";
        }
        if ($secs >= 1)
        {
            $rSecs = $secs . "s";
        }


        $retorno = "à ";
        $retorno .= $rDays;
        $retorno .= $rHours;
        $retorno .= $rMins;
        $retorno .= $rSecs;

        return $retorno;
    }

    public function limparCpfCnpj($GetValor)
    {
        $Source = array('.', '-', '/');
        $Replace = array('', '', '');

        $ValorCpfCnpj = str_replace($Source, $Replace, $GetValor);

        return $ValorCpfCnpj;
    }

    public function soNumero($GetValor)
    {
        return preg_replace("/[^0-9]/", "", $GetValor);
    }

    public function validarCep($cep)
    {
        $cep = $this->soNumero($cep);
        if (strlen($cep) == 8)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function isInt($GetValor)
    {
        return preg_match('/^[0-9][0-9]*$/', $GetValor);
    }

    public function Moeda($GetValor)
    {
        $Source = array('.', ',');
        $Replace = array('', '.');

        $ValorMoeda = str_replace($Source, $Replace, $GetValor);

        return $ValorMoeda;
    }

    public function MoedaPadraoAmericano($valor)
    {
        return number_format($valor, '.', '');
    }

    public function MoedaPadraoBR($valor)
    {
        return number_format($valor, 2, ',', '.');
    }

    public function FloatMoeda($GetValor)
    {
        $GetValor_array = explode('.', $GetValor);
        $left = $GetValor_array[0];
        $right = $GetValor_array[1];

        return number_format($GetValor, 2, ',', '.');
    }

    public function formataNumeroPedido($GetValor, $tamanho)
    {
        return str_pad((int)$GetValor, $tamanho, "0", STR_PAD_LEFT);
    }

    public function GeraToken($tamanho = 21, $maiusculas = true, $numeros = true, $simbolos = false)
    {
        $lmin = 'abcdefghijklmnopqrstuvwxyz';
        $lmai = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $num = '1234567890';
        $simb = '!@#$%*-';
        $retorno = '';
        $caracteres = '';

        $caracteres .= $lmin;

        if ($maiusculas)
        {
            $caracteres .= $lmai;
        }

        if ($numeros)
        {
            $caracteres .= $num;
        }

        if ($simbolos)
        {
            $caracteres .= $simb;
        }

        $len = strlen($caracteres);

        for ($n = 1; $n <= $tamanho; $n++)
        {
            $rand = mt_rand(1, $len);

            $retorno .= $caracteres[$rand - 1];
        }

        return $retorno;
    }

    public function tamanhoFile($tamanhoarquivo)
    {
        $tamanho = $tamanhoarquivo;

        $kb = 1024;
        $mb = 1048576;
        $gb = 1073741824;
        $tb = 1099511627776;

        if ($tamanho < $kb)
        {
            $result = $tamanho . " bytes";
        }
        elseif ($tamanho >= $kb && $tamanho < $mb)
        {
            $kilo = number_format($tamanho / $kb, 2);
            $result = $kilo . " KB";
        }
        elseif ($tamanho >= $mb && $tamanho < $gb)
        {
            $mega = number_format($tamanho / $mb, 2);
            $result = $mega . " MB";
        }
        elseif ($tamanho >= $gb && $tamanho < $tb)
        {
            $giga = number_format($tamanho / $gb, 2);
            $result = $giga . " GB";
        }

        return $result;
    }

    public function maskCpfCnpj($getValCpfCnpj)
    {
        $getValCpfCnpjorR = preg_replace("/[^0-9]/", "", $getValCpfCnpj);

        if (strlen($getValCpfCnpjorR) <= 11)
        {
            $setMaskCpfCnpj = '###.###.###-##';
        }
        else
        {
            $setMaskCpfCnpj = '##.###.###/####-##';
        }

        $maskCpfCnpjR = conversaoHelper::mask($getValCpfCnpjorR, $setMaskCpfCnpj);

        return $maskCpfCnpjR;
    }

    public function maskCep($getValCep)
    {
        if ($getValCep)
        {
            $getValorCepR = preg_replace("/[^0-9]/", "", $getValCep);

            $setMaskCep = '#####-###';

            $maskCepR = conversaoHelper::mask($getValorCepR, $setMaskCep);

            return $maskCepR;
        }
    }

    public function maskTelefone($getValFone)
    {
        if ($getValFone)
        {
            $getValorFoneR = preg_replace("/[^0-9]/", "", $getValFone);

            if (strlen($getValorFoneR) == 10)
            {
                $setFone = "0{$getValorFoneR}";
                $setMaskFone = '(###) #### - ####';
            }
            elseif (strlen($getValorFoneR) <= 9)
            {
                $setFone = "0{$getValorFoneR}";
                $setMaskFone = '';
            }
            else
            {
                $setFone = $getValorFoneR;
                $setMaskFone = '(###) #### - ####';
            }
            
            $maskFoneR = conversaoHelper::mask($setFone, $setMaskFone);
            
            return $maskFoneR;
        }
    }

    public static function mask($val, $mask)
    {
        $maskared = '';
        $k = 0;
        for ($i = 0; $i <= strlen($mask) - 1; $i++)
        {
            if ($mask[$i] == '#')
            {
                if (isset($val[$k]))
                {
                    $maskared .= $val[$k++];
                }
            }
            else
            {
                if (isset($mask[$i]))
                {
                    $maskared .= $mask[$i];
                }
            }
        }

        return $maskared;
    }

    public function formataMoedaConsulta($dados, $campo)
    {
        foreach ($dados as $chave => $valor)
        {
            $valorFormatado = $this->FloatMoeda($valor[$campo]);
            $dados[$chave][$campo] = $valorFormatado;
        }

        return $dados;
    }


    public function formataNumeroExtenso($valor = 0, $maiusculas = false)
    {
        // verifica se tem virgula decimal
        if (strpos($valor, ",") > 0)
        {
            // retira o ponto de milhar, se tiver
            $valor = str_replace(".", "", $valor);

            // troca a virgula decimal por ponto decimal
            $valor = str_replace(",", ".", $valor);
        }
        //$singular = array("centavo", "real", "mil", "milhão", "bilhão", "trilhão", "quatrilhão");
        //$plural = array("centavos", "reais", "mil", "milhões", "bilhões", "trilhões", "quatrilhões");

        $singular = array("");
        $plural = array("");

        $c = array(
            "", "cem", "duzentos", "trezentos", "quatrocentos",
            "quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos"
        );
        $d = array(
            "", "dez", "vinte", "trinta", "quarenta", "cinquenta",
            "sessenta", "setenta", "oitenta", "noventa"
        );
        $d10 = array(
            "dez", "onze", "doze", "treze", "quatorze", "quinze",
            "dezesseis", "dezesete", "dezoito", "dezenove"
        );
        $u = array(
            "", "uma", "duas", "três", "quatro", "cinco", "seis",
            "sete", "oito", "nove"
        );

        $z = 0;

        $valor = number_format($valor, 2, ".", ".");
        $inteiro = explode(".", $valor);
        $cont = count($inteiro);
        for ($i = 0; $i < $cont; $i++)
        {
            for ($ii = strlen($inteiro[$i]); $ii < 3; $ii++)
            {
                $inteiro[$i] = "0" . $inteiro[$i];
            }
        }

        $fim = $cont - ($inteiro[$cont - 1] > 0 ? 1 : 2);
        $rt = '';
        for ($i = 0; $i < $cont; $i++)
        {
            $valor = $inteiro[$i];
            $rc = (($valor > 100) && ($valor < 200)) ? "cento" : $c[$valor[0]];
            $rd = ($valor[1] < 2) ? "" : $d[$valor[1]];
            $ru = ($valor > 0) ? (($valor[1] == 1) ? $d10[$valor[2]] : $u[$valor[2]]) : "";

            $r = $rc . (($rc && ($rd || $ru)) ? " e " : "") . $rd . (($rd &&
                    $ru) ? " e " : "") . $ru;
            $t = $cont - 1 - $i;
            $r .= $r ? " " . ($valor > 1 ? $plural[$t] : $singular[$t]) : "";
            if (
                $valor == "000"

            )
            {
                $z++;
            }
            elseif ($z > 0)
            {
                $z--;
            }
            if (($t == 1) && ($z > 0) && ($inteiro[0] > 0))
            {
                $r .= (($z > 1) ? " de " : "") . $plural[$t];
            }
            if ($r)
            {
                $rt = $rt . ((($i > 0) && ($i <= $fim) &&
                        ($inteiro[0] > 0) && ($z < 1)) ? (($i < $fim) ? ", " : " e ") : " ") . $r;
            }
        }

        if (!$maiusculas)
        {
            return ($rt ? $rt : "zero");
        }
    }

    public function geraHexadecimal()
    {
        $letters = '0123456789ABCDEF';
        $color = '#';
        for ($i = 0; $i < 6; $i++)
        {
            $index = rand(0, 15);
            $color .= $letters[$index];
        }
        return $color;
    }

    public function formataCfop($cfop)
    {
        $antes = substr($cfop, 0, 1);
        $depois = substr($cfop, 1);

        $string = $antes . "-" . $depois;
        return $string;
    }

    public function geraTimestamp($data)
    {
        $partes = explode('/', $data);
        return mktime(0, 0, 0, $partes[1], $partes[0], $partes[2]);
    }

    public function calculaDiferencaoDiasEntreDatas($data_inicial, $data_final)
    {
        $time_inicial = $this->geraTimestamp($data_inicial);
        $time_final = $this->geraTimestamp($data_final);
        // Calcula a diferença de segundos entre as duas datas:
        $diferenca = $time_final - $time_inicial; // 19522800 segundos    
        // Calcula a diferença de dias
        $dias = (int)floor($diferenca / (60 * 60 * 24)); // 225 dias

        return $dias;
    }

    public function geraDateTimeAmericano($data)
    {
        $date = explode('/', $data);
        if ($date[0] == '00' || $data == '')
        {
            return '0000-00-00 00:00:00';
        }
        else
        {
            $data = $this->convDataAmericano($data);
            $dataFormat = new DateTime($data);
            $resultado = $dataFormat->format('Y-m-d H:i:s');
            return $resultado;
        }
    }

    /**
     * @method dataInicioFimMes()s
     * @param $mes - Aguarda o mês que deseja obter o retorno, Caso não informado irá cosiderar o mês anterior ao atual.
     * @param $converter se TRUE irá trazer a data no padrão brasileiro.
     * Retorna um array com duas posições a 1º com a data do inicio do mês e a segunda com a data do ultimo dia do mês.
     */
    public function dataInicioFimMes($mes = null, $converter = false)
    {
        $data = [];

        if (is_null($mes))
        {
            $data[0] = date('Y-m-01', strtotime('-30 days'));
            $data[1] = date('Y-m-t', strtotime($data[0]));
        }
        else
        {
            $data[0] = date("Y-{$mes}-01");
            $data[1] = date("Y-{$mes}-t");
        }

        if ($converter)
        {
            $data[0] = date("d/m/Y", strtotime($data[0]));
            $data[1] = date("d/m/Y", strtotime($data[1]));
        }

        return $data;
    }

    public function comparaData($dateOne, $dateTwo = null, $typeRet = 'bool')
    {
        $dT = is_null($dateTwo) ? date('Y-m-d') : $dateTwo;
        $dT = strtotime($dT);
        $d = strtotime($dateOne);

        if ($typeRet != 'bool')
        {
            return $d >= $dT ? $dateOne : $dateTwo;
        }

        return $d >= $dT ? true : false;
    }

    public function divide($v1, $v2)
    {
        try
        {
            return $v1 / $v2;
        }
        catch (\Exception $e)
        {
            return 0;
        }
    }

    public function removeCaracteres($name)
    {
        $name = str_replace("^", "", $name);
        $name = str_replace("~", "", $name);
        return str_replace(" ", "_", preg_replace("/&([a-z])[a-z]+;/i", "$1", htmlentities(trim($name))));
    }

    public function DataPorExtenso($dataBR)
    {
        $data = explode("/", $dataBR);

        $dataRetorno = $data[0];
        $dataRetorno .= " de " . $this->retornarMesExtenso(intval($data[1]));
        $dataRetorno .= " de " . $data[2];

        return $dataRetorno;
    }

    public function MoedaPorExtenso($valorUS = 0, $exibirMoeda = true, $palavraFeminina = false)
    {
        //$valor = $this->Moeda($valor);
        $valor = $valorUS;
        $singular = null;
        $plural = null;

        if ($exibirMoeda)
        {
            $singular = array("centavo", "real", "mil", "milhão", "bilhão", "trilhão", "quatrilhão");
            $plural = array("centavos", "reais", "mil", "milhões", "bilhões", "trilhões", "quatrilhões");
        }
        else
        {
            $singular = array("", "", "mil", "milhão", "bilhão", "trilhão", "quatrilhão");
            $plural = array("", "", "mil", "milhões", "bilhões", "trilhões", "quatrilhões");
        }

        $u = array("", "um", "dois", "três", "quatro", "cinco", "seis", "sete", "oito", "nove");
        $d = array("", "dez", "vinte", "trinta", "quarenta", "cinquenta", "sessenta", "setenta", "oitenta", "noventa");
        $c = array("", "cem", "duzentos", "trezentos", "quatrocentos", "quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos");
        $d10 = array("dez", "onze", "doze", "treze", "quatorze", "quinze", "dezesseis", "dezessete", "dezoito", "dezenove");

        if ($palavraFeminina)
        {
            if ($valor == 1)
            {
                $u = array("", "uma", "duas", "três", "quatro", "cinco", "seis", "sete", "oito", "nove");
            }
            else
            {
                $u = array("", "um", "duas", "três", "quatro", "cinco", "seis", "sete", "oito", "nove");
            }

            $c = array("", "cem", "duzentas", "trezentas", "quatrocentas", "quinhentas", "seiscentas", "setecentas", "oitocentas", "novecentas");
        }

        $z = 0;

        $valor = number_format($valor, 2, ".", ".");
        $inteiro = explode(".", $valor);

        for ($i = 0; $i < count($inteiro); $i++)
        {
            for ($ii = mb_strlen($inteiro[$i]); $ii < 3; $ii++)
            {
                $inteiro[$i] = "0" . $inteiro[$i];
            }
        }

        // $fim identifica onde que deve se dar junção de centenas por "e" ou por "," ;)
        $rt = null;
        $fim = count($inteiro) - ($inteiro[count($inteiro) - 1] > 0 ? 1 : 2);

        for ($i = 0; $i < count($inteiro); $i++)
        {
            $valor = $inteiro[$i];
            $rc = (($valor > 100) && ($valor < 200)) ? "cento" : $c[$valor[0]];
            $rd = ($valor[1] < 2) ? "" : $d[$valor[1]];
            $ru = ($valor > 0) ? (($valor[1] == 1) ? $d10[$valor[2]] : $u[$valor[2]]) : "";

            $r = $rc . (($rc && ($rd || $ru)) ? " e " : "") . $rd . (($rd && $ru) ? " e " : "") . $ru;
            $t = count($inteiro) - 1 - $i;
            $r .= $r ? " " . ($valor > 1 ? $plural[$t] : $singular[$t]) : "";

            if ($valor == "000")
            {
                $z++;
            }
            elseif ($z > 0)
            {
                $z--;
            }

            if (($t == 1) && ($z > 0) && ($inteiro[0] > 0))
            {
                $r .= (($z > 1) ? " de " : "") . $plural[$t];
            }

            if ($r)
            {
                $rt = $rt . ((($i > 0) && ($i <= $fim) && ($inteiro[0] > 0) && ($z < 1)) ? (($i < $fim) ? ", " : " e ") : " ") . $r;
            }
        }

        $rt = mb_substr($rt, 1);

        return ($rt ? trim($rt) : "zero");
    }

    public function calcularPercentual($valorParcial, $valorTotal)
    {
        $resultado = $this->divide($valorParcial, $valorTotal);
        $resultado *= 100;

        return $resultado;
    }

    public function ultimoDiaMes($mes)
    {
        $diaMeses = [
            31, // Janeiro
            28, // Fevereiro
            31, // Março
            30, // Abril
            31, // Maio
            30, // Junho
            31, // Julho
            31, // Agosto
            30, // Setembro
            31, // Outubro
            30, // Novembro
            31, // Dezembro
        ];
        
        return $diaMeses[$mes];
    }

    public static function removerStringInformacao($informacao, $str = " ")
    {
        $retorno = [];
        $lista = explode($str, $informacao);

        foreach ($lista as $item)
        {
            $retorno[] = trim($item);
        }

        return implode(" ", $retorno);
    }
}
