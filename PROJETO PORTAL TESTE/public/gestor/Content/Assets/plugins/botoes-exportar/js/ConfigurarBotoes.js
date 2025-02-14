var tituloCompleto = document.title;
var titulo = tituloCompleto.split('-');

$('.print').on('click', function () {
    $('table').print({
        prepend: "<h1>" + titulo[0] + "</h1><br/>"
    });
});

$('table').tableExport({
    formats: ['xlsx'],
    exportButtons: false,
    filename: titulo[0]
});