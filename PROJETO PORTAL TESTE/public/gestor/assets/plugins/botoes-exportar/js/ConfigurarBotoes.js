var tituloCompleto = document.title;
var titulo = tituloCompleto.split('-');

if (titulo[0].trim() === 'Rensoftware') {
    titulo[0] = $('.card-relatorio div.title h3').text();
}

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