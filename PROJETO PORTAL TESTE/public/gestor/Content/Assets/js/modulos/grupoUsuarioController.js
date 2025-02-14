app.controller('grupoUsuarioController', function ($scope, $http) {
    $scope.limparCampos = function () {
        $scope.Id = '';
        $scope.Nome = '';
    }
    $scope.editarGrupoUsuario = function (Id) {

        $("#formulario").modal();
        let url = "/GrupoUsuario/ListarPorId/" + Id;
        $http.get(url).success(function (response) {

            $scope.Id = response.ID;
            $scope.Nome = response.Nome;
        });
    };

});