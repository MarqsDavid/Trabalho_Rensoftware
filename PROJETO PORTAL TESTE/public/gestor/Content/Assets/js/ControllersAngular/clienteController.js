app.controller('clienteController', function ($scope, $http) {

    $scope.listaCliente = [];
    $('body').on('keyup', '#camposPesquisaIDCliente', function (e) {
        let elemento = $(this);
        if (e.which === 13) {
            var stringPesquisa = elemento.val();
            $scope.buscarListaCliente('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDCliente');
        }
    });

    $scope.buscarListaCliente = function (ID, pesquisa = "") {
        let url = "/ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaCliente?Nome=" + pesquisa;
        } else {
            url += "BuscarListaClientePorID?ID=" + ID;
        }
        $http.get(url).success(function (response) {
            $scope.listaCliente = response;
        });
    };

    // Modal Filtrar Conta por Período
    $('body').on('keyup', '#camposPesquisaIDClienteFiltrarPorPeriodo', function (e) {
        let elemento = $(this);
        if (e.which === 13) {
            var stringPesquisa = elemento.val();
            $scope.buscarListaClienteFiltrarPorPeriodo('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDClienteFiltrarPorPeriodo');
        }
    });

    $scope.buscarListaClienteFiltrarPorPeriodo = function (ID, pesquisa = "") {
        let url = "/ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaCliente?Nome=" + pesquisa;
        } else {
            url += "BuscarListaClientePorID?ID=" + ID;
        }
        $http.get(url).success(function (response) {
            $scope.listaClienteFiltrarPorPeriodo = response;
        });
    };

    // Modal Filtrar por Pagamento Diário
    $('body').on('keyup', '#camposPesquisaIDClientePagamentoDiario', function (e) {
        let elemento = $(this);
        if (e.which === 13) {
            var stringPesquisa = elemento.val();
            $scope.buscarListaClientePagamentoDiario('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDClientePagamentoDiario');
        }
    });

    $scope.buscarListaClientePagamentoDiario = function (ID, pesquisa = "") {
        let url = "/ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaCliente?Nome=" + pesquisa;
        } else {
            url += "BuscarListaClientePorID?ID=" + ID;
        }
        $http.get(url).success(function (response) {
            $scope.listaClientePagamentoDiario = response;
        });
    };
});