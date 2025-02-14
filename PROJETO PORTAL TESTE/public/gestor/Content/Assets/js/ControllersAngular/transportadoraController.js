app.controller('transportadoraController', function ($scope, $http) {

    $scope.GetCep = async function ($event) {
        let cep = $("#CEP").val();
        let response = await GetCepInfo(cep);
        $("#Logradouro").val(response.logradouro);
        $("#IDEstado").val(response.uf).trigger('change');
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
            $('#Estado').val(response[0].ESTADO);
            $('#Contato').val(response[0].CONTATO);
            $('#InscricaoMunicipal').val(response[0].INSC_MUNICIPAL);
            $('#Telefone').val(response[0].FONE);
            $('#Email').val(response[0].EMAIL);
            $('#Fax').val(response[0].FAX);
            $('#CEP').val(response[0].CEP);
            $('#Logradouro').val(response[0].ENDERECO);
            $('#Numero').val(response[0].NUMERO_END);

            if (response[0].JF === "J") {
                $('#InscricaoEstadual').val(response[0].INS_RG);
                $('#Razao').val(response[0].RAZAO);
                $('#RG').val('');
            } else {
                $('#InscricaoEstadual').val('');
                $('#Razao').val('');
                $('#RG').val(response[0].INS_RG);

            }
            $("#IDEstado").val(response[0].ESTADO).trigger('change.select2');
            let urlCidade = "/ajax/BuscarListaCidade?estado=" + response[0].ESTADO;
            $http.get(urlCidade).success(function (resposta) {
                $scope.listaCidade = resposta;
            });
        });
    };
});