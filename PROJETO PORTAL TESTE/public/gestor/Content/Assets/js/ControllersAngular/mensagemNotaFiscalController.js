app.controller('mensagemNotaFiscalController', function ($scope, $http) {

    $scope.editarMensagemNotaFiscal = function (Id) {
        $("#formulario").modal();
        let url = "/MensagemNotaFiscal/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
        });
    };
});