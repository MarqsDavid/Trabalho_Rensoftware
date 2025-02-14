<?php

class paginateste2 extends Controller
{
 
   
    public function index_Action()
    {
       
        echo "teste ";

        //$dados['paginateste'] = $paginamodel->Consulta();
 
        
    
        // $this->view('Gestor/pagina/index', $dados);

    }

//     public function novo(){

//         $this->view('Gestor/pagina/novo');
//     }



//     public function gravar()
//     {

//         $urlDefault = '/Gestor/pagina/index/2025/190';

//         $gestorsession = new GestorSession();

//         $data['nome'] = trim($_POST['nome']);
//         $data['email'] = trim($_POST['email']);
//         $data['observacao'] = trim($_POST['observacao']);
//         $data['fone'] = trim($_POST['fone']);
//         $data['celular'] = trim($_POST['celular']);


//         $paginamodel = new paginaGestorModel();
//         $ret = $paginamodel->Gravar($data);

//         echo $gestorsession->toastSucesso('', "Cliente EasyRen criado com sucesso")->redirect($urlDefault)->toastShow();
//         exit;
       
//     }


//     public function editar()
//     {

//         $codigo = $this->GetParam("codigo");
       
//         $pagina = new paginaGestorModel();
//         $where = "pagina2.codigo = {$codigo}";
//         $columns = [
//             "pagina2.*" => ""
//         ];
//         $dados['pagina'] = $pagina->read(null, $columns, null, null, $where, null, null, 1)[0];

//         $this->view('Gestor/pagina/editar', $dados);
       

//     }

//     public function update(){

//         $urlDefault = '/Gestor/pagina/index/2025/190';
//         $gestorsession = new GestorSession();

//         $codigo = $this->GetParam("codigo");

//         $dados = [
//             "nome" => $_POST["nome"],
//             "email" => $_POST["email"],
//             "observacao" => $_POST["observacao"],
//             "fone" => $_POST["fone"],
//             "celular" => $_POST["celular"],
//         ];


//         $pagina = new paginaGestorModel();
//         $pagina->update(NULL, $dados, "codigo = {$codigo}");

//         echo $gestorsession->toastSucesso('', "Cliente EasyRen Editado com sucesso")->redirect($urlDefault)->toastShow();
//         exit;
//     }


//     public function deletar()
//     {
//         $gestorsession = new GestorSession();
//         $codigo = $this->GetParam('codigo');


//         try {
//             $pagina = new paginaGestorModel();
//             $pagina->delete("codigo = {$codigo}");
//             $location = $_SERVER['HTTP_REFERER'];
//             echo $gestorsession->toastSucesso('Sucesso', 'Registro excluido com sucesso')
//                 ->redirect($location)
//                 ->toastShow();
//         } catch (PDOException $e) {
//             echo $gestorsession->toastErro('Erro', 'Falha ao deletar registro.', 4000)->toastShow();
//             exit();
//         }
//     }

 



  
 }