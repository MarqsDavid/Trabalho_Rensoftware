/*
** RENSOFTWARE
*/

$('.mascara-data').mask('00/00/0000');
$(".mascara-mesano").mask('00/0000');
$('.mascara-tempo').mask('00:00:00');
$('.mascara-hora-minuto').mask('00:00', { reverse: true });
$('.mascara-data_tempo').mask('00/00/0000 00:00:00');
$('.mascara-cep').mask('00000-000');
$('.mascara-fixo').mask('(00) 0000-0000');
$('.mascara-tel').mask('00000-0000');
$('.mascara-cpf').mask('000.000.000-00');
$('.mascara-cnpj').mask('00.000.000/0000-00');
$('.mascara-dinheiro').mask('000.000.000.000,00', {
    reverse: true
});
$('.mascara-dinheiro2').mask("#.##0,00", {
    reverse: true
});
$('.mascara-dinheiro3').mask('000.000.000.000,00', {
    reverse: false
});
$('.mascara-comissao').mask('00,00', {
    reverse: true
});
$('.mascara-nota').mask('00,0', {
    reverse: true
});
$('.mascara-porcentagem').mask('000,00', {
    reverse: true
});
$('.mascara-incricao_municipal').mask("0#", {
    maxlength: false
}, {
    reverse: true
});
$(".mascara-inteiro").mask("9999999", {
    autoclear: false
});
$('.mascara-sonumero').mask("0#", {
    maxlength: false
}, {
    reverse: true
});
$('.mascara-sonumero2').mask("0#", {
    maxlength: false
}, {
    reverse: true
});

var behavior = function (val)
{
    return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
},
options = {
    onKeyPress: function (val, e, field, options)
    {
        field.mask(behavior.apply({}, arguments), options);
    }
};

$('.mascara-ddd_tel').mask(behavior, options);



