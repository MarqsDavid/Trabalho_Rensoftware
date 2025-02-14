app.controller('relatoriosController', function ($scope, $http) {
    
    // Mostrar Modais
    $('#relatorio-aniversariante').on('click', function () {
        $('#modalAniversariante').modal();
    });

    $('#relatorio-localidade').on('click', function () {
        $('#modalLocalidade').modal();
    });

    $('#relatorio-forma-pagamento').on('click', function () {
        $('#modalFiltrarPorFormaPagamento').modal();
    });

    $('#relatorio-pagamento-diario').on('click', function () {
        $('#modalFiltrarPorPagamentoDiario').modal();
    });

    $('#relatorio-fornecedor').on('click', function () {

        //let url = '/ContasPagar/FiltrosModalRelatorios/ModalFiltrarPorFornecedor';
        //$http.get(url).success(function (response) {
        //    $('#includeModal').html(response);

        //    $('#modalFiltrarPorFornecedor').modal();
        //}); 

        //ocultaModal();

        //let conteudoOriginal = $('#modalFiltrarPorFornecedor').text();
        //let conteudoDecodeBase64 = atob(conteudoOriginal);
        //$('#modalFiltrarPorFornecedor').html(conteudoDecodeBase64);

        $('#modalFiltrarPorFornecedor').modal();

        //ocultaModal();
    });

    $('#relatorio-periodo').on('click', function () {
        //$scope.viewModelRelatorio = "'/ContasPagar/FiltrosModalRelatorios/ModalFiltrarPorPeriodo'";
        //$('#modalFiltrarPorFornecedor').hide('ng-include', "'/ContasPagar/FiltrosModalRelatoriosPeriodo'");

        //ocultaModal();

        //let conteudoOriginal = $('#modalFiltrarPorPeriodo').html();
        //let conteudoDecodeBase64 = atob(conteudoOriginal); 
        //$('#modalFiltrarPorPeriodo').html(conteudoDecodeBase64);
        //debugger
        $('#modalFiltrarPorPeriodo').modal();

        //ocultaModal();

        //let url = '/ContasPagar/FiltrosModalRelatorios/ModalFiltrarPorPeriodo';
        //$http.get(url).success(function (response) {
        //    $('#includeModal').html(response);

        //    $('#modalFiltrarPorPeriodo').modal();
        //}); 
    });

    // Modais de Contas a Receber
    $('#relatorio-cliente-receber').on('click', function () {
        $('#modalFiltrarPorCliente').modal();
    });

    $('#relatorio-periodo-receber').on('click', function () {
        $('#modalFiltrarPorPeriodoReceber').modal();
    });

    $('#relatorio-forma-pagamento-receber').on('click', function () {
        $('#modalFiltrarPorFormaPagamentoReceber').modal();
    });

    $('#relatorio-pagamento-diario-receber').on('click', function () {
        $('#modalFiltrarPorPagamentoDiarioReceber').modal();
    });

    $('#relatorio-kardex').on('click', function () {
        $('#modalFiltrarPorKardex').modal();
    });

    $('#historico-lancamento-caixa').on('click', function () {
        $('#modalFiltrarHistoricoLancamentoCaixa').modal();
    });

    // Cliente Filtrar por Aniversariante
    var select = $('#Fim');
    select.on('change', function () {
        var inicio = $('#Inicio');
        var fim = $('#Fim');
        if (parseInt(fim.val()) < parseInt(inicio.val())) {
            fim.val(inicio.val());
            $('#Fim option[value="' + inicio.val() + '"]').attr({ selected: "selected" });
        }
    });

    $scope.listaDiasDoMes = function () {
        let url = "/Ajax/BuscarListaDiasDoMes";
        $http.get(url).success(function (response) {
            $scope.listaDeDiasDoMes = response;
        });
    };

    $scope.listaMesesDoAno = function () {
        let url = "/Ajax/BuscarListaMesesDoAno";
        $http.get(url).success(function (response) {
            $scope.listaDeMesesDoAno = response;
        });
    };
});