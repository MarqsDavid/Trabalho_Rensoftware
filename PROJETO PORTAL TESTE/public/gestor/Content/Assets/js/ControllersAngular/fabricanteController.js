app.controller('fabricanteController', function ($scope, $http) {
    let url = "/ajax/BuscarListaIndicadorIE";
    $http.get(url).success(function (response) {
        $scope.ListaDeIndicadorIE = response;
    });
});