app.controller('patrimonioLojaController', function ($scope, $http) {

    $scope.editarPatrimonioLoja = function (Id) {

        $('#formulario').modal();
        let url = "/PatrimonioLoja/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.ID = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.PlacaSerie = response.PlacaSerie;
            $scope.Marca = response.Marca;
            $scope.DataCompra = formataDataPortugues(response.DataCompra);
            $scope.NumeroNotaFiscal = response.NumeroNotaFiscal;
        });
    };
});