app.controller('vendasController', function ($scope, $http, $rootScope, $filter, helpers) {

    $scope.modelo = "adicionados";

    let IDVenda = $('#ID').val();

    $scope.mudarLista = function () {
        if ($('#Pesquisa').val().length >= 3) {
            if ($scope.modelo === 'filtro')
                $scope.modelo = 'adicionados';
            else
                $scope.modelo = 'filtro';
        } else {
            $('#Pesquisa').focus();
        }
    };

    $scope.produtosFiltrados = [];
    $scope.produtosAdicionados = [];

    $scope.TotalBruto = "0,00";
    $scope.TotalDesconto = 0;
    $scope.TotalAcrescimo = 0;
    $scope.TotalLiquido = 0;

    function carregarLista() {
        if (IDVenda !== '') {
            $scope.IDVenda = IDVenda;
            let url = "/Ajax/ItensVenda?IDVenda=" + IDVenda;
            $http.get(url).success(function (response) {
                $.each(response, function (index, value) {
                    response[index].Quantidade = formataValorInteiro(value.Quantidade);
                    response[index].ValorUnitario = formataValorDecimal(value.ValorUnitario);
                    response[index].ValorDesconto = formataValorDecimal(value.ValorDesconto);
                    response[index].ValorAcrescimo = formataValorDecimal(value.ValorAcrescimo);
                    response[index].ValorTotal = formataValorDecimal(value.ValorTotal);
                });
                $scope.produtosAdicionados = response;
                $scope.modelo = 'adicionados';
                $('#Pesquisa').val('');
                buscarValoresFinais();
            });
        }
    }

    carregarLista();

    function buscarValoresFinais() {
        let urlTotais = "/Ajax/BuscarTotaisVenda?IDVenda=" + IDVenda;
        $http.get(urlTotais).success(function (response) {
            $scope.TotalBruto = formataValorDecimal(response.totalProdutos) !== "" ? formataValorDecimal(response.totalProdutos) : "0,00";
            $scope.TotalDesconto = formataValorDecimal(response.desconto) !== "" ? formataValorDecimal(response.desconto) : "0,00";
            $scope.TotalAcrescimo = formataValorDecimal(response.acrescimo) !== "" ? formataValorDecimal(response.acrescimo) : "0,00";
            $scope.TotalLiquido = formataValorDecimal(response.totalLiquido) !== "" ? formataValorDecimal(response.totalLiquido) : "0,00";

            $("#lblTotalBruto").html($scope.TotalBruto);
            $("#lblTotalDesconto").html($scope.TotalDesconto);
            $("#lblTotalAcrescimo").html($scope.TotalAcrescimo);
            $("#lblTotalLiquido").html($scope.TotalLiquido);
        });
    }

    $scope.pesquisar = function () {
        let pesquisa = $('#Pesquisa').val();
        if (pesquisa.length >= 3) {
            $scope.modelo = 'filtro';
            let url = "/Ajax/ListarProdutos?filtro=" + pesquisa;
            $http.get(url).success(function (response) {
                $.each(response, function (index, value) {
                    response[index].PrecoVenda1 = formataValorDecimal(value.PrecoVenda1);
                    response[index].EstoqueLoja = formataValorDecimal(value.EstoqueLoja);
                });
                $scope.produtosFiltrados = response;
            });
        } else {
            $scope.modelo = 'adicionados';
        }
    };

    $('.mainTable').on('click', '.cancelar', function () {
        $(".produtoCollapso").remove();
    });

    let IDProduto, IDItem, tipo;
    $scope.IDTipoProduto = 0;

    $('.calcularvalor').on('keyup', function () {
        let resultado = calcularTotal($scope.Quantidade, $scope.ValorUnitario, $scope.ValorDesconto);
        $('#ValorTotal').val(resultado);
    });

    $scope.selecionarAtributoTipoProduto = function ($event, typeItem) {
        $rootScope.selectRow($event, typeItem);
        let element = angular.element($event.currentTarget);
        let tipoProduto = element.data("tipo");
        $scope.IDTipoProduto = element.children().eq(0).find(':' + typeItem).attr('value');
        if (tipoProduto === "multiplaunidade") {
            $scope.ValorUnitario = element.find('td.preco').html();
            $(".calcularvalor").trigger('keyup');
        }
    };

    $scope.abrirModal = function ($event) {
        $scope.IDTipoProduto = undefined;
        $('#adicionarProduto').modal();
        let element = angular.element($event.currentTarget);
        let key = element.attr('data-componente');
        let IDMultiplaUnidade = $("#IDMultiplaUnidade" + key).attr('data-IDMultiplaUnidade');
        let IDGradeLoteProduto = $("#IDGradeLoteProduto" + key).attr('data-IDGradeLoteProduto');
        if (IDMultiplaUnidade !== '') {
            $scope.IDTipoProduto = IDMultiplaUnidade;
        } else if (IDGradeLoteProduto !== '') {
            $scope.IDTipoProduto = IDGradeLoteProduto;
        }
        tipo = element.attr('data-tipo');
        IDItem = $("#IDItem" + key).attr('data-IDItem');
        IDProduto = $("#IDProduto" + key).attr('data-IDProduto');
        $scope.Descricao = $("#Descricao" + key).attr('data-Descricao');
        $scope.TipoProduto = $("#TipoProduto" + key).attr('data-TipoProduto');
        $scope.Quantidade = $("#Quantidade" + key).attr('data-Quantidade') ? parseInt($("#Quantidade" + key).attr('data-Quantidade')) : 1;
        $scope.ValorUnitario = $("#ValorUnitario" + key).attr('data-ValorUnitario') ? $("#ValorUnitario" + key).attr('data-ValorUnitario') : "0,00";
        $scope.ValorDesconto = $("#ValorDesconto" + key).attr('data-ValorDesconto') ? $("#ValorDesconto" + key).attr('data-ValorDesconto') : "0,00";

        $scope.ValorTotal = $("#ValorTotal" + key).attr('data-ValorTotal') ? $("#ValorTotal" + key).attr('data-ValorTotal') : $scope.ValorUnitario;

        if ($scope.TipoProduto === '1') {
            let url = "/ajax/ListaMultiplaUnidadePorProduto/" + IDProduto;
            $http.get(url).success(function (response) {
                if ($scope.IDTipoProduto === undefined) {
                    $scope.IDTipoProduto = response[0].ID;
                    $scope.ValorUnitario = formataValorDecimal(response[0].PrecoVenda);
                    $scope.ValorTotal = $scope.ValorUnitario;
                }
                $.each(response, function (index, value) {
                    response[index].PrecoVenda = formataValorDecimal(value.PrecoVenda);
                });
                $scope.listaAtributosTipoProduto = response;
            });
        } else if ($scope.TipoProduto === '2') {
            let url = "/ajax/ListaLotePorProduto/" + IDProduto;
            $http.get(url).success(function (response) {
                if ($scope.IDTipoProduto === undefined) {
                    $scope.IDTipoProduto = response[0].ID;
                }
                console.log(response);
                $.each(response, function (index, value) {
                    response[index].Fabricacao = value.Fabricacao.substring(0, 10);
                    response[index].Validade = value.Validade.substring(0, 10);
                });
                $scope.listaAtributosTipoProduto = response;
            });
        } else if ($scope.TipoProduto === '3') {
            let url = "/ajax/ListaGradePorProduto/" + IDProduto;
            $http.get(url).success(function (response) {
                if ($scope.IDTipoProduto === undefined) {
                    $scope.IDTipoProduto = response[0].ID;
                }
                $scope.listaAtributosTipoProduto = response;
            });
        }
    };

    $scope.abrirModalDescontoAcrescimo = function ($event) {
        let element = angular.element($event.currentTarget);
        let tipo = element.data("tipo");
        $('#modalDescontoAcrescimo').modal();
        $("#tipo").val(tipo);
        if (tipo === "desconto") {
            $("#valorDescontoAcrescimo").val($scope.TotalDesconto);
            $("#labelModal").html("Desconto");
        } else if (tipo === "acrescimo") {
            $("#valorDescontoAcrescimo").val($scope.TotalAcrescimo);
            $("#labelModal").html("Acréscimo");
        }
    };

    $('.salvarDescontoAcrescimo').on('click', function () {
        let url = "/Vendas/AdicionarDescontoAcrescimo";
        let tipo = $("#tipo").val();
        let valor = $("#valorDescontoAcrescimo").val();
        let formato = "";
        if ($("#formato").is(":checked")) {
            formato = "porcentagem";
        } else {
            formato = "valor";
        }
        let data = { IDVenda: IDVenda, Tipo: tipo, Valor: valor, Formato: formato };
        $.post({
            url: url,
            data: data,
            complete: () => {
                $('#modalDescontoAcrescimo').modal('hide');
                carregarLista();
            }
        });
    });

    $('.salvar-item').on('click', function () {
        salvarItem(IDVenda, IDProduto, $scope.TipoProduto, $scope.IDTipoProduto, IDItem, $scope.Quantidade, $scope.ValorDesconto, tipo);
    });

    function salvarItem(IDVenda, IDProduto, TipoProduto, IDTipoProduto, IDItem, Quantidade, Desconto, Tipo) {
        let url = "/Vendas/SalvarItemVenda";
        let data = { IDVenda: IDVenda, IDProduto: IDProduto, TipoProduto: TipoProduto, IDTipoProduto: IDTipoProduto, IDItem: IDItem, Quantidade: Quantidade, Desconto: Desconto, Tipo: Tipo };
        $.post({
            url: url,
            data: data,
            complete: () => {
                $('#adicionarProduto').modal('hide');
                carregarLista();
            }
        });
    }

    $scope.removerProduto = ($event) => {
        event.stopImmediatePropagation();
        let resultConfirm = confirm("Deseja realmente remover este produto?");
        if (!resultConfirm) {
            return;
        }
        let element = angular.element($event.currentTarget);
        let IDItem = element.attr('data-Item');
        let Tipo = element.attr('data-tipo');
        let data = { IDVenda: IDVenda, IDItem: IDItem, Tipo: Tipo };
        $.post({
            url: '/Vendas/RemoverItemVenda',
            data: data,
            complete: () => {
                carregarLista();
            }
        });
    };

    function calcularTotal(_quantidade, _valorUnitario, _valorDesconto) {
        let quantidade = _quantidade.replace(',', '.');
        let valorUnitario = _valorUnitario.replace('.', '').replace(',', '.');
        let valorDesconto = _valorDesconto.replace('.', '').replace(',', '.');

        let valorBruto = quantidade * valorUnitario;
        let valorLiquido = parseFloat(valorBruto) - valorDesconto;

        let total = valorLiquido < 0 ? 0 : valorLiquido;

        $("#Quantidade").val(quantidade.replace('.', ','));

        return helpers.formatarMoeda(total);
    }
});