
function moeda2float(moeda)
{
    return parseInt(moeda.replace(/[\D]+/g, ''));
}

function formatoReal(num)
{
    var tmp = num + '';
    tmp = tmp.replace(/([0-9]{2})$/g, ",$1");
    if (tmp.length > 6)
        tmp = tmp.replace(/([0-9]{3}),([0-9]{2}$)/g, ".$1,$2");

    return tmp;
}

function calculaLicenca()
{
    var total = 0;

    var inputsLicenca = new Array();
    $('input[name=appQtLicenca\\[\\]]').each(function ()
    {
        inputsLicenca.push($(this).val().replace(/\D/g, ""));

    });

    for (var i = 0; i < inputsLicenca.length; i++)
    {
        total += inputsLicenca[i] << 0;
    }

    return total;
}

function calculaAdesao()
{

    var valor = 0;
    var total = 0;

    var inputsAdesao = new Array();
    $('input[name=appAdesaoLista\\[\\]]').each(function ()
    {
        inputsAdesao.push($(this).val().replace(/\D/g, ""));

    });

    for (var i = 0; i < inputsAdesao.length; i++)
    {
        valor += inputsAdesao[i] << 0;
    }

    total = valor;

    return formatoReal(total);
}

function calculaMensalidae()
{

    var valor = 0;
    var total = 0;

    var inputsMensalidade = new Array();
    $('input[name=appMensalidadeLista\\[\\]]').each(function ()
    {
        inputsMensalidade.push($(this).val().replace(/\D/g, ""));

    });

    for (var i = 0; i < inputsMensalidade.length; i++)
    {
        valor += inputsMensalidade[i] << 0;
    }


    total = valor;

    return formatoReal(total);
}



function calculaDesconto()
{
    var total = 0;

    var valor = $('#valor').val();
    valor = moeda2float(valor);

    var desco = $('#desconto').val();
    desco = desco / 100;

    valorDesconto = valor * desco;
    total = valor - valorDesconto;

    return float2moeda(total);

}

function calculaTroco()
{

    var troco = 0;

    var valorRecebido = $('#valorRecebido').val();
    valorRecebido = moeda2float(valorRecebido);

    var total = $('#total').val();
    total = moeda2float(total);

    troco = valorRecebido - total;

    return float2moeda(troco);
}

//* Calcula a quantidade de  Licenças
$("input[name=appQtLicenca\\[\\]]").keypress(function ()
{
    $('#totalLicenca').attr('value', calculaLicenca());
});

$("input[name=appQtLicenca\\[\\]]").keyup(function ()
{
    $('#totalLicenca').attr('value', calculaLicenca());
});

$("input[name=appQtLicenca\\[\\]]").keydown(function ()
{
    $('#totalLicenca').attr('value', calculaLicenca());
});

//* Calcula o Acrécimo da Adesão
$("input[name=appAdesaoLista\\[\\]]").keypress(function ()
{
    $('#totalAdesao').attr('value', calculaAdesao());
});

$("input[name=appAdesaoLista\\[\\]]").keyup(function ()
{
    $('#totalAdesao').attr('value', calculaAdesao());
});

$("input[name=appAdesaoLista\\[\\]]").keydown(function ()
{
    $('#totalAdesao').attr('value', calculaAdesao());
});

//* Calcula o Acrécimo da mensalidade
$("input[name=appMensalidadeLista\\[\\]]").keypress(function ()
{
    $('#totalMensalidade').attr('value', calculaMensalidae());
});

$("input[name=appMensalidadeLista\\[\\]]").keyup(function ()
{
    $('#totalMensalidade').attr('value', calculaMensalidae());
});

$("input[name=appMensalidadeLista\\[\\]]").keydown(function ()
{
    $('#totalMensalidade').attr('value', calculaMensalidae());
});