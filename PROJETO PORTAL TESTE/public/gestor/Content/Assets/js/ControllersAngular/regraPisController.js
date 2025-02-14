app.controller('regraPisController', function ($scope, $http, $filter) {
    $scope.modoCadastro = false;
    $scope.editarRegraPis = function (Id) {

        $("#formulario").modal();
        let url = "/RegraPis/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Tipo = response.Tipo;
            $scope.Pis = response.IDCstPis;

            $scope.Observacao = response.Observacao;
        });
    };

    $scope.listaCstPis = function () {
        let url = "/Ajax/BuscarListaCstPis";
        $http.get(url).success(function (response) {
            $scope.listaDeCstPis = response;
        });
    };
});