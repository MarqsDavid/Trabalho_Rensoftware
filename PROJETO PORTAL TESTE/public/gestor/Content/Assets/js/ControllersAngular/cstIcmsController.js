app.controller('cstIcmsController', function ($scope, $http) {

    $scope.editarcstIcms = function (Id) {
        $("#formulario").modal();
        let url = "/CstIcms/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Cst = response.Cst;
        });
    };
});