var app = angular.module('app', ['ngSanitize']);

app.config(function ($interpolateProvider) {
    $interpolateProvider.startSymbol('<%');
    $interpolateProvider.endSymbol('%>');
});

app.run(function ($rootScope) {

    $rootScope.selectRow = function ($event, typeItem) {
        let element = angular.element($event.currentTarget);
        if (typeItem === 'radio') {
            element.find(':' + typeItem).eq(0).prop('checked', 'checked');
        }
    };

    $rootScope.confirmaAcao = function (url) {
        confirmaAcao(url);
    };

    $rootScope.recarregarSelect2 = function ($event) {
        let element = angular.element($event.currentTarget);
        element.select2();
    };

    $rootScope.carregarMascaraEspecifica = function ($event, mascara) {
        let element = angular.element($event.currentTarget);
        element.addClass(mascara);
        loadMasks();
    };

    $rootScope.marcaCheckbox = function (id) {

        $('#' + id + '').next().addClass('checked');
    };

    $rootScope.desmarcaCheckbox = function (id) {

        $('#' + id + '').next().removeClass('checked');
    };

    $rootScope.alteraEstadoCheckBox = function (id) {
        let campoCheckBox = $('#' + id + '');
        let checkado = campoCheckBox.next().hasClass('checked');
        if (checkado) {
            campoCheckBox.val('1');
        } else {
            campoCheckBox.val('0');
        }
    };

    $rootScope.abrirForm = function () {


        $('.frmAjax input:not(.naoLimparValor):not([type="radio"]), textarea:not(.naoLimparValor), select:not(.naoLimparValor)').each(function (chave, valor) {
            let componente = $(this);
            let idComponente = componente.attr('Id');
            let nomeComponente = componente.attr('Name');
            let tipoComponente = componente.attr('type');


            if (typeof idComponente !== 'undefined' && componente.prop("tagName") !== 'SELECT') {

                var input = $('#' + idComponente + '');
                input.val('');
                input.trigger('#' + idComponente + ''); // Use for Chrome/Firefox/Edge
                input.trigger('change'); // Use for Chrome/Firefox/Edge + IE11
            }

            if (nomeComponente === 'Id' || nomeComponente === 'id' || nomeComponente === 'ID') {

                var inputOculto = $('input[name="' + nomeComponente + '"]');
                inputOculto.val('');
                inputOculto.trigger('input[name="' + nomeComponente + '"]'); // Use for Chrome/Firefox/Edge
            }

            if (tipoComponente === 'checkbox') {
                $rootScope.desmarcaCheckbox(idComponente);
            }

            if (componente.prop("tagName") === 'SELECT') {

                $('#' + idComponente + '').val('').trigger('change.select2');
            }
        });

        let inputDinheiro = $('.mascara-dinheiro,.mascara-dinheiro2,.mascara-comissao');
        if (inputDinheiro.length > 0) {
            FormataMascaraCampos(inputDinheiro, '0,00', false);
        }

        let inputInteiro = $('.mascara-inteiro,.mascara-sonumero,.mascara-peso');
        if (inputInteiro.length > 0) {
            FormataMascaraCampos(inputInteiro, '0', true);
        }


    };

    $rootScope.atualizaSelectPosPesquisa = function (idSelectPesquisa) {

        let campoInput = $('#camposPesquisa' + idSelectPesquisa + '');
        let campoSelect = $('#' + idSelectPesquisa + '');

        let stringPesquisa = campoInput.val();

        campoSelect.select2('close');

        setTimeout(function () {
            campoSelect.select2('open');
        }, 150);
        campoInput.val(stringPesquisa);

    };



});


//app.controller('grupoUsuarioController', function ($scope, $http) {

//    $scope.editarGrupoUsuario = function (Id) {

//        $("#formulario").modal();
//        let url = "/GrupoUsuario/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {

//            $scope.Id = response.ID;
//            $scope.Nome = response.Nome;
//        });

//    };
//    $scope.listarGrupoUsuario = function () {
//        let urlGrupoListar = "/ajax/BuscarListaGrupoUsuario";
//        $http.get(urlGrupoListar).success(function (response) {
//            $scope.listaGrupoUsuario = response;
//        });
//    };
//});

//app.controller('grupoPaginaController', function ($scope, $http) {

//    $scope.editarGrupoPagina = function (Id) {
//        $("#formulario").modal();
//        let url = "/GrupoPagina/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.OrdemClassificacao = response.OrdemClassificacao;
//            $scope.Icone = response.Icone;
//        });
//    };

//});

//app.controller('fabricanteController', function ($scope, $http) {
//    let url = "/ajax/BuscarListaIndicadorIE";
//    $http.get(url).success(function (response) {
//        $scope.ListaDeIndicadorIE = response;
//    });
//});


//app.controller('BancoController', function ($scope, $http) {
//    let url = "/ajax/BuscarListaBanco";
//    $http.get(url).success(function (response) {
//        $scope.ListaDeBancos = response;
//    });
//});

//app.controller('ContaBancariaController', function ($scope, $http) {
//    $scope.editarContaBancaria = function (Id) {
//        $("#formulario").modal();
//        let url = "/ContaBancaria/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.ID = response.ID;
//            $scope.Titular = response.Titular;
//            $scope.Conta = response.Conta;
//            $scope.Agencia = response.Agencia;
//            $scope.IDBanco = response.IDBanco;
//        });
//    };

//    $scope.listaBanco = function () {
//        let url = "/ajax/BuscarListaBanco";
//        $http.get(url).success(function (response) {
//            $scope.listaDeBanco = response;
//        });
//    };

//});


//app.controller('rotaCidadeController', function ($scope, $http) {

//    $scope.listaEstado = function () {
//        listaEstado();
//    };

//    function listaEstado() {

//        let urlEstado = "/ajax/BuscarListaEstado";
//        $http.get(urlEstado).success(function (response) {
//            $scope.listaDeEstado = response;
//        });
//    }

//    function listaCidade(UF) {

//        let urlCidade = "/ajax/BuscarListaCidade?estado=" + UF;
//        $http.get(urlCidade).success(function (response) {
//            $scope.listaCidade = response;
//        });
//    }

//    $("#IDEstado").change(function () {
//        let estado = $("#IDEstado").val();
//        listaCidade(estado);
//    });

//    $scope.editarRotaCidade = function (Id) {

//        $("#formulario").modal();
//        let urlEditarRotaCidade = "/Rota/ListarRotaCidadePorId/" + Id;
//        $http.get(urlEditarRotaCidade).success(function (response) {

//            $scope.ID = response.ID;
//            $scope.Cidade = response.IDCidade;
//            $scope.Estado = response.UF;

//            listaEstado();
//            listaCidade(response.UF);
//        });
//    };

//});

//app.controller('paginaController', function ($scope, $http) {

//    $scope.editarPagina = function (Id) {

//        $("#formulario").modal();
//        let url = "/Pagina/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {

//            $scope.ID = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Controller = response.Controller;
//            $scope.UrlCompleta = response.UrlCompleta;
//            $scope.Metodo = response.Metodo;
//            $scope.Icone = response.Icone;
//            $scope.OrdemClassificacao = response.OrdemClassificacao;
//            $scope.VisivelMenu = response.VisivelMenu;
//            $scope.Protegida = response.Protegida;
//            $scope.OrdemClassificacao = response.OrdemClassificacao;
//            $scope.SubGrupoPagina = response.IDSubGrupoPagina;
//            $scope.TargetUrl = response.TargetUrl;

//            if ($scope.VisivelMenu === 1) {
//                $scope.marcaCheckbox('VisivelMenu');
//                $scope.TaVisivel = function () {
//                    return true;
//                };
//            } else {
//                $scope.desmarcaCheckbox('VisivelMenu');
//                $scope.TaVisivel = function () {
//                    return false;
//                };
//            }

//            if ($scope.Protegida === 1) {
//                $scope.marcaCheckbox('Protegida');
//                $scope.TaProtegida = function () {
//                    return true;
//                };
//            } else {
//                $scope.desmarcaCheckbox('Protegida');
//                $scope.TaProtegida = function () {
//                    return false;
//                };
//            }

//        });
//    };

//    $scope.buscarGrupoPagina = function () {

//        let url = "/Ajax/ListaSubgrupoPagina";
//        $http.get(url).success(function (response) {

//            $scope.listaSubGrupoPagina = response;
//        });
//    };

//    $("#VisivelMenu").change(function () {
//        $scope.alteraEstadoCheckBox('VisivelMenu');
//    });

//    $("#Protegida").change(function () {
//        $scope.alteraEstadoCheckBox('Protegida');
//    });
//});

//app.controller('corController', function ($scope, $http) {

//    $scope.editarCor = function (Id) {

//        $("#formulario").modal();
//        let url = "/Cor/ListarPorId/" + Id;
//        $http.get(url).success(function (response) { 

//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//        });
//    };

//});

//app.controller('caixaController', function ($scope, $http) {
//    $scope.editarCaixa = function (Id) {
//        $("#formulario").modal();
//        let url = "/Caixa/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {

//            $scope.ID = response.ID;
//            $scope.Nome = response.Nome;
//            $scope.Numero = response.Numero;
//        });
//    };

//    $scope.abrirCaixa = function (Id, Nome) {
//        $("#formularioAbrirCaixa").modal();
//        $('.mostrarTotal').hide();
//        $('.lblDataTitulo').html('Abertura');
//        $('.lblTitulo').html('Abrir');
//        $('.nomeAcao').attr('Action', '/Caixa/AbrirCaixa');

//        $scope.IDCaixa = Id;
//        $scope.Nome = Nome;
//    };

//    $scope.fecharCaixa = function (Id) {

//        let url = "/Caixa/ListarCaixaAbertoPorId/" + Id;
//        $("#formularioAbrirCaixa").modal();
//        $('.mostrarTotal').show();
//        $('.lblDataTitulo').html('Fechamento');
//        $('.lblTitulo').html('Fechar');
//        $('.nomeAcao').attr('Action', '/Caixa/FecharCaixa');

//        $http.get(url).success(function (response) {

//            $scope.IDCaixa = response.IDCaixa;
//            $scope.Nome = response.Nome;
//            $scope.Total = response.Total;
//        });


//    };
//});

//app.controller('patrimonioLojaController', function ($scope, $http) {

//    $scope.editarPatrimonioLoja = function (Id) {

//        $('#formulario').modal();
//        let url = "/PatrimonioLoja/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.ID = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.PlacaSerie = response.PlacaSerie;
//            $scope.Marca = response.Marca;
//            $scope.DataCompra = formataDataPortugues(response.DataCompra);
//            $scope.NumeroNotaFiscal = response.NumeroNotaFiscal;
//        });
//    };
//});

//app.controller('funcionarioController', function ($scope, $http) {
//    $scope.RestrigirHorarioAcesso = false;
//    $scope.HabilitarAcessoSistema = false;

//    var acessoSistema = $("#HabilitarAcessoSistema").is(":checked");
//    if (acessoSistema) {
//        $scope.marcaCheckbox('HabilitarAcessoSistema');
//        $scope.HabilitarAcessoSistema = true;
//    } else {
//        $scope.desmarcaCheckbox('HabilitarAcessoSistema');
//        $scope.HabilitarAcessoSistema = false;
//    }

//    var restringirHorario = $("#RestrigirHorarioAcesso").is(":checked");
//    if (restringirHorario) {
//        $scope.marcaCheckbox('RestrigirHorarioAcesso');
//        $scope.RestrigirHorarioAcesso = true;
//    } else {
//        $scope.desmarcaCheckbox('RestrigirHorarioAcesso');
//        $scope.RestrigirHorarioAcesso = false;
//    }


//    $scope.buscarCargo = function () {

//        let url = "/Ajax/BuscarListaCargo";
//        $http.get(url).success(function (response) {

//            $scope.listaCargo = response;
//        });
//    };

