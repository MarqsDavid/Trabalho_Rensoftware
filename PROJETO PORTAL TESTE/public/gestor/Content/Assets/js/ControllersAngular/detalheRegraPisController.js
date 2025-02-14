app.controller('detalheRegraPisController', function ($scope, $http) {
    $scope.listaCstPis = function () {
        let url = "/Ajax/BuscarListaCstPis";
        $http.get(url).success(function (response) {
            $scope.listaDeCstPis = response;
        });
    };

    $scope.listaAliquotaPisCofins = function () {
        let url = "/Ajax/BuscarListaAliquotaPisCofins";
        $http.get(url).success(function (response) {
            $scope.listaDeAliquotaPisCofins = response;
        });
    };
});