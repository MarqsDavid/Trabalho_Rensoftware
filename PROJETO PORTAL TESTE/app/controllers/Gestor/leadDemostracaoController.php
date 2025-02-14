<?php

class leadDemostracao extends Controller
{

    public function index_Action()
    {

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $gestorleadDemo = new leadDemostracaoModel();

        if (!empty($filtro["nome"])) {

            $nome = $filtro['nome'];
             $whereF[] = "(leadsClientesDemo.nome like '%{$nome}%' OR leadsClientesDemo.email like '%{$nome}%' OR leadsClientesDemo.cnpjCpf like '%{$nome}%')";
        }

        if (empty($filtro)) {

            $filtro = [
                "acessoEasyren" => 1
            ];
        }

        if (isset($filtro["acessoEasyren"])) {
            if ($filtro["acessoEasyren"] == 1) {
                $whereF[] = "leadsClientesDemo.ambienteCriado = 1";
            } else if ($filtro["acessoEasyren"] == 0) {
                $whereF[] = "leadsClientesDemo.ambienteCriado = 0";
            }
        }

       $orderbypadrao = "leadsClientesDemo.codigo DESC";

        if (isset($filtro["situacaolead"])) {
                  if ($filtro["situacaolead"] == 1) {
                $whereF[] = " leadsClientesDemo.datacad >= DATE_SUB(CURDATE(), INTERVAL 15 DAY) AND leadsClientesDemo.contratoFechado = 3 AND leadsClientesDemo.ambienteCriado = 1 ";
            }else if ($filtro["situacaolead"] == 2) {
                $whereF[] = "leadsClientesDemo.ambienteCriado = 0"; 
            }else if ($filtro["situacaolead"] == 3) {
                $whereF[] = "  leadsClientesDemo.ambienteCriado = 1  AND leadsClientesDemo.contratoFechado = 3 AND leadsClientesDemo.datacad < DATE_SUB(CURDATE(), INTERVAL 15 DAY)"; 
            }else if ($filtro["situacaolead"] == 4) {
                $orderbypadrao = "leadsClientesDemo.enviadoPortal = 1 ASC";
                $whereF[] = "leadsClientesDemo.contratoFechado = 2 and leadsClientesDemo.ambienteCriado = 1 "; 
            }else if ($filtro["situacaolead"] == 5) {
                $whereF[] = "leadsClientesDemo.contratoFechado = 1 and leadsClientesDemo.ambienteCriado = 1 "; 
            }
        }

        $whereF = implode(" AND ", $whereF);
        $columns = [
            "leadsClientesDemo.*" => "",

        ];

        $cidadeModel = new cidadeModel();
        $estadoModel = new estadoModel();

        $dados['cidade'] = $cidadeModel->consultaCidade(null,null,null,null,null,null,null,null);
        $dados['estado'] = $estadoModel->consultaEstado(null,null,null,null,null,null,null,null);

        $wherePadrao = "AND codigo > 0";
        if (!empty($filtro["nome"])) {
            $nome = $filtro['nome'];
            $wherePadrao .= " AND (
                leadsClientesDemo.nome LIKE '%{$nome}%' OR
                leadsClientesDemo.email LIKE '%{$nome}%' OR
                leadsClientesDemo.cnpjCpf LIKE '%{$nome}%'
            )";
        }

        // Filtro card 
        $conditions = [
            "leadsClientesDemo.datacad >= DATE_SUB(CURDATE(), INTERVAL 15 DAY) AND leadsClientesDemo.contratoFechado = 3 AND leadsClientesDemo.ambienteCriado = 1 {$wherePadrao}",
            "leadsClientesDemo.ambienteCriado = 0 {$wherePadrao}",
            "leadsClientesDemo.ambienteCriado = 1 AND leadsClientesDemo.contratoFechado = 3 AND leadsClientesDemo.datacad < DATE_SUB(CURDATE(), INTERVAL 15 DAY) {$wherePadrao}",
            "leadsClientesDemo.contratoFechado = 2 AND leadsClientesDemo.ambienteCriado = 1 {$wherePadrao}",
            "leadsClientesDemo.ambienteCriado = 1 AND leadsClientesDemo.contratoFechado = 1 {$wherePadrao}",
        ];
        