//    $scope.getDadosClientes = function () {
//        let urlEstado = "/ajax/BuscarListaEstado";
//        $http.get(urlEstado).success(function (response) {
//            $scope.listaEstado = response;
//        });

//        let cpf = $('#CPF').val();
//        let cpfFormatado = cpf.replace(/[^0-9]/g, '');
//        let url = "/ajax/BuscarDadosPessoaPorCnpjCpf?cnpjcpf=" + cpfFormatado;
//        $http.get(url).success(function (response) {
//            $('#Nome').val(response[0].NOME);
//            $('#Salario').val(response[0].SALARIO);
//            $('#DataNascimento').val(response[0].DATA_NASC);
//            $('#RG').val(response[0].INS_RG);
//            $('#Logradouro').val(response[0].ENDERECO);
//            $('#Numero').val(response[0].Numero);
//            $('#Estado').val(response[0].Estado);
//            $('#CEP').val(response[0].CEP);
//            $('#Telefone').val(response[0].CELULAR);


//            $("#IDEstado").val(response[0].ESTADO).trigger('change.select2');
//            let urlCidade = "/ajax/BuscarListaCidade?estado=" + response[0].ESTADO;
//            $http.get(urlCidade).success(function (resposta) {
//                $scope.listaCidade = resposta;
//            });
//        });
//    };
//});

//app.controller('marcaController', function ($scope, $http) {
//    $scope.editarMarca = function (Id) {
//        $("#formulario").modal();
//        let url = "/Marca/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.CNPJ = response.CNPJ;
//        });
//    };
//});

//app.controller('rotaController', function ($scope, $http) {

//    $scope.editarRota = function (Id) {
//        $("#formulario").modal();
//        let url = "/Rota/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Nome = response.Nome;
//        });
//    };
//});

//app.controller('DetalheRegraIcmsController', function ($scope, $http) {
//    $scope.buscarMensagemNotaFiscal = function () {
//        let url = "/ajax/BuscarListaMensagemNotaFiscal";
//        $http.get(url).success(function (response) {
//            $scope.listaDeMensagens = response;
//        });
//    };

//    $scope.buscarCstIcms = function () {
//        let url = "/ajax/BuscarListaCstIcms";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCstIcms = response;
//        });
//    };

//    $scope.buscarCFOP = function () {
//        let url = "/ajax/BuscarListaCFOP";
//        $http.get(url).success(function (response) {
//            $scope.listaCFOP = response;
//        });
//    };

//    $scope.buscarEstados = function () {
//        let url = "/ajax/BuscarListaEstado";
//        $http.get(url).success(function (response) {
//            $scope.listaEstado = response;
//        });
//    };

//    $scope.buscarModalidadeBcICMS = function () {
//        let url = "/ajax/BuscarListaModalidadeBcICMS";
//        $http.get(url).success(function (response) {
//            $scope.listaDeModalidadeBcICMS = response;
//        });
//    };

//    $scope.buscarModalidadeBcICMSST = function () {
//        let url = "/ajax/BuscarListaModalidadeBcICMSST";
//        $http.get(url).success(function (response) {
//            $scope.listaDeModalidadeBcICMSST = response;
//        });
//    };

//    $scope.obterDetalheRegraICMS = function (idRegra, modelo) {

//        $('#UF').change(function () {

//            let urldetalhe = "/RegraIcms/ListaJsonDetalhes?Modelo=" + modelo + "&IDRegraIcms=" + idRegra + "&UF=" + $('#UF').val();
//            $http.get(urldetalhe).success(function (response) {

//                $scope.listaDetalhes = response;

//            });
//        });
//    }

//    function ativaInativaCampos(numeroCst) {

//        let cstIcms = numeroCst;

//        let url = "/Regraicms/CombinacaoCamposFiguraFiscalPorCst/" + cstIcms;
//        $('.visibilidadeVariavel').attr('disabled', 'disabled');
//        $('.visibilidadeVariavel + .ios-ui-select').addClass('disabled');

//        $scope.NumeroCst = cstIcms;

//        $http.get(url).success(function (response) {

//            $.each(response, function (chave, valor) {

//                $('#' + valor + '').removeAttr('disabled');
//                $('#' + valor + ' + .ios-ui-select').removeClass('disabled');
//            });
//        });

//    }

//    //ativa ou inativa campos dependendo do CST selecionado
//    $('#IDCstIcms').on('change', function () {

//        let cstIcms = $('#IDCstIcms option:selected').data('cst');
//        $('#NumeroCst').val(cstIcms);

//        ativaInativaCampos(cstIcms);
//    });

//    $scope.alteraStatusCampos = function (numeroCst) {

//        ativaInativaCampos(numeroCst);
//    }

//    // $scope.ativaInativaCampos = function () {

//    //let cstIcms = $('#IDCstIcms option:selected').data('cst');
//    // let url = "/Regraicms/CombinacaoCamposFiguraFiscalPorCst/" + cstIcms;

//    // $http.get(url).success(function (response) {

//    //     console.log(response);
//    //});
//    // }

//});

//app.controller('mensagemNotaFiscalController', function ($scope, $http) {

//    $scope.editarMensagemNotaFiscal = function (Id) {
//        $("#formulario").modal();
//        let url = "/MensagemNotaFiscal/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//        });
//    };
//});

//app.controller('bairroController', function ($scope, $http) {

//    $scope.editarBairro = function (Id) {
//        $("#formulario").modal();
//        let url = "/Bairro/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.ID = response.ID;
//            $scope.Nome = response.Nome;

//        });
//    };
//    $scope.buscarBairro = function () {
//        let url = "/ajax/BuscarListaBairro";
//        $http.get(url).success(function (response) {
//            $scope.listaBairro = response;
//        });
//    };

//});

//app.controller('cidadeController', function ($scope, $http) {

//    $scope.editarCidade = function (Id) {
//        let url = "/ajax/BuscarListaEstado";
//        $http.get(url).success(function (response) {
//            $scope.listaEstado = response;
//        });

//        if (Id === '') {
//            return;
//        }

//        let urlCidade = "/ajax/BuscarCidadePorId/" + Id;

//        $http.get(urlCidade).success(function (response) {

//            $scope.Estado = response.UF;
//            $("#IDEstado").val(response.UF).trigger('change.select2');

//            let urlEstado = "/ajax/BuscarListaCidade?estado=" + response.UF;

//            $http.get(urlEstado).success(function (resposta) {
//                $scope.listaCidade = resposta;
//            });
//        });
//    };

//    $("#IDEstado").change(function (refresh) {

//        let estado = $("#IDEstado").val();
//        let url = "/ajax/BuscarListaCidade?estado=" + estado;
//        $http.get(url).success(function (response) {
//            $scope.listaCidade = response;
//        });
//    });

//});

//app.controller('grupoController', function ($scope, $http) {

//    $scope.editarGrupo = function (Id) {

//        $("#formulario").modal();
//        let url = "/Grupo/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Departamento = response.IDDepartamento;
//        });

//    };

//    $scope.listaDepartamento = function () {

//        let url = "/Ajax/BuscarListaDepartamento";
//        $http.get(url).success(function (response) {

//            $scope.listaDeDepartamento = response;
//        });
//    };
//});


//app.controller('subgrupoPaginaController', function ($scope, $http) {


//    $scope.editarSubgrupoPagina = function (Id) {

//        $("#formulario").modal();
//        let url = "/SubgrupoPagina/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.GrupoPagina = response.IDGrupoPagina;
//            $scope.OrdemClassificacao = response.OrdemClassificacao;
//        });
//    };

//    $scope.listaGrupoPagina = function () {

//        let url = "/Ajax/BuscarListaGrupoPaginas";
//        $http.get(url).success(function (response) {
//            $scope.listaDeGrupoPagina = response;
//        });
//    };
//});

//app.controller('subGrupoController', function ($scope, $http) {
//    $scope.editarSubgrupo = function (Id) {
//        $("#formulario").modal();
//        let url = "/Subgrupo/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Grupo = response.IDGrupo;

//        });
//    };

//    $scope.listaGrupo = function () {

//        let url = "/Ajax/BuscarListaGrupo";
//        $http.get(url).success(function (response) {
//            $scope.listaDeGrupo = response;

//        });
//    };
//});

//app.controller('centroCustoController', function ($scope, $http) {
//    $scope.editarCentroCusto = function (Id) {
//        $("#formulario").modal();
//        let url = "/CentroCusto/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.ID = response.ID;
//            $scope.Nome = response.Nome;
//            $scope.PlanoContaContabil = response.IDPlanoContaContabil;

//        });
//    };

//    $scope.listaPlanoContaContabil = function () {
//        let url = "/Ajax/BuscarListaPlanoContaContabil";
//        $http.get(url).success(function (response) {
//            $scope.listaDePlanoContaContabil = response;
//        });
//    };
//});

//app.controller('departamentoController', function ($scope, $http, $filter) {

//    $scope.editarDepartamento = function (Id) {


//        let url = "/Departamento/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Comissao = $filter('currency')(response.Comissao, '', true);
//        });
//    };

//    $scope.atribuirMascara = function () {
//        setarMascaraDecimalText();
//        loadMasks();
//    };

//});

//app.controller('categoriaProdutoController', function ($scope, $http, $filter) {

//    $scope.editarCategoriaProduto = function (Id) {

//        $("#formulario").modal();
//        let url = "/CategoriaProduto/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Nome = response.Nome;
//        });
//    };
//});

//app.controller('categoriaFiscalController', function ($scope, $http, $filter) {

//    $scope.editarCategoriaFiscal = function (Id) {

//        $("#formulario").modal();
//        let url = "/CategoriaFiscal/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Nome = response.Nome;
//            $scope.IDRegraPis = response.IDRegraPis;
//            $scope.IDRegraICMSSaida = response.IDRegraICMSSaida;
//            $scope.IDRegraICMSEntrada = response.IDRegraICMSEntrada;
//            $scope.IDRegraIPISaida = response.IDRegraIPISaida;
//            $scope.IDRegraIPIEntrada = response.IDRegraIPIEntrada;
//        });
//    };

//    $scope.ListarCategoriaFiscal = function () {

//        let url = "/Ajax/BuscarListarCategoriaFiscal";
//        $http.get(url).success(function (response) {
//            $scope.ListaCategoriaFiscal = response;

//        });
//    };

//    $scope.listaRegraIcms = function (id) {
//        let url = "/Ajax/BuscarListaRegraIcms/" + id;
//        $http.get(url).success(function (response) {
//            if (id === "0") {
//                $scope.listaDeRegraIcmsEntrada = response;
//            } else {
//                $scope.listaDeRegraIcmsSaida = response;
//            }
//        });
//    };

//    $scope.listaRegraIPI = function (id) {
//        let url = "/Ajax/BuscarListaRegraIPI/" + id;
//        $http.get(url).success(function (response) {
//            if (id === "0") {
//                $scope.listaDeRegraIPIEntrada = response;
//            } else {
//                $scope.listaDeRegraIPISaida = response;
//            }
//        });
//    };

//    $scope.listaRegraPis = function () {
//        let url = "/Ajax/BuscarListaRegraPis";
//        $http.get(url).success(function (response) {
//            $scope.listaDeRegraPis = response;
//        });
//    };
//});

//app.controller('formaPagamentoController', function ($scope, $http, $filter) {

//    $scope.QuantidadeParcelas = 1;
//    $scope.editarFormaPagamento = function (Id) {

//        $("#formulario").modal();
//        let url = "/FormaPagamento/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Nome = response.Nome;
//            $scope.QuantidadeParcelas = response.QuantidadeParcelas;
//            $scope.IntervaloParcelas = response.IntervaloParcelas;
//            $scope.Tipo = response.Tipo;
//            $scope.PermitirDesconto = response.PermitirDesconto;
//            console.log(response);
//            if ($scope.PermitirDesconto === '1') {
//                $scope.marcaCheckbox('PermitirDesconto');

