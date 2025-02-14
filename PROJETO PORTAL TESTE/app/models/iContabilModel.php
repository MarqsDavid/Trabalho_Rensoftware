<?php

class iContabilModel extends Model
{
    public $_tabela = null;
    public $origemConexao = "iContabil";

    public function consultaArquivoAll($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaArquivoAllPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaTipoArquivoFiscal($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, null
            , 'tipos_arquivos',
            $join,
            $where, $and, $limit, $orderby);
    }

    public function consultaTipoArquivoXml($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top,
            ['tipolinha' => '']
            , 'arquivo_xml',
            $join,
            $where, "group by tipolinha", $limit, $orderby);
    }

    public function listaArquivoFiscal($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            ['a.id' => '',
                'a.nome' => '',
                'a.p_inicial' => '',
                'a.p_final' => '',
                'a.cnpj_cpf_cliente' => '',
                'a.token_arquivo' => '',
                'a.status' => '',

                '(select data_criacao from versoes_arquivos where arquivo_id = a.id order by id desc limit 1) as data_criacao' => ''
            ]
            , 'arquivos a',
            $join,
            $where, $and, $limit, $orderby);
    }

    public function listaVersaoArquivoFiscalDownload($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read(null,
            ['a.nome' => '',
                'a.cnpj_cpf_cliente' => '',

                'vs.numero_versao as versao' => '',
                'vs.caminho_s3_versao' => '',
            ]
            , 'arquivos a',
            'inner join versoes_arquivos vs on vs.arquivo_id = a.id and vs.numero_versao = (select max(numero_versao) from versoes_arquivos where arquivo_id = a.id)',// 'inner join arquivos a on a.id = vs.arquivo_id',
            $where, null, null, $orderby);
    }

    public function versoesArquivoFiscal($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            ['a.nome' => '',
                'a.p_inicial' => '',
                'a.p_final' => '',
                'a.cnpj_cpf_cliente' => '',

                'vs.id as id_versao' => '',
                'vs.numero_versao' => '',
                'vs.caminho_s3_versao' => '',
                'vs.created_at as data_criacao' => ''
            ]
            , 'arquivos a',
            'inner join versoes_arquivos vs on vs.arquivo_id = a.id',
            $where, $and, $limit, $orderby);
    }

    public function consultaArquivoFiscal($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            ['a.idarquivo' => '',
                'a.nome' => '',
                'a.tamanho' => '',
                'a.caminho' => '',
                'a.versao' => '',
                'a.data_criacao' => '',
                'a.p_inicial' => '',
                'a.p_final' => '',
                'a.chave' => ''
            ]
            , 'arquivo a',
            $join,
            $where, $and, $limit, $orderby);
    }

    public function consultaArquivoXml($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top,
            [
                'ax.id' => '',
                'ax.chave' => '',
                'ax.cnpj_empresa_vinculada' => '',
                'ax.nome_emit' => '',
                'ax.cnpj_cpf_dest' => '',
                'ax.nome_dest' => '',
                'ax.data_hora_emissao' => '',
                'ax.s3_key' => '',
                'ax.nome_arquivo' => '',
                'ax.tipo_arquivo_id' => '',
                'ax.data_entrada' => '',
                'ax.created_at as data_criacao' => '',
                '(select descricao from tipos_arquivos where id = ax.tipo_arquivo_id) descricaoTipo' => ''
            ]
            , 'arquivos_xmls ax',
            $join,
            $where, $and, $limit, $orderby);
    }

    public function consultaArquivoXmlDownload($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->read($top,
            [
                'ax.id' => '',
                'ax.chave' => '',
                'ax.cnpj_empresa_vinculada' => '',
                'ax.nome_emit' => '',
                'ax.cnpj_cpf_dest' => '',
                'ax.nome_dest' => '',
                'ax.data_hora_emissao' => '',
                'ax.s3_key' => '',
                'ax.nome_arquivo' => '',
                'ax.tipo_arquivo_id' => '',
                'ax.data_entrada' => '',
                'ax.created_at as data_criacao' => '',
                '(select descricao from tipos_arquivos where id = ax.tipo_arquivo_id) descricaoTipo' => ''
            ]
            , 'arquivos_xmls ax',
            $join,
            $where, $and, $limit, $orderby);
    }

    public function listaArquivoFinanceiro($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->readPaginate($top, $colunas, 'arquivos af', $join, $where, $and, $limit, $orderby);
    }

    public function listaRecebimentos($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $colunas = "Recebimento as DataFato, ValorRecebido as Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoHistorico, Historico,";
        $colunasContas = "nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.DescricaoOriginal as DescricaoOriginal3";
        $filtro = " and Recebimento BETWEEN '{$dataInicial}' and '{$dataFinal}'";

        $join1 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg5200.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        $join2 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg4200.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        $join3 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg6000.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";

        return $this->selectRaw("select reg5200.CpfCnpj, concat('52',reg5200.CodigoID) as idLancamento, reg5200.DebitoCredito, reg5200.VencimentoParcela as vencimento, {$colunas} {$colunasContas}  from registro_5200 as reg5200 {$join1} where arquivo_id IN ({$idArquivoPeriodo}) {$filtro}
                                 union (select reg4200.CpfCnpj, concat('42',reg4200.CodigoID) as idLancamento, reg4200.DebitoCredito, reg4200.Vencimento as vencimento, {$colunas} {$colunasContas} from registro_4200 as reg4200 {$join2} where arquivo_id IN ({$idArquivoPeriodo}) {$filtro})
                                 union (select 1, concat('60',reg6000.CodigoID) as idLancamento, reg6000.DebitoCredito, reg6000.DataEmissao as vencimento, DataEmissao as DataFato, Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoHistorico, Historico, {$colunasContas} from registro_6000 as reg6000 {$join3} where arquivo_id IN ({$idArquivoPeriodo}) and reg6000.DebitoCredito = 'C' and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}')");
    }

    public function listaPagamentos($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $colunas = ",nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.DescricaoOriginal as DescricaoOriginal3";
        $filtro = " and Pagamento BETWEEN '{$dataInicial}' and '{$dataFinal}'";

        $join1 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg4100.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        $join2 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg5100.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        $join3 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg6000.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";

        return $this->selectRaw("select reg4100.CpfCnpj, concat('41',reg4100.CodigoID) as idLancamento, reg4100.DebitoCredito, reg4100.Vencimento as vencimento, Pagamento as DataFato, ValorPago as Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoPlanoContas, DescricaoPlanoContas, CodigoHistorico, Historico {$colunas} from registro_4100 as reg4100 {$join1} where arquivo_id IN ({$idArquivoPeriodo}) $filtro
                                union (select reg5100.CpfCnpj, concat('51',reg5100.CodigoID) as idLancamento, reg5100.DebitoCredito, reg5100.VencimentoParcela as vencimento, Pagamento as DataFato, ValorPago as Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoPlanoContas, DescricaoPlanoContas, CodigoHistorico, Historico {$colunas} from registro_5100 as reg5100 {$join2} where arquivo_id IN ({$idArquivoPeriodo}) $filtro)
                                union (select 1, concat('60',reg6000.CodigoID) as idLancamento, reg6000.DebitoCredito, reg6000.DataEmissao as vencimento, DataEmissao as DataFato, Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoPlanoContas, DescricaoPlanoContas, CodigoHistorico, Historico {$colunas} from registro_6000 as reg6000 {$join3} where arquivo_id IN ({$idArquivoPeriodo}) and reg6000.DebitoCredito = 'D' and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}')");
    }

    //consultas relacionadas a geração do arquivo de escrituração
    public function listaCentroCusto($idArquivoPai, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $filtroRecebimento = " and Recebimento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroPagamento = " and Pagamento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroLancContabil = " and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        return $this->selectRaw("select CodigoCentroCusto, DescricaoCentroDeCustos from registro_5200 where CodigoCentroCusto != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroRecebimento}
                                union
                                (select CodigoCentroCusto, DescricaoCentroDeCustos from registro_4200 where CodigoCentroCusto != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroRecebimento})
                                union
                                (select CodigoCentroCusto, DescricaoCentroDeCustos from registro_5100 where CodigoCentroCusto != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroPagamento})
                                union
                                (select CodigoCentroCusto, DescricaoCentroDeCustos from registro_4100 where CodigoCentroCusto != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroPagamento})
                                union
                                (select CodigoCentroCusto, DescricaoCentroDeCustos from registro_6000 where CodigoCentroCusto != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroLancContabil})");
    }

    public function listaPlanoContas($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);

        $filtroRecebimento = " and Recebimento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroPagamento = " and Pagamento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroLancContabil = " and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}'";

        $idPlanos = $this->selectRaw("select CodigoPlanoContas from registro_5200 where CodigoPlanoContas != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroRecebimento}
                                union
                                (select CodigoPlanoContas from registro_4200 where CodigoPlanoContas != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroRecebimento})
                                union
                                (select CodigoPlanoContas from registro_5100 where CodigoPlanoContas != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroPagamento})
                                union
                                (select CodigoPlanoContas from registro_4100 where CodigoPlanoContas != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroPagamento})
                                union
                                (select CodigoPlanoContas from registro_6000 where CodigoPlanoContas != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroLancContabil})");


        $idPlanos = array_column($idPlanos, 'CodigoPlanoContas');
        $idPlanos = implode(',', $idPlanos);

        $contas = $this->selectRaw("SELECT
                nivel3.id as id3, nivel3.Tipo as Tipo3, nivel3.CodigoOriginal as CodigoOriginal3, nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.codigoPai as codigoPai3, nivel3.DescricaoOriginal as DescricaoOriginal3, nivel3.DebitoCredito as DebitoCredito3, date(nivel3.created_at) as DataCadastro3,
                nivel2.id as id2, nivel2.Tipo as Tipo2, nivel2.CodigoOriginal as CodigoOriginal2, nivel2.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil2, nivel2.codigoPai as codigoPai2, nivel2.DescricaoOriginal as DescricaoOriginal2, nivel2.DebitoCredito as DebitoCredito2, date(nivel2.created_at) as DataCadastro2,
                nivel1.id as id1, nivel1.Tipo as Tipo1, nivel1.CodigoOriginal as CodigoOriginal1, nivel1.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil1, nivel1.codigoPai as codigoPai1, nivel1.DescricaoOriginal as DescricaoOriginal1, nivel1.DebitoCredito as DebitoCredito1, date(nivel1.created_at) as DataCadastro1

                FROM registro_8000 as nivel3
                inner join registro_8000 as nivel2 on nivel2.CodigoOriginal = nivel3.CodigoPai and nivel2.CnpjCpfCliente = {$cnpjEmpresa} and nivel2.Tipo = 2
                inner join registro_8000 as nivel1 on nivel1.CodigoOriginal = nivel2.CodigoPai and nivel1.CnpjCpfCliente = {$cnpjEmpresa} and nivel1.Tipo = 1

                where nivel3.Tipo = 3 and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.CodigoOriginal in ({$idPlanos})");

        return $contas;
    }

    public function planoContasConfiguracao($cnpjEmpresa)
    {
        $contas = $this->selectRaw("SELECT
                nivel3.id as id3, nivel3.Tipo as Tipo3, nivel3.CodigoOriginal as CodigoOriginal3, nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.codigoPai as codigoPai3, nivel3.DescricaoOriginal as DescricaoOriginal3, nivel3.DebitoCredito as DebitoCredito3,
                nivel2.id as id2, nivel2.Tipo as Tipo2, nivel2.CodigoOriginal as CodigoOriginal2, nivel2.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil2, nivel2.codigoPai as codigoPai2, nivel2.DescricaoOriginal as DescricaoOriginal2, nivel2.DebitoCredito as DebitoCredito2,
                nivel1.id as id1, nivel1.Tipo as Tipo1, nivel1.CodigoOriginal as CodigoOriginal1, nivel1.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil1, nivel1.codigoPai as codigoPai1, nivel1.DescricaoOriginal as DescricaoOriginal1, nivel1.DebitoCredito as DebitoCredito1

                FROM registro_8000 as nivel3
                inner join registro_8000 as nivel2 on nivel2.CodigoOriginal = nivel3.CodigoPai and nivel2.CnpjCpfCliente = {$cnpjEmpresa} and nivel2.Tipo = 2
                inner join registro_8000 as nivel1 on nivel1.CodigoOriginal = nivel2.CodigoPai and nivel1.CnpjCpfCliente = {$cnpjEmpresa} and nivel1.Tipo = 1

                where nivel3.Tipo = 3 and nivel3.CnpjCpfCliente = {$cnpjEmpresa}");

        return $contas;
    }

    public function listaHistorico($idArquivoPai, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $filtroRecebimento = " and Recebimento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroPagamento = " and Pagamento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroLancContabil = " and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}'";

        return $this->selectRaw("select CodigoHistorico, Historico from registro_5200 where CodigoHistorico != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroRecebimento}
                                union
                                (select CodigoHistorico, Historico from registro_4200 where CodigoHistorico != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroRecebimento})
                                union
                                (select CodigoHistorico, Historico from registro_5100 where CodigoHistorico != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroPagamento})
                                union
                                (select CodigoHistorico, Historico from registro_4100 where CodigoHistorico != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroPagamento})
                                union
                                (select CodigoHistorico, Historico from registro_6000 where CodigoHistorico != '' and arquivo_id IN ({$idArquivoPeriodo}) {$filtroLancContabil})");
    }

    public function listaPagamentoComNota($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $colunas = "*,";
        $colunas .= "nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.DescricaoOriginal as DescricaoOriginal3";
        $filtro = " and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}' and ValorPago IN ('52.81','338.19')";

        $join1 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg5100.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        return $this->selectRaw("select {$colunas} from registro_5100 as reg5100 {$join1} where arquivo_id IN ({$idArquivoPeriodo}) {$filtro}");
    }

    public function listaRecebimentosComNota($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $colunas = "*,";
        $colunas .= "nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.DescricaoOriginal as DescricaoOriginal3";
        $filtro = " and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}' and reg5200.TipoDocumento = 'NOTAFISCAL'";

        $join1 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg5200.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        return $this->selectRaw("select {$colunas} from registro_5200 as reg5200 {$join1} where arquivo_id IN ({$idArquivoPeriodo}) {$filtro}");
    }

    public function listaRecebimentosCupomFiscal($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $colunas = "*,";
        $colunas .= "nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.DescricaoOriginal as DescricaoOriginal3";
        $filtro = " and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}' and reg5200.TipoDocumento = 'CUPOM'";

        $join1 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg5200.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        return $this->selectRaw("select {$colunas} from registro_5200 as reg5200 {$join1} where arquivo_id IN ({$idArquivoPeriodo}) {$filtro}");
    }

    public function listaLancamentosContabeis($idArquivoPai, $cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $idArquivoPeriodo = implode(',', $idArquivoPai);
        $colunas = ",nivel3.codigoPlanoContaSistemaContabil as codigoPlanoContaSistemaContabil3, nivel3.DescricaoOriginal as DescricaoOriginal3";
        $filtroPagamento = " and Pagamento BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtroRecebimento = " and Recebimento BETWEEN '{$dataInicial}' and '{$dataFinal}'";

        $join1 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg4100.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        $join2 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg4200.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";
        $join3 = "inner join registro_8000 as nivel3 on nivel3.CodigoOriginal = reg6000.CodigoPlanoContas and nivel3.CnpjCpfCliente = {$cnpjEmpresa} and nivel3.Tipo = 3";

        return $this->selectRaw("select reg4100.DebitoCredito, Pagamento as DataFato, ValorPago as Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoPlanoContas, DescricaoPlanoContas, CodigoHistorico, Historico {$colunas} from registro_4100 as reg4100 {$join1} where arquivo_id IN ({$idArquivoPeriodo}) $filtroPagamento
                                union (select reg4200.DebitoCredito, Recebimento as DataFato, ValorRecebido as Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoPlanoContas, DescricaoPlanoContas, CodigoHistorico, Historico {$colunas} from registro_4200 as reg4200 {$join2} where arquivo_id IN ({$idArquivoPeriodo}) $filtroRecebimento)
                                union (select reg6000.DebitoCredito, DataEmissao as DataFato, Valor, arquivo_id, CodigoCentroCusto, DescricaoCentroDeCustos, CodigoPlanoContas, DescricaoPlanoContas, CodigoHistorico, Historico {$colunas} from registro_6000 as reg6000 {$join3} where arquivo_id IN ({$idArquivoPeriodo}) and DataEmissao BETWEEN '{$dataInicial}' and '{$dataFinal}')");
    }

    //dados extraidos do SPED contador
    public function listaNotaFiscal($cnpjEmpresa, $dataInicial, $dataFinal, $entradaSaida)
    {
        $filtro = "rgC100.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtro .= " and rgC100.CNPJ_CPF_EMPRESA_VINCULADA = '{$cnpjEmpresa}'";
        $filtro .= " and rgC100.IND_OPER = '{$entradaSaida}'";

        $join = 'inner join registro_0150 rg0150 on rg0150.COD_PART = rgC100.COD_PART
                 inner join registro_C170 rgC170 on rgC170.CODIGO_C100 = rgC100.Codigo';

        $colunas = [
            'rgC100.Codigo' => '',
            'rgC100.CNPJ_CPF_EMPRESA_VINCULADA' => '',
            'rgC100.IND_OPER' => '',
            'rgC100.IND_EMIT' => '',
            'rgC100.COD_PART' => '',
            'rgC100.COD_MOD' => '',
            'rgC100.COD_SIT' => '',
            'rgC100.SER' => '',
            'rgC100.NUM_DOC' => '',
            'rgC100.CHV_NFE' => '',
            'rgC100.DT_DOC' => '',
            'rgC100.DT_E_S' => '',
            'rgC100.VL_DOC' => '',
            'rgC100.IND_PGTO' => '',
            'rgC100.VL_DESC' => '',
            'rgC100.VL_ABAT_NT' => '',
            'rgC100.VL_MERC' => '',
            'rgC100.IND_FRT' => '',
            'rgC100.VL_FRT' => '',
            'rgC100.VL_SEG' => '',
            'rgC100.VL_OUT_DA' => '',
            'rgC100.VL_BC_ICMS' => '',
            'rgC100.VL_ICMS' => '',
            'rgC100.VL_BC_ICMS_ST' => '',
            'rgC100.VL_ICMS_ST' => '',
            'rgC100.VL_IPI' => '',
            'rgC100.VL_PIS' => '',
            'rgC100.VL_COFINS' => '',
            'rgC100.VL_PIS_ST' => '',
            'rgC100.VL_COFINS_ST' => '',

            'rg0150.CNPJ' => '',
            'rg0150.CPF' => '',
            'rg0150.IE' => '',

            'rgC170.CFOP' => ''
        ];

        return $this->read(null, $colunas, 'registro_C100 rgC100', $join, $filtro, 'group by rgC100.Codigo', null, null);
    }

    public function listaParticipante($cnpjEmpresa, $dataInicial, $dataFinal, $entradaSaida)
    {
        //se a variavel "$entradaSaida" for entrada: Lista os fornecedores
        //se a variavel "$entradaSaida" for saida: Lista os cliente
        $filtro = "rgC100.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtro .= " and rgC100.CNPJ_CPF_EMPRESA_VINCULADA = '{$cnpjEmpresa}'";
        $filtro .= " and rgC100.IND_OPER = '{$entradaSaida}'";

        $join = 'inner join registro_C100 rgC100 on rg0150.COD_PART = rgC100.COD_PART';
        $colunas = [
            'rg0150.COD_PART' => '',
            'rg0150.NOME' => '',
            'rg0150.COD_PAIS' => '',
            'rg0150.CNPJ' => '',
            'rg0150.CPF' => '',
            'rg0150.IE' => '',
            'rg0150.SUFRAMA' => '',
            'rg0150.END' => '',
            'rg0150.NUM' => '',
            'rg0150.COMPL' => '',
            'rg0150.BAIRRO' => '',
            'rg0150.UF' => '',
            'rg0150.COD_MUN' => ''
        ];

        return $this->read(null, $colunas, 'registro_0150 rg0150', $join, $filtro, 'group by rg0150.CNPJ, rg0150.CPF', null, null);
    }

    public function listaEquipamentoEcf($cnpjEmpresa)
    {
        return $this->read(null, null, 'registro_C400', null, null, null, null, null);
    }

    public function listaParcelasNotaFiscal($codigoRegistroC100)
    {
        $filtro = "rgC140.C100_ID = {$codigoRegistroC100}";

        $join = 'inner join registro_C141 rgC141 on rgC140.Codigo = rgC141.C140_ID';
        $colunas = [
            'rgC140.NUM_TIT' => '',
            'rgC141.id' => '',
            'rgC141.DT_VCTO' => '',
            'rgC141.VL_PARC' => ''
        ];

        return $this->read(null, $colunas, 'registro_C140 rgC140', $join, $filtro, null, null, null);
    }

    public function listaReducaoZ($cnpjEmpresa, $dataInicial, $dataFinal)
    {
        $filtro = "rgC405.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtro .= " and rgC405.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}'";

        $join = 'inner join registro_C460 rgC460 on rgC460.CODIGO_REDUCAO_Z = rgC405.Codigo
                 inner join registro_C400 rgC400 on rgC400.Codigo = rgC405.ECF';

        $colunas = [
            'rgC405.DT_DOC' => '',
            'rgC405.CRO' => '',
            'rgC405.CRZ' => '',
            'rgC405.NUM_COO_FIN' => '',
            'rgC405.GT_FIN' => '',
            'rgC405.VL_BRT' => '',

            'rgC400.ECF_FAB' => '',
            'rgC400.ECF_CX' => ''
        ];

        return $this->read(null, $colunas, 'registro_C405 rgC405', $join, $filtro, 'group by rgC405.id', null, null);
    }

    public function listaCupomFiscal($cnpjEmpresa, $dataInicial = null, $dataFinal = null, $codigoReducaoZ = null)
    {
        $filtro = "rgC460.id > 0";
        if ($cnpjEmpresa != null)
        {
            $filtro .= " and rgC460.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}'";
        }
        if ($dataInicial != null && $dataFinal != null)
        {
            $filtro = "rgC460.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        }
        if ($codigoReducaoZ != null)
        {
            $filtro = "rgC460.CODIGO_REDUCAO_Z = {$codigoReducaoZ}";
        }

        return $this->read(null, null, 'registro_C460 rgC460', null, $filtro, null, null, null);
    }

    public function relatorioAnaliticoEntradas($cnpjEmpresa, $dataInicial, $dataFinal, $entradaSaida, $servico = null, $pagAtual = null)
    {
        $join = "JOIN (
                  SELECT Codigo, NOME_PARTICIPANTE, DT_DOC, CNPJ_CPF_EMITENTE, IND_OPER, COD_SIT, NUM_DOC, SER, VL_DOC
                  FROM registro_C100) AS RC100
                  ON RC190.CODIGO_C100 = RC100.Codigo
                  AND RC100.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' AND RC100.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}' and RC100.IND_OPER = {$entradaSaida} and RC100.COD_SIT != 2";

        $colunas = [
            'RC100.NOME_PARTICIPANTE AS NOME' => '',
            'RC100.DT_DOC' => '',
            'RC100.NUM_DOC' => '',
            'RC100.SER' => '',
            'RC100.VL_DOC' => '',
            'RC190.CFOP' => '',
            'RC190.ALIQ_ICMS' => '',
            'RC190.VL_BC_ICMS' => '',
            'RC190.VL_ICMS' => '',
            'RC190.VL_BC_ICMS_ST' => '',
            'RC190.VL_ICMS_ST' => ''
        ];

        if ($servico == 'ajax')
        {
            return $this->readPaginateServico(null, $colunas, 'registro_C190 RC190', $join, null, null, 'RC190.CFOP asc, RC100.NUM_DOC asc', null, 400, $pagAtual);
        }
        else
        {
            return $this->readPaginate(null, $colunas, 'registro_C190 RC190', $join, null, null, 'RC190.CFOP asc, RC100.NUM_DOC asc', 20);
        }
    }

    public function relatorioAnaliticoSaidas($cnpjEmpresa, $dataInicial, $dataFinal, $entradaSaida, $where, $servico = null, $pagAtual = null)
    {
        $whereNota = "DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' AND CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}' and IND_OPER = 1 and COD_SIT != 2";
        $nota = $this->read(null, ['Codigo' => ''], 'registro_C100', null, $whereNota, null, null, null);
        $codigosC100 = implode(',', array_column($nota, 'Codigo'));
        if ($codigosC100 == '')
        {
            $codigosC100 = 0;
        }

        $whereCupom = "DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' AND CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}'";
        $cupon = $this->read(null, ['Codigo' => ''], 'registro_C405', null, $whereCupom, null, null, null);
        $codigosC405 = implode(',', array_column($cupon, 'Codigo'));
        if ($codigosC405 == '')
        {
            $codigosC405 = 0;
        }

        $queryACont = "SELECT id,
                  'NF' AS TIPO_DOC
                   FROM registro_C190
                   WHERE CODIGO_C100 IN ({$codigosC100})
                   ";

        $queryBCont = "SELECT id,
                     'CUPOM' AS TIPO_DOC
                   FROM registro_C490
                   WHERE CODIGO_REDUCAO_Z IN ({$codigosC405})
                   ";

        if (!is_null($where))
        {
            $whereCont = 'where ' . $where;
        }

        $paginas = $this->listaNumPaginacao('((' . $queryACont . ') UNION (' . $queryBCont . ')) a', null, $whereCont, null, 20);

        $limiteAtual = "{$paginas['limite']},20";

        $queryA = "SELECT
                          'NF' AS TIPO_DOC,
                            RC190.CFOP,
                            RC190.ALIQ_ICMS,
                            RC190.VL_BC_ICMS,
                            RC190.VL_ICMS,
                            RC190.VL_BC_ICMS_ST,
                            RC190.VL_ICMS_ST,
                            RC190.CODIGO_C100 as CHAVE_REGISTRO,
                            RC100.DT_DOC,
                            RC100.NUM_DOC,
                           RC100.SER,
                           RC100.VL_DOC,
                           RC100.NOME_PARTICIPANTE AS NOME
                            FROM registro_C190 RC190
                            JOIN (
                                SELECT Codigo, NOME_PARTICIPANTE, DT_DOC, CNPJ_CPF_EMITENTE, IND_OPER, COD_SIT, NUM_DOC, SER, VL_DOC
                                FROM registro_C100) AS RC100
                                 ON RC190.CODIGO_C100 = RC100.Codigo
                                 AND RC100.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' AND RC100.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}' and RC100.IND_OPER = 1 and RC100.COD_SIT != 2
                            WHERE RC190.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}' LIMIT $limiteAtual
                            ";

        $queryB = "SELECT
                            'CUPOM' AS TIPO_DOC,
                            totalizador.CFOP,
                            totalizador.ALIQ_ICMS,
                            totalizador.VL_BC_ICMS,
                            totalizador.VL_ICMS,
                            '-' as VL_BC_ICMS_ST,
                            '-' as VL_ICMS_ST,
                            totalizador.CODIGO_REDUCAO_Z as CHAVE_REGISTRO,
                            RC405.DT_DOC,
                            '-' as NUM_DOC,
                             '-' as SER,
                             totalizador.VL_OPR,
                             '-' as NOME
                            FROM registro_C490 totalizador
                            JOIN (
                            SELECT Codigo, DT_DOC, CNPJ_CPF_EMITENTE
                            FROM registro_C405) AS RC405
                                ON totalizador.CODIGO_REDUCAO_Z = RC405.Codigo
                               AND RC405.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' AND RC405.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}'
                            where totalizador.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}' LIMIT $limiteAtual
                            ";

        if ($servico == 'ajax')
        {
            return $this->readPaginateServico(null, null, '((' . $queryA . ') UNION ALL (' . $queryB . ')) a', null, $where, null, 'CFOP asc, NUM_DOC asc', null, 400, $pagAtual);
        }
        else
        {
            $resultado = $this->read(null, null, '((' . $queryA . ') UNION ALL (' . $queryB . ')) a', null, $where, null, 'CFOP asc, NUM_DOC asc', null);
            $resultado = ['dados' => $resultado, 'paginacao' => $paginas['paginaNumero']];
            return $resultado;
        }
    }

    public function relatorioConsolidadoEntradas($cnpjEmpresa, $dataInicial, $dataFinal, $groupBy, $entradaSaida, $ordem)
    {
        $filtro = "RC100.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}'";
        $filtro .= " and RC100.CNPJ_CPF_EMPRESA_VINCULADA = '{$cnpjEmpresa}'";
        $filtro .= ' and RC100.IND_OPER = ' . $entradaSaida;
        $filtro .= ' and COD_SIT != 2';

        $join = 'inner join registro_C190 RC190 on RC190.CODIGO_C100 = RC100.Codigo';

        $colunas = [
            'RC190.CST_ICMS' => '',
            'RC190.CFOP' => '',
            'SUM(RC100.VL_DOC) as TOTAL_VL_DOC' => '',
            'SUM(RC190.VL_BC_ICMS) AS TOTAL_VL_BC_ICMS' => '',
            'SUM(RC190.VL_ICMS) AS TOTAL_VL_ICMS' => '',
            'SUM(RC190.VL_BC_ICMS_ST) AS TOTAL_VL_BC_ICMS_ST' => '',
            'SUM(RC190.VL_ICMS_ST) AS TOTAL_VL_ICMS_ST' => '',
            'SUM(RC190.VL_IPI) AS TOTAL_VL_IPI' => ''
        ];

        return $this->read(null, $colunas, 'registro_C100 RC100', $join, $filtro, $groupBy, $ordem, null);
    }

    public function relatorioConsolidadoSaidas($cnpjEmpresa, $dataInicial, $dataFinal, $groupBy, $entradaSaida, $ordem)
    {
        $queryA = "SELECT  RC190.CST_ICMS,RC190.CFOP,SUM(RC100.VL_DOC) as TOTAL_VL_DOC,SUM(RC190.VL_BC_ICMS) AS TOTAL_VL_BC_ICMS,SUM(RC190.VL_ICMS) AS TOTAL_VL_ICMS,SUM(RC190.VL_BC_ICMS_ST) AS TOTAL_VL_BC_ICMS_ST,SUM(RC190.VL_ICMS_ST) AS TOTAL_VL_ICMS_ST,SUM(RC190.VL_IPI) AS TOTAL_VL_IPI FROM registro_C100 RC100 inner join registro_C190 RC190 on RC190.CODIGO_C100 = RC100.Codigo WHERE RC100.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' and RC100.CNPJ_CPF_EMPRESA_VINCULADA = '{$cnpjEmpresa}' and RC100.IND_OPER = 1 group by RC190.{$groupBy}";
        $queryB = "SELECT
                    totalizador.CST_ICMS,
                    totalizador.CFOP,
                    SUM(totalizador.VL_OPR) AS TOTAL_VL_DOC,
                    SUM(totalizador.VL_BC_ICMS) AS TOTAL_VL_BC_ICMS,
                    SUM(totalizador.VL_ICMS) AS TOTAL_VL_ICMS,
                    '-' as TOTAL_VL_BC_ICMS_ST,
                    '-' as TOTAL_VL_ICMS_ST,
                    '-' as TOTAL_VL_IPI
                    FROM apiIntegrador.registro_C405 reducaoz
                    inner join registro_C490 totalizador on totalizador.CODIGO_REDUCAO_Z = reducaoz.Codigo
                    where reducaoz.DT_DOC BETWEEN '{$dataInicial}' and '{$dataFinal}' and reducaoz.CNPJ_CPF_EMITENTE = '{$cnpjEmpresa}'
                    group by totalizador.{$groupBy}";

        return $this->read(null, null, '((' . $queryA . ') UNION (' . $queryB . ')) a', null, null, null, $ordem, null);
    }

    public function consultaTotalJobs($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, ['count(1) as total' => '']
            , 'jobs',
            $join,
            $where, $and, $limit, $orderby);
    }    
}