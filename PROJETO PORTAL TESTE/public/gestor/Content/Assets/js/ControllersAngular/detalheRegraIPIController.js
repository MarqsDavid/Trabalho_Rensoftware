app.controller('detalheRegraIPIController', function ($scope, $http) {

    $scope.listaCstIPI = function () {
        let url = "/Ajax/BuscarListaCstIPI";
        $http.get(url).success(function (response) {
            $scope.listaDeCstIPI = response;
        });
    };

    $scope.listaEnquadramentoIPI = function () {
        let url = "/Ajax/BuscarListaEnquadramentoIPI";
        $http.get(url).success(function (response) {
            $scope.listaDeEnquadramentoIPI = response;
        });
    };
});

app.controller('cstPisController', function ($scope, $http) {

    $scope.editarcstPis = function (Id) {
        $("#formulario").modal();
        let url = "/CstPis/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Cst = response.Cst;
        });
    };
});