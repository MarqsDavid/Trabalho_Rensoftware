app.controller('paisController', function ($scope, $http) {

    $scope.buscarListaPais = function () {
        let url = "/ajax/BuscarListaPais";
        $http.get(url).success(function (response) {
            $scope.listaPais = response;
        });
    };
});