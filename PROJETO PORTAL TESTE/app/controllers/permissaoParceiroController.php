<?php

class permissaoParceiro extends Controller
{

    public function index_Action()
    {

        $parceiro = new parceiroModel();
        $listaParceiro = $parceiro->consultaParceiro(
            null,
            array(
                'parceiro.codigo' => '',
                'parceiro.nome' => '',
                'parceiro.email' => '',
                'parceiro.fone' => ''
            ),
            null, null,
            'codigo != 0 and status != 2',
            null,
            'codigo desc',
            null
        );

        $dados['listaParceiro'] = $listaParceiro;

        $this->view('datapermissaoParceiro', $dados);
    }

    public function listaRepresentacao()
    {

        $unidade = new unidadeModel();
        $listaUnidade = $unidade->consultaUnidade(
            null,
            array(
                'unidade.codigo' => '',
                'unidade.nome' => '',
                'unidade.email' => '',
                'unidade.fone' => ''),
            null, null,
            'codigo != 0',
            'and status != 2',
            'codigo desc',
            null
        );

        $dados['listaUnidade'] = $listaUnidade;

        $permissao = new permissaoParceiroModel();
        $listaPermissao = $permissao->consultaPermissaoParceiro(
            null,
            array(
                'parceiroRepresentante.codigo_parceiro' => '',
                'parceiroRepresentante.codigo_representacao' => ''
            ),
            null, null, null, null, null, null
        );

        $dados['listaPermissao'] = $listaPermissao;

        $this->view('parceiroRepresentacaoLista', $dados);
    }

    public function atualizaPermissao()
    {

        $this->VerificaAcao(3);

        $db = new permissaoParceiroModel();
        $db->delete('codigo_parceiro=' . $this->getParam('codParceiro'));

        foreach ($_POST['CkUnidade'] as $value)
        {

            $db->insert(null, array(
                "data_alt" => $this->DataHora(),
                "codigo_parceiro" => $this->getParam('codParceiro'),
                "codigo_representacao" => $value,
                "status" => 1
            ));
        }
        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'ALTERAÇÃO', $acao = 'ALTEROU AS PERMISSÕES DO PARCEIRO E REPRESENTANTE: ' . $this->getParam('codParceiro'));

        echo "!2/Alteração salva com sucesso!";

    }

    public function excluir()
    {

        $this->VerificaAcao(4);

        $db = new parceiroModel();
        $db->update(null, array(
            "data_alt" => $this->DataHora(),
            "status" => 2
        ),
            "codigo=" . $this->getParam('cod'));

        $logs = new logsAplicacaoHelper();
        $logs->gravarLogs($usuario = $this->auth->userData('email'), $tipoAcao = 'DELETAR', $acao = 'EXCLUIU CADASTRO DO PARCEIRO CÓDIGO: ' . $this->getParam('cod'));

        echo "!3/Exclusão efetuada com sucesso!";


    }

}