//            } else {
//                $scope.desmarcaCheckbox('PermitirDesconto');
//            }
//        });
//    };

//    $scope.listaTipoPagamento = function () {
//        let url = "/Ajax/BuscarListaTipoPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeTipoPagamento = response;
//        });
//    };

//    $("#PermitirDesconto").change(function () {
//        $scope.alteraEstadoCheckBox('PermitirDesconto');
//    });

//    //$('#PermitirDesconto').on('change', () => {
//    //    if ($("#PermitirDesconto").is(':checked')) {
//    //        $scope.PermitirDesconto = 1;
//    //        console.log($scope.PermitirDesconto);
//    //    } else {//});
//    //        $scope.PermitirDesconto = 0;
//    //        console.log($scope.PermitirDesconto);
//    //    }
//    //});

//    $("#Tipo").change(function () {
//        desabilitaParcela();
//    });

//    $('.modal').on('shown.bs.modal', function () {
//        desabilitaParcela();

//    });

//    $('#salvar').click(function () {
//        let parcelas = $("#QuantidadeParcelas");
//        parcelas.prop("disabled", false);
//    });

//    function desabilitaParcela() {
//        let tipoValor = $("#Tipo option:selected").text();
//        let parcelas = $("#QuantidadeParcelas");
//        let intervalo = $("#IntervaloParcelas");
//        if (tipoValor === 'Dinheiro') {
//            parcelas.prop("disabled", true);
//            parcelas.val('1');
//            intervalo.prop('readonly', true);
//            intervalo.val('0');
//        } else {
//            parcelas.prop("disabled", false);
//        }
//    }



//app.controller('regraIcmsController', function ($scope, $http, $filter) {
//    $scope.Tipo = 0;
//    $scope.editarRegraIcms = function (Id) {

//        $("#formulario").modal();
//        let url = "/RegraIcms/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Tipo = response.Tipo;
//            $scope.Icms = response.IDCstIcms;
//            $scope.Observacao = response.Observacao;
//        });
//    };

//    $scope.listaCstIcms = function () {
//        let url = "/Ajax/BuscarListaCstIcms";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCstIcms = response;
//        });
//    };

//});

//app.controller('cstIcmsController', function ($scope, $http) {

//    $scope.editarcstIcms = function (Id) {
//        $("#formulario").modal();
//        let url = "/CstIcms/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Cst = response.Cst;
//        });
//    };
//});

//app.controller('cstIPIController', function ($scope, $http) {


//    $scope.editarcstIPI = function (Id) {
//        $("#formulario").modal();
//        let url = "/CstIPI/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Cst = response.Cst;
//        });
//    };
//});


//app.controller('regraIPIController', function ($scope, $http, $filter) {

//    $scope.editarRegraIPI = function (Id) {
//        $("#formulario").modal();
//        let url = "/RegraIPI/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Tipo = response.Tipo;
//            $scope.IPI = response.IDCstIPI;
//            $scope.IDEnquadramento = response.IDEnquadramento;
//            $scope.Observacao = response.Observacao;
//        });
//    };

//    $scope.listaCstIPI = function () {

//        let url = "/Ajax/BuscarListaCstIPI";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCstIPI = response;
//        });
//    };

//});

//app.controller('detalheRegraIPIController', function ($scope, $http) {

//    $scope.listaCstIPI = function () {
//        let url = "/Ajax/BuscarListaCstIPI";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCstIPI = response;
//        });
//    };

//    $scope.listaEnquadramentoIPI = function () {
//        let url = "/Ajax/BuscarListaEnquadramentoIPI";
//        $http.get(url).success(function (response) {
//            $scope.listaDeEnquadramentoIPI = response;
//        });
//    };
//});

//app.controller('cstPisController', function ($scope, $http) {

//    $scope.editarcstPis = function (Id) {
//        $("#formulario").modal();
//        let url = "/CstPis/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Cst = response.Cst;
//        });
//    };
//});

//app.controller('detalheRegraPisController', function ($scope, $http) {
//    $scope.listaCstPis = function () {
//        let url = "/Ajax/BuscarListaCstPis";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCstPis = response;
//        });
//    };

//    $scope.listaAliquotaPisCofins = function () {
//        let url = "/Ajax/BuscarListaAliquotaPisCofins";
//        $http.get(url).success(function (response) {
//            $scope.listaDeAliquotaPisCofins = response;
//        });
//    };
//});

//app.controller('regraPisController', function ($scope, $http, $filter) {

//    $scope.editarRegraPis = function (Id) {

//        $("#formulario").modal();
//        let url = "/RegraPis/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Descricao = response.Descricao;
//            $scope.Tipo = response.Tipo;
//            $scope.Pis = response.IDCstPis;

//            $scope.Observacao = response.Observacao;
//        });
//    };

//    $scope.listaCstPis = function () {
//        let url = "/Ajax/BuscarListaCstPis";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCstPis = response;
//        });
//    };
//});


//app.controller('produtoController', function ($scope, $http) {

//    $scope.listaCodigoDeBarras = [
//        { 'ID': '', 'Gtin': '' }, { 'ID': '', 'Gtin': '' }
//    ];

//    $scope.addCodigo = function () {
//        if ($scope.listaCodigoDeBarras.length < 4) {
//            $scope.listaCodigoDeBarras.push({});
//        }
//    };

//    $scope.ImagemProduto = [];
//    $scope.ImagemProduto.push({});

//    $scope.excluirCodigo = function ($event, index, Gtin) {

//        if (index !== null) {
//            let resultConfirm = confirm("Deseja realmente remover este item?");
//            if (!resultConfirm) {
//                return;
//            }
//        }

//        let element = angular.element($event.currentTarget);
//        elementoExcluir = element.attr('data-componente');
//        $scope.listaCodigoDeBarras.splice(elementoExcluir, 1);
//    };

//    $scope.listaMarca = function () {
//        let url = "/Ajax/BuscarListaMarca";
//        $http.get(url).success(function (response) {
//            $scope.listaDeMarca = response;
//        });
//    };

//    $scope.listaCargo = function () {
//        let url = "/Ajax/BuscarListaFuncionarioRepositor";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCargo = response;
//        });

//    };

//    $scope.listaGtin = function () {
//        let IDProduto = $("#ID").val();
//        if (IDProduto.length > 0) {
//            let url = "/Ajax/ListarCodigoPorProduto?IDproduto=" + IDProduto;

//            $http.get(url).success(function (response) {
//                if (response.length > 0) {
//                    $scope.listaCodigoDeBarras = response;
//                }
//            });
//        }
//    };

//    $scope.IDGrupo = '';
//    $scope.IDSubGrupo = '';
//    $scope.IDDepartamento = '';

//    $scope.listaDepartamento = function (IDEditar) {
//        if (IDEditar.length > 0) {

//            let urlBuscarID = "/Ajax/BuscarDepartamentoGrupoPorIdSubGrupo?IdSubGrupo=" + IDEditar;
//            $http.get(urlBuscarID).success(function (response) {
//                $scope.IDGrupo = response.IDGrupo;
//                $scope.IDSubGrupo = response.IDSubGrupo;
//                $scope.IDDepartamento = response.IDDepartamento;

//                let urlDepartamento = "/Ajax/BuscarListaDepartamento";
//                $http.get(urlDepartamento).success(function (response) {
//                    $scope.listaDeDepartamento = response;

//                    let urlGrupo = "/Ajax/BuscarListarGrupoPorDepartamento?IdDepartamento=" + $scope.IDDepartamento;
//                    $http.get(urlGrupo).success(function (response) {
//                        $scope.listaDeGrupo = response;

//                        let url = "/Ajax/BuscarListarSubGrupPorGrupo?IdGrupo=" + $scope.IDGrupo;
//                        $http.get(url).success(function (response) {
//                            $scope.listaDeSubgrupo = response;
//                        });
//                    });
//                });

//            });

//        } else {
//            let url = "/Ajax/BuscarListaDepartamento";
//            $http.get(url).success(function (responseDepartamento) {
//                $scope.listaDeDepartamento = responseDepartamento;
//                $('#IDDepartamento').select();

//                let url = "/Ajax/BuscarListarGrupoPorDepartamento?IdDepartamento=" + responseDepartamento[0].ID;
//                $http.get(url).success(function (responseGrupo) {
//                    $scope.listaDeGrupo = responseGrupo;
//                    $('#IDGrupo').select();

//                    let url = "/Ajax/BuscarListarSubGrupPorGrupo?IdGrupo=" + responseGrupo[0].ID;
//                    $http.get(url).success(function (response) {
//                        $scope.listaDeSubgrupo = response;
//                        $('#IDSubGrupo').select();

//                    });
//                });

//            });
//        }
//    };
//    $scope.atribuirMascara = function () {
//        setarMascaraDecimalText();
//        loadMasks();
//    };
//    $("#IDDepartamento").change(function () {
//        $scope.listaGrupo();
//    });

//    $scope.listaGrupo = function () {
//        let IDDepartamento = $('#IDDepartamento').val();
//        let url = "/Ajax/BuscarListarGrupoPorDepartamento?IdDepartamento=" + IDDepartamento;
//        $http.get(url).success(function (response) {
//            $scope.listaDeGrupo = response;
//            $('#IDGrupo').select();

//            $scope.listaSubgrupo();
//        });
//    };

//    $("#IDGrupo").change(function () {

//        $scope.listaSubgrupo();
//    });

//    $scope.listaSubgrupo = function () {
//        setTimeout(function () {
//            let IDGrupo = $('#IDGrupo').val();

//            let url = "/Ajax/BuscarListarSubGrupPorGrupo?IdGrupo=" + IDGrupo;
//            $http.get(url).success(function (response) {
//                $scope.listaDeSubgrupo = response;
//                $('#IDSubGrupo').select();

//            }, 180);
//        });

//    };

//    $scope.atualizaPesquisaMercadologica = function () {
//        $scope.listaDepartamento();
//    }


//    $scope.listaCategoria = function () {
//        let url = "/Ajax/BuscarListaCategoria";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCategoria = response;
//        });
//    };

//    $scope.listaDeNcm = [];
//    $('body').on('keyup', '#camposPesquisaIDNcm', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaNCM('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDNcm');

//        }
//    });

//    $scope.buscarListaNCM = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaNcm?Filtro=" + pesquisa;
//        } else {
//            url += "BuscarListaNcmPorID?ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaDeNcm = response;

//            if (editar && response.length > 0) {
//                $('#IDNcm').val(response[0].ID).trigger('change.select2');
//                setTimeout(function () { $scope.listaCest(); }, 100);
//            }
//        });

//    };

//    $("#IDNcm").change(function () {

//        $scope.listaCest();
//    });

//    $scope.listaCest = function () {
//        let ncm = $("#IDNcm option:selected").attr("data-template");
//        let url = "/Ajax/BuscarCestPorNCM?NCM=" + ncm;
//        $http.get(url).success(function (response) {
//            $scope.listaDeCest = response;
//        });
//    };

//    $scope.listaSituacaoProduto = function () {
//        let url = "/Ajax/BuscarListaSituacaoProduto";
//        $http.get(url).success(function (response) {
//            $scope.listaDeSituacaoProduto = response;
//        });
//    };

//    $scope.listaUnidadeDeMedida = function () {
//        let url = "/Ajax/BuscarListaUnidadeDeMedida";
//        $http.get(url).success(function (response) {
//            $scope.listaDeMedida = response;
//        });
//    };

//    $scope.listaTipoProdutoSped = function () {
//        let url = "/Ajax/ListarTipoProdutoSPED";
//        $http.get(url).success(function (response) {
//            $scope.listaDeProdutoSped = response;
//        });
//    };

//    $scope.listaTipoProduto = function () {
//        let url = "/Ajax/ListarTipoProduto";
//        $http.get(url).success(function (response) {
//            $scope.listaDeTipoProduto = response;
//            setTimeout(function () { $scope.alteraCamposUnidade(); }, 89);
//        });

