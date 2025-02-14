app.controller('bairroController', function ($scope, $http) {

    $scope.editarBairro = function (Id) {
        $("#formulario").modal();
        let url = "/Bairro/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.ID = response.ID;
            $scope.Nome = response.Nome;

        });
    };
    $scope.buscarBairro = function () {
        let url = "/ajax/BuscarListaBairro";
        $http.get(url).success(function (response) {
            $scope.listaBairro = response;
        });
    };

});