app.controller('permissoesController', function ($scope, $http) {
    $scope.listaUsuario = function () {
        let url = "/Ajax/BuscarListaUsuario";
        $http.get(url).success(function (response) {
            $scope.listaDeUsuario = response;
        });
    };
    $scope.listaGrupoUsuario = function () {
        let url = "/Ajax/BuscarListaGrupoUsuario";
        $http.get(url).success(function (response) {
            $scope.listaDeGrupoUsuario = response;
        });
    };
});