//    };

//    $scope.listaFornecedor = [];
//    $('body').on('keyup', '#camposPesquisaIDFornecedor', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaFornecedor('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDFornecedor');

//        }
//    });

//    $scope.buscarListaFornecedor = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
//        } else {
//            url += "BuscarListaFornecedorPorID?ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaFornecedor = response;

//            if (editar && response.length > 0) {
//                $('#IDFornecedor').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };


//    var enviarBalanca = $("#EnviarBalanca").is(":checked");
//    if (enviarBalanca) {
//        $scope.marcaCheckbox('EnviarBalanca');
//        $scope.enviarBalanca = true;
//    } else {
//        $scope.desmarcaCheckbox('EnviarBalanca');
//        $scope.enviarBalanca = false;
//    }

//    var tipoProducao = $("#TipoProducao").is(":checked");
//    if (tipoProducao) {
//        $scope.marcaCheckbox('TipoProducao');
//        $scope.tipoProducao = true;
//    } else {
//        $scope.desmarcaCheckbox('TipoProducao');
//        $scope.tipoProducao = false;
//    }

//    var indicadorEscalar = $("#IndicadorEscalar").is(":checked");
//    if (indicadorEscalar) {
//        $scope.marcaCheckbox('IndicadorEscalar');
//        $scope.IndicadorEscalar = true;
//    } else {
//        $scope.desmarcaCheckbox('IndicadorEscalar');
//        $scope.IndicadorEscalar = false;
//    }



//    $scope.alteraCamposUnidade = function () {

//        var multiplaUnidade = $("#TipoProduto option:selected").val();

//        if (parseInt(multiplaUnidade) === 1) {
//            $('.desabilitarMultiplaUnidade').each(function (index, elemento) {
//                let item = $(elemento);
//                item.prop("disabled", true);
//                if (item.prop('tagName') === 'INPUT') {
//                    item.val('');
//                }
//            });

//        } else {
//            $('.desabilitarMultiplaUnidade').each(function (index, elemento) {
//                let item = $(elemento);
//                item.prop("disabled", false);
//            });
//        }
//    };

//    $("#TipoProduto").change(function () {
//        $scope.alteraCamposUnidade();
//    });

//    $scope.tipoEstoque = function (IDProduto, tipoEstoque, nomeProduto, estoqueAtual) {

//        $scope.abrirForm();
//        $(".estoque").modal();
//        $("#lblTitulo").html('Acerto Estoque');
//        $("#lblDeposito").html('0,00');
//        $("#lblLoja").html('0,00');
//        $("#Nome").val(nomeProduto);
//        $("#TipoEstoque").val(tipoEstoque);
//        $("#IDProduto").val(IDProduto);
//        $(".sub-itemProduto").addClass("ng-hide");
//        $(".multiplaunidadeProduto").addClass("ng-hide");

//        switch (tipoEstoque) {

//            case "0":

//                break;
//            case "1":
//                $(".multiplaunidadeProduto").removeClass("ng-hide");
//                listaDeTipoProdutoMultiplaUnidade(IDProduto);

//                break;
//            case "2":
//                $(".sub-itemProduto").removeClass("ng-hide");
//                $("#lblTipoProduto").html('Produto de Lote');

//                listaDeTipoProdutoLote(IDProduto);

//                break;
//            case "3":
//                $(".sub-itemProduto").removeClass("ng-hide");
//                $("#lblTipoProduto").html('Produto de Grade');
//                listaDeTipoProdutoGrade(IDProduto);

//                break;
//            default:
//                break;
//        }


//        editarEstoque(IDProduto);

//        function editarEstoque(IDProduto) {
//            let url = "/Ajax/BuscarDetalhesEstoquePorId?IDProduto=" + IDProduto;

//            $http.get(url).success(function (response) {

//                $("#ID").val(response.ID);
//                $scope.IDMultiplaUnidade = response.IDMultiplaUnidade;
//                $scope.IDGradeLote = response.IDGradeLoteProduto;
//                $("#IDAcertoEstoque").val(response.IDAcertoEstoque);
//                $("#MultiplaUnidade").val(response.MultiplaUnidade);
//                if (tipoEstoque === "1") {
//                    setTimeout(function () { AtualizaCampoMultiplaUnidade(); }, 30);
//                }

//                if (typeof response.IDMultiplaUnidade === "undefined") {
//                    setTimeout(function () {
//                        let ultimoOption = $('#IDMultiplaUnidade option:last');
//                        let ultimoValor = ultimoOption.val();
//                        $('#IDMultiplaUnidade').val(ultimoValor).trigger('change');
//                    }, 60);

//                }
//            });
//        }



//        function listaDeTipoProdutoGrade(IdProduto) {

//            let url = "/Ajax/listaProdutoEstoqueGrade?Id=" + IdProduto;
//            $http.get(url).success(function (response) {
//                $('#IDGradeLote').val(null).trigger("change");
//                $scope.listaTipoProduto = response;
//            });
//        };

//        function listaDeTipoProdutoLote(IdProduto) {
//            let url = "/Ajax/listaProdutoEstoqueLote?Id=" + IdProduto;
//            $http.get(url).success(function (response) {
//                $('#IDGradeLote').val(null).trigger("change");
//                $scope.listaTipoProduto = response;
//            });
//        };



//        function listaDeTipoProdutoMultiplaUnidade(IdProduto) {
//            let url = "/Ajax/ListaProdutoEstoqueMultiplaUnidade?Id=" + IdProduto;
//            $http.get(url).success(function (response) {
//                $('#IDMultiplaUnidade').val(null).trigger("change");
//                $scope.listaTipoProdutoMultiplaUnidade = response;
//                setTimeout(function () { AtualizaCampoMultiplaUnidade(); }, 30);
//            });
//        };


//        function AtualizaCampoMultiplaUnidade() {

//            let unidade = $('#IDMultiplaUnidade option:selected').data('unidade');
//            let quantidade = $('#IDMultiplaUnidade option:selected').data('quantidade');
//            let item = $('#IDMultiplaUnidade option:selected').data('item');
//            $("#FatorConversao").val(quantidade);
//            $("#Unidade").val(unidade);
//            $("#Item").val(item);
//        }

//        $("#IDMultiplaUnidade").change(function () {
//            AtualizaCampoMultiplaUnidade();
//        });
//    };

//});

//app.controller('permissoesController', function ($scope, $http) {
//    $scope.listaUsuario = function () {
//        let url = "/Ajax/BuscarListaUsuario";
//        $http.get(url).success(function (response) {
//            $scope.listaDeUsuario = response;
//        });
//    };
//    $scope.listaGrupoUsuario = function () {
//        let url = "/Ajax/BuscarListaGrupoUsuario";
//        $http.get(url).success(function (response) {
//            $scope.listaDeGrupoUsuario = response;
//        });
//    };
//});

//app.controller('formasPagamentoController', function ($scope, $http) {
//    $scope.editarFormasPagamento = function (IDPessoa) {
//        $scope.IDPessoa = IDPessoa;
//        $("#formulario").modal();
//        let url = "/ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.formasPagamento = response;
//            let url = "/Ajax/FormasPagamento?IDPessoa=" + IDPessoa;
//            $http.get(url).success(function (formaPessoaResult) {
//                $scope.formasPagamentoPessoa = formaPessoaResult;
//                $scope.formasPagamento.forEach((item) => {
//                    formaPessoaResult.forEach((val) => {
//                        if (item.ID === val.IDFormaPagamento) {
//                            item.checked = true;
//                        }
//                    });
//                });
//            });
//        });

//        let urlDiaFixo = "/Ajax/BuscarDiaFixoVencimento?IDPessoa=" + IDPessoa;
//        $http.get(urlDiaFixo).success(function (response) {
//            $scope.DiaFixoVencimento = parseInt(response.DiaFixoVencimento);
//        });
//    };
//});

//app.controller('transportadoraController', function ($scope, $http) {

//    $scope.GetCep = async function ($event) {
//        let cep = $("#CEP").val();
//        let response = await GetCepInfo(cep);
//        $("#Logradouro").val(response.logradouro);
//        $("#IDEstado").val(response.uf).trigger('change');
//    };

//    $scope.getDadosClientes = function () {

//        let urlEstado = "/ajax/BuscarListaEstado";
//        $http.get(urlEstado).success(function (response) {
//            $scope.listaEstado = response;
//        });

//        let cpf = $('#CPF').val();
//        let cpfFormatado = cpf.replace(/[^0-9]/g, '');
//        let url = "/ajax/BuscarDadosPessoaPorCnpjCpf?cnpjcpf=" + cpfFormatado;
//        $http.get(url).success(function (response) {
//            $('#Nome').val(response[0].NOME);
//            $('#Estado').val(response[0].ESTADO);
//            $('#Contato').val(response[0].CONTATO);
//            $('#InscricaoMunicipal').val(response[0].INSC_MUNICIPAL);
//            $('#Telefone').val(response[0].FONE);
//            $('#Email').val(response[0].EMAIL);
//            $('#Fax').val(response[0].FAX);
//            $('#CEP').val(response[0].CEP);
//            $('#Logradouro').val(response[0].ENDERECO);
//            $('#Numero').val(response[0].NUMERO_END);

//            if (response[0].JF === "J") {
//                $('#InscricaoEstadual').val(response[0].INS_RG);
//                $('#Razao').val(response[0].RAZAO);
//                $('#RG').val('');
//            } else {
//                $('#InscricaoEstadual').val('');
//                $('#Razao').val('');
//                $('#RG').val(response[0].INS_RG);

//            }
//            $("#IDEstado").val(response[0].ESTADO).trigger('change.select2');
//            let urlCidade = "/ajax/BuscarListaCidade?estado=" + response[0].ESTADO;
//            $http.get(urlCidade).success(function (resposta) {
//                $scope.listaCidade = resposta;
//            });
//        });
//    };
//});

//app.controller('pessoaController', function ($scope, $http) {

//    let IDPessoa = $('#ID').val();

//    $scope.enderecos = [{}];

//    $scope.formasPagamento = [{}];

//    $scope.contatos = [];

//    $scope.GetCep = async function ($event) {
//        let element = angular.element($event.currentTarget);
//        let key = element.data('key');
//        let cep = $("#CEP" + key).val();
//        let response = await GetCepInfo(cep);
//        $("#Logradouro" + key).val(response.logradouro);
//        $("#estado" + key).val(response.uf).trigger('change');
//        carregarSelect2();
//    };

//    if (IDPessoa !== '') {
//        let url = "/Ajax/Contatos?IDPessoa=" + IDPessoa;
//        $http.get(url).success(function (response) {
//            $scope.contatos = response;
//        });
//    }

//    if (IDPessoa !== '') {
//        let url = "/Ajax/Enderecos?IDPessoa=" + IDPessoa;
//        $http.get(url).success(function (response) {
//            $scope.enderecos = response;
//        });
//    }

//    $scope.addContato = function () {
//        $scope.contatos.push({});
//    };

//    let elementoExcluirContato = 0;
//    let listaTipoContatoDoBloco = [];
//    $scope.removeContatoAtual = function ($event, id = null) {
//        if (id !== null) {
//            let resultConfirm = confirm("Deseja realmente remover este contato?");
//            if (!resultConfirm) {
//                return;
//            }
//        }
//        let element = angular.element($event.currentTarget);
//        elementoExcluir = element.attr('data-componente');
//        $scope.contatos.splice(elementoExcluir, 1);
//        listaTipoContatoDoBloco.splice(elementoExcluir, 1);
//        if (id !== '') {
//            $("#contatosExcluidos").append("<input type='hidden' name='contatosExcluidos[" + elementoExcluirContato + "]' value='" + id + "' />");
//            elementoExcluirContato++;
//        }
//    };

//    $scope.addEndereco = function () {
//        $scope.enderecos.push({});
//    };

