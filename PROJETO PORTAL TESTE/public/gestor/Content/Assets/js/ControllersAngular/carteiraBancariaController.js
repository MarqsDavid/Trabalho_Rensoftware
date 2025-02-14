app.controller('carteiraBancariaController', function ($scope, $http) {

    $scope.editarCarteiraBancaria = function (Id) {
        $("#formulario").modal();
        let url = "/CarteiraBancaria/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Cedente = response.Cedente;
            $scope.Carteira = response.Carteira;
            $scope.IDContaBancaria = response.IDContaBancaria;
            $scope.IDTipoDocumentoBanco = response.IDTipoDocumentoBanco;
        });
    };

    $scope.listaContaBancaria = function () {
        let url = "/Ajax/BuscarListaContaBancaria";
        $http.get(url).success(function (response) {
            $scope.listaDeContaBancaria = response;
        });
    };

    $scope.listaTipoDocumentoBanco = function () {
        let url = "/Ajax/BuscarListaTipoDocumentoBanco";
        $http.get(url).success(function (response) {
            $scope.listaDeTipoDocumentoBanco = response;
        });
    };
});