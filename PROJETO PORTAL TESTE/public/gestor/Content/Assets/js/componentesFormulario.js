$(".ios").iosCheckbox();

$(document).ready(function () {
    $("select:not(.sem-select2)").select2();
    $('select:hidden:not(.sem-select2)').select2();
});

$(document).ready(function () {
    //evento depois que o modal abrir
    $('.modal:not(#modalConfirmaAcao,#modalConfirmaAcaoSimples)').on('shown.bs.modal', function () {

        recarregaSelect2();
        loadMasks();
        setarMascaraDecimalTextModal();

    });
});

function changeTipoDescontoAcrescimo() {
    let element = $("#formato");
    if (element.is(":checked")) {
        $("#valorDescontoAcrescimo").removeClass('mascara-dinheiro');
        $("#valorDescontoAcrescimo").addClass('mascara-comissao');
    } else {
        $("#valorDescontoAcrescimo").removeClass('mascara-comissao');
        $("#valorDescontoAcrescimo").addClass('mascara-dinheiro');
    }
    loadMasks();
}

function recarregaSelect2() {


    $(".modal").removeAttr('tabindex');
    $("select:not(.sem-select2)").each(function () {
        var self = $(this);
        if (self.val() !== null) {
            var select2Instance = self.data("select2");
            var resetOptions = select2Instance.options.options;
            self.select2(resetOptions);
        } else {
            self.select2();
        }
    });
}


//Marca ou desmarcar todos os itens nas permissoes
$('.checkboxPai').click(function () {
    var elemento = $(this).attr('name');
    if ($(this).is(':checked') === true) {
        $('.' + elemento).next().addClass('checked');
        var items = document.getElementsByClassName(elemento);
        for (index = 0; index < items.length; ++index) {
            items[index].setAttribute("checked", "checked");
        }
    } else {
        $('.' + elemento).removeAttr('checked');
        $('.' + elemento).next().removeClass('checked');
    }
});

//valida se a data é valida
$('.mascara-data').on('keyup', function () {

    var date = $(this).val();
    var valorDigitado = new Array;
    var ExpReg = new RegExp("(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[012])/[12][0-9]{3}");
    valorDigitado = date.split("/");
    erro = false;
    if (date.search(ExpReg) === -1) {
        erro = true;
    }

    if (date.length === 1 && (valorDigitado[0] > 1 && valorDigitado[0] < 10 && valorDigitado[0] !== '2' && valorDigitado[0] !== '3')) {
        $(this).val(0 + valorDigitado);
        console.log('aqui');
    }
   
    if (date.length === 2 && (valorDigitado[0] < 1 || valorDigitado[0] > 31)) {
        $(this).val(date.substring(0, date.length - 1));
    }

    if (date.length === 4 && (valorDigitado[1] > 1 && valorDigitado[1] < 10)) {
        $(this).val(date.substring(0, date.length - 1) + 0 + date.charAt(date.length - 1));
    }

    if (date.length === 5 && (valorDigitado[1] < 1 || valorDigitado[1] > 12)) {
        $(this).val(date.substring(0, date.length - 1));
    }

    if (date.length === 7 && (valorDigitado[2] < 1 || valorDigitado[2] > 2)) {
        $(this).val(date.substring(0, date.length - 1));
    }

    if (date.length === 10 && (valorDigitado[2] < 1900 || valorDigitado[2] > 2099)) {
        $(this).val(date.substring(0, date.length - 3));
    }
});

function carregarSelect2() {
    $(".select").select2();
}

let inputDinheiro = $('.mascara-dinheiro,.mascara-dinheiro2,.mascara-comissao');
FormataMascaraCampos(inputDinheiro, '0,00', false);

let inputInteiro = $('.mascara-inteiro,.mascara-sonumero,.mascara-peso');
FormataMascaraCampos(inputInteiro, '0', true);

