app.controller('ContaBancariaController', function ($scope, $http) {
    $scope.editarContaBancaria = function (Id) {
        $("#formulario").modal();
        let url = "/ContaBancaria/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.ID = response.ID;
            $scope.Titular = response.Titular;
            $scope.Conta = response.Conta;
            $scope.Agencia = response.Agencia;
            $scope.IDBanco = response.IDBanco;
        });
    };

    $scope.listaBanco = function () {
        let url = "/ajax/BuscarListaBanco";
        $http.get(url).success(function (response) {
            $scope.listaDeBanco = response;
        });
    };

});