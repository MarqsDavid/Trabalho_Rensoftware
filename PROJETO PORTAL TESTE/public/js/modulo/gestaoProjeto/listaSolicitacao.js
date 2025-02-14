$('#clienteFiltro input').on('keyup', function (e)
{
    if (e.which == 13) // Verifica se a tecla enter foi precionada
    {
        var stringPesquisa = $('#clienteFiltro input').val();
        if (stringPesquisa.length > 3)
        {
            consultaPopulaSelect('cliente', '/ajax/getClientes?nome=' + stringPesquisa);
        }
        else
        {
            $('#clienteFiltro .no-results').text('Digite pelo menos 4 caracteres')
        } apiServidorDeLicenca
    }
});

$('.soNumero').on('keyup', function (e)
{
    $(this).val(this.value.replace(/\D/g, ''));
});

stringPesquisaForm = '%%';
consultaPopulaSelect('clienteForm', '/ajax/getClientes?nome=' + stringPesquisaForm, null, false);
consultaPopulaSelect('filtroDefaultStatus', '/ajax/getStatusSolicitacao', statusFiltroModal, false);
consultaPopulaSelect('projetoMenuFora', '/ajax/getProjetoPopulaNaPaginaDeSolicitacao', projetoFiltro, false);
consultaPopulaSelect('adicinarProjetosEmTarefas', '/ajax/getProjetoPopulaNaPaginaDeSolicitacao');
consultaPopulaSelect('revendaForm', '/ajax/getRevendas', revendaFiltro, false);
consultaPopulaSelect('statusForm', '/ajax/getStatusSolicitacao', statusFiltroModal, false);
consultaPopulaSelect('eventosSolicitacaoFiltrosForm', '/ajax/geteventosSolicitacaoFiltrosLista', eventoFiltro, false);