        $chaves = ['quantidade', 'ambientenaocriado', 'testeexpirado', 'fechamentopositivo', 'fechamentonegativo'];
        foreach ($conditions as $key => $condition) {
            $dados[$chaves[$key]] = $gestorleadDemo->read(null, ['count(*) quantidades' => ''], null, null, $condition)[0];
        }
    
        // Lógica para listar dados
        $dados['lista'] = $gestorleadDemo->readPaginate(null, $columns, null, null, $whereF, null, "leadsClientesDemo.datacad DESC", 25);
        $this->view('Gestor/leadDemostracao/index', $dados);
    }

 
    public function editar()
    {

        $codigo = $this->GetParam("codigo");
       
        $leadDemoModel = new leadDemostracaoModel();
        $where = "leadsClientesDemo.codigo = {$codigo}";
        $columns = [
            "leadsClientesDemo.*" => ""
        ];
        $dados['leadDemo'] = $leadDemoModel->read(null, $columns, null, null, $where, null, null, 1)[0];

        $this->view('Gestor/leadDemostracao/editar', $dados);
    }



     public function enviarPortal(){

        $gestorsession = new GestorSession();

        $codigoCliente = $_POST['codigo'];
        
        $curl = curl_init();

        $postFields = http_build_query(array(
          'nome_cliente' => ($_POST['nomecliente']),
          'email' => ($_POST['emailcliente']),
          'telefone' => ($_POST['celularcliente']),
          'plano_site' => '5',
          'cnpj_cpf' => ($_POST['cnpjcpfcliente']),
          'cidade_codigo' => '8',
          'observacao' => 'teste'
        ));

        
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://ambiente.servico.rensoftware.com.br/easyRen/cadastrarIndicacaoProspect',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => $postFields,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/x-www-form-urlencoded',
            'token_app: pidcVHuKvq2DHJWwvN9hs'
          ),
        ));
        
        $response = curl_exec($curl);

        curl_close($curl);
       
        $dados = [
            "dataEnvioPortal" => date("Y-m-d H:i:s"),
            "enviadoPortal" => 1
        ];

        try {
            $leadDemoModel = new leadDemostracaoModel();
            $leadDemoModel->update(NULL, $dados, "codigo = {$codigoCliente}");

            //$url = $this->getEstadoUrl('/leadDemostracao/index_action');
            echo $gestorsession->toastSucesso('Atenção', 'Lead enviado com sucesso.', 4000)->toastShow();
            exit();

        } catch (PDOException $e) {
            echo $gestorsession->toastErro('Erro', 'Falha ao enviar o lead para o portal.', 4000)->toastShow();
            exit();
        }
        
    }


    public function update()
    {

        $gestorSession = new GestorSession();

        if (!$this->VerificaActionGestor(50)) {
            echo $gestorSession->toastErro("Atenção", "Você não tem permissão para ação", 4000)->toastShow();
            exit();
        }

        $listaValidarFormulario = [
            'nome' => 'nome',
            'cnpjCpf' => 'cnpjCpf',
            'email' => 'email',
            'telefone' => 'telefone'
        ];
        validarFormularioHelper::validarFormulario($listaValidarFormulario);

        if (validarFormularioHelper::temErroFormulario()) {
            $validacao = validarFormularioHelper::getValidacao();
            echo $gestorSession->toastErro('Atenção', implode("<br/>", $validacao["mensagens"]), 8000)
                ->camposErros($validacao["camposComError"])
                ->toastShow();
            exit();
        }

        $codigo = $this->GetParam("codigo");

        $dados = [
            "nome" => $_POST["nome"],
            "email" => $_POST["email"],
            "cnpjCpf" => $_POST["cnpjCpf"],
            "telefone" => $_POST["telefone"],
            "senha" => $_POST["senha"],
            "tipoPessoa" => $_POST["tipoPessoa"],
            "ambienteCriado" => $_POST["ambienteCriado"],
            "contratoFechado" => $_POST["contrato"],
            "observacao" => $_POST["observacao"],
            "estado" => $_POST["estado"],
            "cidade" => $_POST["cidade"],
            "data_update" => date("Y-m-d H:i:s")
            // "datacad" => $dataCadastroAtualizada

        ];

        try {
            $leadDemoModel = new leadDemostracaoModel();
            $leadDemoModel->update(NULL, $dados, "codigo = {$codigo}");

            $url = $this->getEstadoUrl('/leadDemostracao/index_action');
            echo $gestorSession->toastSucesso('Sucesso', "Registro atualizado com sucesso!")
                ->redirect($url)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorSession->toastErro('Erro', 'Falha ao atualizar registro.', 4000)->toastShow();
            exit();
        }
    }


    public function updatedias()
    {
        $gestorSession = new GestorSession();
        $codigo = $_POST['codigo'];

        $datacad = $_POST['dataCadastro'];
        $totalDias = $_POST['totalDias'];

        $dias_adicionais = $_POST['diasRestantes'];

        $data = new DateTime($datacad);
        
        $data->modify("+{$dias_adicionais} days");

        $novadata = $data->format('Y-m-d H:i:s');
    
          if($totalDias >= 16){

            $h = $data->format('H');
            $m = $data->format('i');
            $s = $data->format('s');

            // Cria um objeto DateTime com a data atual
            $dataAtual = new DateTime();
            $dataAtual->modify("-15 days");
            $dataAtual->setTime($h, $m, $s); 
            $dataModificadaAtual = $dataAtual->format('Y-m-d H:i:s');

            $dataModi = new DateTime($dataModificadaAtual);
            $dataModi->modify("+{$dias_adicionais} days");
            $novadata = $dataModi->format('Y-m-d H:i:s');
           
          }
            
        $dados = [
            "data_update" => date("Y-m-d H:i:s"),
            "datacad" => $novadata,
            "contratoFechado" => 3
        ];
        
        try {
            $leadDemoModel = new leadDemostracaoModel();
            $leadDemoModel->update(NULL, $dados, "codigo = {$codigo}");

            $url = $this->getEstadoUrl('/leadDemostracao/index_action');
            echo $gestorSession->toastSucesso('Sucesso', "Dias adicionado com sucesso!")
                ->redirect($url)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorSession->toastErro('Erro', 'Falha ao atualizar registro.', 4000)->toastShow();
            exit();
        }

      
    }



    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');

        try {
            $leadDemoModel = new leadDemostracaoModel();
            $leadDemoModel->delete("codigo = {$codigo}");
            $location = $_SERVER['HTTP_REFERER'];
            echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso')
                ->redirect($location)
                ->toastShow();
        } catch (PDOException $e) {
            echo $gestorsession->toastErro('Erro', 'Falha ao deletar registro.', 4000)->toastShow();
            exit();
        }
    }


    public function relatorioleads()
    {
      
        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "leadsClientesDemo.codigo > 0";

        $dataInicial = ($_POST['dataInicial']) ? conversaoHelper::convDataAmericano($_POST['dataInicial']) : date('Y-m-d');
        $dataFinal = ($_POST['dataFinal']) ? conversaoHelper::convDataAmericano($_POST['dataFinal']) : date('Y-m-d');

        $where .= " and date(datacad) between '{$dataInicial}' and '{$dataFinal}'";

        $dataInicialFormatada = date("d/m/Y", strtotime($dataInicial));
        $dataFinalFormatada = date("d/m/Y", strtotime($dataFinal));

        $dados['datainicial'] = $dataInicialFormatada;
        $dados['datafinal'] = $dataFinalFormatada;

        if ($_POST['estado'] != '')
        {

        $estados = array(1 => "AC",2 => "AL",3 => "AP",4 => "AM",5 => "BA",6 => "CE",7 => "DF",8 => "ES",
        9 => "GO",10 => "MA",11 => "MT",12 => "MS",13 => "MG",14 => "PA",15 => "PB",16 => "PR", 17 => "PE",
        18 => "PI",19 => "RJ",20 => "RS",21 => "RN",22 => "RO",23 => "RR",24 => "SC",25 => "SP",26 => "SE",27 => "TO");

        $estadoSelecionado =  $_POST["estado"]; 

        $codigoEstado = null; 

        foreach ($estados as $codigo => $sigla) {
            if ($sigla === $estadoSelecionado) {
                $codigoEstado = $codigo; 
                break; 
            }
        }

            $where .= " and estado = '" . $codigo . "'";
        }

        if ($_POST['cidade'] != '')
        {
            $where .= " and cidade = " . $_POST['cidade'];
        }

        if($_POST['status'] != ''){

            if ($_POST["status"] == 1) {
                $where .= " and leadsClientesDemo.datacad >= DATE_SUB(CURDATE(), INTERVAL 15 DAY) AND leadsClientesDemo.contratoFechado = 3 AND leadsClientesDemo.ambienteCriado = 1 ";
            }else if ($_POST["status"] == 2) {
                $where .= " and leadsClientesDemo.ambienteCriado = 0"; 
            }else if ($_POST["status"] == 3) {
                $where .= " and leadsClientesDemo.ambienteCriado = 1  AND leadsClientesDemo.contratoFechado = 3 AND leadsClientesDemo.datacad < DATE_SUB(CURDATE(), INTERVAL 15 DAY)"; 
            }else if ($_POST["status"] == 4) {
                $where .= " and leadsClientesDemo.contratoFechado = 2 and leadsClientesDemo.ambienteCriado = 1 "; 
            }else if ($_POST["status"] == 5) {
                $where .= "and leadsClientesDemo.contratoFechado = 1 and leadsClientesDemo.ambienteCriado = 1 "; 
            }
        }

        // $colunas = ["codigo" => '', "nome" => '', "cnpjCpf" => '', "estado" => '', "cidade" => '', "datacad" => '',"ambienteCriado" => '',"contratoFechado" => ''];

        $cidadeModel = new cidadeModel();
        $estadoModel = new estadoModel();

        $dados['cidadeNome'] = $cidadeModel->consultaCidade(null,null,null,null,null,null,null,null);
        $dados['estadoNome'] = $estadoModel->consultaEstado(null,null,null,null,null,null,null,null);

       
        $gestorleadDemo = new leadDemostracaoModel();
        $dados['relatorio'] = $gestorleadDemo->readPaginate(null, null, null, null, $where, null, "leadsClientesDemo.datacad DESC", 200);
        
        $relatoriosAgrupados = [];
        foreach ($dados['relatorio'] as $relatorio) {
            $status = '';
            if ($relatorio['ambienteCriado'] == 1 && $relatorio['contratoFechado'] == 3) {
                $status = 'Ambiente Criado - Contrato Fechado';
            } elseif ($relatorio['ambienteCriado'] == 0 ) {
                $status = 'Ambiente Não Criado';
            } elseif ($relatorio['contratoFechado'] == 2) {
                $status = 'Contrato Fechado Parcial';
            } elseif ($relatorio['contratoFechado'] == 1) {
                $status = 'Contrato Fechado';
            }
            
            $relatoriosAgrupados[$status][] = $relatorio;
        }
        
        $dados['relatoriosAgrupados'] = $relatoriosAgrupados;

        $this->view('Gestor/leadDemostracao/relatorioLead', $dados);
    }


    public function getEstados()
    {
        $estado = new estadoModel();
        $listaEstado = $estado->consultaEstado(null, ["sigla codigo" => "", "nome" => ""], null, null, null, null, null, null);
        echo json_encode($listaEstado);
    }

    public function getCidades()
    {
        $fornecedores = new fornecedorModel();
        $uf = $this->GetParam('sigla');
        $cidadeModel = new cidadeModel();
        $listacidade = $fornecedores->getCidades(null, ["c.codigo codigo" => "", "c.nome nome" => ""], null, null, "uf.sigla = '" . $uf . "'", null, null, null);
        echo json_encode($listacidade);
    }


    public function criarAmbienteEasyren()
    {

        $diretorioRaiz = $_SERVER['DOCUMENT_ROOT'];

        $gestorsession = new GestorSession();
        $leadDemoModel = new leadDemostracaoModel();
        $apiWhastapp = new apiWhatsappHelp();

        $dados["codigo"] = $this->GetParam("codigo");
        $dados["logUser"] = $_SESSION['dataEntidade'][0]['nome'];

        $msg = "Falha ao criar loja na plataforma EasyRen CPF ou CNPJ já existe.";

        //codigo adicionado
        $where = "leadsClientesDemo.codigo = {$dados['codigo']}";
        $columns = ["leadsClientesDemo.*" => ""];
        $dadosCliente = $leadDemoModel->read(null, $columns, null, null, $where, null, null, 1)[0];
        
        $nome = $dadosCliente['nome'];
        $numero = $dadosCliente['telefone'];
        $cnpjCpf = preg_replace('/[^0-9]/', '', $dadosCliente['cnpjCpf']);

        $texto = "*{$nome}* seu ambiente foi criado com Sucesso!\n".
        "✉️ *Email* :{$dadosCliente['email']}\n".
        "🔒 *Senha* :{$dadosCliente['senha']}\n\n".
        "🌐Acesse sua conta: https://app.easyren.com.br/Autenticacao/IdentificaEmpresaViaParametro?cpf={$cnpjCpf}";

            
        $result = $leadDemoModel->criarAmbienteEasyRen($dados);
        try {
            if (!$result) {

                if (!empty($leadDemoModel->msgRetorno)) {
                    $msgErro =  $leadDemoModel->msgRetorno;
                }

                echo $gestorsession->toastErro('Erro',  $msgErro, 4000)->toastShow();
                exit();
            }

            //envio de mensagem para clientes registrado manualmente
            $apiWhastapp->sendWATexto($numero, $texto);
            //$this->mensagemCriarLoja($numero, $texto);

             //envio de imagem
            $urlImagem = "https://s3-sa-east-1.amazonaws.com/portal.producao/imgnoticia/6bb790.png";
            $nomeImagem = "bemvindo.png";
            $destionaLocal = $diretorioRaiz."public/whatsapp/".$nomeImagem;
            

            $returnDownload = $apiWhastapp->baixarImagem($urlImagem, $nomeImagem);

            if($returnDownload !== false){
                $apiWhastapp->sendWAImg($numero, $destionaLocal);
            }
        
            //messagem de boas vindas estatica para clientes
            sleep(10);
            $textoBoasVindas = "E aí, *{$nome}*!\n\n".
            "Bem-vindo ao universo de soluções da Rensoftware! 🎉\n".
            "Estamos empolgados em ter você com a gente na degustação do Easyren.\n\n".
            "Abaixo, você encontrará todas as informações de acesso e contato para suporte, caso precise de qualquer ajuda.\n\n".
            "Vamos juntos transformar a gestão do seu negócio!\n".
            "Abraços, *Equipe Rensoftware*.";
            $apiWhastapp->sendWATexto($numero, $textoBoasVindas);
            echo $gestorsession->toastSucesso('Sucesso', 'Loja criada com sucesso')->toastShow();

        } catch (PDOException $e) {
            if (!empty($leadDemoModel->msgRetorno)) {
                $msgErro =  $leadDemoModel->msgRetorno;
            }

            echo $gestorsession->toastErro('Erro', $msgErro, 8000)->toastShow();
            exit();
        }

  
    }


     function cadastrarLeadCRM ($leadData){

        $gestorsession = new GestorSession();


        $dominio_api = "facilitadorcontabil.l2b.page/apieasyren";
        
        $customFields = array(
          "_cnpj_cpf" => $_POST['cnpjC']
        );
        
        
        //$leadData['domain'] = $dominio_api;
        $leadData = array(
          "name" => $_POST['nomeC'],
          "domain" => $dominio_api,
          "email" => $_POST['emailC'],
          "company_name" => $_POST['nomeC'],
          "social_reason" => $_POST['nomeC'],
          "id_pipeline" => 36,
          "id_pipeline_item" => 201,
          "id_origin" => 17,
          "phone" => $_POST['telefoneC'],
          "interest" => "Mensagem",
          "city" => "Araguaina",
          "state" => "TO",
          "custom_fields" => $customFields
        );
        
        
        $url_api = "https://app.leads2b.com/api/v1/external_resources/create_lead";
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL,$url_api);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($leadData));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        
        $headers = array(
          "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJuYmYiOjE3MDkyNTk3OTEsImlhdCI6MTcwOTI1OTc5MSwiY2giOiJqSlF6am5LOHRqelZNYThSSEZaWmljVEpqODFDSnVjTSIsInVoIjpudWxsfQ.7QUEPNpUxNcCik8GAH6_Q8OJSDVQErY66cIdAYRt7o4",
          "Content-Type: application/json"
        );
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
          echo "Erro na requisição: " . curl_error($ch);
        }
        
        curl_close($ch);
        
        //echo $result;
        echo $gestorsession->toastSucesso('Sucesso', 'Lead enviado com sucesso')->toastShow();
        
        }


}