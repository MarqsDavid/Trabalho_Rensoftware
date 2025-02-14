app.controller('grupoController', function ($scope, $http) {

    $scope.editarGrupo = function (Id) {

        $("#formulario").modal();
        let url = "/Grupo/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Departamento = response.IDDepartamento;
        });

    };

    $scope.listaDepartamento = function () {

        let url = "/Ajax/BuscarListaDepartamento";
        $http.get(url).success(function (response) {

            $scope.listaDeDepartamento = response;
        });
    };
});