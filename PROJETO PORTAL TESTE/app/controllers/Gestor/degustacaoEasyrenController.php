<?php

class degustacaoEasyren extends Controller
{

            public function index_Action()
            {

                $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
                $gestorleadDemo = new cadenciaDegustacaoEasyrenModel();

                // if (!empty($filtro["nome"])) {

                //     $nome = $filtro['nome'];
                //     $whereF[] = "(leadsClientesDemo.nome like '%{$nome}%' OR leadsClientesDemo.email like '%{$nome}%' )";
                // }

                // if (empty($filtro)) {

                //     $filtro = [
                //         "acessoEasyren" => 1
                //     ];
                // }

                // if (isset($filtro["acessoEasyren"])) {
                //     if ($filtro["acessoEasyren"] == 1) {
                //         $whereF[] = "leadsClientesDemo.ambienteCriado = 1";
                //     } else if ($filtro["acessoEasyren"] == 0) {
                //         $whereF[] = "leadsClientesDemo.ambienteCriado = 0";
                //     }
                // }

                // $whereF = implode(" AND ", $whereF);
                // $columns = [
                //     "leadsClientesDemo.*" => "",

                // ];

                $dados['lista'] = $gestorleadDemo->readPaginate(null, null, null, null, "dia > 1", null, "dia ASC", 25);
            
                $this->view('Gestor/degustacaoEasyren/index', $dados);

            }


        
            

            public function cadastrar()
            {

                $gestorsession = new GestorSession();

                $model = new cadenciaDegustacaoEasyrenModel();

                if ($_FILES['imagem']['name'] != '')
                    {   
                        
                        $app = new uploadImagemHelper();
                        $imgs = $app->enviar($_FILES['imagem'], 'uploads/site/tmp_banners/',null,null);

                        require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
                        //aqui instancia o helper q faz o upload do icone e dos dados do aplicativo
                        $aws = new apiAws();
                        $aws->upload($imgs['caminhoImgTemp'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
                        //$aws->upload($_FILES['imagem'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
                        
                        unlink($imgs['caminhoImgTemp']);

                        $imag = $imgs['nomeImg'];
                    }
                    else
                    {
                        $imag = '';
                    }

                    $where = "dia = {$_POST['dia']}";
                    $final = $model->read(null, null, null, null, $where, null, null, 1)[0];

                    if($final['dia'] != ''){
                    echo $gestorsession->toastErro('Erro', 'Data ja cadastrada. Por favor inserir uma nova data', 4000)->toastShow();
                } else {

                $model->insert(null,
                    array(
                        "dataCad" => $this->DataHora(),
                        "dia" => ($_POST['dia']),
                        "texto" => ($_POST['texto']),
                        "imagem" => $imag
                    ));

                    if (is_null($model->retornoCodigoErroBanco)) {
                        echo $gestorsession->toastSucesso("Atenção", "Degustação cadastrada com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
                        exit;
                    }
                }
            
            }



            public function enviarPortal(){


                $gestorsession = new GestorSession();
                
                $curl = curl_init();

                $postFields = http_build_query(array(
                  'nome_cliente' => ($_POST['nomecliente']),
                  'email' => ($_POST['email']),
                  'telefone' => '63 99129-6741',
                  'plano_site' => '5',
                  'cnpj_cpf' => '51.953.468/0001-31',
                  'cidade_codigo' => '8',
                  'observacao' => 'teste'
                ));
                
                curl_setopt_array($curl, array(
                  CURLOPT_URL => 'http://222.222.1.23:8081/easyRen/cadastrarIndicacaoProspect',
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
                //echo $response;

                
              echo $gestorsession->toastSucesso("Atenção", "Lead enviado com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
              exit;
                

            }


            public function alterar(){

                $gestorsession = new GestorSession();

                $codigo  = $_POST['codigo'];

                $model = new cadenciaDegustacaoEasyrenModel();
                $where = "codigo = {$codigo}";
                $dados = $model->read(null, null, null, null, $where, null, null, 1)[0];

                if ($_FILES['imagem']['name'] != '')
                {
                    $apps = new uploadImagemHelper();
                    $imgs = $apps->enviar($_FILES['imagem'], 'uploads/site/tmp_banners/', null,null);

                    require_once(DIR_APLICACAO . '/system/helpers/apiAwsHelper.php');
                    $aws = new apiAws();
                    $aws->upload($imgs['caminhoImgTemp'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
                    //$aws->upload($_FILES['imagem'], $imgs['nomeImg'], model::configuracao()['bucketAction']['noticia'], 'publico');
                    
                    unlink($imgs['caminhoImgTemp']);

                    $imag = $imgs['nomeImg'];

                }
                else
                {
                    $imag = $dados['imagem'];
                }

                $db = new cadenciaDegustacaoEasyrenModel();
                $db->update(null,
                    array("dataAlt" => $this->DataHora(),
                        "dia" => ($_POST['dia']),
                        "texto" => ($_POST['texto']),
                        "imagem" => $imag
                    ),
                    "codigo='{$codigo}'");

                    if (is_null($db->retornoCodigoErroBanco)) {
                        echo $gestorsession->toastSucesso("Atenção", "Degustação Alterada com sucesso")->redirect($_SERVER["HTTP_REFERER"])->toastShow();
                        exit;
                    }
            }



            public function deletar()
            {

                $gestorsession = new GestorSession();
                $codigo = $this->GetParam('codigo');
                $codigo = $_POST["codigo"];

                try {
                    $degustacaomodel = new cadenciaDegustacaoEasyrenModel();
                    $degustacaomodel->delete("codigo = {$codigo}");
                    $location = $_SERVER['HTTP_REFERER'];
                    echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso')
                        ->redirect($location)
                        ->toastShow();
                } catch (PDOException $e) {
                    echo $gestorsession->toastErro('Erro', 'Falha ao deletar registro.', 4000)->toastShow();
                    exit();
                }
            }




    }