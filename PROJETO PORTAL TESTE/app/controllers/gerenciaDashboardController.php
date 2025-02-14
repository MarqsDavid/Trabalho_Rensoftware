<?php

class gerenciaDashboard extends Controller
{
    public function index_action()
    {
        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ini_mes = isset($filtroBusca['_de']) ? $this->converteData->ConvDate($filtroBusca['_de']) : date("Y-m-1");
        $fim_mes = isset($filtroBusca['_ate']) ? $this->converteData->ConvDate($filtroBusca['_ate']) : date("Y-m-d");

        //$dados['cabecalho'] = $this->buscaGeralCabecalho($ini_mes,$fim_mes);

        $resumoHoje = new unidadeModel();

        $where = "
            DATE(pedi.data_alt) BETWEEN '{$ini_mes}' AND '{$fim_mes}'
            AND pedi.codigo_tipo_pedido IN(0, 2, 8) 
            AND uni.codigo > 0 
            AND uni.status = 1 
            AND funcionario.codigo > 0 
            AND funcionario.status = 1
        ";

        $resumoHojeList = $resumoHoje->resumoVendasHoje(null, null, null, null, $where, null, null, null);
        $dados['resumoHojeList'] = $resumoHojeList;

        $where = "pedi.status_faturamento_revenda = 1 AND DATE(pedi.data_cad) BETWEEN '{$ini_mes}' AND '{$fim_mes}' AND pedi.codigo_tipo_pedido IN(2, 8) AND unidade.codigo > 0 AND unidade.status = 1 ";
        $resumoHojeListSemClientes = $resumoHoje->resumoVendasHojeSemCliente(null, null, null, null, $where, null, null, null);
        $dados['resumoHojeListSemClientes'] = $resumoHojeListSemClientes;

        $dados['ativo'] = 'index';

        $this->view('gerenciadorDash/resumoVendasPeriodo', $dados);
    }

    public function rensoftwareParticipacao()
    {
        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ini_mes = isset($filtroBusca['_de']) ? $this->converteData->ConvDate($filtroBusca['_de']) : date("Y-m-1");
        $fim_mes = isset($filtroBusca['_ate']) ? $this->converteData->ConvDate($filtroBusca['_ate']) : date("Y-m-d");

        //$dados['cabecalho'] = $this->buscaGeralCabecalho($ini_mes,$fim_mes);

        $franquiasParticipante = new unidadeModel();
        $participacao = $franquiasParticipante->participacaoRegiao(null, null, null, null, null, null, null, null);


        if ($filtroBusca['regiao'] != "")
        {
            $where = "'{$filtroBusca['regiao']}'";
            $listaParticipantesMasterdetalhes = $franquiasParticipante->participacaoRegiaoMasterDetalhes(null, null, null, null, $where, null, null, null);
            $dados['participantesMasterDetalhes'] = $listaParticipantesMasterdetalhes;
        }

        $dados['ativo'] = 'renParticipacao';
        $dados['listaParticipacao'] = $participacao;
        $this->view('gerenciadorDash/participacaoRensoft', $dados);
    }

    public function analiseRegiao()
    {
        $participacao = new unidadeModel();

        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);
        $ini_mes = isset($filtroBusca['_de']) ? $this->converteData->ConvDate($filtroBusca['_de']) : date("Y-m-1");
        $fim_mes = isset($filtroBusca['_ate']) ? $this->converteData->ConvDate($filtroBusca['_ate']) : date("Y-m-d");

        $participacaoRegiao = $participacao->analiseRegiaoM(null, null, null, null, null, null, null, null);

        //$dados['cabecalho']          = $this->buscaGeralCabecalho($ini_mes,$fim_mes);
        $dados['ativo'] = 'anaseleRegiao';
        $dados['participacaoRegiao'] = $participacaoRegiao;

