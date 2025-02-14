app.controller('corController', function ($scope, $http) {

    $scope.editarCor = function (Id) {

        $("#formulario").modal();
        let url = "/Cor/ListarPorId/" + Id;
        $http.get(url).success(function (response) {

            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
        });
    };

});