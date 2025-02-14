app.controller('subGrupoController', function ($scope, $http) {
    $scope.editarSubgrupo = function (Id) {
        $("#formulario").modal();
        let url = "/Subgrupo/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Grupo = response.IDGrupo;

        });
    };

    $scope.listaGrupo = function () {

        let url = "/Ajax/BuscarListaGrupo";
        $http.get(url).success(function (response) {
            $scope.listaDeGrupo = response;

        });
    };
});