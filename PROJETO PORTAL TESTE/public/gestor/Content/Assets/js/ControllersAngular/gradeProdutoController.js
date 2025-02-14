app.controller('gradeProdutoController', function ($scope, $http) {

    $scope.editarGradeProduto = function (id) {
        $("#formulario").modal();

        let url = "/GradeProduto/ListarPorId?Id=" + id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.CodigoBarra = response.CodigoBarra;
            $scope.Numero = response.Numero;
            $scope.Referencia = response.Referencia;
            $scope.IDCor = response.IDCor;
            $scope.Situacao = response.Situacao;

            if (response.Situacao === "1") {
                $scope.Situacao = true;
                $scope.marcaCheckbox('Situacao');
            } else {
                $scope.Situacao = false;
                $scope.desmarcaCheckbox('Situacao');
            }
        });
    };

    $scope.listaCores = function () {
        let url = "/Ajax/BuscarListaCores";
        $http.get(url).success(function (response) {
            $scope.listaDeCores = response;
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