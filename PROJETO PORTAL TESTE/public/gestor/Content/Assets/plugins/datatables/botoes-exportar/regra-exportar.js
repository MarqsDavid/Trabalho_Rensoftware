$('.tabela').DataTable({
    dom: 'Bfrtip',
    "bInfo": false,
    paging: false,
    searching: false,
    ordering: false,
    "scrollY": false,
    fixedHeader: false,
    buttons: {
        buttons: [
            //{
            //    extend: 'print',
            //    //autoPrint: false,
            //    customize: function (win) {
            //        $(win.document.body)
            //            .css({
            //                'font-size': '10pt'
            //               // 'color': '#999 !important'
            //            });

            //        $(win.document.body).find('table')
            //            .css({
            //                color: 'black',
            //                margin: '20px',
            //                'width': '100%'
            //            });

            //        $(win.document.body).find('.nao-imprimir')
            //            .remove()
            //            .css({
            //                display: 'none',
            //                color: 'red',
            //                'background-color': 'yellow'
            //            });

            //        $(win.document.body).find('h1')
            //            .css({
            //                color: 'blue',
            //                'text-align': 'center',
            //                'font-size': '25px'
            //            });

            //        $(win.document.body).find('i')
            //            .css({
            //                'display': 'none',
            //                color: 'red !important'
            //            });

            //        $(win.document.body).find('.tabela thead')
            //            .css({
            //                color: '#000 !important',
            //                //'background-color': 'blue',
            //                'font-weight': 'bold'
            //            });
            //    }
            //},
            { extend: 'excel', text: 'Salvar como Excel' }
        ]
    }
});

var $buttons = $('.dt-buttons').hide();
$('.botaoExportar').on('click', function () {

    var btnClass = '.buttons-' + $(this).attr('id');
    if (btnClass) $buttons.find(btnClass).click();
});
