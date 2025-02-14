app.controller('grupoUsuarioController', function ($scope, $http) {

    $scope.editarGrupoUsuario = function (Id) {

        $("#formulario").modal();
        let url = "/GrupoUsuario/ListarPorId/" + Id;
        $http.get(url).success(function (response) {

            $scope.Id = response.ID;
            $scope.Nome = response.Nome;
        });

    };
    $scope.listarGrupoUsuario = function () {
        let urlGrupoListar = "/ajax/BuscarListaGrupoUsuario";
        $http.get(urlGrupoListar).success(function (response) {
            $scope.listaGrupoUsuario = response;
        });
    };
});