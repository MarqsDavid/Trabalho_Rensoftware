app.controller('regraIcmsController', function ($scope, $http, $filter) {
    $scope.Tipo = 0;
 
    $scope.editarRegraIcms = function (Id) {

        $("#formulario").modal();
        $('.cst').addClass('ng-hide');
        $('.tipo').addClass('ng-hide');
        let url = "/RegraIcms/ListarPorId/" + Id;
        $http.get(url).success(function (response) {
            $scope.Id = response.ID;
            $scope.Descricao = response.Descricao;
            $scope.Tipo = response.Tipo;
            $scope.Icms = response.IDCstIcms;
            $scope.Observacao = response.Observacao;
        });
    };

    $("#formulario").on('hidden.bs.modal', function () {
        $('.cst').removeClass('ng-hide');
        $('.tipo').removeClass('ng-hide');
    });
  
    $scope.listaCstIcms = function () {
        let url = "/Ajax/BuscarListaCstIcms";
        $http.get(url).success(function (response) {
            $scope.listaDeCstIcms = response;
        });
    };

});