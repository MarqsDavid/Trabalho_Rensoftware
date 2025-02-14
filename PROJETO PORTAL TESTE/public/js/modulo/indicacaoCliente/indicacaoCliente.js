$("#estadoFiltrarCidade").on('change', function () {

    var uf = $(this).val();
    console.log(uf);
    consultaPopulaSelect('cidadesFiltradas', '/ajax/getCidades/uf/'+uf,null,false);
});