//    let listaCidadeDoBloco = [];
//    let listaTipoEnderecoDoBloco = [];
//    let listaEstadoBloco = [];
//    let elementoExcluirEndereco = 0;
//    $scope.removeEnderecoAtual = function ($event, id = null) {
//        if (id !== null) {
//            let resultConfirm = confirm("Deseja realmente remover este contato?");
//            if (!resultConfirm) {
//                return;
//            }
//        }
//        let element = angular.element($event.currentTarget);
//        elementoExcluir = element.attr('data-componente');
//        $scope.enderecos.splice(elementoExcluir, 1);
//        listaCidadeDoBloco.splice(elementoExcluir, 1);
//        listaTipoEnderecoDoBloco.splice(elementoExcluir, 1);
//        listaEstadoBloco.splice(elementoExcluir, 1);
//        if (id !== '') {
//            $("#enderecosExcluidos").append("<input type='hidden' name='enderecosExcluidos[" + elementoExcluirEndereco + "]' value='" + id + "' />");
//            elementoExcluirEndereco++;
//        }
//    };

//    $scope.listaEstado = function () {
//        let urlEstado = "/ajax/BuscarListaEstado";
//        $http.get(urlEstado).success(function (response) {
//            $scope.listaEstado = response;
//        });
//    };

//    $scope.listarTipoContato = function (key) {
//        let url = "/ajax/BuscarListaTipoContato";
//        $http.get(url).success(function (response) {
//            listaTipoContatoDoBloco[key] = response;
//            listaTipoEnderecoDoBloco[key] = response;
//            $scope['listaTipoContato'] = listaTipoContatoDoBloco;
//            $scope['listaTipoEndereco'] = listaTipoEnderecoDoBloco;
//        });
//    };

//    $scope.editarCidade = function (Id, key) {
//        if (Id === '') {
//            return;
//        }
//        let urlCidade = "/ajax/BuscarCidadePorId/" + Id;
//        $http.get(urlCidade).success(function (response) {
//            listaEstadoBloco[key] = response.UF;
//            $scope['estado'] = listaEstadoBloco;
//            let urlEstado = "/ajax/BuscarListaCidade?estado=" + response.UF;
//            $http.get(urlEstado).success(function (response) {
//                listaCidadeDoBloco[key] = response;
//                $scope['listaCidade'] = listaCidadeDoBloco;
//            });
//        });
//    };

//    $(".enderecoContainer").on('change', '.estado', function () {
//        let estado = $(this).val();
//        let itemBloco = $(this).attr('data-estadoitem');
//        let url = "/ajax/BuscarListaCidade?estado=" + estado;
//        $http.get(url).success(function (response) {
//            listaCidadeDoBloco[itemBloco] = response;
//            $scope['listaCidade'] = listaCidadeDoBloco;
//        });
//    });

//    $scope.getDadosClientes = function () {
//        let cpf = $('#CPF').val();
//        let cpfFormatado = cpf.replace(/[^0-9]/g, '');
//        let url = "/ajax/BuscarDadosPessoaPorCnpjCpf?cnpjcpf=" + cpfFormatado;
//        $http.get(url).success(function (response) {
//            $('#Nome').val(response[0].NOME);
//            $("#InscricaoMunicipal").val(response[0].INSC_MUNICIPAL);

//            if (response[0].JF === "J") {
//                $("#InscricaoEstadual").val(response[0].INS_RG);
//                $("#Razao").val(response[0].RAZAO);

//                $("#Renda").val('');
//                $("#LocalTrabalho").val('');
//                $("#RG").val('');
//                $("#NomePai").val('');
//                $("#NomeMae").val('');
//                $("#DataNascimento").val('');


//                $scope.contatos[0] = { Email: response[0].EMAIL, Telefone: response[0].FONE };
//            } else {
//                $("#Renda").val(response[0].SALARIO);
//                $("#LocalTrabalho").val(response[0].ONDE_TRB);
//                $("#RG").val(response[0].INS_RG);
//                $("#NomePai").val(response[0].N_PAI);
//                $("#NomeMae").val(response[0].N_MAE);
//                $("#DataNascimento").val(response[0].DATA_NASC);

//                $("#InscricaoEstadual").val('');
//                $("#Razao").val('');

//                $scope.contatos[0] = { Email: response[0].EMAIL, Telefone: response[0].CELULAR };
//            }
//            $scope.enderecos[0] = { Logradouro: response[0].ENDERECO, Numero: response[0].NUMERO_END, CEP: response[0].CEP };
//        });
//    };


//    $scope.listaFornecedor = [];
//    $('body').on('keyup', '#camposPesquisaIDFornecedor', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaFornecedor('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDFornecedor');

//        }
//    });

//    $scope.buscarListaFornecedor = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
//        } else {
//            url += "BuscarListaFornecedorPorID?ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaFornecedor = response;

//            if (editar && response.length > 0) {
//                $('#IDFornecedor').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };

//    // Select2 Lista de Fornecedor Modal Filtrar por Periodo
//    $scope.listaFornecedorPeriodo = [];
//    $('body').on('keyup', '#camposPesquisaIDFornecedorPeriodo', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaFornecedorPeriodo('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDFornecedorPeriodo');

//        }
//    });

//    $scope.buscarListaFornecedorPeriodo = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
//        } else {
//            url += "BuscarListaFornecedorPorID?ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaFornecedorPeriodo = response;

//            if (editar && response.length > 0) {
//                $('#IDFornecedorPeriodo').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };

//    // Select2 Lista de Fornecedor Modal Filtrar por Pagamento Diário
//    $scope.listaFornecedorPagamentoDiario = [];
//    $('body').on('keyup', '#camposPesquisaIDFornecedorPagamentoDiario', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaFornecedorPagamentoDiario('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDFornecedorPagamentoDiario');
//        }
//    });

//    $scope.buscarListaFornecedorPagamentoDiario = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaFornecedor?Filtro=" + pesquisa;
//        } else {
//            url += "BuscarListaFornecedorPorID?ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaFornecedorPagamentoDiario = response;

//            if (editar && response.length > 0) {
//                $('#IDFornecedorPagamentoDiario').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };
//});

//app.controller('clienteController', function ($scope, $http) {

//    $scope.listaCliente = [];
//    $('body').on('keyup', '#camposPesquisaIDCliente', function (e) {
//        let elemento = $(this);
//        if (e.which === 13) {
//            var stringPesquisa = elemento.val();
//            $scope.buscarListaCliente('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDCliente');
//        }
//    });

//    $scope.buscarListaCliente = function (ID, pesquisa = "") {
//        let url = "/ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaCliente?Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaClientePorID?ID=" + ID;
//        }
//        $http.get(url).success(function (response) {
//            $scope.listaCliente = response;
//        });
//    };

//    // Modal Filtrar Conta por Período
//    $('body').on('keyup', '#camposPesquisaIDClienteFiltrarPorPeriodo', function (e) {
//        let elemento = $(this);
//        if (e.which === 13) {
//            var stringPesquisa = elemento.val();
//            $scope.buscarListaClienteFiltrarPorPeriodo('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDClienteFiltrarPorPeriodo');
//        }
//    });

//    $scope.buscarListaClienteFiltrarPorPeriodo = function (ID, pesquisa = "") {
//        let url = "/ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaCliente?Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaClientePorID?ID=" + ID;
//        }
//        $http.get(url).success(function (response) {
//            $scope.listaClienteFiltrarPorPeriodo = response;
//        });
//    };

//    // Modal Filtrar por Pagamento Diário
//    $('body').on('keyup', '#camposPesquisaIDClientePagamentoDiario', function (e) {
//        let elemento = $(this);
//        if (e.which === 13) {
//            var stringPesquisa = elemento.val();
//            $scope.buscarListaClientePagamentoDiario('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDClientePagamentoDiario');
//        }
//    });

//    $scope.buscarListaClientePagamentoDiario = function (ID, pesquisa = "") {
//        let url = "/ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaCliente?Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaClientePorID?ID=" + ID;
//        }
//        $http.get(url).success(function (response) {
//            $scope.listaClientePagamentoDiario = response;
//        });
//    };
//});

//app.controller('profissaoController', function ($scope, $http) {

//    $scope.listaProfissao = [];
//    $('body').on('keyup', '#camposPesquisaIDProfissao', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaProfissao('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDProfissao');
//        }
//    });


//    $scope.buscarListaProfissao = function (ID, pesquisa = "") {

//        let url = "/ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaProfissao?Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaProfissaoPorID?ID=" + ID;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaProfissao = response;
//        });
//    };
//});

//app.controller('paisController', function ($scope, $http) {

//    $scope.buscarListaPais = function () {
//        let url = "/ajax/BuscarListaPais";
//        $http.get(url).success(function (response) {
//            $scope.listaPais = response;
//        });
//    };
//});

//app.controller('atividadeEconomicaController', function ($scope, $http) {

//    $scope.listaAtividadeEconomica = [];
//    $('body').on('keyup', '#camposPesquisaIDAtividadeEconomica', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaAtividadeEconomica('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDAtividadeEconomica');
//        }
//    });

//    $scope.buscarListaAtividadeEconomica = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaAtividadeEconomica?Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaAtividadeEconomicaPorID?ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaAtividadeEconomica = response;
//            if (editar && response.length > 0) {
//                $('#IDAtividadeEconomica').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };
//});

//app.controller('carteiraBancariaController', function ($scope, $http) {

//    $scope.editarCarteiraBancaria = function (Id) {
//        $("#formulario").modal();
//        let url = "/CarteiraBancaria/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Cedente = response.Cedente;
//            $scope.Carteira = response.Carteira;
//            $scope.IDContaBancaria = response.IDContaBancaria;
//            $scope.IDTipoDocumentoBanco = response.IDTipoDocumentoBanco;
//        });
//    };

//    $scope.listaContaBancaria = function () {
//        let url = "/Ajax/BuscarListaContaBancaria";
//        $http.get(url).success(function (response) {
//            $scope.listaDeContaBancaria = response;
//        });
//    };

//    $scope.listaTipoDocumentoBanco = function () {
//        let url = "/Ajax/BuscarListaTipoDocumentoBanco";
//        $http.get(url).success(function (response) {
//            $scope.listaDeTipoDocumentoBanco = response;
//        });
//    };
//});


//app.controller('contasPagarController', function ($scope, $http) {

//    $scope.baixarContaPagar = function (ID, Fornecedor) {
//        $("#formulario").modal();
//        $scope.Id = ID;
//        $scope.Fornecedor = Fornecedor;
//    };

//    $('#IDFormaPagamento').on('change', function () {
//        let tipoPagamento = $('#IDFormaPagamento option:selected').data('tipopagamento');

//        if (tipoPagamento === 'Cheque') {
//            $('#NumeroCheque').removeAttr('disabled');
//        } else {
//            $('#NumeroCheque').attr('disabled', 'disabled');
//        }
//    });

//    $scope.listaDespesaReceita = function () {
//        let url = "/Ajax/BuscarListaDespesaReceita?Tipo=D";
//        $http.get(url).success(function (response) {
//            $scope.listaDeDespesaReceita = response;
//        });
//    };

//    $scope.listaLocalLancamento = function () {
//        let url = "/Ajax/BuscarListaLocalLancamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeLocalLancamento = response;
//        });
//    };

//    $scope.listaLancamento = function () {
//        let url = "/Ajax/BuscarListaLancamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeLancamento = response;
//        });
//    };

//    $scope.listaFormaPagamento = function () {
//        let url = "/Ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeFormaPagamento = response;
//        });
//    };

//    $scope.listaUtilizante = [];
//    $('body').on('keyup', '#camposPesquisaIDUtilizante', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {
//            var stringPesquisa = elemento.val();
//            $scope.buscarListaUtilizante('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDUtilizante');
//        }
//    });

//    $scope.buscarListaUtilizante = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaUtilizante?naoConsulta=0&Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaUtilizantePorID?naoConsulta=0&ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaUtilizante = response;

