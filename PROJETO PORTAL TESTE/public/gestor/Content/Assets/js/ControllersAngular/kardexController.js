app.controller('kardexController', function ($http, $scope) {

    $scope.listaProduto = [];
    $('body').on('keyup', '#camposPesquisaIDProduto', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaProduto(stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDProduto');

        }
    });

    $scope.buscarListaProduto = function (pesquisa = "") {
        let editar = false;
        let url = "/Ajax/BuscarListaProduto?Filtro=" + pesquisa;

        $http.get(url).success(function (response) {
            $scope.listaProduto = response;

            if (editar && response.length > 0) {
                $('#IDProduto').val(response[0].ID).trigger('change.select2');
            }
        });
    };
});