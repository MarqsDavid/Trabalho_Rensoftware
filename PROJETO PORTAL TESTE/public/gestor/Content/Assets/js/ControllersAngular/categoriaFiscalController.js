app.controller('categoriaFiscalController', function ($scope, $http, $filter) {

    $scope.editarCategoriaFiscal = function (Id) {

        $("#formulario").modal();
        let url = "/CategoriaFiscal/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Nome = response.Nome;
            $scope.IDRegraPis = response.IDRegraPis;
            $scope.IDRegraICMSSaida = response.IDRegraICMSSaida;
            $scope.IDRegraICMSEntrada = response.IDRegraICMSEntrada;
            $scope.IDRegraIPISaida = response.IDRegraIPISaida;
            $scope.IDRegraIPIEntrada = response.IDRegraIPIEntrada;
        });
    };

    $scope.ListarCategoriaFiscal = function () {

        let url = "/Ajax/BuscarListarCategoriaFiscal";
        $http.get(url).success(function (response) {
            $scope.ListaCategoriaFiscal = response;

        });
    };

    $scope.listaRegraIcms = function (id) {
        let url = "/Ajax/BuscarListaRegraIcms/" + id;
        $http.get(url).success(function (response) {
            if (id === "0") {
                $scope.listaDeRegraIcmsEntrada = response;
            } else {
                $scope.listaDeRegraIcmsSaida = response;
            }
        });
    };

    $scope.listaRegraIPI = function (id) {
        let url = "/Ajax/BuscarListaRegraIPI/" + id;
        $http.get(url).success(function (response) {
            if (id === "0") {
                $scope.listaDeRegraIPIEntrada = response;
            } else {
                $scope.listaDeRegraIPISaida = response;
            }
        });
    };

    $scope.listaRegraPis = function () {
        let url = "/Ajax/BuscarListaRegraPis";
        $http.get(url).success(function (response) {
            $scope.listaDeRegraPis = response;
        });
    };
});