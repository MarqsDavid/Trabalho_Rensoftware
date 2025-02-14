app.controller('profissaoController', function ($scope, $http) {

    $scope.listaProfissao = [];
    $('body').on('keyup', '#camposPesquisaIDProfissao', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaProfissao('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDProfissao');
        }
    });


    $scope.buscarListaProfissao = function (ID, pesquisa = "") {

        let url = "/ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaProfissao?Nome=" + pesquisa;
        } else {
            url += "BuscarListaProfissaoPorID?ID=" + ID;
        }

        $http.get(url).success(function (response) {
            $scope.listaProfissao = response;
        });
    };
});