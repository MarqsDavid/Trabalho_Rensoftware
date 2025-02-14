app.controller('rotaCidadeController', function ($scope, $http) {

    $scope.listaEstado = function () {
        listaEstado();
    };

    function listaEstado() {

        let urlEstado = "/ajax/BuscarListaEstado";
        $http.get(urlEstado).success(function (response) {
            $scope.listaDeEstado = response;
        });
    }

    function listaCidade(UF) {

        let urlCidade = "/ajax/BuscarListaCidade?estado=" + UF;
        $http.get(urlCidade).success(function (response) {
            $scope.listaCidade = response;
        });
    }

    $("#IDEstado").change(function () {
        let estado = $("#IDEstado").val();
        listaCidade(estado);
    });

    $scope.editarRotaCidade = function (Id) {

        $("#formulario").modal();
        let urlEditarRotaCidade = "/Rota/ListarRotaCidadePorId/" + Id;
        $http.get(urlEditarRotaCidade).success(function (response) {

            $scope.ID = response.ID;
            $scope.Cidade = response.IDCidade;
            $scope.Estado = response.UF;

            listaEstado();
            listaCidade(response.UF);
        });
    };

});