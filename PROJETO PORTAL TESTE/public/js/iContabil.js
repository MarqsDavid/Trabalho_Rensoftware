//

function selecionaTiposArquivos(listaTipos)
{
    $('#modalTipoDocumentoFinanceiroDownload').modal()

    var tipos = [];
    $.each(listaTipos, function (chaveArray, valorArray)
    {
        tipos.push({ tipo: valorArray });
    });

    populaComponenteDados('itensTiposDadosDownload', tipos)
    $('#itensTiposDadosDownload').append($('#dataInicialGeraArquivo').clone());
    $('#itensTiposDadosDownload').append($('#dataFinalGeraArquivo').clone());
    $('#formModalTipoArquivoFinanceiroDownload').attr('action', ($('#formDownloadArquivoFinanceiro').attr('action')));
}

function fechaModalTipoArquivo()
{
    $('#modalTipoDocumentoFinanceiroDownload').hide()
}