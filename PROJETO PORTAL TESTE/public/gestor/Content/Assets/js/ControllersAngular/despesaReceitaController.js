app.controller('despesaReceitaController', function ($scope, $http) {

    $scope.editarDespesaReceita = function (Id) {
        let url = "/DespesaReceita/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.ID = response.ID;
            $scope.IDCentroCusto = response.IDCentroCusto;
            $scope.Nome = response.Nome;
            $scope.Tipo = response.Tipo;
            $scope.Rotatividade = response.Rotatividade;
            $scope.ParticipaDRE = response.ParticipaDRE;
            $scope.CodigoNatureza = response.CodigoNatureza;

            if ($scope.ParticipaDRE === "1") {
                $scope.marcaCheckbox('ParticipaDRE');
                $scope.ParticipaDREChecado = function () {
                    return true;
                };
            } else {
                $scope.desmarcaCheckbox('ParticipaDRE');
                $scope.ParticipaDREChecado = function () {
                    return false;
                };
            }
        });
    };

    $scope.listaCentroCusto = function () {
        let url = "/Ajax/BuscarListaCentroCusto";
        $http.get(url).success(function (response) {
            $scope.listaDeCentroCusto = response;
        });
    };

    $scope.listaCodigoNatureza = function () {
        let url = "Ajax/BuscarListaCodigoNatureza";
        $http.get(url).success(function (response) {
            $scope.listaDeCodigoNatureza = response;
        });
    };

    $("#ParticipaDRE").change(function () {
        $scope.alteraEstadoCheckBox('ParticipaDRE');
    });
});