app.controller('regraIPIController', function ($scope, $http, $filter) {

    $scope.editarRegraIPI = function (Id) {
        $("#formulario").modal();
        let url = "/RegraIPI/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Tipo = response.Tipo;
            $scope.IPI = response.IDCstIPI;
            $scope.IDEnquadramento = response.IDEnquadramento;
            $scope.Observacao = response.Observacao;
            $scope.DetalheRegraIPIID = response.DetalheRegraIPIID;
            $scope.PercentualIpi = response.PercentualIpi;
            $scope.listaCstIPI(response.Tipo);
            $scope.atribuirMascara();

        });
    };

    $('input[name=tipo]').change(function () {
        let valorRadioButtons = $("input[name='tipo']");
        let valorRadio = valorRadioButtons.filter(':checked');
        $scope.listaCstIPI(valorRadio.val()); 
    });

    $scope.listaCstIPI = function (tipo) {

        let url = "/Ajax/BuscarListaCstIPI?tipo="+tipo;
        $http.get(url).success(function (response) {
            $scope.listaDeCstIPI = response;
        });
    };

    $scope.atribuirMascara = function () {
        setarMascaraDecimalText();
        loadMasks();
    };
});