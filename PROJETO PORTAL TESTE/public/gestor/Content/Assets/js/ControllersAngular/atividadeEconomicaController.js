app.controller('atividadeEconomicaController', function ($scope, $http) {

    $scope.listaAtividadeEconomica = [];
    $('body').on('keyup', '#camposPesquisaIDAtividadeEconomica', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaAtividadeEconomica('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDAtividadeEconomica');
        }
    });

    $scope.buscarListaAtividadeEconomica = function (ID, pesquisa = "") {
        let editar = false;
        let url = "/ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaAtividadeEconomica?Nome=" + pesquisa;
        } else {
            url += "BuscarListaAtividadeEconomicaPorID?ID=" + ID;
            editar = true;
        }

        $http.get(url).success(function (response) {
            $scope.listaAtividadeEconomica = response;
            if (editar && response.length > 0) {
                $('#IDAtividadeEconomica').val(response[0].ID).trigger('change.select2');
            }
        });
    };
});