app.controller('funcionarioController', function ($scope, $http) {
    $scope.RestrigirHorarioAcesso = false;
    $scope.HabilitarAcessoSistema = false;

    var acessoSistema = $("#HabilitarAcessoSistema").is(":checked");
    if (acessoSistema) {
        $scope.marcaCheckbox('HabilitarAcessoSistema');
        $scope.HabilitarAcessoSistema = true;
    } else {
        $scope.desmarcaCheckbox('HabilitarAcessoSistema');
        $scope.HabilitarAcessoSistema = false;
    }

    var restringirHorario = $("#RestrigirHorarioAcesso").is(":checked");
    if (restringirHorario) {
        $scope.marcaCheckbox('RestrigirHorarioAcesso');
        $scope.RestrigirHorarioAcesso = true;
    } else {
        $scope.desmarcaCheckbox('RestrigirHorarioAcesso');
        $scope.RestrigirHorarioAcesso = false;
    }


    $scope.buscarCargo = function () {

        let url = "/Ajax/BuscarListaCargo";
        $http.get(url).success(function (response) {

            $scope.listaCargo = response;
        });
    };

    $scope.getDadosClientes = function () {
        let urlEstado = "/ajax/BuscarListaEstado";
        $http.get(urlEstado).success(function (response) {
            $scope.listaEstado = response;
        });

        let cpf = $('#CPF').val();
        let cpfFormatado = cpf.replace(/[^0-9]/g, '');
        let url = "/ajax/BuscarDadosPessoaPorCnpjCpf?cnpjcpf=" + cpfFormatado;
        $http.get(url).success(function (response) {
            $('#Nome').val(response[0].NOME);
            $('#Salario').val(response[0].SALARIO);
            $('#DataNascimento').val(response[0].DATA_NASC);
            $('#RG').val(response[0].INS_RG);
            $('#Logradouro').val(response[0].ENDERECO);
            $('#Numero').val(response[0].Numero);
            $('#Estado').val(response[0].Estado);
            $('#CEP').val(response[0].CEP);
            $('#Telefone').val(response[0].CELULAR);


            $("#IDEstado").val(response[0].ESTADO).trigger('change.select2');
            let urlCidade = "/ajax/BuscarListaCidade?estado=" + response[0].ESTADO;
            $http.get(urlCidade).success(function (resposta) {
                $scope.listaCidade = resposta;
            });
        });
    };
});