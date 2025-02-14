<?php

class verNoticia extends Controller
{
    public function index_Action()
    {
     
        
        $filtroNoticia = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $status = !empty($filtroNoticia['status']) ? $filtroNoticia['status'] : 1;
        $wherePadrao = "noticia.codigo > 0 AND noticia.status = " . $status;
      
        if(!empty($filtroNoticia)){
             // Tratamento do nome do usuário para pesquisa
            $filtroNoticiaTitulo = trim($filtroNoticia['titulo'], " '");

            
            if (isset($filtroNoticia['filtroStatus']) && $filtroNoticiaTitulo != '') {
                $wherePadrao .= " AND titulo LIKE '%" . $filtroNoticiaTitulo . "%'";
            }
            //Verifica se o filtroStatus está definido e é diferente de 'todos'
            if (isset($filtroNoticia['filtroStatus']) && $filtroNoticia['filtroStatus'] != 'todos' && $filtroNoticia['filtroStatus'] != 2)  {

                $filtroStatus = $filtroNoticia['filtroStatus'];
                //$status = $filtroNoticia['status'];
                $wherePadrao .= " AND noticia.publica = '" . $filtroStatus . "'";
               // $wherePadrao .= " AND noticia.publica = '" . $filtroStatus . "' AND noticia.status = '" . $status . "'";
                
            }
            
        }

        $db = new noticiaModel();
        $dados['listaNoticia'] = $db->readPaginate(null, null, null, null, $wherePadrao, null, "noticia.data_cad DESC", 25);
        
        // Carrega a view
        $this->view('dataNoticia', $dados);
    }

    public function detalhe()
    {
        if ($this->auth->userData('tipo_usuario') <= 2)
        {//se o usuário for do tipo MASTER visualiza tudo.
            $where = null;
        }

        if ($this->auth->userData('tipo_usuario') > 2)
        {//se o usuário for do tipo MASTER visualiza tudo.
            $where = ' and permissaoNoticia.codigoGrupo =' . $_SESSION['userData']['tipo_usuario'];
           
        }


        $db = new noticiaModel();

       // $dados['todas'] = $db->readPaginate(null, null, null, null, 'noticia.status = 1  and noticia.codigo != '.$this->getParam('cod'), null, "noticia.data_cad DESC", 10);
        
        $dados['noticias'] = $db->readPaginate(null, array(
            "noticia.codigo" => "",
            "noticia.data_cad " => "",
            "noticia.titulo" => "",
            "noticia.resumo" => "",
            "noticia.conteudo" => "",
            "noticia.imagem" => "",
            "noticia.autor" => "",
            "noticia.status" => "",
            "noticia.publica" => "",

            "permissaoNoticia.codigoNoticia" => "",
            "permissaoNoticia.codigoGrupo" => ""
        ), null, "LEFT JOIN permissaoNoticia ON noticia.codigo = permissaoNoticia.codigoNoticia ", '(status = 1 OR status IS NULL)
        AND (permissaoNoticia.codigoGrupo = '.$_SESSION['userData']['tipo_usuario'].' OR permissaoNoticia.codigoGrupo IS NULL)and noticia.status = 1  and noticia.codigo != '.$this->getParam('cod'), null, "noticia.data_cad DESC", 7);

       $listaNoticiaPrivado = $db->consultaNoticiaPrivado(null, null, null, null, 'noticia.status != 0 and noticia.status != 2' . $where . ' and noticia.codigo=' . $this->getParam('cod'), null, null, null);
       $listaNoticiaPublico = $db->consultaNoticiaPublica(null, null, null, null, 'status != 0 and noticia.status != 2 and noticia.codigo=' . $this->getParam('cod'), null, null, null);
    

        if (count($listaNoticiaPrivado) > 0)
        {

            $dados['listaNoticia'] = $listaNoticiaPrivado;

            
        }
        else
        {
            $dados['listaNoticia'] = $listaNoticiaPublico;

        }


        $this->view('detalheNoticia', $dados);
    }

}
