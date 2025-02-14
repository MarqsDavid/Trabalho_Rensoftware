app.controller('DetalheRegraIcmsController', function ($scope, $http) {
    $scope.buscarMensagemNotaFiscal = function () {
        let url = "/ajax/BuscarListaMensagemNotaFiscal";
        $http.get(url).success(function (response) {
            $scope.listaDeMensagens = response;
        });
    };

    $scope.buscarCstIcms = function () {
        let url = "/ajax/BuscarListaCstIcms";
        $http.get(url).success(function (response) {
            $scope.listaDeCstIcms = response;
        });
    };

    $scope.buscarCFOP = function (modelo,tipo) {
        let url = "/ajax/BuscarListaCFOP?modelo=" + modelo +'&tipo='+tipo;
        $http.get(url).success(function (response) {
            $scope.listaCFOP = response;
        });
    };

    $scope.buscarEstados = function () {
        let url = "/ajax/BuscarListaEstado";
        $http.get(url).success(function (response) {
            $scope.listaEstado = response;
        });
    };

    $scope.buscarModalidadeBcICMS = function () {
        let url = "/ajax/BuscarListaModalidadeBcICMS";
        $http.get(url).success(function (response) {
            $scope.listaDeModalidadeBcICMS = response;
        });
    };

    $scope.buscarModalidadeBcICMSST = function () {
        let url = "/ajax/BuscarListaModalidadeBcICMSST";
        $http.get(url).success(function (response) {
            $scope.listaDeModalidadeBcICMSST = response;
        });
    };

    $scope.obterDetalheRegraICMS = function (idRegra, modelo) {

        $('#UF').change(function () {

            let urldetalhe = "/RegraIcms/ListaJsonDetalhes?Modelo=" + modelo + "&IDRegraIcms=" + idRegra + "&UF=" + $('#UF').val();
            $http.get(urldetalhe).success(function (response) {

                $scope.listaDetalhes = response;

            });
        });
    };

    function ativaInativaCampos(numeroCst) {

        let cstIcms = numeroCst;

        let url = "/Regraicms/CombinacaoCamposFiguraFiscalPorCst/" + cstIcms;
        $('.visibilidadeVariavel').attr('disabled', 'disabled');
        $('.visibilidadeVariavel + .ios-ui-select').addClass('disabled');

        $scope.NumeroCst = cstIcms;

        $http.get(url).success(function (response) {

            $.each(response, function (chave, valor) {

                $('#' + valor + '').removeAttr('disabled');
                $('#' + valor + ' + .ios-ui-select').removeClass('disabled');
            });
        });

    }

    //ativa ou inativa campos dependendo do CST selecionado
    $('#IDCstIcms').on('change', function () {

        let cstIcms = $('#IDCstIcms option:selected').data('cst');
        $('#NumeroCst').val(cstIcms);

        ativaInativaCampos(cstIcms);
    });

    $scope.alteraStatusCampos = function (numeroCst) {

        ativaInativaCampos(numeroCst);
    };

    // $scope.ativaInativaCampos = function () {

    //let cstIcms = $('#IDCstIcms option:selected').data('cst');
    // let url = "/Regraicms/CombinacaoCamposFiguraFiscalPorCst/" + cstIcms;

    // $http.get(url).success(function (response) {

    //     console.log(response);
    //});
    // }

});