        $this->view('gerenciadorDash/analiseRegiao', $dados);
    }

    public function analiseAnualFaturamento()
    {
        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $where = "!= 0";
        $date_filtro = date('Y');

        if ($filtroBusca['periodo_faturamento'] != '')
        {
            $date_filtro = $filtroBusca['periodo_faturamento'];
        }

        if ($filtroBusca['unidade_faturamento'] != '')
        {
            $where = " = " . intval($filtroBusca['unidade_faturamento']);
        }

        $participacao = new unidadeModel();
        $analiseAnoFaturamento = $participacao->analiseAnoFaturamento(null, null, null, null, $where, null, null, null, $date_filtro);

        $unidadesRevendas = new unidadeModel();
        $listaUnidades = $unidadesRevendas->read(null, null, null, null, 'unidade.status !=0', null, null, null);


        //dados dos valores que vem da tabela
        $totais = [];
        $unidade = [];
        $meses = [];
        // FIM - dados dos valores que vem da tabela

        // DADOS QUE SERÃO BASE NO PREENCHIMENTO DA TABELA
        $lateral_tabela = [1 => 'Contratos/Recorrentes', 'Total de Clientes', 'Ticket Médio', 'Comissões/Faturada'];

        // PERCORRENDO A TABELA QUE REALIZARAR OS DADOS NOS DETERMINADOS CAMPOS AQUI
        $i = 1;

        foreach ($analiseAnoFaturamento as $faturamento)
        {
            $totais_meses = $faturamento['dataclient'];

            if (!isset($unidade[$lateral_tabela[1]][$totais_meses]))
            {
                $unidade[$lateral_tabela[1]][$totais_meses] = 0;
            }

            if (!isset($unidade[$lateral_tabela[2]][$totais_meses]))
            {
                $unidade[$lateral_tabela[2]][$totais_meses] = 0;
            }

            if (!isset($unidade[$lateral_tabela[3]][$totais_meses]))
            {
                $unidade[$lateral_tabela[3]][$totais_meses] = 0;
            }

            if (!isset($unidade[$lateral_tabela[4]][$totais_meses]))
            {
                $unidade[$lateral_tabela[4]][$totais_meses] = 0;
            }

            $unidade[$lateral_tabela[1]][$totais_meses] += $faturamento['mensalidade'];
            $unidade[$lateral_tabela[2]][$totais_meses] += $faturamento['totalCliente'];
            $unidade[$lateral_tabela[3]][$totais_meses] = ($unidade[$lateral_tabela[1]][$totais_meses] / $unidade[$lateral_tabela[2]][$totais_meses]);
            $unidade[$lateral_tabela[4]][$totais_meses] += $faturamento['mensalidade_cliente_comicao'];

            // TOTALISADORES DE DADOS QUE IRÃO APARECER NA LATERAL DA TABELA
            $totais[$lateral_tabela[1]] += $faturamento['mensalidade'];
            $totais[$lateral_tabela[2]] += $faturamento['totalCliente'];
            $totais[$lateral_tabela[3]] = ($totais[$lateral_tabela[1]] / $totais[$lateral_tabela[2]]);
            $totais[$lateral_tabela[4]] += $faturamento['mensalidade_cliente_comicao'];

            //    MES DE FATURAMENTOS QUE FORMARAR O HEADER
            $meses[] = $faturamento['dataclient'];

            //    COTADOR DE DADOS
            $i++;
        }

        // Montando a estrutura do array que vem do banco de dados
        $meses = array_unique($meses);
        sort($meses);

        // Meses que seram apresentado no cabeçalho
        $nomesmeses = [1 => 'JANEIRO', 'FEVEREIRO', 'MARÇO', 'ABRIL', 'MAIO', 'JUNHO', 'JULHO', 'AGOSTO', 'SETEMBRO', 'OUTUBRO', 'NOVEMBO', 'DEZEMBRO',];

        $dados['mesesCabecalho'] = $nomesmeses;
        $dados['mesesCabecalhoDoBancoDados'] = $meses;

        $dados['ativo'] = 'analiseAnualfaturamento';
        $dados['totais'] = $totais;
        $dados['unidades'] = $unidade;
        $dados['nome_unidade'] = $analiseAnoFaturamento;
        $dados['listaUnidades'] = $listaUnidades;
        //$dados['cabecalho']                  = $this->buscaGeralCabecalho($ini_mes,$fim_mes);

        $this->view('gerenciadorDash/analiseAnualFaturamento', $dados);
    }

    public function mostraDetelhesParticipacaoPorRegiao()
    {
        $filtroBusca = $this->getQueryStrinParametro($_SERVER['REQUEST_URI']);

        $unidadeModel = new unidadeModel();
        $resultado = $unidadeModel->participacaoRegiaoMasterDetalhesPorRevendaRegiao(null, null, null, null, $filtroBusca, null, null, null);

        echo json_encode($resultado);
    }

    public function buscaGeralCabecalho($ini_mes, $fim_mes)
    {
        $resumoHoje = new unidadeModel();
        $whereResumoHoje = "unidade.codigo > 0 and cliente.codigo != 0 AND date(cliente.data_cad) BETWEEN '{$ini_mes}' AND '{$fim_mes}' AND cliente.ativo = 1";
        $resumoHojeList = $resumoHoje->resumoVendasHoje(null, null, null, null, $whereResumoHoje, null, null, null);

        $resumoHojeListSemClientes = $resumoHoje->resumoVendasHojeSemCliente(null, null, null, null, $whereResumoHoje, null, null, null);

        $dadosCabecalho['populaCabecalho'] = $resumoHojeList;
        $dadosCabecalho['resumoHojeListSemClientes'] = $resumoHojeListSemClientes;

        return $dadosCabecalho;
    }
}
