app.controller('subgrupoPaginaController', function ($scope, $http) {


    $scope.editarSubgrupoPagina = function (Id) {

        $("#formulario").modal();
        let url = "/SubgrupoPagina/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.GrupoPagina = response.IDGrupoPagina;
            $scope.OrdemClassificacao = response.OrdemClassificacao;
        });
    };

    $scope.listaGrupoPagina = function () {

        let url = "/Ajax/BuscarListaGrupoPaginas";
        $http.get(url).success(function (response) {
            $scope.listaDeGrupoPagina = response;
        });
    };
});