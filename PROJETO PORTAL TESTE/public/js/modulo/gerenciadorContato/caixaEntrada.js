consultaPopulaSelect('estado_uf', '/ajax/getEstados',0, false);

$('#estado_uf').on('change', function () {

    var uf = $(this).val();
    consultaPopulaSelect('cidade_uf', '/ajax/getCidades/uf/'+uf,0, true);

})
