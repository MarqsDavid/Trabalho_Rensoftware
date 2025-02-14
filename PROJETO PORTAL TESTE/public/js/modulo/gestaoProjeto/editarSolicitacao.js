var tipoNovoParticipante;

function addParticipante(tipo)
{
    $('#filtroSolicitacao').modal();
    $('#formAddParticipante').attr('action', "/Gestor/solicitacoes/adicionarParticipante/" + anoAtual + "/168/id/" + idSolicitacao + "/tipo/" + tipo);

    tipoNovoParticipante = tipo;
    listaNovoParticipante(tipo);
}

function listaNovoParticipante(tipo, filtro = '')
{
    if (tipo == 6)
    {
        url = '/ajax/getFuncionarioRevenda';
    }
    if (tipo == 1)
    {
        url = '/ajax/getRevendas';
    }
    if (tipo == 2)
    {
        url = '/ajax/getClientes';
    }

    consultaPopula('listaNovoParticipante', url + filtro);
}
function buscaNovoParticipante()
{
    var nome = $('#nomeBuscaNovoParticipante').val();

    if (nome != '')
    {
        filtro = '?nome=' + nome;
        listaNovoParticipante(tipoNovoParticipante, filtro);
    }
}

//desabilita o evento submit ao dar enter no campo de busca
$('#nomeBuscaNovoParticipante').keypress(function (e)
{
    if (e.which == 13)
    {
        e.preventDefault();
        buscaNovoParticipante();
    }
});