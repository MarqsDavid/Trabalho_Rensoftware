app.controller('lancamentoCaixaController', function ($scope, $http) {
    $scope.listaDespesaReceita = function () {
        let url = "/Ajax/BuscarListaDespesaReceita";
        $http.get(url).success(function (response) {
            $scope.listaDeDespesaReceita = response;
        });
    };

    $scope.listaFormaPagamento = function () {
        let url = "/Ajax/BuscarListaFormaPagamento";
        $http.get(url).success(function (response) {
            $scope.listaDeFormaPagamento = response;
        });
    };

    $scope.listaCaixa = function () {
        let url = "/Ajax/BuscarListaCaixa";

        $http.get(url).success(function (response) {
            $scope.listaDeCaixa = response;
            setTimeout(function () { AtualizaIDAbertura(); }, 200);
        });
    };

    $scope.listarTodosOsCaixas = function () {
        let url = "/Ajax/ListarTodosOsCaixas";

        $http.get(url).success(function (response) {
            $scope.listaDeTodosOsCaixas = response;
        });

        var parametros = getParametrosQueryString();
        $scope.idCaixa = parametros.IDConta;
        var componente = parametros.TipoRelatorio;
        $('#' + componente).click();
    };

    $('#IDCaixa').change(function () {
        AtualizaIDAbertura();
    });

    function AtualizaIDAbertura() {
        let IDAbrirCaixa = $('#IDCaixa option:selected').data('idabertura');
        $('#IDAberturaCaixa').val(IDAbrirCaixa);
    }
});