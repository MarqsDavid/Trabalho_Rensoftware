app.controller('paginaController', function ($scope, $http, $rootScope) {

    $scope.editarPagina = function (Id) {

        $("#formulario").modal();
        let url = "/Pagina/ListarPorId/" + Id;
        $http.get(url).success(function (response) {

            $scope.ID = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Controller = response.Controller;
            $scope.UrlCompleta = response.UrlCompleta;
            $scope.Metodo = response.Metodo;
            $scope.Icone = response.Icone;
            $scope.OrdemClassificacao = response.OrdemClassificacao;
            $scope.VisivelMenu = response.VisivelMenu;
            $scope.Protegida = response.Protegida;
            $scope.OrdemClassificacao = response.OrdemClassificacao;
            $scope.SubGrupoPagina = response.IDSubGrupoPagina;
            $scope.TargetUrl = response.TargetUrl;

            if ($scope.VisivelMenu === 1) {
                $scope.marcaCheckbox('VisivelMenu');
                $scope.TaVisivel = function () {
                    return true;
                };
            } else {
                $scope.desmarcaCheckbox('VisivelMenu');
                $scope.TaVisivel = function () {
                    return false;
                };
            }

            if ($scope.Protegida === 1) {
                $rootScope.marcaCheckbox('Protegida');
                $scope.TaProtegida = function () {
                    return true;
                };
            } else {
                $rootScope.desmarcaCheckbox('Protegida');
                $scope.TaProtegida = function () {
                    return false;
                };
            }

        });
    };

    $scope.buscarGrupoPagina = function () {

        let url = "/Ajax/ListaSubgrupoPagina";
        $http.get(url).success(function (response) {

            $scope.listaSubGrupoPagina = response;
        });
    };

    $("#VisivelMenu").change(function () {
        $rootScope.alteraEstadoCheckBox('VisivelMenu');
    });

    $("#Protegida").change(function () {
        $rootScope.alteraEstadoCheckBox('Protegida');
    });
});