app.controller('pessoaController', function ($scope, $http) {

    let IDPessoa = $('#ID').val();

    $scope.enderecos = [{}];

    $scope.formasPagamento = [{}];

    $scope.contatos = [];

    $scope.GetCep = async function ($event) {
        let element = angular.element($event.currentTarget);
        let key = element.data('key');
        let cep = $("#CEP" + key).val();
        let response = await GetCepInfo(cep);
        $("#Logradouro" + key).val(response.logradouro);
        $("#estado" + key).val(response.uf).trigger('change');
        carregarSelect2();
    };

    if (IDPessoa !== '') {
        let url = "/Ajax/Contatos?IDPessoa=" + IDPessoa;
        $http.get(url).success(function (response) {
            $scope.contatos = response;
        });
    }

    if (IDPessoa !== '') {
        let url = "/Ajax/Enderecos?IDPessoa=" + IDPessoa;
        $http.get(url).success(function (response) {
            $scope.enderecos = response;
        });
    }

    $scope.addContato = function () {
        $scope.contatos.push({});
    };

    let elementoExcluirContato = 0;
    let listaTipoContatoDoBloco = [];
    $scope.removeContatoAtual = function ($event, id = null) {
        if (id !== null) {
            let resultConfirm = confirm("Deseja realmente remover este contato?");
            if (!resultConfirm) {
                return;
            }
        }
        let element = angular.element($event.currentTarget);
        elementoExcluir = element.attr('data-componente');
        $scope.contatos.splice(elementoExcluir, 1);
        listaTipoContatoDoBloco.splice(elementoExcluir, 1);
        if (id !== '') {
            $("#contatosExcluidos").append("<input type='hidden' name='contatosExcluidos[" + elementoExcluirContato + "]' value='" + id + "' />");
            elementoExcluirContato++;
        }
    };

    $scope.addEndereco = function () {
        $scope.enderecos.push({});
    };

    let listaCidadeDoBloco = [];
    let listaTipoEnderecoDoBloco = [];
    let listaEstadoBloco = [];
    let elementoExcluirEndereco = 0;
    $scope.removeEnderecoAtual = function ($event, id = null) {
        if (id !== null) {
            let resultConfirm = confirm("Deseja realmente remover este contato?");
            if (!resultConfirm) {
                return;
            }
        }
        let element = angular.element($event.currentTarget);
        elementoExcluir = element.attr('data-componente');
        $scope.enderecos.splice(elementoExcluir, 1);
        listaCidadeDoBloco.splice(elementoExcluir, 1);
        listaTipoEnderecoDoBloco.splice(elementoExcluir, 1);
        listaEstadoBloco.splice(elementoExcluir, 1);
        if (id !== '') {
            $("#enderecosExcluidos").append("<input type='hidden' name='enderecosExcluidos[" + elementoExcluirEndereco + "]' value='" + id + "' />");
            elementoExcluirEndereco++;
        }
    };

    $scope.listaEstado = function () {
        let urlEstado = "/ajax/BuscarListaEstado";
        $http.get(urlEstado).success(function (response) {
            $scope.listaEstado = response;
        });
    };

    $scope.listarTipoContato = function (key) {
        let url = "/ajax/BuscarListaTipoContato";
        $http.get(url).success(function (response) {
            listaTipoContatoDoBloco[key] = response;
            listaTipoEnderecoDoBloco[key] = response;
            $scope['listaTipoContato'] = listaTipoContatoDoBloco;
            $scope['listaTipoEndereco'] = listaTipoEnderecoDoBloco;
        });
    };

    $scope.editarCidade = function (Id, key) {
        if (Id === '') {
            return;
        }
        let urlCidade = "/ajax/BuscarCidadePorId/" + Id;
        $http.get(urlCidade).success(function (response) {
            listaEstadoBloco[key] = response.UF;
            $scope['estado'] = listaEstadoBloco;
            let urlEstado = "/ajax/BuscarListaCidade?estado=" + response.UF;
            $http.get(urlEstado).success(function (response) {
                listaCidadeDoBloco[key] = response;
                $scope['listaCidade'] = listaCidadeDoBloco;
            });
        });
    };

    $(".enderecoContainer").on('change', '.estado', function () {
        let estado = $(this).val();
        let itemBloco = $(this).attr('data-estadoitem');
        let url = "/ajax/BuscarListaCidade?estado=" + estado;
        $http.get(url).success(function (response) {
            listaCidadeDoBloco[itemBloco] = response;
            $scope['listaCidade'] = listaCidadeDoBloco;
        });
    });

    $scope.getDadosClientes = function () {
        let cpf = $('#CPF').val();
        let cpfFormatado = cpf.replace(/[^0-9]/g, '');
        let url = "/ajax/BuscarDadosPessoaPorCnpjCpf?cnpjcpf=" + cpfFormatado;
        $http.get(url).success(function (response) {
            $('#Nome').val(response[0].NOME);
            $("#InscricaoMunicipal").val(response[0].INSC_MUNICIPAL);

            if (response[0].JF === "J") {
                $("#InscricaoEstadual").val(response[0].INS_RG);
                $("#Razao").val(response[0].RAZAO);

                $("#Renda").val('');
                $("#LocalTrabalho").val('');
                $("#RG").val('');
                $("#NomePai").val('');
                $("#NomeMae").val('');
                $("#DataNascimento").val('');


                $scope.contatos[0] = { Email: response[0].EMAIL, Telefone: response[0].FONE };
            } else {
                $("#Renda").val(response[0].SALARIO);
                $("#LocalTrabalho").val(response[0].ONDE_TRB);
                $("#RG").val(response[0].INS_RG);
                $("#NomePai").val(response[0].N_PAI);
                $("#NomeMae").val(response[0].N_MAE);
                $("#DataNascimento").val(response[0].DATA_NASC);

                $("#InscricaoEstadual").val('');
                $("#Razao").val('');

                $scope.contatos[0] = { Email: response[0].EMAIL, Telefone: response[0].CELULAR };
            }
            $scope.enderecos[0] = { Logradouro: response[0].ENDERECO, Numero: response[0].NUMERO_END, CEP: response[0].CEP };
        });
    };


    $scope.listaFornecedor = [];
    $('body').on('keyup', '#camposPesquisaIDFornecedor', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaFornecedor('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDFornecedor');

        }
    });

    $scope.buscarListaFornecedor = function (ID, pesquisa = "") {
        let editar = false;
        let url = "/Ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
        } else {
            url += "BuscarListaFornecedorPorID?ID=" + ID;
            editar = true;
        }

        $http.get(url).success(function (response) {
            $scope.listaFornecedor = response;

            if (editar && response.length > 0) {
                $('#IDFornecedor').val(response[0].ID).trigger('change.select2');
            }
        });
    };

    // Select2 Lista de Fornecedor Modal Filtrar por Periodo
    $scope.listaFornecedorPeriodo = [];
    $('body').on('keyup', '#camposPesquisaIDFornecedorPeriodo', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaFornecedorPeriodo('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDFornecedorPeriodo');

        }
    });

    $scope.buscarListaFornecedorPeriodo = function (ID, pesquisa = "") {
        let editar = false;
        let url = "/Ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
        } else {
            url += "BuscarListaFornecedorPorID?ID=" + ID;
            editar = true;
        }

        $http.get(url).success(function (response) {
            $scope.listaFornecedorPeriodo = response;

            if (editar && response.length > 0) {
                $('#IDFornecedorPeriodo').val(response[0].ID).trigger('change.select2');
            }
        });
    };

    // Select2 Lista de Fornecedor Modal Filtrar por Pagamento Diário
    $scope.listaFornecedorPagamentoDiario = [];
    $('body').on('keyup', '#camposPesquisaIDFornecedorPagamentoDiario', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaFornecedorPagamentoDiario('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDFornecedorPagamentoDiario');
        }
    });

    $scope.buscarListaFornecedorPagamentoDiario = function (ID, pesquisa = "") {
        let editar = false;
        let url = "/Ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
        } else {
            url += "BuscarListaFornecedorPorID?ID=" + ID;
            editar = true;
        }

        $http.get(url).success(function (response) {
            $scope.listaFornecedorPagamentoDiario = response;

            if (editar && response.length > 0) {
                $('#IDFornecedorPagamentoDiario').val(response[0].ID).trigger('change.select2');
            }
        });
    };
});