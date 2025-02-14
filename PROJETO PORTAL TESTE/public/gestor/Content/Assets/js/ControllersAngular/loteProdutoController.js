app.controller('loteProdutoController', function ($http, $scope) {

    $scope.editarLoteProduto = function (id) {
        $("#formulario").modal();

        let url = "/LoteProduto/ListarPorId?Id=" + id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Lote = response.Lote;
            $scope.Validade = response.Validade;
            $scope.Fabricacao = response.Fabricacao;
            $scope.IDFabricante = response.IDFabricante;

            if (response.Situacao === "1") {
                $scope.Situacao = true;
                $scope.marcaCheckbox('Situacao');
            } else {
                $scope.Situacao = false;
                $scope.desmarcaCheckbox('Situacao');
            }
        });
    };

    $scope.listaMarca = function () {
        let url = "/Ajax/BuscarListaMarca";
        $http.get(url).success(function (response) {
            $scope.listaDeMarca = response;
        });
    };

    $scope.atribuirMascara = function () {
        setarMascaraDecimalText();
        loadMasks();
    };

    $("#btnNovoCadastro").click(function () {
        $scope.Situacao = true;
        $scope.marcaCheckbox('Situacao');
    });
});