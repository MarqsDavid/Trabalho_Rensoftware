app.controller('caixaController', function ($scope, $http) {
    $scope.editarCaixa = function (Id) {
        $("#formulario").modal();
        let url = "/Caixa/ListarPorId/" + Id;
        $http.get(url).success(function (response) {

            $scope.ID = response.ID;
            $scope.Nome = response.Nome;
            $scope.Numero = response.Numero;
        });
    };

    $scope.abrirCaixa = function (Id, Nome) {
        $("#formularioAbrirCaixa").modal();
        $('.mostrarTotal').hide();
        $('.lblDataTitulo').html('Abertura');
        $('.lblTitulo').html('Abrir');
        $('.nomeAcao').attr('Action', '/Caixa/AbrirCaixa');

        $scope.IDCaixa = Id;
        $scope.Nome = Nome;
    };

    $scope.fecharCaixa = function (Id) {

        let url = "/Caixa/ListarCaixaAbertoPorId/" + Id;
        $("#formularioAbrirCaixa").modal();
        $('.mostrarTotal').show();
        $('.lblDataTitulo').html('Fechamento');
        $('.lblTitulo').html('Fechar');
        $('.nomeAcao').attr('Action', '/Caixa/FecharCaixa');

        $http.get(url).success(function (response) {

            $scope.IDCaixa = response.ID;
            $scope.Nome = response.Nome;
            $scope.Total = response.Total;
        });


    };
});