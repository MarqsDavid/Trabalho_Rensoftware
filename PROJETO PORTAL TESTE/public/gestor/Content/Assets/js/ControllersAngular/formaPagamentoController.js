app.controller('formaPagamentoController', function ($scope, $http, $filter) {

    $scope.QuantidadeParcelas = 1;
    $scope.editarFormaPagamento = function (Id) {

        $("#formulario").modal();
        let url = "/FormaPagamento/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Nome = response.Nome;
            $scope.QuantidadeParcelas = response.QuantidadeParcelas;
            $scope.IntervaloParcelas = response.IntervaloParcelas;
            $scope.Tipo = response.Tipo;
            $scope.PermitirDesconto = response.PermitirDesconto;
            console.log(response);
            if ($scope.PermitirDesconto === '1') {
                $scope.marcaCheckbox('PermitirDesconto');

            } else {
                $scope.desmarcaCheckbox('PermitirDesconto');
            }
        });
    };

    $scope.listaTipoPagamento = function () {
        let url = "/Ajax/BuscarListaTipoPagamento";
        $http.get(url).success(function (response) {
            $scope.listaDeTipoPagamento = response;
        });
    };

    $("#PermitirDesconto").change(function () {
        $scope.alteraEstadoCheckBox('PermitirDesconto');
    });

    //$('#PermitirDesconto').on('change', () => {
    //    if ($("#PermitirDesconto").is(':checked')) {
    //        $scope.PermitirDesconto = 1;
    //        console.log($scope.PermitirDesconto);
    //    } else {
    //        $scope.PermitirDesconto = 0;
    //        console.log($scope.PermitirDesconto);
    //    }
    //});

    $("#Tipo").change(function () {
        desabilitaParcela();
    });

    $('.modal').on('shown.bs.modal', function () {
        desabilitaParcela();

    });

    $('#salvar').click(function () {
        let parcelas = $("#QuantidadeParcelas");
        parcelas.prop("disabled", false);
    });

    function desabilitaParcela() {
        let tipoValor = $("#Tipo option:selected").text();
        let parcelas = $("#QuantidadeParcelas");
        let intervalo = $("#IntervaloParcelas");
        if (tipoValor === 'Dinheiro') {
            parcelas.prop("disabled", true);
            parcelas.val('1');
            intervalo.prop('readonly', true);
            intervalo.val('0');
        } else {
            parcelas.prop("disabled", false);
        }
    }

});