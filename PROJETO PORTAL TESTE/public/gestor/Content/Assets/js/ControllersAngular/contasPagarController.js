app.controller('contasPagarController', function ($scope, $http) {

    $scope.localLancamentoPadrao;
    $scope.contaBancariaLancamento;
    $scope.baixarContaPagar = function (ID, Fornecedor, Valor, ContaBancariaVinculada) {
        $("#formulario").modal();
        $scope.Id = ID;
        $scope.Fornecedor = Fornecedor;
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
        let url = "/Ajax/BuscarListaDespesaReceita?Tipo=D";
        $http.get(url).success(function (response) {
            $scope.listaDeDespesaReceita = response;
        });
    };


    $scope.listaDespesaReceitaTodas = function () {
        let url = "/Ajax/BuscarListaDespesaReceita";
        $http.get(url).success(function (response) {
            $scope.listaDeDespesaReceitaTodas = response;
        });
    };

    $scope.listaLancamento = function () {
        let url = "/Ajax/BuscarListaLancamento";
        $http.get(url).success(function (response) {
            $scope.listaDeLancamento = response;
        });
    };


    $scope.listaFormaPagamento = function () {
        let url = "/Ajax/BuscarListaFormaPagamento";
        $http.get(url).success(function (response) {
            $scope.listaDeFormaPagamento = response;
        });
    };


    $scope.listaUtilizante = [];
    $('body').on('keyup', '#camposPesquisaIDUtilizante', function (e) {

        let elemento = $(this);
        if (e.which === 13) {
            var stringPesquisa = elemento.val();
            $scope.buscarListaUtilizante('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDUtilizante');
        }
    });


    $scope.buscarListaUtilizante = function (ID, pesquisa = "") {
        let editar = false;
        let url = "/Ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaUtilizante?naoConsulta=0&Nome=" + pesquisa;
        } else {
            url += "BuscarListaUtilizantePorID?naoConsulta=0&ID=" + ID;
            editar = true;
        }

        $http.get(url).success(function (response) {
            $scope.listaUtilizante = response;

            let itensGrupoTipoUtilizante = getValorColunaArray($scope.listaUtilizante, 'TipoUtilizante');
            $scope.grupoTipoUtilizante = removerItensDuplicadosArray(itensGrupoTipoUtilizante);

            $.each($scope.grupoTipoUtilizante, function (chaveGrupo, valorGrupo) {

                let numeroTipoGrupo = valorGrupo;
                let DescricaoGrupo;
                if (valorGrupo === 0) {
                    DescricaoGrupo = "Cliente";
                }
                if (valorGrupo === 1) {
                    DescricaoGrupo = "Fornecedor";
                }
                if (valorGrupo === 2) {
                    DescricaoGrupo = "Loja";
                }
                if (valorGrupo === 3) {
                    DescricaoGrupo = "Patrimônio";
                }
                if (valorGrupo === 4) {
                    DescricaoGrupo = "Funcionário";
                }

                $.each($scope.listaUtilizante, function (chaveUtilizante, valorUtilizante) {

                    if (valorUtilizante.TipoUtilizante === numeroTipoGrupo) {
                        let registros = { "Grupo": DescricaoGrupo, "Dados": valorUtilizante };
                        $scope.grupoTipoUtilizante[chaveGrupo] = registros;
                    }
                });

            });

            if (editar && response.length > 0) {
                $('#IDUtilizante').val(response[0].ID).trigger('change.select2');
            }
        });
    };


    //define o tipo de utilizante para o input hidden
    $('#IDUtilizante').on('change', function () {

        let tipoUtilizante = $('#IDUtilizante option:selected').data('tipoutilizante');
        $('#TipoUtilizante').val(tipoUtilizante);
    });
});