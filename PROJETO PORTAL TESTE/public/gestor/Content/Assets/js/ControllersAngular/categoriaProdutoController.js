app.controller('categoriaProdutoController', function ($scope, $http, $filter) {

    $scope.editarCategoriaProduto = function (Id) {

        $("#formulario").modal();
        let url = "/CategoriaProduto/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Nome = response.Nome;
        });
    };
});