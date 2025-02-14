<?php

//ini_set('display_startup_errors',1); ini_set('display_errors',1); error_reporting(-1);

class perfilContabilidade extends Controller
{
    public function configuracaoClienteContabilidade()
    {
        $cliente = new pessoaModel();
        $dados['perfilEmpresa'] = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));

        $configuracaoCI = new configuracaoClienteIntegracaoModel();
        $dados['configuracaoClienteIntegrador'] = $configuracaoCI->consultaConfiguracaoClienteIntegracao(null, null, null, null, "codigo_cliente = {$dados['perfilEmpresa'][0]['codEntidade']}", null, null, null);

        $contabilidade = new contabilidadeModel();
        $listaContabilidade = $contabilidade->consultaContabilidadeAll(null, null, null, null, "contabilidade.codigo = {$dados['perfilEmpresa'][0]['codigoContabilidade']}", null, null, null);
        $dados['listaContabilidadeAlt'] = $listaContabilidade;

        $conversao = new conversaoHelper();

        $iContabil = new iContabilModel();
        $planoDeContas = $iContabil->planoContasConfiguracao($conversao->soNumero($dados['perfilEmpresa'][0]['cnpjCpf']));
        $dados['planoContas'] = $planoDeContas;

        $this->view('perfilContabilidade/index', $dados);
    }

    public function setCodigoSistemaContabilCadaastroCliente()
    {
        $codigoContabilidade = $this->descriptografaParametro($this->getParam('codigoContabilidade'));

        $codigoCliente = $this->descriptografaParametro($this->getParam('codigoCliente'));

        $configuracaoCI = new configuracaoClienteIntegracaoModel();

        $verCExist = $configuracaoCI->codigoSistemaContabilClienteExist($codigoContabilidade, $codigoCliente);

        if ($verCExist)
        {
            $configuracaoCI->update(
                null,
                [
                    "codigo_cliente_sistema_contabil" => $_POST['codigoClienteCadastroSC'],
                    "codigo_estabelecimento_sistema_contabil" => $_POST['codigoEstabelecimentoCadastroSC']
                ],
                "codigo_cliente = {$codigoCliente}"
            );

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Mensagem",
                "descricao" => "Alteração efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => $this->getEstadoUrl('/iContabil/dadosFinanceiros')
            );
        }
        else
        {
            $configuracaoCI->insert(
                null,
                [
                    "data_cad" => $this->DataHora(),
                    "codigo_cliente" => $codigoCliente,
                    "codigo_contabilidade" => $codigoContabilidade,
                    "codigo_cliente_sistema_contabil" => $_POST['codigoClienteCadastroSC'],
                    "status" => 1
                ]
            );

            $result = array(
                "tipo" => 2,
                "modal" => true,
                "titulo" => "Mensagem",
                "descricao" => "Cadastro efetuada com sucesso!",
                "desktop" => false,
                "tipoMsg" => "success",
                "ocultarAuto" => true,
                "tempoDuracao" => 3000,
                "redirecionamento" => null,
                "btnClose" => true,
                "irPara" => $this->getEstadoUrl('/iContabil/dadosFinanceiros')
            );
        }

        if ($_POST['sistemaContabil'] != '')
        {
            $contabilidade = new contabilidadeModel();

            $contabilidade->update(
                null,
                [
                    "codigoSistemaContabil" => $_POST['sistemaContabil']
                ],
                "codigo = {$codigoContabilidade}"
            );
        }

        $this->setAlertMsg($result);
        echo json_encode($result);
    }

    public function atualizaPlanoConta()
    {
        $iContabil = new iContabilModel();
        foreach ($_POST['codigoPlanoSistemaContabil'] as $chave => $valor)
        {
            $iContabil->update('registro_8000', ['CodigoPlanoContaSistemaContabil' => $valor], 'id =' . $chave);
        }

        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => "Mensagem",
            "descricao" => 'Plano de contas atualizado com sucesso',
            "desktop" => false,
            "tipoMsg" => 'success',
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => null,
            "btnClose" => true,
            "irPara" => null
        );

        $this->setAlertMsg($result);
        echo json_encode($result);
    }

    public function setConfiguracaoDefaultPlanoContas()
    {
        $cliente = new pessoaModel();
        $dadosEmpresa = $cliente->consultaPerfilEmpresa($this->descriptografaParametro($this->getParam('empresa')));
        $cnpjCliente = $this->converteData->soNumero($dadosEmpresa[0]['cnpjCpf']);
        //nivel 1
        $iContabil = new iContabilModel();
        $nivel1 = $iContabil->read(null, null, 'registro_8000', null, "Tipo = 1 and CnpjCpfCliente = {$cnpjCliente}", null, null, null);
        $i = 1;
        foreach ($nivel1 as $item1)
        {
            $iContabil->update('registro_8000', ['CodigoPlanoContaSistemaContabil' => $i], 'id =' . $item1['id']);
            $i++;
        }

        //nivel2
        $nivel2 = $iContabil->read(null, null, 'registro_8000', null, "Tipo = 2 and CnpjCpfCliente = {$cnpjCliente}", null, null, null);
        $ii = 1;
        foreach ($nivel2 as $item2)
        {
            $idPai = $iContabil->read(null, null, 'registro_8000', null, "Tipo = 1 and CodigoOriginal = {$item2['CodigoPai']}", null, null, null);;
            $iContabil->update('registro_8000', ['CodigoPlanoContaSistemaContabil' => $idPai[0]['CodigoPlanoContaSistemaContabil'] . (($ii < 10) ? '0' . $ii : $ii)], 'id =' . $item2['id']);
            $ii++;
        }

        //nivel3
        $nivel3 = $iContabil->read(null, null, 'registro_8000', null, "Tipo = 3 and CnpjCpfCliente = {$cnpjCliente}", null, null, null);
        $iii = 1;
        foreach ($nivel3 as $item3)
        {
            $idPai3 = $iContabil->read(null, null, 'registro_8000', null, "Tipo = 2 and CodigoOriginal = {$item3['CodigoPai']}", null, null, null);
            $iContabil->update('registro_8000', ['CodigoPlanoContaSistemaContabil' => $idPai3[0]['CodigoPlanoContaSistemaContabil'] . (($iii < 10) ? '0' . $iii : $iii)], 'id =' . $item3['id']);
            $iii++;
        }


        //$iContabil->update('registro_8000', ['CodigoPlanoContaSistemaContabil' => $i.'1'], 'Tipo = 2 and CodigoPai ='.$item1['id']);

        /*$iContabil->raw("update registro_8000 nivel2
                         inner join registro_8000 nivel1 on nivel1.CodigoOriginal = nivel2.CodigoPai
                         set nivel2.CodigoPlanoContaSistemaContabil = concat(nivel1.CodigoPlanoContaSistemaContabil,1) where nivel2.Tipo = 2 and CnpjCpfCliente = {$cnpjCliente}
                         ");

        $iContabil->raw("update registro_8000 nivel3
                         inner join registro_8000 nivel2 on nivel2.CodigoOriginal = nivel3.CodigoPai
                         set nivel3.CodigoPlanoContaSistemaContabil = concat(nivel2.CodigoPlanoContaSistemaContabil,1) where nivel3.Tipo = 3 and CnpjCpfCliente = {$cnpjCliente}
                         ");*/

        $result = array(
            "tipo" => 2,
            "modal" => true,
            "titulo" => "Mensagem",
            "descricao" => "Concluido com sucesso!",
            "desktop" => false,
            "tipoMsg" => "success",
            "ocultarAuto" => true,
            "tempoDuracao" => 3000,
            "redirecionamento" => null,
            "btnClose" => true,
            "irPara" => null
        );

        $this->setAlertMsg($result);
        header('Location: ' . $this->getEstadoUrl('/perfilContabilidade/configuracaoClienteContabilidade'));
    }
}
