app.controller('lancamentoBancoController', function ($scope, $http) {
    
    $scope.IDConta = function (ID) {
        $scope.abrirForm();
        $("#IDContaBancaria").val(ID);
    };

    $scope.listaDespesaReceita = function () {
        let url = "/Ajax/BuscarListaDespesaReceita?";
        $http.get(url).success(function (response) {
            $scope.listaDeDespesaReceita = response;
            setTimeout(function () { AtualizaTipoDespesa(); }, 200);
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
            url += "BuscarListaUtilizante?naoConsulta=100&Nome=" + pesquisa;
        } else {
            url += "BuscarListaUtilizantePorID?naoConsulta=100&ID=" + ID;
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

    $scope.listaContaBancaria = function (IDConta) {

        let url = "/Ajax/BuscarListaContaBancaria?IDConta=" + IDConta;

        $http.get(url).success(function (response) {
            $scope.listaDeContaBancaria = response;
        });

        var parametro = getParametrosQueryString();
        $scope.idConta = parametro.IDConta;
        var componente = parametro.TipoRelatorio;
        $('#' + componente).click();
    };

    $('#IDDespesaReceita').change(function () {
        AtualizaTipoDespesa();
    });

    function AtualizaTipoDespesa() {
        let valortipo = $('#IDDespesaReceita option:selected').data('tipodespesa');
        $('#tipoDespesa').val(valortipo);
    }


    $('#IDUtilizante').change(function () {
        AtualizaValorIDUtilizante();
    });

    function AtualizaValorIDUtilizante() {
        let valortipo = $('#IDUtilizante option:selected').data('tipoutilizante');
        $('#TipoUtilizante').val(valortipo);
    }
});