//            let itensGrupoTipoUtilizante = getValorColunaArray($scope.listaUtilizante, 'TipoUtilizante');
//            $scope.grupoTipoUtilizante = removerItensDuplicadosArray(itensGrupoTipoUtilizante);

//            $.each($scope.grupoTipoUtilizante, function (chaveGrupo, valorGrupo) {

//                let numeroTipoGrupo = valorGrupo;
//                let DescricaoGrupo;
//                if (valorGrupo === 0) {
//                    DescricaoGrupo = "Cliente";
//                }
//                if (valorGrupo === 1) {
//                    DescricaoGrupo = "Fornecedor";
//                }
//                if (valorGrupo === 2) {
//                    DescricaoGrupo = "Loja";
//                }
//                if (valorGrupo === 3) {
//                    DescricaoGrupo = "Patrimônio";
//                }
//                if (valorGrupo === 4) {
//                    DescricaoGrupo = "Funcionário";
//                }

//                $.each($scope.listaUtilizante, function (chaveUtilizante, valorUtilizante) {

//                    if (valorUtilizante.TipoUtilizante === numeroTipoGrupo) {
//                        let registros = { "Grupo": DescricaoGrupo, "Dados": valorUtilizante };
//                        $scope.grupoTipoUtilizante[chaveGrupo] = registros;
//                    }
//                });

//            });

//            if (editar && response.length > 0) {
//                $('#IDUtilizante').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };

//    //define o tipo de utilizante para o input hidden
//    $('#IDUtilizante').on('change', function () {

//        let tipoUtilizante = $('#IDUtilizante option:selected').data('tipoutilizante');
//        $('#TipoUtilizante').val(tipoUtilizante);
//    });
//});


//app.controller('contasReceberController', function ($scope, $http) {

//    $scope.baixarContaReceber = function (ID, Cliente) {
//        $("#formulario").modal();
//        $scope.Id = ID;
//        $scope.Cliente = Cliente;
//    };

//    $('#IDFormaPagamento').on('change', function () {
//        let tipoPagamento = $('#IDFormaPagamento option:selected').data('tipopagamento');

//        if (tipoPagamento === 'Cheque') {
//            $('#NumeroCheque').removeAttr('disabled');
//        } else {
//            $('#NumeroCheque').attr('disabled', 'disabled');
//        }
//    });

//    $scope.listaLocalLancamento = function () {
//        let url = "/Ajax/BuscarListaLocalLancamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeLocalLancamento = response;
//        });
//    };

//    $scope.listaDespesaReceita = function () {
//        let url = "/Ajax/BuscarListaDespesaReceita?Tipo=C";
//        $http.get(url).success(function (response) {
//            $scope.listaDeDespesaReceita = response;
//        });
//    };

//    $scope.listaFormaPagamento = function () {
//        let url = "/Ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeFormaPagamento = response;
//        });
//    };

//    // Listar Forma Pagamento Relatório Contas Pagas Modal
//    $scope.listaFormaPagamentoDiario = function () {
//        let url = "/Ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeFormaPagamentoDiario = response;
//        });
//    };
//});

//app.controller('lancamentoCaixaController', function ($scope, $http) {
//    $scope.listaDespesaReceita = function () {
//        let url = "/Ajax/BuscarListaDespesaReceita";
//        $http.get(url).success(function (response) {
//            $scope.listaDeDespesaReceita = response;
//        });
//    };

//    $scope.listaFormaPagamento = function () {
//        let url = "/Ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeFormaPagamento = response;
//        });
//    };

//    $scope.listaCaixa = function () {
//        let url = "/Ajax/BuscarListaCaixa";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCaixa = response;
//        });
//    };

//    $('#IDCaixa').change(function () {
//        AtualizaIDAbertura();
//    });

//    function AtualizaIDAbertura() {
//        let IDAbrirCaixa = $('#IDCaixa option:selected').data('idabertura');
//        $('#IDAberturaCaixa').val(IDAbrirCaixa);
//    }
//});

//app.controller('lancamentoBancoController', function ($scope, $http) {

//    $scope.IDConta = function (ID) {
//        $scope.abrirForm();
//        $("#IDContaBancaria").val(ID);
//    };

//    $scope.listaDespesaReceita = function () {
//        let url = "/Ajax/BuscarListaDespesaReceita?";
//        $http.get(url).success(function (response) {
//            $scope.listaDeDespesaReceita = response;
//            setTimeout(function () { AtualizaTipoDespesa(); }, 200);
//        });
//    };

//    $scope.listaLancamento = function () {
//        let url = "/Ajax/BuscarListaLancamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeLancamento = response;
//        });
//    };

//    $scope.listaFormaPagamento = function () {
//        let url = "/Ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeFormaPagamento = response;
//        });
//    };

//    $scope.listaUtilizante = [];
//    $('body').on('keyup', '#camposPesquisaIDUtilizante', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {
//            var stringPesquisa = elemento.val();
//            $scope.buscarListaUtilizante('', stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDUtilizante');
//        }
//    });

//    $scope.buscarListaUtilizante = function (ID, pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/";
//        if (ID === '' && pesquisa.length > 0) {
//            url += "BuscarListaUtilizante?naoConsulta=100&Nome=" + pesquisa;
//        } else {
//            url += "BuscarListaUtilizantePorID?naoConsulta=100&ID=" + ID;
//            editar = true;
//        }

//        $http.get(url).success(function (response) {
//            $scope.listaUtilizante = response;

//            let itensGrupoTipoUtilizante = getValorColunaArray($scope.listaUtilizante, 'TipoUtilizante');
//            $scope.grupoTipoUtilizante = removerItensDuplicadosArray(itensGrupoTipoUtilizante);

//            $.each($scope.grupoTipoUtilizante, function (chaveGrupo, valorGrupo) {

//                let numeroTipoGrupo = valorGrupo;
//                let DescricaoGrupo;
//                if (valorGrupo === 0) {
//                    DescricaoGrupo = "Cliente";
//                }
//                if (valorGrupo === 1) {
//                    DescricaoGrupo = "Fornecedor";
//                }
//                if (valorGrupo === 2) {
//                    DescricaoGrupo = "Loja";
//                }
//                if (valorGrupo === 3) {
//                    DescricaoGrupo = "Patrimônio";
//                }
//                if (valorGrupo === 4) {
//                    DescricaoGrupo = "Funcionário";
//                }

//                $.each($scope.listaUtilizante, function (chaveUtilizante, valorUtilizante) {

//                    if (valorUtilizante.TipoUtilizante === numeroTipoGrupo) {
//                        let registros = { "Grupo": DescricaoGrupo, "Dados": valorUtilizante };
//                        $scope.grupoTipoUtilizante[chaveGrupo] = registros;
//                    }
//                });

//            });

//            if (editar && response.length > 0) {
//                $('#IDUtilizante').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };
    
//    $scope.listaContaBancaria = function (IDConta) { 

//        let url = "/Ajax/BuscarListaContaBancaria?IDConta=" + IDConta;

//        $http.get(url).success(function (response) {
//            $scope.listaDeContaBancaria = response;
//        });      
//    };

//    $('#IDDespesaReceita').change(function () {
//        AtualizaTipoDespesa();
//    });

//    function AtualizaTipoDespesa() {
//        let valortipo = $('#IDDespesaReceita option:selected').data('tipodespesa');
//        $('#tipoDespesa').val(valortipo);
//    }
    
    
//    $('#IDUtilizante').change(function () {
//        AtualizaValorIDUtilizante();
//    });

//    function AtualizaValorIDUtilizante() {
//        let valortipo = $('#IDUtilizante option:selected').data('tipoutilizante');
//        $('#TipoUtilizante').val(valortipo);
//    }
//});

//app.controller('formaPagamentoVendaController', function ($scope, $http, helpers) {

//    let IDVenda = $('#ID').val();

//    $scope.listaFormaPagamento = function (IdFormaDefault) {
//        let url = "/Ajax/BuscarListaFormaPagamento";
//        $http.get(url).success(function (response) {
//            $scope.listaDeFormasPagamento = response;
//            let quantidadeSelecionada = response.filter((item, index) => { return item.ID === IdFormaDefault; });
//            $scope.FormaPagamento = quantidadeSelecionada[0].ID;
//        });
//    };

//    $scope.$watch('FormaPagamento', function () {
//        $scope.listaQuantidadeParcela($scope.FormaPagamento);
//    });

//    $scope.listaQuantidadeParcela = function (IdFormaPagamento) {
//        if (IdFormaPagamento !== undefined) {
//            let quantidade = [];
//            let formaPagamento = $scope.listaDeFormasPagamento.filter((item, index) => {
//                return item.ID === IdFormaPagamento;
//            });
//            for (let i = 1; i <= formaPagamento[0].QuantidadeParcelas; i++) {
//                quantidade.push(i);
//            }
//            $scope.numeroDeParcelas = quantidade;
//        }
//    };

//    $scope.pagamentoAdicionados = [];

//    function carregarParcelas() {
//        if (IDVenda !== '') {
//            $scope.IDVenda = IDVenda;
//            let url = "/Ajax/ParcelasVenda?IDVenda=" + IDVenda;
//            $http.get(url).success(function (response) {
//                $.each(response, function (index, item) {
//                    response[index].Valor = formataValorDecimal(item.Valor);
//                });
//                $scope.pagamentoAdicionados = response;
//                $scope.calcularValorPago();
//            });
//        }
//    }

//    $scope.$watch('TotalLiquido', function () {
//        $scope.calcularValorPago();
//    });

//    $scope.calcularValorPago = function () {
//        let valor = 0;
//        $scope.pagamentoAdicionados.forEach((item) => {
//            let valorItem = helpers.ConverterMoedaParaInteiro(item.Valor);
//            valor += valorItem;
//        });
//        $scope.ValorPago = helpers.ConverterInteiroParaMoeda(valor);
//        let valorTotalCompra = $scope.TotalLiquido.replace('.', '').replace(',', '');
//        let valorRestante = valorTotalCompra - valor;
//        $("#lblValorPago").html($scope.ValorPago);
//        $("#Valor").val(helpers.ConverterInteiroParaMoeda(valorRestante));
//        $("#lblValorRestante").html(helpers.ConverterInteiroParaMoeda(valorRestante));
//    };

//    carregarParcelas();

//    $('.parcela-table').on('click', '.cancelar', function () {
//        $(".parcelaCollapso").remove();
//    });

//    let IDParcela, valorParcela, vencimentoParcela, tipo;

//    $scope.abrirCollapseParcela = function ($event) {
//        $(".item-selecionado").removeClass('item-selecionado');
//        $(".parcelaCollapso").remove();

//        let element = angular.element($event.currentTarget);
//        let key = element.attr('data-componente');
//        let item = $("#trParcela" + key);
//        let conteudo = $("#editarParcelaBase").html();

//        tipo = element.attr('data-tipo');
//        IDParcela = $("#IDParcela" + key).attr('data-IDParcela');
//        valorParcela = $("#Valor" + key).attr('data-valor') ? $("#Valor" + key).attr('data-valor') : '0,00';
//        vencimentoParcela = $("#Vencimento" + key).attr('data-vencimento');

//        $(item).addClass('item-selecionado');
//        $(item).after('<tr class="parcelaCollapso item-selecionado">' + conteudo + '</tr>');
//        $("#ValorEdit").val(valorParcela);
//        $('#VencimentoEdit').val(vencimentoParcela);

//        loadMasks();
//    };

//    $('.parcela-table').on('click', '.salvar-item', function () {
//        editarParcela();
//    });

//    function editarParcela() {
//        let ValorVenda = $("#TotalLiquido").val();
//        let valor = $("#ValorEdit").val();
//        let vencimento = $('#VencimentoEdit').val();
//        let data = { IDVenda: IDVenda, ValorVenda: ValorVenda, IDParcela: IDParcela, Valor: valor, Vencimento: vencimento, Tipo: "editar" };
//        let url = "/Vendas/SalvarParcelaVenda";
//        $.post({
//            url: url,
//            data: data,
//            complete: () => {
//                carregarParcelas();
//            }
//        });
//    }

