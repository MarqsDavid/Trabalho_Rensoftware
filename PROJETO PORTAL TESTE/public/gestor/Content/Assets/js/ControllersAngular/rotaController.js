app.controller('rotaController', function ($scope, $http) {

    $scope.editarRota = function (Id) {
        $("#formulario").modal();
        let url = "/Rota/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Nome = response.Nome;
        });
    };
});