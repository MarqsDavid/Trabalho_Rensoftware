app.controller('centroCustoController', function ($scope, $http) {
    $scope.editarCentroCusto = function (Id) {
        $("#formulario").modal();
        let url = "/CentroCusto/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.ID = response.ID;
            $scope.Nome = response.Nome;
            $scope.PlanoContaContabil = response.IDPlanoContaContabil;

        });
    };

    $scope.listaPlanoContaContabil = function () {
        let url = "/Ajax/BuscarListaPlanoContaContabil";
        $http.get(url).success(function (response) {
            $scope.listaDePlanoContaContabil = response;
        });
    };
});