function FormataMascaraCampos(elementoJquery, valorPadrao, eInteiro) {

    elementoJquery.each(function () {
        let input = $(this);
        let exemploValor = input.val();

        if (input.val() === '' || input.val() === null || input.val() === '0.00000') {
            input.val(valorPadrao);
        } else {

            if (eInteiro) {
                if (input.hasClass('mascara-inteiro')) {
                    let inputValor = input.val();
                    let novoValorFormatado = inputValor === "0,00" || inputValor === "" ? "0" : inputValor;
                    input.val(novoValorFormatado);
                } else {
                    let inputValor = formataValorInteiro(input.val());
                    let novoValorFormatado = inputValor === "0,00" || inputValor === "" ? "0" : inputValor;
                    input.val(novoValorFormatado);
                }

            } else {
                let inputValor = formataValorDecimal(input.val());
                input.val(inputValor);

            }
        }
        input.attr("onblur", 'if(this.value == "" || this.value == "0") {this.value = "' + valorPadrao + '";}');
        input.attr("onfocus", "if(this.value == '0,00' || this.value == '0' ) {this.value = '';}");



    });


}

function formataValorDecimal(valor) {
    let inputValor = valor;
    let quantidadeCaracteres = inputValor.length;
    let valorFormatado = inputValor.substr(0, quantidadeCaracteres - 3);
    return valorFormatado;
}

function formataValorInteiro(valor) {

    let inputValor = valor;
    let valoresFormatado = inputValor.split(",");
    let valorInteiro = valoresFormatado.length > 0 ? valoresFormatado[0] : inputValor;
    return valorInteiro;

}

function setarMascaraDecimalText() {
    $('.valorDecimalTexto').each(function () {
        let input = $(this).html();
        let casasDecimais = input.substr(input.indexOf(',') + 1);
        if (casasDecimais.length <= 2) {
            return;
        }
        $(this).html(formataValorDecimal(input));
    });
}


function setarMascaraDecimalTextModal() {

    let componenteHtml = $('input').filter('.valorDecimalTexto');

    for (var i = 0; i < componenteHtml.length; i++) {
        let campoInput = $(componenteHtml[i]);
        let input = campoInput.val();
        let casasDecimais = input.substr(input.indexOf(',') + 1);
        if (casasDecimais.length <= 2) {
            return;
        }
        let valor = formataValorDecimal(input);
        campoInput.val(valor);
    }

}

function loadMasks() {
    $('.mascara-data').mask('00/00/0000');
    $('.mascara-tempo').mask('00:00:00');
    $('.mascara-hora-minuto').mask('00:00');
    $('.mascara-data_tempo').mask('00/00/0000 00:00:00');
    $('.mascara-cep').mask('00000-000');
    $('.mascara-tel').mask('00000-0000');
    $('.mascara-ddd_tel').mask('(00) 0 0000-0000');
    $('.mascara-cpf').mask('000.000.000-00');
    $('.mascara-cnpj').mask('00.000.000/0000-00');
    $('.mascara-dinheiro').mask('000.000.000.000,00', { reverse: true });
    $('.mascara-comissao').mask('00,00', { reverse: true });
    $('.mascara-porcentagem').mask('00.00', { reverse: true });
    $('.mascara-dinheiro2').mask("#.##0,00", { reverse: true });
    $('.mascara-incricao_municipal').mask("0#", { maxlength: false }, { reverse: true });
    $(".mascara-inteiro").mask("999", { autoclear: false });
    $('.mascara-sonumero').mask("0#", { maxlength: false }, { reverse: true });
    $('.mascara-peso').mask("#0.000", { reverse: true });
}

loadMasks();


//inicia funcao cropit
$(function () {
    $('.image-editor').cropit({
        smallImage: 'stretch',
        minZoom: 'fit',
        maxZoom: 1.8,
        allowDragNDrop: false,
        enableOrientation: true
    });

    $('#salvaFoto').on('click', function () {

        var imageData = $('.image-editor').cropit('export');
        $('#previewFotoFuncionario').attr('src', imageData);
        $('#Base64Foto').val(imageData);
    });

});