//    $scope.salvarParcela = function () {
//        let FormaPagamento = $scope.FormaPagamento;
//        let IDCliente = $("#IDCliente").val();
//        let Valor = $("#Valor").val();
//        let QuantidadeDeParcelas = $("#QuantidadeParcelas").val();
//        let ValorVenda = $("#TotalLiquido").val();
//        let data = { IDVenda: IDVenda, ValorVenda: ValorVenda, IDCliente: IDCliente, IDParcela: "", FormaPagamento: FormaPagamento, Valor: Valor, QuantidadeDeParcelas: QuantidadeDeParcelas };
//        let url = "/Vendas/SalvarParcelaVenda";
//        $.post({
//            url: url,
//            data: data,
//            complete: () => {
//                carregarParcelas();
//            }
//        });
//    };

//    $scope.removerParcela = ($event) => {

//        let resultConfirm = confirm("Deseja realmente remover esta parcela?");
//        if (!resultConfirm) {
//            return;
//        }

//        let element = angular.element($event.currentTarget);
//        let key = element.attr('data-componente');
//        let IDParcela = $("#IDParcela" + key).attr('data-IDParcela');
//        let data = { IDVenda: IDVenda, IDParcela: IDParcela };
//        $.post({
//            url: '/Vendas/RemoverParcelaVenda',
//            data: data,
//            complete: () => {
//                setTimeout(carregarParcelas(), 1000);
//            }
//        });
//    };
//});

//app.controller('vendasController', function ($scope, $http, $filter, helpers) {

//    $scope.modelo = "adicionados";

//    let IDVenda = $('#ID').val();

//    $scope.mudarLista = function () {
//        if ($('#Pesquisa').val().length >= 3) {
//            if ($scope.modelo === 'filtro')
//                $scope.modelo = 'adicionados';
//            else
//                $scope.modelo = 'filtro';
//        } else {
//            $('#Pesquisa').focus();
//        }
//    };

//    $scope.produtosFiltrados = [];
//    $scope.produtosAdicionados = [];

//    function carregarLista() {
//        if (IDVenda !== '') {
//            $scope.IDVenda = IDVenda;
//            let url = "/Ajax/ItensVenda?IDVenda=" + IDVenda;
//            $http.get(url).success(function (response) {
//                $.each(response, function (index, value) {
//                    response[index].Quantidade = formataValorInteiro(value.Quantidade);
//                    response[index].ValorUnitario = formataValorDecimal(value.ValorUnitario);
//                    response[index].ValorDesconto = formataValorDecimal(value.ValorDesconto);
//                    response[index].ValorAcrescimo = formataValorDecimal(value.ValorAcrescimo);
//                    response[index].ValorTotal = formataValorDecimal(value.ValorTotal);
//                });
//                $scope.produtosAdicionados = response;
//                $scope.modelo = 'adicionados';
//                $('#Pesquisa').val('');
//                setarMascaraDecimalText();
//                $scope.calcularValoresFinais();
//            });
//        }
//    }

//    carregarLista();

//    $scope.pesquisar = function () {
//        let pesquisa = $('#Pesquisa').val();
//        if (pesquisa.length >= 3) {
//            $scope.modelo = 'filtro';
//            let url = "/Ajax/ListarProdutos?filtro=" + pesquisa;
//            $http.get(url).success(function (response) {
//                $.each(response, function (index, value) {
//                    response[index].PrecoVenda1 = formataValorDecimal(value.PrecoVenda1);
//                    response[index].EstoqueLoja = formataValorDecimal(value.EstoqueLoja);
//                });
//                $scope.produtosFiltrados = response;
//            });
//        } else {
//            $scope.modelo = 'adicionados';
//        }
//    };

//    $('.mainTable').on('click', '.cancelar', function () {
//        $(".produtoCollapso").remove();
//    });

//    let IDProduto, IDItem, tipo;
//    $scope.IDTipoProduto = 0;

//    $('.calcularvalor').on('keyup', function () {
//        let resultado = calcularTotal($scope.Quantidade, $scope.ValorUnitario, $scope.ValorDesconto, $scope.ValorAcrescimo);
//        $('#ValorTotal').val(resultado);
//    });

//    $scope.changeTipoProduto = function ($event) {
//        let element = angular.element($event.currentTarget);
//        $scope.IDTipoProduto = element.attr('value');
//    };

//    $scope.abrirModal = function ($event) {
//        $scope.IDTipoProduto = undefined;
//        $('#adicionarProduto').modal();
//        let element = angular.element($event.currentTarget);
//        let key = element.attr('data-componente');
//        let IDMultiplaUnidade = $("#IDMultiplaUnidade" + key).attr('data-IDMultiplaUnidade');
//        let IDGradeLoteProduto = $("#IDGradeLoteProduto" + key).attr('data-IDGradeLoteProduto');
//        if (IDMultiplaUnidade !== '') {
//            $scope.IDTipoProduto = IDMultiplaUnidade;
//        } else if (IDGradeLoteProduto !== '') {
//            $scope.IDTipoProduto = IDGradeLoteProduto;
//        }
//        tipo = element.attr('data-tipo');
//        IDItem = $("#IDItem" + key).attr('data-IDItem');
//        IDProduto = $("#IDProduto" + key).attr('data-IDProduto');
//        $scope.Descricao = $("#Descricao" + key).attr('data-Descricao');
//        $scope.TipoProduto = $("#TipoProduto" + key).attr('data-TipoProduto');
//        $scope.Quantidade = $("#Quantidade" + key).attr('data-Quantidade') ? parseInt($("#Quantidade" + key).attr('data-Quantidade')) : 1;
//        $scope.ValorUnitario = $("#ValorUnitario" + key).attr('data-ValorUnitario') ? $("#ValorUnitario" + key).attr('data-ValorUnitario') : "0,00";
//        $scope.ValorDesconto = $("#ValorDesconto" + key).attr('data-ValorDesconto') ? $("#ValorDesconto" + key).attr('data-ValorDesconto') : "0,00";
//        $scope.ValorAcrescimo = $("#ValorAcrescimo" + key).attr('data-ValorAcrescimo') ? $("#ValorAcrescimo" + key).attr('data-ValorAcrescimo') : "0,00";
//        $scope.ValorTotal = $("#ValorTotal" + key).attr('data-ValorTotal') ? $("#ValorTotal" + key).attr('data-ValorTotal') : $scope.ValorUnitario;

//        if ($scope.TipoProduto === '1') {
//            let url = "/ajax/ListaMultiplaUnidadePorProduto/" + IDProduto;
//            $http.get(url).success(function (response) {
//                if ($scope.IDTipoProduto === undefined) {
//                    $scope.IDTipoProduto = response[0].ID;
//                }
//                $scope.listItens = response;
//            });
//        } else if ($scope.TipoProduto === '2') {
//            let url = "/ajax/ListaLotePorProduto/" + IDProduto;
//            $http.get(url).success(function (response) {
//                if ($scope.IDTipoProduto === undefined) {
//                    $scope.IDTipoProduto = response[0].ID;
//                }
//                $scope.listItens = response;
//            });
//        } else if ($scope.TipoProduto === '3') {
//            let url = "/ajax/ListaGradePorProduto/" + IDProduto;
//            $http.get(url).success(function (response) {
//                if ($scope.IDTipoProduto === undefined) {
//                    $scope.IDTipoProduto = response[0].ID;
//                }
//                $scope.listItens = response;
//            });
//        }
//    };

//    $('.salvar-item').on('click', function () {
//        salvarItem(IDVenda, IDProduto, $scope.TipoProduto, $scope.IDTipoProduto, IDItem, $scope.Quantidade, $scope.ValorDesconto, $scope.ValorAcrescimo, tipo);
//    });

//    function salvarItem(IDVenda, IDProduto, TipoProduto, IDTipoProduto, IDItem, Quantidade, Desconto, Acrescimo, Tipo) {
//        let url = "/Vendas/SalvarItemVenda";
//        let data = { IDVenda: IDVenda, IDProduto: IDProduto, TipoProduto: TipoProduto, IDTipoProduto: IDTipoProduto, IDItem: IDItem, Quantidade: Quantidade, Desconto: Desconto, Acrescimo: Acrescimo, Tipo: Tipo };
//        $.post({
//            url: url,
//            data: data,
//            complete: () => {
//                $('#adicionarProduto').modal('hide');
//                carregarLista();
//            }
//        });
//    }

//    $scope.removerProduto = ($event) => {
//        let resultConfirm = confirm("Deseja realmente remover este produto?");
//        if (!resultConfirm) {
//            return;
//        }
//        let element = angular.element($event.currentTarget);
//        let key = element.attr('data-componente');
//        let IDItem = $("#Item" + key).attr('data-value');
//        let Tipo = $("#Tipo" + key).attr('data-value');
//        let data = { IDVenda: IDVenda, IDItem: IDItem, Tipo: Tipo };
//        $.post({
//            url: '/Vendas/RemoverItemVenda',
//            data: data,
//            complete: () => {
//                setTimeout(carregarLista(), 1000);
//            }
//        });
//    };

//    $scope.calcularValoresFinais = function () {
//        let ValorBruto = 0;
//        let ValorLiquido = 0;
//        let Descontos = 0.0;
//        let Acrescimos = 0;
//        $scope.produtosAdicionados.forEach((item) => {
//            let itemDesconto = helpers.ConverterMoedaParaInteiro(item.ValorDesconto);
//            let itemAcrescimo = helpers.ConverterMoedaParaInteiro(item.ValorAcrescimo);
//            ValorBruto = ValorBruto + parseInt(item.Quantidade) * helpers.ConverterMoedaParaInteiro(item.ValorUnitario);
//            ValorLiquido = ValorLiquido + helpers.ConverterMoedaParaInteiro(item.ValorTotal);
//            Descontos = Descontos + itemDesconto;
//            Acrescimos = Acrescimos + itemAcrescimo;
//        });
//        $scope.TotalBruto = helpers.ConverterInteiroParaMoeda(ValorBruto);
//        $scope.TotalDesconto = helpers.ConverterInteiroParaMoeda(Descontos);
//        $scope.TotalAcrescimo = helpers.ConverterInteiroParaMoeda(Acrescimos);
//        $scope.TotalLiquido = helpers.ConverterInteiroParaMoeda(ValorLiquido);
//        $("#TotalLiquido").val(ValorLiquido);
//    };

//    function calcularTotal(_quantidade, _valorUnitario, _valorDesconto, _valorAcrescimo) {
//        let quantidade = _quantidade;
//        let valorUnitario = _valorUnitario.replace('.', '').replace(',', '.');
//        let valorDesconto = _valorDesconto.replace('.', '').replace(',', '.');
//        let valorAcrescimo = _valorAcrescimo.replace('.', '').replace(',', '.');

//        let valorAcrescimoFloat = parseFloat(valorAcrescimo);
//        if (isNaN(valorAcrescimoFloat))
//            valorAcrescimoFloat = 0;

//        let valorBruto = quantidade * valorUnitario;
//        let valorComAcrescimo = parseFloat(valorBruto) + valorAcrescimoFloat;
//        let valorLiquido = valorComAcrescimo - valorDesconto;

//        let total = valorLiquido < 0 ? 0 : valorLiquido;

//        return helpers.formatarMoeda(total);
//    }

//    $scope.calcularValoresFinais();
//});

//app.controller('relatoriosController', function ($scope, $http) {

//    // Mostrar Modais
//    $('#relatorio-aniversariante').on('click', function () {
//        $('#modalAniversariante').modal();
//    });

//    $('#relatorio-localidade').on('click', function () {
//        $('#modalLocalidade').modal();
//    });

//    $('#relatorio-forma-pagamento').on('click', function () {
//        $('#modalFiltrarPorFormaPagamento').modal();
//    });

