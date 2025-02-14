app.controller('grupoPaginaController', function ($scope, $http) {

    $scope.editarGrupoPagina = function (Id) {
        $("#formulario").modal();
        let url = "/GrupoPagina/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.OrdemClassificacao = response.OrdemClassificacao;
            $scope.Icone = response.Icone;
        });
    };

});