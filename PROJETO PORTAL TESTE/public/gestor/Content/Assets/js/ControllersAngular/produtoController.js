app.controller('produtoController', function ($scope, $http) {

    $scope.listaCodigoDeBarras = [
        { 'ID': '', 'Gtin': '' }, { 'ID': '', 'Gtin': '' }
    ];

    $scope.addCodigo = function () {
        if ($scope.listaCodigoDeBarras.length < 4) {
            $scope.listaCodigoDeBarras.push({});
        }
    };

    $scope.ImagemProduto = [];
    $scope.ImagemProduto.push({});

    $scope.excluirCodigo = function ($event, index, Gtin) {

        if (index !== null) {
            let resultConfirm = confirm("Deseja realmente remover este item?");
            if (!resultConfirm) {
                return;
            }
        }

        let element = angular.element($event.currentTarget);
        elementoExcluir = element.attr('data-componente');
        $scope.listaCodigoDeBarras.splice(elementoExcluir, 1);
    };

    $scope.listaMarca = function () {
        let url = "/Ajax/BuscarListaMarca";
        $http.get(url).success(function (response) {
            $scope.listaDeMarca = response;
        });
    };

    $scope.listaCargo = function () {
        let url = "/Ajax/BuscarListaFuncionarioRepositor";
        $http.get(url).success(function (response) {
            $scope.listaDeCargo = response;
        });

    };

    $scope.listaGtin = function () {
        let IDProduto = $("#ID").val();
        if (IDProduto.length > 0) {
            let url = "/Ajax/ListarCodigoPorProduto?IDproduto=" + IDProduto;

            $http.get(url).success(function (response) {
                if (response.length > 0) {
                    $scope.listaCodigoDeBarras = response;
                }
            });
        }
    };

    $scope.IDGrupo = '';
    $scope.IDSubGrupo = '';
    $scope.IDDepartamento = '';

    $scope.listaDepartamento = function (IDEditar) {
        if (IDEditar.length > 0) {

            let urlBuscarID = "/Ajax/BuscarDepartamentoGrupoPorIdSubGrupo?IdSubGrupo=" + IDEditar;
            $http.get(urlBuscarID).success(function (response) {
                $scope.IDGrupo = response.IDGrupo;
                $scope.IDSubGrupo = response.IDSubGrupo;
                $scope.IDDepartamento = response.IDDepartamento;

                let urlDepartamento = "/Ajax/BuscarListaDepartamento";
                $http.get(urlDepartamento).success(function (response) {
                    $scope.listaDeDepartamento = response;

                    let urlGrupo = "/Ajax/BuscarListarGrupoPorDepartamento?IdDepartamento=" + $scope.IDDepartamento;
                    $http.get(urlGrupo).success(function (response) {
                        $scope.listaDeGrupo = response;

                        let url = "/Ajax/BuscarListarSubGrupPorGrupo?IdGrupo=" + $scope.IDGrupo;
                        $http.get(url).success(function (response) {
                            $scope.listaDeSubgrupo = response;
                        });
                    });
                });

            });

        } else {
            let url = "/Ajax/BuscarListaDepartamento";
            $http.get(url).success(function (responseDepartamento) {
                $scope.listaDeDepartamento = responseDepartamento;
                $('#IDDepartamento').select();

                let url = "/Ajax/BuscarListarGrupoPorDepartamento?IdDepartamento=" + responseDepartamento[0].ID;
                $http.get(url).success(function (responseGrupo) {
                    $scope.listaDeGrupo = responseGrupo;
                    $('#IDGrupo').select();

                    let url = "/Ajax/BuscarListarSubGrupPorGrupo?IdGrupo=" + responseGrupo[0].ID;
                    $http.get(url).success(function (response) {
                        $scope.listaDeSubgrupo = response;
                        $('#IDSubGrupo').select();

                    });
                });

            });
        }
    };
    $scope.atribuirMascara = function () {
        setarMascaraDecimalText();
        loadMasks();
    };
    $("#IDDepartamento").change(function () {
        $scope.listaGrupo();
    });

    $scope.listaGrupo = function () {
        let IDDepartamento = $('#IDDepartamento').val();
        let url = "/Ajax/BuscarListarGrupoPorDepartamento?IdDepartamento=" + IDDepartamento;
        $http.get(url).success(function (response) {
            $scope.listaDeGrupo = response;
            $('#IDGrupo').select();

            $scope.listaSubgrupo();
        });
    };

    $("#IDGrupo").change(function () {

        $scope.listaSubgrupo();
    });

    $scope.listaSubgrupo = function () {
        setTimeout(function () {
            let IDGrupo = $('#IDGrupo').val();

            let url = "/Ajax/BuscarListarSubGrupPorGrupo?IdGrupo=" + IDGrupo;
            $http.get(url).success(function (response) {
                $scope.listaDeSubgrupo = response;
                $('#IDSubGrupo').select();

            }, 180);
        });

    };

    $scope.atualizaPesquisaMercadologica = function () {
        $scope.listaDepartamento();
    };


    $scope.listaCategoria = function () {
        let url = "/Ajax/BuscarListaCategoria";
        $http.get(url).success(function (response) {
            $scope.listaDeCategoria = response;
        });
    };

    $scope.listaDeNcm = [];
    $('body').on('keyup', '#camposPesquisaIDNcm', function (e) {

        let elemento = $(this);
        if (e.which === 13) {

            var stringPesquisa = elemento.val();
            $scope.buscarListaNCM('', stringPesquisa);
            $scope.atualizaSelectPosPesquisa('IDNcm');

        }  
    });

    $scope.buscarListaNCM = function (ID, pesquisa = "") {
        let editar = false;
        let url = "/Ajax/";
        if (ID === '' && pesquisa.length > 0) {
            url += "BuscarListaNcm?Filtro=" + pesquisa;
        } else {
            url += "BuscarListaNcmPorID?ID=" + ID;
            editar = true;
        }

        $http.get(url).success(function (response) {
            $scope.listaDeNcm = response;

            if (editar && response.length > 0) {
                $('#IDNcm').val(response[0].ID).trigger('change.select2');
                setTimeout(function () { $scope.listaCest(); }, 100);
            }
        });

    };

    $("#IDNcm").change(function () {

        $scope.listaCest();
    });

    $scope.listaCest = function () {
        let ncm = $("#IDNcm option:selected").attr("data-template");
        let url = "/Ajax/BuscarCestPorNCM?NCM=" + ncm;
        $http.get(url).success(function (response) {
            $scope.listaDeCest = response;
        });
    };

    $scope.listaSituacaoProduto = function () {
        let url = "/Ajax/BuscarListaSituacaoProduto";
        $http.get(url).success(function (response) {
            $scope.listaDeSituacaoProduto = response;
        });
    };

    $scope.listaUnidadeDeMedida = function () {
        let url = "/Ajax/BuscarListaUnidadeDeMedida";
        $http.get(url).success(function (response) {
            $scope.listaDeMedida = response;
        });
    };

    $scope.listaTipoProdutoSped = function () {
        let url = "/Ajax/ListarTipoProdutoSPED";
        $http.get(url).success(function (response) {
            $scope.listaDeProdutoSped = response;
        });
    };

    $scope.listaTipoProduto = function () {
        let url = "/Ajax/ListarTipoProduto";
        $http.get(url).success(function (response) {
            $scope.listaDeTipoProduto = response;
            setTimeout(function () { $scope.alteraCamposUnidade(); }, 89);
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


    var enviarBalanca = $("#EnviarBalanca").is(":checked");
    if (enviarBalanca) {
        $scope.marcaCheckbox('EnviarBalanca');
        $scope.enviarBalanca = true;
    } else {
        $scope.desmarcaCheckbox('EnviarBalanca');
        $scope.enviarBalanca = false;
    }

    var tipoProducao = $("#TipoProducao").is(":checked");
    if (tipoProducao) {
        $scope.marcaCheckbox('TipoProducao');
        $scope.tipoProducao = true;
    } else {
        $scope.desmarcaCheckbox('TipoProducao');
        $scope.tipoProducao = false;
    }

    var indicadorEscalar = $("#IndicadorEscalar").is(":checked");
    if (indicadorEscalar) {
        $scope.marcaCheckbox('IndicadorEscalar');
        $scope.IndicadorEscalar = true;
    } else {
        $scope.desmarcaCheckbox('IndicadorEscalar');
        $scope.IndicadorEscalar = false;
    }



    $scope.alteraCamposUnidade = function () {

        var multiplaUnidade = $("#TipoProduto option:selected").val();

        if (parseInt(multiplaUnidade) === 1) {
            $('.desabilitarMultiplaUnidade').each(function (index, elemento) {
                let item = $(elemento);
                item.prop("disabled", true);
                if (item.prop('tagName') === 'INPUT') {
                    item.val('');
                }
            });

        } else {
            $('.desabilitarMultiplaUnidade').each(function (index, elemento) {
                let item = $(elemento);
                item.prop("disabled", false);
            });
        }
    };

    $("#TipoProduto").change(function () {
        $scope.alteraCamposUnidade();
    });

    $scope.tipoEstoque = function (IDProduto, tipoEstoque, nomeProduto, estoqueAtual) {

        $scope.abrirForm();
        $(".estoque").modal();
        $("#lblTitulo").html('Acerto Estoque');
        $("#lblDeposito").html('0,00');
        $("#lblLoja").html('0,00');
        $("#Nome").val(nomeProduto);
        $("#TipoEstoque").val(tipoEstoque);
        $("#IDProduto").val(IDProduto);
        $(".sub-itemProduto").addClass("ng-hide");
        $(".multiplaunidadeProduto").addClass("ng-hide");

        switch (tipoEstoque) {

            case "0":

                break;
            case "1":
                $(".multiplaunidadeProduto").removeClass("ng-hide");
                listaDeTipoProdutoMultiplaUnidade(IDProduto);

                break;
            case "2":
                $(".sub-itemProduto").removeClass("ng-hide");
                $("#lblTipoProduto").html('Produto de Lote');

                listaDeTipoProdutoLote(IDProduto);

                break;
            case "3":
                $(".sub-itemProduto").removeClass("ng-hide");
                $("#lblTipoProduto").html('Produto de Grade');
                listaDeTipoProdutoGrade(IDProduto);

                break;
            default:
                break;
        }


        editarEstoque(IDProduto);

        function editarEstoque(IDProduto) {
            let url = "/Ajax/BuscarDetalhesEstoquePorId?IDProduto=" + IDProduto;

            $http.get(url).success(function (response) {

                $("#ID").val(response.ID);
                $scope.IDMultiplaUnidade = response.IDMultiplaUnidade;
                $scope.IDGradeLote = response.IDGradeLoteProduto;
                $("#IDAcertoEstoque").val(response.IDAcertoEstoque);
                $("#MultiplaUnidade").val(response.MultiplaUnidade);
                if (tipoEstoque === "1") {
                    setTimeout(function () { AtualizaCampoMultiplaUnidade(); }, 30);
                }

                if (typeof response.IDMultiplaUnidade === "undefined") {
                    setTimeout(function () {
                        let ultimoOption = $('#IDMultiplaUnidade option:last');
                        let ultimoValor = ultimoOption.val();
                        $('#IDMultiplaUnidade').val(ultimoValor).trigger('change');
                    }, 60);

                }
            });
        }



        function listaDeTipoProdutoGrade(IdProduto) {

            let url = "/Ajax/listaProdutoEstoqueGrade?Id=" + IdProduto;
            $http.get(url).success(function (response) {
                $('#IDGradeLote').val(null).trigger("change");
                $scope.listaTipoProduto = response;
            });
        }

        function listaDeTipoProdutoLote(IdProduto) {
            let url = "/Ajax/listaProdutoEstoqueLote?Id=" + IdProduto;
            $http.get(url).success(function (response) {
                $('#IDGradeLote').val(null).trigger("change");
                $scope.listaTipoProduto = response;
            });
        }



        function listaDeTipoProdutoMultiplaUnidade(IdProduto) {
            let url = "/Ajax/ListaProdutoEstoqueMultiplaUnidade?Id=" + IdProduto;
            $http.get(url).success(function (response) {
                $('#IDMultiplaUnidade').val(null).trigger("change");
                $scope.listaTipoProdutoMultiplaUnidade = response;
                setTimeout(function () { AtualizaCampoMultiplaUnidade(); }, 30);
            });
        }


        function AtualizaCampoMultiplaUnidade() {

            let unidade = $('#IDMultiplaUnidade option:selected').data('unidade');
            let quantidade = $('#IDMultiplaUnidade option:selected').data('quantidade');
            let item = $('#IDMultiplaUnidade option:selected').data('item');
            $("#FatorConversao").val(quantidade);
            $("#Unidade").val(unidade);
            $("#Item").val(item);
        }

        $("#IDMultiplaUnidade").change(function () {
            AtualizaCampoMultiplaUnidade();
        });
    };

});