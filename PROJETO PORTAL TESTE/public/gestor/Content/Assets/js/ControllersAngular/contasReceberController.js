app.controller('contasReceberController', function ($scope, $http) {

    $scope.localLancamentoPadrao;
    $scope.contaBancariaLancamento;
    $scope.baixarContaReceber = function (ID, Cliente, Valor, ContaBancariaVinculada) {
        $("#formulario").modal();
        $scope.Id = ID;
        $scope.Cliente = Cliente;
        $scope.ValorPago = Valor;
        $scope.listaLocalLancamento();

        if (ContaBancariaVinculada !== '') {
            $scope.contaBancariaLancamento = ContaBancariaVinculada;
            $scope.localLancamentoPadrao = 1;
            $scope.listaBancoCaixa(1);
        } else {
            $scope.localLancamentoPadrao = 0;
            $scope.listaBancoCaixa(0);
        }
    };

    $('#IDCaixaBanco').on('change', function () {
        let IDAberturaCaixa = $('#IDCaixaBanco option:selected').data('idabertura');
        $('#IDAberturaCaixa').val(IDAberturaCaixa);
    });


    $('#LocalLancamento').on('change', function () {
        let localLancamento = $('#LocalLancamento').val();
        $scope.listaBancoCaixa(localLancamento);
    });
    

    $scope.listaBancoCaixa = function (localLancamento) {

        let url = "/Ajax/";
        localLancamento = parseInt(localLancamento);
        if (localLancamento === 0) {
            $('#IDCaixaBanco').attr('disabled', 'disabled');
            $scope.listaDeBancoCaixa = [];
        }
        if (localLancamento === 1) {
            url += "BuscarListaContaBancaria";
            $('#IDCaixaBanco').removeAttr('disabled');
            $("#labelBancoCaixa").text("Conta");
        }
        if (localLancamento === 2) {
            url += "BuscarListaCaixa";
            $('#IDCaixaBanco').removeAttr('disabled');
            $("#labelBancoCaixa").text("Caixa");
        }

        if (localLancamento === 1 || localLancamento === 2) {
            $http.get(url).success(function (response) {

                if (localLancamento === 2 && response.length === 0 || response === null) {
                    let msg = { classe: 'warning', msg: 'Não é possível realizar lançamentos no caixa porque todos estão fechados!' };
                    mensagemPopUp(msg);
                }
                if (localLancamento === 2) {
                    $('#IDAberturaCaixa').val(response[0].IDAbertura);
                }

                $scope.listaDeBancoCaixa = response;
            });
        }
    };

    $scope.listaLocalLancamento = function () {
        let url = "/Ajax/BuscarListaLocalLancamento";
        $http.get(url).success(function (response) {
            $scope.listaDeLocalLancamento = response;
        });
    };

    $scope.listaDespesaReceita = function () {
        let url = "/Ajax/BuscarListaDespesaReceita?Tipo=C";
        $http.get(url).success(function (response) {
            $scope.listaDeDespesaReceita = response;
        });
    };

    $scope.listaFormaPagamento = function () {
        let url = "/Ajax/BuscarListaFormaPagamento";
        $http.get(url).success(function (response) {
            $scope.listaDeFormaPagamento = response;
        });
    };

    // Listar Forma Pagamento Relatório Contas Pagas Modal
    $scope.listaFormaPagamentoDiario = function () {
        let url = "/Ajax/BuscarListaFormaPagamento";
        $http.get(url).success(function (response) {
            $scope.listaDeFormaPagamentoDiario = response;
        });
    };
});