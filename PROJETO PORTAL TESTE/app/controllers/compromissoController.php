<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);
class compromisso extends Controller
{
    public function index_Action()
    {
        $whereCodigo = null;
        $whereTitulo = null;
        $whereGrupo = null;
        $whereStatus = null;

        $conversao = new conversaoHelper();

        //recebe os paramentros get do form
        $filtro = $this->getQueryStrinParametro($_SERVER[REQUEST_URI]);

        if (!is_null($filtro['busca']))
        {
            if (is_numeric($filtro['busca']))
            {
                $condicaoBusca = 'codigo_compromisso =' . intval($filtro['busca']);
            }
            else
            {

                $palavras = explode(" ", $filtro['busca']);
                foreach ($palavras as $p)
                {

                    $whereTitulo .= ' and titulo LIKE "%' . $p . '%" COLLATE utf8_unicode_ci';
                    $whereGrupo .= ' and grupo LIKE "%' . $p . '%"';
                    $whereStatus .= ' and status LIKE "%' . $p . '%"';
                }

                $condicaoBusca = 'ativo = 1' . $whereTitulo . ' or ativo = 1' . $whereGrupo . ' or ativo = 1' . $whereStatus;

            }


        }
        elseif ($this->GetParam('mSolicitacao') == 1)
        {

            $cnpjCpfSolicitante = $conversao->soNumero($_SESSION['dataEntidade'][0]['cnpjEntidade']);

            $condicaoBusca = 'cnpjCpfSolicitante LIKE "%' . $cnpjCpfSolicitante . '%" AND ativo = 1';

        }
        else
        {
            $condicaoBusca = 'ativo = 1';
        }


        $compromisso = new compromissoModel();
        $dados['compromisso'] = $compromisso->consultaCompromisso(null, null, null, null, $condicaoBusca, null, 'compromisso.data_alt desc', 100);

        $dbStatusCom = new statusProspectModel();
        $listastatus = $dbStatusCom->consultaStatusAll(null, null, null, null, "tipo_status = 4", null, "descricao ASC", null);
        $dados['listastatus'] = $listastatus;


        $this->view('compromisso/lista', $dados);

    }

    public function detalhe()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $compromisso = new compromissoModel();
        $dados['compromisso'] = $compromisso->consultaCompromisso(null, null, null, null, 'codigo =' . $codigo, null, null, 1);

        $this->view('compromisso/detalhe', $dados);
    }

    public function imprimir()
    {

        $codigo = $this->descriptografaParametro($this->getParam('codigo'));

        $compromisso = new compromissoModel();
        $dados['compromisso'] = $compromisso->consultaCompromisso(null, null, null, null, 'codigo =' . $codigo, null, null, 1);

        $renderiza = new renderHtmlHelper();
        $conteudo = $renderiza->render('templateRelatorio/compromisso/compromisso', $dados);

        $pdf = new geraPdfHelper();
        $pdf->gerar($conteudo, 'compromisso.pdf');
    }
}