function GerarCodigo(idElemento) {

    let numerosGerados = [];
    // Código do País.
    numerosGerados[0] = 7;
    numerosGerados[1] = 8;
    numerosGerados[2] = 9;
    numerosGerados[3] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[4] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[5] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[6] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[7] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[8] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[9] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[10] = Math.floor(Math.random() * 9) + 1;
    numerosGerados[11] = Math.floor(Math.random() * 9) + 1;

    let somaPares = numerosGerados[1] + numerosGerados[3] + numerosGerados[5] + numerosGerados[7] + numerosGerados[9] + numerosGerados[11];
    let somaImpares = numerosGerados[0] + numerosGerados[2] + numerosGerados[4] + numerosGerados[6] + numerosGerados[8] + numerosGerados[10];
    let resultado = somaImpares + somaPares * 3;
    let digitoVerificador = 10 - resultado % 10;
    digitoVerificador = digitoVerificador === 10 ? 0 : digitoVerificador;
    numerosGerados[12] = digitoVerificador;
    let numeroCodigoDeBarras = '';
    numerosGerados.forEach(function (x) {
        numeroCodigoDeBarras += x;
    });

    if ($(idElemento).prop('tagName') === 'BUTTON') {
        let idElementoBotao = $(idElemento).attr('data-template');

        $('#' + idElementoBotao).val(numeroCodigoDeBarras);
    } else {
        let elemento = $('#' + idElemento);
        $('#' + idElemento).val(numeroCodigoDeBarras);
    }


}

function carregaInputFile(idComponente) {

    $('#' + idComponente + '').trigger('click');
}

$('.datepicker').datepicker({
    format: "dd/mm/yyyy",
    language: "pt-BR",
    forceParse: true,
    autoclose: true
});


function formataDataPortugues(dataCompletaAmericano) {

    let ano = dataCompletaAmericano.substr(0, 4);
    let mes = dataCompletaAmericano.substr(5, 2);
    let dia = dataCompletaAmericano.substr(8, 2);
    let dataCompleta = dia + '/' + mes + '/' + ano;

    return dataCompleta;
}

function AlternaCamposFormPessoaFJ() {

    let FisicaJuridica = $("#PFJ").attr("checked") ? 'pJuridica' : 'pFisica';

    $('.componentePFJ').each(function (chave, valor) {

        let componente = $(this);
        if (componente.hasClass(FisicaJuridica)) {
            componente.removeAttr('disabled');
            if (componente.attr('type') === 'checkbox') {
                componente.next().removeClass("disabled");
            } let contribuinte = $('#ContribuinteICMS');
        }
        else {
            if (componente.attr('type') === 'checkbox') {
                componente.next().addClass("disabled").removeClass("checked");
            }
            componente.attr('disabled', 'disabled');
        }
    });

    if (FisicaJuridica === 'pJuridica') {
        console.log('juridica');
        $('#labelNome').text('Nome Fantasia *');
        $('#labelCNPJ').text('CNPJ *');
        $('#CPF').removeClass('mascara-cpf').addClass('mascara-cnpj');
    }
    else {
        $('#labelNome').text('Nome *');
        $('#labelCNPJ').text('CPF *');
        $('#CPF').removeClass('mascara-cnpj').addClass('mascara-cpf');
    }

    loadMasks();
}

$("#PFJ").next().on('click', function () {
    AlternaCamposFormPessoaFJ();
});

function EnableAndDisablePFJFields(limpar = true) {
    let pj = $("#PFJ").attr("checked") ? true : false;
    $('.frmAjax input:not([type="radio"]), textarea, select').each(function (chave, valor) {
        let componente = $(this);
        let nomeComponente = componente.attr('Name');

        let camposParaDesabilitarPJ = ["RG", "Profissao", "Renda", "LocalTrabalho", "DataNascimento", "NomeMae", "NomePai"];
        let camposParaDesabilitarPF = ["Razao", "ContribuinteICMS"];

        if (pj) {
            camposParaDesabilitarPJ.forEach((item) => {
                if (nomeComponente === item) {
                    componente.attr("disabled", true);
                    if (limpar)
                        componente.val('');
                }
            });
            camposParaDesabilitarPF.forEach((item) => {
                if (nomeComponente === item) {
                    if (componente.hasClass("desabilitarCheck")) {
                        componente.next().removeClass("disabled");
                    }
                    componente.attr("disabled", false);
                    if (limpar)
                        componente.val('');
                }
            });
        } else {
            camposParaDesabilitarPF.forEach((item) => {
                if (nomeComponente === item) {
                    if (componente.hasClass("ios")) {
                        componente.next().addClass("disabled").removeClass("checked");
                    }
                    componente.attr("disabled", true);
                    if (limpar)
                        componente.val('');
                }
            });
            camposParaDesabilitarPJ.forEach((item) => {
                if (nomeComponente === item) {
                    componente.attr("disabled", false);
                    if (limpar)
                        componente.val('');
                }
            });
        }
    });
}

