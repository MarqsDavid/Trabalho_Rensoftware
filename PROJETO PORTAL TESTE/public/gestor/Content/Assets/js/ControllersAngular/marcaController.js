app.controller('marcaController', function ($scope, $http) {
    $scope.editarMarca = function (Id) {
        $("#formulario").modal();
        let url = "/Marca/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.CNPJ = response.CNPJ;
        });
    };
});