app.controller('formaPagamentoVendaController', function ($scope, $http, helpers) {

    let IDVenda = $('#ID').val();

    $scope.listaFormaPagamento = function () {
        let url = "/Ajax/BuscarListaFormaPagamento";
        $http.get(url).success(function (response) {
            $scope.listaDeFormasPagamento = response;
            let formasPagamentoDinheiro = response.filter((item, index) => { return item.Tipo === 'Dinheiro'; });
            $scope.FormaPagamento = formasPagamentoDinheiro[0].ID;
            $scope.formaPagamentoPadrao = formasPagamentoDinheiro[0];
        });
    };
    
    $scope.$watch('FormaPagamento', function () {
        $scope.listaQuantidadeParcela($scope.FormaPagamento);
    });

    $scope.listaQuantidadeParcela = function (IdFormaPagamento) {
        if (IdFormaPagamento !== undefined) {
            let quantidade = [];
            let formaPagamento = $scope.listaDeFormasPagamento.filter((item, index) => {
                return item.ID === IdFormaPagamento;
            });
            for (let i = 1; i <= formaPagamento[0].QuantidadeParcelas; i++) {
                quantidade.push(i);
            }
            $scope.numeroDeParcelas = quantidade;
        }
    };

    $scope.pagamentoAdicionados = [];

    function carregarParcelas() {
        if (IDVenda !== '') {
            $scope.IDVenda = IDVenda;
            let url = "/Ajax/ParcelasVenda?IDVenda=" + IDVenda;
            $http.get(url).success(function (response) {
                $.each(response, function (index, item) {            
                    response[index].Valor = formataValorDecimal(item.Valor);
                    response[index].Vencimento = item.Vencimento.substring(0, 10);
                });
                $scope.pagamentoAdicionados = response;
                console.log(response);

                let valorPago = response.length > 0 ? formataValorDecimal(response[0].ValorPagoParcelas) : "0,00";
                let valorRestante = response.length > 0 ? formataValorDecimal(response[0].ValorRestante) : $("#lblTotalLiquido").html();
                $("#lblValorPago").html(valorPago);
                $("#Valor").val(valorRestante);
                $("#lblValorRestante").html(valorRestante);
            });
        }
    }

    $scope.$watch('TotalLiquido', function () {
       carregarParcelas();
    });

    carregarParcelas();

    let IDParcela, IDFormaPagamento;

    $scope.abrirModalParcela = function ($event) {
        $('#adicionarParcela').modal();
        let element = angular.element($event.currentTarget);
        let key = element.attr('data-componente');

        tipo = element.attr('data-tipo');

        $scope.FormaPagamentoSelecionada = $("#FormaPagamento" + key).attr('data-descricao');

        IDParcela = $("#IDParcela" + key).attr('data-IDParcela');
        IDFormaPagamento = $("#IDFormaPagamento" + key).attr('data-IDFormaPagamento');
        $scope.ValorParcela = $("#Valor" + key).attr('data-valor') ? $("#Valor" + key).attr('data-valor') : '0,00';
        let vencimento = "";
        if ($("#Vencimento" + key).attr('data-vencimento').length > 10) {
            vencimento = $("#Vencimento" + key).attr('data-vencimento').substring(0, 10);
        } else {
            vencimento = $("#Vencimento" + key).attr('data-vencimento');
        }
        $scope.VencimentoParcela = vencimento;
        loadMasks();
    };
    
    $scope.editarParcela = function () {
        let data = { IDVenda: IDVenda, IDParcela: IDParcela, FormaPagamento: IDFormaPagamento, Valor: $scope.ValorParcela, Vencimento: $scope.VencimentoParcela, Tipo: "editar" };
        let url = "/Vendas/SalvarParcelaVenda";
        $.post({
            url: url,
            data: data,
            complete: () => {
                $('#adicionarParcela').modal('hide');
                carregarParcelas();
            }
        });
    };

    $scope.salvarParcela = function () {
        let FormaPagamento = $scope.FormaPagamento;
        let IDCliente = $("#IDCliente").val();
        let Valor = $("#Valor").val();
        let QuantidadeDeParcelas = $("#QuantidadeParcelas").val();
        let data = { IDVenda: IDVenda, IDCliente: IDCliente, IDParcela: "", FormaPagamento: FormaPagamento, Valor: Valor, QuantidadeDeParcelas: QuantidadeDeParcelas };
        let url = "/Vendas/SalvarParcelaVenda";
        $.post({
            url: url,
            data: data,
            complete: () => {
                carregarParcelas();
            }
        });
    };

    $scope.removerParcela = ($event) => {
        event.stopImmediatePropagation();
        let resultConfirm = confirm("Deseja realmente remover esta parcela?");
        if (!resultConfirm) {
            return;
        }

        let element = angular.element($event.currentTarget);
        let key = element.attr('data-componente');
        let IDParcela = $("#IDParcela" + key).attr('data-IDParcela');
        let data = { IDVenda: IDVenda, IDParcela: IDParcela };
        $.post({
            url: '/Vendas/RemoverParcelaVenda',
            data: data,
            complete: () => {
                setTimeout(carregarParcelas(), 1000);
            }
        });
    };
});