//    $('#relatorio-pagamento-diario').on('click', function () {
//        $('#modalFiltrarPorPagamentoDiario').modal();
//    });

//    $('#relatorio-fornecedor').on('click', function () {

//        //let url = '/ContasPagar/FiltrosModalRelatorios/ModalFiltrarPorFornecedor';
//        //$http.get(url).success(function (response) {
//        //    $('#includeModal').html(response);

//        //    $('#modalFiltrarPorFornecedor').modal();
//        //}); 

//        //ocultaModal();

//        //let conteudoOriginal = $('#modalFiltrarPorFornecedor').text();
//        //let conteudoDecodeBase64 = atob(conteudoOriginal);
//        //$('#modalFiltrarPorFornecedor').html(conteudoDecodeBase64);

//        $('#modalFiltrarPorFornecedor').modal();

//        //ocultaModal();
//    });

//    $('#relatorio-periodo').on('click', function () {
//        //$scope.viewModelRelatorio = "'/ContasPagar/FiltrosModalRelatorios/ModalFiltrarPorPeriodo'";
//        //$('#modalFiltrarPorFornecedor').hide('ng-include', "'/ContasPagar/FiltrosModalRelatoriosPeriodo'");

//        //ocultaModal();

//        //let conteudoOriginal = $('#modalFiltrarPorPeriodo').html();
//        //let conteudoDecodeBase64 = atob(conteudoOriginal); 
//        //$('#modalFiltrarPorPeriodo').html(conteudoDecodeBase64);
//        //debugger
//        $('#modalFiltrarPorPeriodo').modal();

//        //ocultaModal();

//        //let url = '/ContasPagar/FiltrosModalRelatorios/ModalFiltrarPorPeriodo';
//        //$http.get(url).success(function (response) {
//        //    $('#includeModal').html(response);

//        //    $('#modalFiltrarPorPeriodo').modal();
//        //}); 
//    });

//    // Modais de Contas a Receber
//    $('#relatorio-cliente-receber').on('click', function () {
//        $('#modalFiltrarPorCliente').modal();
//    });

//    $('#relatorio-periodo-receber').on('click', function () {
//        $('#modalFiltrarPorPeriodoReceber').modal();
//    });

//    $('#relatorio-forma-pagamento-receber').on('click', function () {
//        $('#modalFiltrarPorFormaPagamentoReceber').modal();
//    });

//    $('#relatorio-pagamento-diario-receber').on('click', function () {
//        $('#modalFiltrarPorPagamentoDiarioReceber').modal();
//    });

//    $('#relatorio-kardex').on('click', function () {
//        $('#modalFiltrarPorKardex').modal();
//    });

//    // Cliente Filtrar por Aniversariante
//    var select = $('#Fim');
//    select.on('change', function () {
//        var inicio = $('#Inicio');
//        var fim = $('#Fim');
//        if (parseInt(fim.val()) < parseInt(inicio.val())) {
//            fim.val(inicio.val());
//            $('#Fim option[value="' + inicio.val() + '"]').attr({ selected: "selected" });
//        }
//    });

//    $scope.listaDiasDoMes = function () {
//        let url = "/Ajax/BuscarListaDiasDoMes";
//        $http.get(url).success(function (response) {
//            $scope.listaDeDiasDoMes = response;
//        });
//    };

//    $scope.listaMesesDoAno = function () {
//        let url = "/Ajax/BuscarListaMesesDoAno";
//        $http.get(url).success(function (response) {
//            $scope.listaDeMesesDoAno = response;
//        });
//    };
//});

//app.controller('despesaReceitaController', function ($scope, $http) {

//    $scope.editarDespesaReceita = function (Id) {
//        let url = "/DespesaReceita/ListarPorId/" + Id;
//        $http.get(url).success(function (response) {
//            $scope.ID = response.ID;
//            $scope.IDCentroCusto = response.IDCentroCusto;
//            $scope.Nome = response.Nome;
//            $scope.Tipo = response.Tipo;
//            $scope.Rotatividade = response.Rotatividade;
//            $scope.ParticipaDRE = response.ParticipaDRE;
//            $scope.CodigoNatureza = response.CodigoNatureza;

//            if ($scope.ParticipaDRE === "1") {
//                $scope.marcaCheckbox('ParticipaDRE');
//                $scope.ParticipaDREChecado = function () {
//                    return true;
//                };
//            } else {
//                $scope.desmarcaCheckbox('ParticipaDRE');
//                $scope.ParticipaDREChecado = function () {
//                    return false;
//                };
//            }
//        });
//    };

//    $scope.listaCentroCusto = function () {
//        let url = "/Ajax/BuscarListaCentroCusto";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCentroCusto = response;
//        });
//    };

//    $scope.listaCodigoNatureza = function () {
//        let url = "Ajax/BuscarListaCodigoNatureza";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCodigoNatureza = response;
//        });
//    };

//    $("#ParticipaDRE").change(function () {
//        $scope.alteraEstadoCheckBox('ParticipaDRE');
//    });
//});

//app.controller('multiplaUnidadeController', function ($scope, $http) {

//    $scope.FatorConversao = 1;
//    $scope.editarMultiplaUnidade = function (id) {
//        $("#formulario").modal();

//        let url = "/MultiplaUnidade/ListarPorId?Id=" + id;
//        $http.get(url).success(function (response) {
//            $scope.ID = response.ID;
//            $scope.CodigoBarra = response.CodigoBarra;
//            $scope.FatorConversao = response.FatorConversao;
//            $scope.MargemPrecoVenda = response.MargemPrecoVenda;
//            $scope.PesoBruto = response.PesoBruto;
//            $scope.PesoLiquido = response.PesoLiquido;
//            $scope.PrecoVenda = response.PrecoVenda;
//            $scope.Situacao = response.Situacao;
//            $scope.Unidade = response.Unidade;

//            if (response.Situacao === 1) {
//                $scope.Situacao = true;
//                $scope.marcaCheckbox('Situacao');
//            } else {
//                $scope.Situacao = false;
//                $scope.desmarcaCheckbox('Situacao');
//            }

//            if (response.Principal === "1") {
//                $("#FatorConversao").attr("disabled", "disabled");
//            } else if (response.Principal === "0") {
//                $("#FatorConversao").removeAttr("disabled");
//            } else {
//                $("#FatorConversao").removeAttr("disabled");
//            }
//        });
//    };

//    $scope.listaUnidadeDeMedida = function () {
//        let url = "/Ajax/BuscarListaUnidadeDeMedida";
//        $http.get(url).success(function (response) {
//            $scope.listaDeMedida = response;
//        });
//    };

//    $scope.atribuirMascara = function () {
//        setarMascaraDecimalText();
//        loadMasks();
//    };

//    $("#btnNovoCadastro").click(function () {

//        $scope.Situacao = true;
//        $scope.marcaCheckbox('Situacao');
//        let linhasTabela = jQuery("table tbody tr").length;
//        let item = $("#QuantidadeItem").val();

//        if (item === "0" || typeof item === "undefined") {
//            $("#FatorConversao").attr("disabled", "disabled");
//        } else {
//            $("#FatorConversao").removeAttr("disabled");
//        }

//        setTimeout(function () { atribuirMascaraFatorConversao(); }, 1);

//    });
//    function atribuirMascaraFatorConversao() {
//        let fatorConversao = $('input[name=FatorConversao]');
//        fatorConversao.val(1);
//        fatorConversao.attr("onblur", 'if(this.value == "" || this.value == "0" || this.value == "1" ) {this.value = "1";}');
//        fatorConversao.attr("onfocus", "if(this.value == '0,00' || this.value == '0' || this.value == '1' ) {this.value = '';}");
//    }
//});

//app.controller('gradeProdutoController', function ($scope, $http) {

//    $scope.editarGradeProduto = function (id) {
//        $("#formulario").modal();

//        let url = "/GradeProduto/ListarPorId?Id=" + id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.CodigoBarra = response.CodigoBarra;
//            $scope.Numero = response.Numero;
//            $scope.Referencia = response.Referencia;
//            $scope.IDCor = response.IDCor;
//            $scope.Situacao = response.Situacao;

//            if (response.Situacao === "1") {
//                $scope.Situacao = true;
//                $scope.marcaCheckbox('Situacao');
//            } else {
//                $scope.Situacao = false;
//                $scope.desmarcaCheckbox('Situacao');
//            }
//        });
//    };

//    $scope.listaCores = function () {
//        let url = "/Ajax/BuscarListaCores";
//        $http.get(url).success(function (response) {
//            $scope.listaDeCores = response;
//        });
//    };

//    $scope.atribuirMascara = function () {
//        setarMascaraDecimalText();
//        loadMasks();
//    };

//    $("#btnNovoCadastro").click(function () {
//        $scope.Situacao = true;
//        $scope.marcaCheckbox('Situacao');
//    });
//});

//app.controller('loteProdutoController', function ($http, $scope) {

//    $scope.editarLoteProduto = function (id) {
//        $("#formulario").modal();

//        let url = "/LoteProduto/ListarPorId?Id=" + id;
//        $http.get(url).success(function (response) {
//            $scope.Id = response.ID;
//            $scope.Lote = response.Lote;
//            $scope.Validade = response.Validade;
//            $scope.Fabricacao = response.Fabricacao;
//            $scope.IDFabricante = response.IDFabricante;

//            if (response.Situacao === "1") {
//                $scope.Situacao = true;
//                $scope.marcaCheckbox('Situacao');
//            } else {
//                $scope.Situacao = false;
//                $scope.desmarcaCheckbox('Situacao');
//            }
//        });
//    };

//    $scope.listaMarca = function () {
//        let url = "/Ajax/BuscarListaMarca";
//        $http.get(url).success(function (response) {
//            $scope.listaDeMarca = response;
//        });
//    };

//    $scope.atribuirMascara = function () {
//        setarMascaraDecimalText();
//        loadMasks();
//    };

//    $("#btnNovoCadastro").click(function () {
//        $scope.Situacao = true;
//        $scope.marcaCheckbox('Situacao');
//    });
//});

//app.controller('kardexController', function ($http, $scope) {

//    $scope.listaProduto = [];
//    $('body').on('keyup', '#camposPesquisaIDProduto', function (e) {

//        let elemento = $(this);
//        if (e.which === 13) {

//            var stringPesquisa = elemento.val();
//            $scope.buscarListaProduto(stringPesquisa);
//            $scope.atualizaSelectPosPesquisa('IDProduto');

//        }
//    });

//    $scope.buscarListaProduto = function (pesquisa = "") {
//        let editar = false;
//        let url = "/Ajax/BuscarListaProduto?Filtro=" + pesquisa;

//        $http.get(url).success(function (response) {
//            $scope.listaProduto = response;

//            if (editar && response.length > 0) {
//                $('#IDProduto').val(response[0].ID).trigger('change.select2');
//            }
//        });
//    };
//});

/*
factores*/
app.factory('helpers', function ($filter) {
    function formatarMoeda(valor) {
        let valorItem = $filter('currency')(valor, '', true)
            .replace(/\./g, 'DECIMAL')
            .replace(/,/g, '.')
            .replace(/DECIMAL/g, ',');
        return valorItem;
    }

    function ConverterInteiroParaMoeda(valor) {
        let valorString = valor.toString();
        let resultado = "";
        if (valorString.length === 1) {
            resultado = '0.0' + valorString;
            return formatarMoeda(resultado);
        }
        let primeiraParte = valorString.substr(0, valorString.length - 2);
        let segundaParte = valorString.substr(valorString.length - 2);
        resultado = primeiraParte + '.' + segundaParte;
        return formatarMoeda(resultado);
    }

    function ConverterMoedaParaInteiro(valor) {
        return parseInt(valor.replace('.', '').replace(',', ''));
    }

    return { formatarMoeda: formatarMoeda, ConverterInteiroParaMoeda: ConverterInteiroParaMoeda, ConverterMoedaParaInteiro: ConverterMoedaParaInteiro };
});

