app.controller('departamentoController', function ($scope, $http, $filter) {

    $scope.editarDepartamento = function (Id) {


        let url = "/Departamento/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Comissao = $filter('currency')(response.Comissao, '', true);
        });
    };

    $scope.atribuirMascara = function () {
        setarMascaraDecimalText();
        loadMasks();
    };

});