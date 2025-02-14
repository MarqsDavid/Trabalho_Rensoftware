app.controller('multiplaUnidadeController', function ($scope, $http) {

    $scope.FatorConversao = 1;
    $scope.editarMultiplaUnidade = function (id) {
        $("#formulario").modal();

        let url = "/MultiplaUnidade/ListarPorId?Id=" + id;
        $http.get(url).success(function (response) {
            $scope.ID = response.ID;
            $scope.CodigoBarra = response.CodigoBarra;
            $scope.FatorConversao = response.FatorConversao;
            $scope.MargemPrecoVenda = response.MargemPrecoVenda;
            $scope.PesoBruto = response.PesoBruto;
            $scope.PesoLiquido = response.PesoLiquido;
            $scope.PrecoVenda = response.PrecoVenda;
            $scope.Situacao = response.Situacao;
            $scope.Unidade = response.Unidade;

            if (response.Situacao === 1) {
                $scope.Situacao = true;
                $scope.marcaCheckbox('Situacao');
            } else {
                $scope.Situacao = false;
                $scope.desmarcaCheckbox('Situacao');
            }

            if (response.Principal === "1") {
                $("#FatorConversao").attr("disabled", "disabled");
            } else if (response.Principal === "0") {
                $("#FatorConversao").removeAttr("disabled");
            } else {
                $("#FatorConversao").removeAttr("disabled");
            }
        });
    };

    $scope.listaUnidadeDeMedida = function () {
        let url = "/Ajax/BuscarListaUnidadeDeMedida";
        $http.get(url).success(function (response) {
            $scope.listaDeMedida = response;
        });
    };

    $scope.atribuirMascara = function () {
        setarMascaraDecimalText();
        loadMasks();
    };

    $("#btnNovoCadastro").click(function () {

        $scope.Situacao = true;
        $scope.marcaCheckbox('Situacao');
        let linhasTabela = jQuery("table tbody tr").length;
        let item = $("#QuantidadeItem").val();

        if (item === "0" || typeof item === "undefined") {
            $("#FatorConversao").attr("disabled", "disabled");
        } else {
            $("#FatorConversao").removeAttr("disabled");
        }

        setTimeout(function () { atribuirMascaraFatorConversao(); }, 1);

    });
    function atribuirMascaraFatorConversao() {
        let fatorConversao = $('input[name=FatorConversao]');
        fatorConversao.val(1);
        fatorConversao.attr("onblur", 'if(this.value == "" || this.value == "0" || this.value == "1" ) {this.value = "1";}');
        fatorConversao.attr("onfocus", "if(this.value == '0,00' || this.value == '0' || this.value == '1' ) {this.value = '';}");
    }
});