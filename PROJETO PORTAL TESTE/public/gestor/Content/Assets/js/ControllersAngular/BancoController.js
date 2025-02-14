app.controller('BancoController', function ($scope, $http) {
    let url = "/ajax/BuscarListaBanco";
    $http.get(url).success(function (response) {
        $scope.ListaDeBancos = response;
    });
});