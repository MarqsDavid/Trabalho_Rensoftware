<?php

use PhpParser\Node\Expr\FuncCall;

class paginalead extends Controller
{
 
   
    public function index_Action()
    {

        $filtro = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $where = "codigo > 0";
        if (trim($filtro['nome']) != '')
        {
            $filtroNome = trim($filtro['nome']);
            $where .= " and nome like '%{$filtroNome
            }%'";
        }
      
        // metodo para inverter a data 
        $data = '2025-01-21';
        $novadata = date('d-m-Y', strtotime($data));

        var_dump($novadata);
        exit;


        $paginamodelcliente = new clienteModel();
        $columns = [
            "cliente.nome" => "",
            "cliente.email" => "",
            "cliente.data_cad" => "",
        ];
        
        $dados['paginateste'] = $paginamodelcliente->readPaginate(null, $columns, null, null, null, null, null, 5);
        

        // $data = DateTime::createFromFormat('Y-d-m', $dataBanco);
        // $dataInvertida = $data->format('d/m/Y');
        


        $paginaleadmodel = new paginaleadGestorModel();
       // $dados['consultar'] = $paginaleadmodel->Consulta($where);



   

        // $dados['paginateste'] = $paginamodel->read(null, null, null, null, null, null, null, null);

         //$dados['consultar'] = $paginaleadmodel->readPaginate(null, $columns, null, null, $where, null, null, 2);
        
        $this->view('Gestor/paginalead/index', $dados);
        

    }

    public function novo(){

        $this->view('Gestor/paginalead/novo');
    }


    public function gravar(){
       
        $urlDefault = '/Gestor/paginalead/index/2025/191';
        $gestorsession = new GestorSession();

        $data['nome'] = $_POST['nome'];
        $data['email'] = $_POST['email'];
        $data['observacao'] = $_POST['observacao'];
        $data['fone'] = $_POST['fone'];
        $data['celular'] = $_POST['celular'];

        $paginaleadmodel = new paginaleadGestorModel();
        $paginaleadmodel->Gravar($data);
        

        echo $gestorsession->toastSucesso('', "Cliente EasyRen criado com sucesso")->redirect($urlDefault)->toastShow();
        exit;

    }

    public function teste(){
        $conversao = new conversaoHelper();
        // $data = date('d-m-Y');

        //so numero
        $numero = "(63) 99129-6741";
        $numeroformatado = $conversao->soNumero($numero);
        $mes = $conversao->retornarMesExtenso('5');

        // $dataformatada = $this->converteData->ConvDate($data);
        echo $numeroformatado;
    }


    // public function gravar()
    // {

    //     $urlDefault = '/Gestor/pagina/index/2025/190';

    //     $gestorsession = new GestorSession();

    //     $data['nome'] = trim($_POST['nome']);
    //     $data['email'] = trim($_POST['email']);
    //     $data['observacao'] = trim($_POST['observacao']);
    //     $data['fone'] = trim($_POST['fone']);
    //     $data['celular'] = trim($_POST['celular']);


    //     $paginamodel = new paginaGestorModel();
    //     $ret = $paginamodel->Gravar($data);

    //     echo $gestorsession->toastSucesso('', "Cliente EasyRen criado com sucesso")->redirect($urlDefault)->toastShow();
    //     exit;
       
    // }


    public function editar(){

        $codigo = $this->GetParam("codigo");

        $pagina = new paginaleadGestorModel();

        $where = "paginalead.codigo = {$codigo}";
        $columns = [
            "paginalead.*" => ""
        ];

        $dados['pagina'] = $pagina->read(null, $columns, null, null, $where, null, null, 1)[0];
        
        $this->view('Gestor/paginalead/editar', $dados);
    }


    // public function editar()
    // {

    //     $codigo = $this->GetParam("codigo");
       
    //     $pagina = new paginaGestorModel();
    //     $where = "pagina2.codigo = {$codigo}";
    //     $columns = [
    //         "pagina2.*" => ""
    //     ];
    //     $dados['pagina'] = $pagina->read(null, $columns, null, null, $where, null, null, 1)[0];

    //     $this->view('Gestor/pagina/editar', $dados);
       

    // }

    public function update(){


        $urlDefault = '/Gestor/paginalead/index/2025/191';
        $gestorsession = new GestorSession();

        $codigo = $this->GetParam("codigo");

        $dados = [
            "nome" => $_POST["nome"],
            "email" => $_POST["email"],
            "observacao" => $_POST["observacao"],
            "fone" => $_POST["fone"],
            "celular" => $_POST["celular"],
        ];


        $pagina = new paginaleadGestorModel();
        $pagina->update(NULL, $dados, "codigo = {$codigo}");

        echo $gestorsession->toastSucesso('', "Cliente EasyRen Editado com sucesso")->redirect($urlDefault)->toastShow();
        exit;
    }


    public function deletar()
    {
        $gestorsession = new GestorSession();
        $codigo = $this->GetParam('codigo');


        try {
            $pagina = new paginaGestorModel();
            $pagina->delete("codigo = {$codigo}");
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