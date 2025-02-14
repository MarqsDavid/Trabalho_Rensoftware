app.controller('cidadeController', function ($scope, $http) {

    $scope.editarCidade = function (Id) {
        let url = "/ajax/BuscarListaEstado";
        $http.get(url).success(function (response) {
            $scope.listaEstado = response;
        });

        if (Id === '') {
            return;
        }

        let urlCidade = "/ajax/BuscarCidadePorId/" + Id;

        $http.get(urlCidade).success(function (response) {

            $scope.Estado = response.UF;
            $("#IDEstado").val(response.UF).trigger('change.select2');

            let urlEstado = "/ajax/BuscarListaCidade?estado=" + response.UF;

            $http.get(urlEstado).success(function (resposta) {
                $scope.listaCidade = resposta;
            });
        });
    };

    $("#IDEstado").change(function (refresh) {

        let estado = $("#IDEstado").val();
        let url = "/ajax/BuscarListaCidade?estado=" + estado;
        $http.get(url).success(function (response) {
            $scope.listaCidade = response;
        });
    });

});