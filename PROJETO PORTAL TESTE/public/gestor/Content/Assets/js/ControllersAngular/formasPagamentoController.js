app.controller('formasPagamentoController', function ($scope, $http) {
    $scope.editarFormasPagamento = function (IDPessoa) {
        $scope.IDPessoa = IDPessoa;
        $("#formulario").modal();
        let url = "/ajax/BuscarListaFormaPagamento";
        $http.get(url).success(function (response) {
            $scope.formasPagamento = response;
            let url = "/Ajax/FormasPagamento?IDPessoa=" + IDPessoa;
            $http.get(url).success(function (formaPessoaResult) {
                $scope.formasPagamentoPessoa = formaPessoaResult;
                $scope.formasPagamento.forEach((item) => {
                    formaPessoaResult.forEach((val) => {
                        if (item.ID === val.IDFormaPagamento) {
                            item.checked = true;
                        }
                    });
                });
            });
        });

        let urlDiaFixo = "/Ajax/BuscarDiaFixoVencimento?IDPessoa=" + IDPessoa;
        $http.get(urlDiaFixo).success(function (response) {
            $scope.DiaFixoVencimento = parseInt(response.DiaFixoVencimento);
        });
    };
});