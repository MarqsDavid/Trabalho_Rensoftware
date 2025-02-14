app.controller('cstIPIController', function ($scope, $http) {


    $scope.editarcstIPI = function (Id) {
        $("#formulario").modal();
        let url = "/CstIPI/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Cst = response.Cst;
        });
    };
});