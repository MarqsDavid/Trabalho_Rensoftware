<?php

class leadDemostracaoModel extends Model
{
    public $_tabela = "leadsClientesDemo";

    public $msgRetornoApiEasyren = "";
    public $msgRetorno = null;

    // public function salvar($dados)
    // {
    //     self::validaIsecaoIEArray($dados);

    //     try {
    //         $this->insert(NULL, $dados);
    //         return true;
    //     } catch (PDOException $e) {
    //         $this->retornaCodigoDeErroBanco($e->errorInfo[1]);
    //         $this->msgRetorno = "Falha ao gravar registro.<br>" . $this->retornoCodigoErroBanco;
    //         return false;
    //     }
    // }

    // public static function validaIsecaoIEArray(array &$dados)
    // {
    //     $dados["Isento"] = empty($dados["Isento"]) ? "0" : "1";
    //     $dados["IE"] = $dados["Isento"] == "0" ? $dados["IE"] : "";
    // }

    public function criarAmbienteEasyRen(array $dados)
    {       
    

        try {
            $conversor = new conversaoHelper();
            
            $clienteDB = $this->recuperarPeloCodigo($dados['codigo']);

            $bancoDeDadosCLiente = model::configuracao()['configBancosEasyRen']['bancoPadraoDemostracao'];
            
            if (empty($clienteDB)) {
                return false;
            }

            $cliente = $clienteDB[0];

            $cnpj = $conversor->soNumero($cliente['cnpjCpf']);

            $dataCadastro = date('Y-m-d H:i:s');
            
            // Converter a data de cadastro para um objeto DateTime
            $dateTimeCadastro = new DateTime($dataCadastro);

            // Adicionar 15 dias à data de cadastro
            $dateTimeNovo = $dateTimeCadastro->modify('+15 days');

            // Formatar a nova data no mesmo formato
            $novaDataFormatada = $dateTimeNovo->format('Y-m-d');

            $dadosApiEasyren = [
                "Nome" => $cliente['nome'],
                "Razao" => "Cliente Demostracão",
                "PFJ" => "J",
                "CPF" => $cnpj,
                "Telefone" => $cliente['telefone'],
                "Logradouro" =>  "Não informado",
                "Numero" => "S/N",
                "IDClienteGestorWeb" => "73550033",
                "CEP" => "77800000",
                "Email" => $cliente['email'],
                "CRT" => "1",
                "LojaMatriz" => "S",
                "SenhaAcesso" => $cliente['senha'],
                "DescricaoCidade" => "Araguina",
                "SiglaUF" => "TO",
                "clienteContador" => 0,
                "ConexaoBanco" => $bancoDeDadosCLiente,
                "NaoValidaFinanceiro" => "1",
                "chaveUrlApi" => "easyrenApp2",
                "DataLimiteAcesso" => $novaDataFormatada,
                //"ExcluirRegistroAtualTabelaConexao" => true
                
            ];

            $campoVazio = null;

            foreach ($dadosApiEasyren as $key => $value) {
                if (empty($value) && $key !== "clienteContador") {
                    $campoVazio[] = $key;
                }
            }

            if (!empty($campoVazio)) {
                $this->msgRetorno = "Falha ao criar loja.<br/>Campos vazios: " . implode(", ", $campoVazio);
                return false;
            }
            
            $contasReceber = new contasReceberGestorModel();
            $resultado = $contasReceber->cadastrarNovaLojaEasyren($dadosApiEasyren);

            
            $this->msgRetorno =  $contasReceber->msgRetornoApiEasyren;

            if ($resultado == true) {
                $dadosAtualizacao = [
                    "ambienteCriado" => '1',
                    "datacad" => $dataCadastro,
                    "logUser" => $dados['logUser'],
                    // "data_update" => $dataCadastro,
                    //"SenhaInicialEasyren" => $senha,
                    //"SenhaInicialEasyren" => $senha,

                    //"RetornoApiCadastroEasyren" => $contasReceber->msgRetornoApiEasyren
                ];
                $this->update(null, $dadosAtualizacao, "codigo = {$cliente['codigo']}");
            }
            
            return $resultado;
        } catch (\Exception $e) {
            return false;
        }
    }


    // public function cadastrarNovaLojaEasyren($dadosCliente)
    // {
    //     try
    //     {
    //         $dados = http_build_query($dadosCliente);
    //         $endPointApi = model::configuracao()['urlApi']['easyren'];
    //         $urlMetodo = "{$endPointApi}/api/gestaocliente/cadastrarLoja?tipoRetorno=1";

    //         $ch = curl_init($urlMetodo);
    //         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, "{$dados}");
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //         curl_setopt(
    //             $ch,
    //             CURLOPT_HTTPHEADER,
    //             [
    //                 "Cache-Control: no-cache",
    //                 "Content-Type: application/x-www-form-urlencoded",
    //                 "token-app: pidcVHuKvq2DHJWwvN9hs"
    //             ]
    //         );
    //         $response = curl_exec($ch);
    //         $err = curl_error($ch);
    //         curl_close($ch);

    //         if ($err != "")
    //         {
    //             return false;
    //         }
    //         else
    //         {
               
    //             $resposta = json_decode($response, true);

    //             if (!isset($resposta["Status"]) || !isset($resposta["Mensagem"]))
    //             {
    //                 return false;
    //             }

    //             $this->msgRetornoApiEasyren = $resposta["Mensagem"];

    //             if ($resposta["Status"] == "true")
    //             {
    //                 return true;
    //             }

    //             return false;
    //         }
    //     }
    //     catch (\Exception $e)
    //     {
    //         return false;
    //     }
    // }


    private function recuperarPeloCodigo($codigo)
    {
        $where = "codigo = {$codigo}";
        $columns = [
            "leadsClientesDemo.*" => "",
        ];
        return $this->read(null, $columns, $this->_tabela, null, $where, null, null, 1);
    }


    // public function totalPedido($top, $colunas, $tabela, $join, $where, $and, $orderby)
    // {
       
    //     return $this->read(
    //         $top,
    //         array(
    //             "COUNT(*) as totalPedidos" => "",
    //             "leadsClientesDemo.codigo" => "",
                
    //         ),
    //         "leadsClientesDemo",
    //         null,
    //         null,
    //         null,
    //         "codigo desc"
    //     );
    // }
  


   
}