async function GetCepInfo(cep) {
    let retorno = "";
    await $.get({
        url: "https://viacep.com.br/ws/" + cep + "/json/",
        success: (response) => {
            retorno = response;
        }
    });
    return retorno;
}


//// Busca endereco
//$('#CEP').on('keyup', function (e) {
//    let cep = $(this).val();

//    if (cep.length == 9) {
//        $.ajax({
//            url: "https://viacep.com.br/ws/" + cep+"/json",
//            success: function (endereco) {



//                $("#Logradouro").val(endereco.logradouro);

//                $('#IDEstado').val(endereco.uf).trigger('change.select2');

//                $('#IDEstado').trigger('change');

//                let cidade = endereco.localidade.toUpperCase();

//                setTimeout(function () {
//                    let cidadeValorId = $('#IDCidade option:contains("' + cidade+'")').val();

//                    $('#IDCidade').val(cidadeValorId).trigger('change.select2');
//                }, 50);

//                let bairro = endereco.bairro;
//                console.log(bairro);
//                setTimeout(function () {
//                    let bairroValorId = $('#IDBairro option:contains("' + bairro + '")').val();

//                    $('#IDBairro').val(bairroValorId).trigger('change.select2');
//                }, 50);


//            }
//        });
//    }

//});






















//var $image = $('#image');

//$image.cropper({
//    aspectRatio: 4 / 3,
//    crop: function (event) {
//        //console.log(event.detail.x);
//        //console.log(event.detail.y);
//        //console.log(event.detail.width);
//        //console.log(event.detail.height);
//        //console.log(event.detail.rotate);
//        //console.log(event.detail.scaleX);
//        //console.log(event.detail.scaleY);
//        //console.log(event);
//    }
//});

////// Get the Cropper.js instance after initialized
//var cropper = $image.data('cropper');


//console.log(cropper);
////var cropper = $image.cropper('getCroppedCanvas').toDataURL();
////$().cropper('getCroppedCanvas').toDataURL() // base64 image
//debugger



//window.addEventListener('DOMContentLoaded', function () {
//    var image = document.querySelector('#image');
//    var minAspectRatio = 0.5;
//    var maxAspectRatio = 1.5;
//    var cropper = new Cropper(image, {
//        ready: function () {
//            var cropper = this.cropper;
//            var containerData = cropper.getContainerData();
//            var cropBoxData = cropper.getCropBoxData();
//            var aspectRatio = cropBoxData.width / cropBoxData.height;
//            var newCropBoxWidth;
//            if (aspectRatio < minAspectRatio || aspectRatio > maxAspectRatio) {
//                newCropBoxWidth = cropBoxData.height * ((minAspectRatio + maxAspectRatio) / 2);
//                cropper.setCropBoxData({
//                    left: (containerData.width - newCropBoxWidth) / 2,
//                    width: newCropBoxWidth
//                });
//            }
//        },
//        cropmove: function () {
//            var cropper = this.cropper;
//            var cropBoxData = cropper.getCropBoxData();
//            var aspectRatio = cropBoxData.width / cropBoxData.height;
//            if (aspectRatio < minAspectRatio) {
//                cropper.setCropBoxData({
//                    width: cropBoxData.height * minAspectRatio
//                });
//            } else if (aspectRatio > maxAspectRatio) {
//                cropper.setCropBoxData({
//                    width: cropBoxData.height * maxAspectRatio
//                });
//            }
//        },
//    });
//});




