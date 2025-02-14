statusPadraoTarefa = 1;

consultaPopulaSelect('filtroStatusTarefas', '/ajax/getStatusTarefa/' + anoAtual + '/171', status, false);
consultaPopulaSelect('selectProjeto', '/Gestor/projetos/getProjetos/' + anoAtual + '/171', projetosSelect, false);

if (parametroRetornoRelease != '')
{
    url = parametroRetornoRelease;
    listaRelease(null, 'release', url);
}

var codigoRelease, nomeRelease;

$('#statusRelease').on('change', function ()
{
    var statusSelecionadoRelease = $(this).val();
    listaRelease(codigoProjeto + '&status=' + statusSelecionadoRelease, nomeProjeto);
})

$('#statusTarefa').on('change', function ()
{
    var statusSelecionadoTarefa = $(this).val();
    listaTarefa(codigoRelease + '&status=' + statusSelecionadoTarefa, nomeRelease);
})

$('#buscaDescricaoTarefaRelise').on('keypress', function (e)
{
    var statusSelecionadoTarefa = $('#statusTarefa').val();
    var tipo = $('#tipoDeDados').val();
    var buscaDescricaoTarefaRelise = $(this).val();

    if (e.keyCode == 13)
    {
        listaTarefa(codigoRelease + '&status=' + statusSelecionadoTarefa + '&defineCampoBuscaTarefaCampo=' + buscaDescricaoTarefaRelise + '&tipo=' + tipo, nomeRelease);
        e.preventDefault();
    }
})

function listaRelease(filtro, labelNomeProjeto, urlPronta = null)
{
    codigoProjeto = filtro;
    nomeProjeto = labelNomeProjeto;

    if (urlPronta != null)
    {
        url = urlPronta;
        codigoProjeto = getParametrosQueryString(url)['idProjeto'];
    } else
    {
        var url = '/Gestor/projetos/getRelease/' + anoAtual + '/171?idProjeto=' + filtro;
        $('#labelRelaseDoProjeto').text(labelNomeProjeto);
    }

    var listaDeRelease = consultaPopulaPaginate('listaRelease', url, null);

    listaDeRelease.complete(function (msg)
    {
        var resultadoRelease = JSON.parse(msg.responseText);
        resultadoRelease = resultadoRelease.dados[0];

        $('#labelRelaseDoProjeto').text(resultadoRelease.projeto);

        if (parametroRetornoRelease != '')
        {

            statusPadraoRelease = resultadoRelease.codigoStatus;
            setSelected('statusRelease', statusPadraoRelease);
        }

        if (parametroRetornoTarefa != '')
        {

            url = parametroRetornoTarefa;
            listaTarefa(null, resultadoRelease['nome'], url);

        } else
        {

            listaTarefa(resultadoRelease['codigo_criptografado'] + '&status=1', resultadoRelease['nome']);
        }
    });
}

consultaPopulaSelect('statusTarefa', '/ajax/getStatusTarefa', statusPadraoTarefa, false);

function listaTarefa(filtro, labelNomeRelease, urlPronta = null)
{
    var url;

    if (urlPronta != null)
    {

        url = urlPronta;
        codigoRelease = getParametrosQueryString(url)['idRelease'];
    } else
    {

        codigoRelease = filtro;
        nomeRelease = labelNomeRelease;

        url = '/Gestor/projetos/getTarefa/' + anoAtual + '/171?idRelease=' + filtro;
    }

    var listaTarefa = consultaPopulaPaginate('listaTarefa', url);

    listaTarefa.complete(function (msg)
    {

        var resultadoTarefas = JSON.parse(msg.responseText);
        resultadoTarefas = resultadoTarefas.dados[0];

        statusPadraoTarefa = resultadoTarefas.codigoStatus;

        if (parametroRetornoTarefa != '')
        {

            setSelected('statusTarefa', statusPadraoTarefa);
        }
        $('#labelTarefaDaRelease').text(resultadoTarefas.nomeRelease);
    });
}

function novoProjeto()
{
    $('#novoProjeto').modal();
    consultaPopulaSelect('grupoProjeto', '/Gestor/projetos/getGrupoProjeto/' + anoAtual + '/171');
    consultaPopulaSelect('tipoProjeto', '/Gestor/projetos/getTipoProjeto/' + anoAtual + '/171');
    consultaPopulaSelect('responsavel', '/ajax/getFuncionarioRevenda');
}

function filtroProjeto()
{
    consultaPopulaSelect('grupoProjetoFiltro', '/Gestor/projetos/getGrupoProjeto/' + anoAtual + '/171', grupoProjeto, false);
    consultaPopulaSelect('tipoProjetoFiltro', '/Gestor/projetos/getTipoProjeto/' + anoAtual + '/171', tipoProjeto, false);
    consultaPopulaSelect('responsavelFiltro', '/ajax/getFuncionarioRevenda', responsavelProjeto, false);
}

function novoRelease(idProjeto, nomeProjeto)
{
    $('#novoRelease').closest('form').find("input[type=text], input[type=select], input[type=checkbox], textarea").val("");
    $('#novoRelease').closest('form').find("p").text("");
    $('#novoRelease').modal();
    $('#idProjeto').val(idProjeto);
    $('#labelRelaseNovoProjeto').text(nomeProjeto);
}

function novoTarefa(idRelease, nomeRelease)
{
    $('#novoTarefa').find("p").text("");
    $('#divSolicitacaoTarefa select').html("<option value=''>Selecione</option>");
    $('.selectpicker').selectpicker('refresh');
    $('#novoTarefa').modal();
    $('#idRelease').val(idRelease);
    consultaPopulaSelect('prioridadeTarefa', '/ajax/getPrioridadeSolicitacao');
    $('#divSolicitacaoTarefa input').attr('placeholder', 'Digite a pesquisa e pressione enter');
    $('#labelTarefaNovaRelease').text(nomeRelease);
}

$('#solicitacaoTarefa').on('change', function ()
{
    var codigo = $(this).val();
    response = consultaRead('/Gestor/projetos/getSolicitacao/' + anoAtual + '/171?codigo=' + codigo, null);
    response = response.responseJSON;
    var texto = response[0].texto;
    $('#nomeSolicitacaoTarefa').val(response[0].nome);

});

$("body").on("keyup", $("input#camposPesquisasolicitacaoTarefa"), (e) =>
{
    $("#divSolicitacaoTarefa .dropdown-menu ul").empty();

    if (e.which == 13) // Verifica se a tecla enter foi precionada
    {
        e.preventDefault();
        var stringPesquisa = $('input#camposPesquisasolicitacaoTarefa').val();

        if (stringPesquisa && stringPesquisa.toString().length > 3)
        {
            $('.froala-element').attr('data-placeholder', '');
            $('#nomeSolicitacaoTarefa').val("");
            $('.froala-element').html("");
            $('#editorNovaTarefa').val("");
            $('#loadingsolicitacaoTarefa').show();

            recebeConsultaDeSolicitacao = consultaPopulaSelect('solicitacaoTarefa', '/Gestor/projetos/getSolicitacao/' + anoAtual + '/171?nome=' + stringPesquisa);
            recebeConsultaDeSolicitacao.complete(function (msg)
            {
                var resultadoSolicitacao = JSON.parse(msg.responseText);
                $('#nomeSolicitacaoTarefa').val(resultadoSolicitacao[0].nome);
                $('#editorNovaTarefa').val(resultadoSolicitacao[0].texto);
                $('.froala-element').html(resultadoSolicitacao[0].texto);
            });

            $('#solicitacaoTarefa').click();
        }
        else
        {
            $('#divSolicitacaoTarefa .no-results').text('Digite pelo menos 4 caracteres');
        }

        $("#divSolicitacaoTarefa #solicitacaoTarefa").select2({ refresh: true });
    }
});

$('#defineCampoBusca').on('change', function ()
{
    var tipo = $(this).val();
    $('#campoPesquisaDefault').attr('name', 'filtro[' + tipo + ']');
    $('#campoPesquisaDefault').attr('placeholder', 'Pesquisar pelo ' + tipo + '');
});