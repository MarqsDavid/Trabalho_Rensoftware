/**
 * Esta variavel armazenara os campos que ocorreram erros em formularios. 
 */
let camposValidacaoForms = [];

$('.loand').hide();

$('.crud').submit(function (e) {

    if ($(".crud").length >= 1 && $(".form1").length >= 1) {
        form = $(".form1").attr('id');
        //alert(form);
        //return false;
    }
    else if ($(".crud").length >= 1 && $(".form2").length >= 1) {
        form = $(".form2").attr('id');
        //alert(form);
        //return false;
    }
    else if ($(".crud").length >= 1 && $(".form3").length >= 1) {
        form = $(".form3").attr('id');
        //alert(form);
        //return false;
    }
    else if ($(".crud").length >= 1 && $(".form4").length >= 1) {
        form = $(".form4").attr('id');
        //alert(form);
        //return false;
    }
    else {
        return false;
    }

    $('.loand').show();

    e.preventDefault();

    var dados = $(this).serialize();

    //** pega o valor do atributo param do form
    var param = $('#' + form + '').attr('param').replace(" ", "");
    var array = param.split(',');

    var tipo = array[0]; //** pega o valor do tipo (GET ou POST)   
    var url = array[1]; //** pega o valor do url 
    var redirect = array[2]; //** pega o valor do redirecionamento 

    $.ajax({

        url: url,
        type: tipo,
        data: dados,
        cache: false,
        success: function (result) {

            var res = result;

            var arrayRes = res.split('/');
            var tipoRes = arrayRes[0];
            var msg = arrayRes[1];

            verSession(msg);

            if (tipoRes != "!1" && tipoRes != "!2" && tipoRes != "!3" && tipoRes != "!car" && tipoRes != "!carrinho") {

                var icone = '<span class="glyphicon glyphicon-ban-circle"></span>';

                $('.alert').attr('style', 'display: block;');
                $('.alert').attr('class', 'alert alert-danger fade in');

                if ($('.alert-descricao').length >= 1) {
                    $('.alert-descricao').remove();
                }

                if ($('#alert-descricao').length >= 1) {
                    $('#alert-descricao').remove();
                }

                $('.alert').append('<div class="alert-descricao" id="alert-descricao">' + icone + ' ' + msg + '</div>');
                $('html, body').animate({ scrollTop: 0 }, 'slow');
            }
            else if (tipoRes === "!1") {
                var icone = '<span class="glyphicon glyphicon-ok"></span>';
                $('.alert').attr('style', 'display: block;');
                $('.alert').attr('class', 'alert alert-success fade in');

                if ($(".alert-descricao").length >= 1) {
                    $('.alert-descricao').remove();
                }

                $('.alert').append('<div class="alert-descricao">' + icone + ' ' + msg + '</div>');

                $('fieldset').hide();
                $('input[type="submit"]').remove();
                $('input[type=""]').remove();
                $('button[type="reset"]').remove();
                $('button[type="button"]').remove();
                $('button[type="submit"]').remove();
                $('.control-label').remove();

                if (!$('.modal-footer a').hasClass('btn_sair')) {
                    $('.modal-footer').append('<a href="' + redirect + '" class="btn btn-primary">Sair</a>');
                }

                $(".addParcela").hide();
                $('html, body').animate({ scrollTop: 0 }, 'slow');

                redirect

                setTimeout(function () {
                    window.location.href = redirect;
                }, 1000);
            }
            else if (tipoRes === "!2") {

                var icone = '<span class="glyphicon glyphicon-ok"></span>';
                $('.alert').attr('style', 'display: block;');
                $('.alert').attr('class', 'alert alert-success fade in');
                if ($(".alert-descricao").length >= 1) {
                    $('.alert-descricao').remove();
                }
                $('.alert').append('<div class="alert-descricao">' + icone + ' ' + msg + '</div>');

                $('input[type="submit"], input[type=""], input[type="reset"], button[type="button"], .form-group, .nav, .nav-tabs, #colorSelector, input, label, textarea, select, radios, small, h4').remove();
                $('.dadosCliente').remove();
                $('.modal-footer a').remove();
                $('.modal-footer').append('<a href="' + redirect + '" class="btn btn-primary">Sair</a>');
                $('html, body').animate({ scrollTop: 0 }, 'slow');

                setTimeout(function () {
                    window.location.href = redirect;
                }, 1000);
            }
            else if (tipoRes === "!3") {

                var icone = '<span class="glyphicon glyphicon-ok"></span>';
                $('input.codigos').val(null);
                $('.alert').attr('style', 'display: block;');
                $('.alert').attr('class', 'alert alert-success fade in');
                if ($(".alert-descricao").length >= 1) {
                    $('.alert-descricao').remove();
                }
                $('.alert').append('<div class="alert-descricao">' + icone + ' ' + msg + '</div>');

                $('.modal-body h4,p').hide();
                $('input[type="submit"], input[type=""], button[type="button"]').remove();
                $('.modal-footer').append('<a href="' + redirect + '" class="btn btn-primary">Sair</a>');

                setTimeout(function () {
                    window.location.href = redirect;
                }, 1000);
            }
            else if (tipoRes === "!car") {

                var icone = '<span class="glyphicon glyphicon-ok"></span>';
                $('.alert').attr('style', 'display: block;');
                $('.alert').attr('class', 'alert alert-success fade in');
                if ($(".alert-descricao").length >= 1) {
                    $('.alert-descricao').remove();
                }
                $('.alert').append('<div class="alert-descricao">' + icone + ' ' + msg + '</div>');
                $('html, body').animate({ scrollTop: 0 }, 'slow');

                setTimeout(function () {
                    window.location.href = redirect;
                }, 1000);
            } else if (tipoRes === "!carrinho") {
                var icone = '<span class="glyphicon glyphicon-ban-circle"></span>';
                var controle = 1000;
                var qtdItensLista = 0;
                var mensagem = '<ul>';

                arrayRes.forEach(function (v, i) {
                    if (i > 0 && i < controle) {
                        if (v == 'content') {
                            controle = i;
                        } else {
                            if (v.length > 3) {
                                qtdItensLista++;
                                mensagem += `<li style="list-style: none;">${icone} ${v}</li>`;
                            }
                        }
                    }
                });

                mensagem += '</ul>';

                camposValidacaoForms = arrayRes;
                arrayRes.forEach(function (val, ind) {
                    if (ind > controle) {
                        $(`input[name="${val}"]`).addClass('input_danger in');
                        $(`select[name="${val}"]`).addClass('input_danger in');
                        $(`button[data-id="${val}"]`).addClass('input_danger in');
                        $(`textarea[name="${val}"]`).addClass('input_danger in');
                    }
                });

                $('.alert').attr('style', 'display: block;');
                $('.alert').attr('class', 'alert alert-danger fade in');

                if ($('.alert-descricao').length >= 1) {
                    $('.alert-descricao').remove();
                }
                if ($('#alert-descricao').length >= 1) {
                    $('#alert-descricao').remove();
                }

                if (qtdItensLista > 0) {
                    $('.alert').append('<div class="alert-descricao" id="alert-descricao">' + mensagem + '</div>');
                    $('html, body').animate({ scrollTop: 0 }, 'slow');

                    setTimeout(function () {
                        $('.alert').attr('class', 'alert');
                        $('.alert').attr('style', 'display: none;');
                        $('#alert-descricao').remove();
                    }, 108000);
                } else {
                    $('.alert').attr('style', 'display: none;');
                    $('.alert').attr('class', 'alert alert-danger');
                }

                setTimeout(function () {
                    $('input.input_danger').removeClass('in');
                    $('select.input_danger').removeClass('in');
                    $('textarea.input_danger').removeClass('in');
                }, 15000);
            } else { }
        },
        beforeSend: function () {
            $('.bt-submit').attr('disabled', 'disabled');
            $('.bt-submit').attr('type', '');
            $('.loand').show();
        },
        complete: function (msg) {
            $('.bt-submit').prop("disabled", false);
            $('.bt-submit').attr('type', 'submit');
            $('.loand').hide();
        }
    });

    return false;

});

//** Adicionar intens no carrinho session


function AdicionarApp(tip, form, url, acao, codApp, urlRetorno = '') {
    var dados = $(this).serialize();

    var licenca = $('.' + codApp + 'lic').val();
    var adesao = $('.' + codApp + '').val();
    var mensalidade = $('.' + codApp + 'Add').val();
    var diaVencimento = $('.' + codApp + 'VENC').val();

    var adesaoUp = $('.' + codApp + 'up').text().replace("R$: ", " ");
    var keyApp = $('.key' + codApp).val();
    var vMsgRetorno = false;

    $.ajax({
        url: url,
        type: tip,
        data: {
            'acao': acao,
            'appLicenca': licenca,
            'appAdesao': adesao,
            'appMensalidade': mensalidade,
            'appAdesaoUp': adesaoUp,
            'diaVencimento': diaVencimento,
            'keyApp': keyApp
        },
        cache: false,
        success: function (result) {
            var res = result;
            
            var arrayRes = res.split('/');
            var msg = arrayRes[1];

            verSession(msg);

            if (arrayRes[0] == -1) {
                notifica("Alerta", 'Todos os parâmetros do item são obrigatório!', null, 'error', true);
                return false;
            }

            if (arrayRes[0] == -10) {
                notifica("", 'A quantidade de licenças informada não está prevista na tabela de preços do MD-e EasyRen!', null, 'error', true);
                return false;
            }

            if (arrayRes[0] == -20) {
                notifica("", 'O valor da mensalidade do MD-e EasyRen não pode ser inferior ao estipulado na tabela  de preços!', null, 'error', true);
                return false;
            }

            if (arrayRes[0] == -30) {
                notifica("", 'O valor da adesão do aplicativo informado não pode ser inferior ao estipulado na tabela  de preços!', null, 'error', true);
                return false;
            }

            if (acao == 'up') {
                vMsgRetorno = true;
            }

            else {
                vMsgRetorno = true;
                var qt = $('.item').attr('id');
                var qtAtuz = parseInt(qt) + 1;
                $('.item').html(qtAtuz + ' itens');
                $('.item').attr('id', qtAtuz);
            }

        },
        beforeSend: function () {
            $('.loand').show();
        },
        complete: function (msg) {
            $('.loand').hide();
            $('html, body').animate({ scrollTop: 0 }, 'slow');
            
            if (acao == 'up') {
                //  location.reload();
            } else {
                
                /**
                 *  Confirma retorno e redireciona 
                 */

                if (urlRetorno != '' && vMsgRetorno == true) {
                    setTimeout(function () {
                        window.location.href = urlRetorno;
                    }, 150);
                }

            }
        }
    });

    return false;
};

//** Remover uma unidade do item do carrinho session

function RemoverAppQt(tip, form, url, acao, codApp) {

    var dados = $(this).serialize();

    var adesao = $('.' + codApp + '').val();
    var mensalidade = $('.' + codApp + 'Add').val();
    var adesaoUp = $('.' + codApp + 'up').text().replace("R$: ", " ");

    $.ajax({

        url: url,
        type: tip,
        data: {
            'acao': acao,
            'appAdesao': adesao,
            'appMensalidade': mensalidade,
            'appAdesaoUp': adesaoUp
        },
        cache: false,
        success: function (result) {

            var res = result;

            var arrayRes = res.split('/');
            var msg = arrayRes[1];

            verSession(msg);

            if (acao == 'down') {

            }
            else {
                var qt = $('.item').attr('id');
                var qtAtuz = parseInt(qt) - 1;

                if (qtAtuz > 0) {
                    $('.item').html(qtAtuz + ' itens');
                    $('.item').attr('id', qtAtuz);
                }
                else {

                }
            }

        },
        beforeSend: function () {
            $('.loand').show();
        },
        complete: function (msg) {
            $('.loand').hide();
            $('html, body').animate({ scrollTop: 0 }, 'slow');

            if (acao == 'down') {
                location.reload();
            }
        }
    });

    return false;
};


//** Remover inten do carrinho

function RemoverApp(tip, url, codApp) {

    $.ajax({
        url: url,
        type: tip,
        cache: false,
        success: function (result) {

            var res = result;

            var arrayRes = res.split('/');
            var msg = arrayRes[1];

            verSession(msg);


        },
        beforeSend: function () {
            $('.loand').show();
        },
        complete: function (msg) {

            $('.loand').hide();
            location.reload();
        }
    });

    return false;
};

//** Atualiza item, quantidade e valores do carrinho session    

function AtualizaItemCarrinho(tip, campo, ids, url, codApp) {

    var valorAM = $('.' + campo + codApp + '').val();

    var valorLicenca = parseInt($('.qt' + codApp + '').val());
    var valorAdesao = parseInt($('.adsao' + codApp + '').val().replace(',', '').replace('.', ''));
    var valorMensalidade = parseInt($('.mensalidade' + codApp + '').val().replace(',', '').replace('.', ''));
    var valorTotalInd = valorMensalidade * valorLicenca;

    if (valorAM == '' || valorAM == 0) {

        $('.' + campo + codApp + '').removeClass('imagem-load-ok imagem-load').addClass('imagem-load-no');
        $('.' + campo + codApp + '').focus();

    } else {

        $.ajax({

            url: url,
            type: tip,
            data: { valueAlt: valorAM },
            cache: false,
            success: function (result) {

                var res = result;

                var arrayRes = res.split('/');
                var msg = arrayRes[1];

                verSession(msg);

                $('.valueTotal' + codApp + '').val(formatoReal(valorTotalInd));

                var totalQt = sumTotalR('input.valueSumTotalQt', 0);
                var totalAdesao = sumTotalR('input.valueSumTotalAdesao', 0);
                var totalMensalidade = sumTotalR('input.valueSumTotalMensalidade', 0);
                var totalPagar = sumTotalR('input.valueSumTotalPagar', 0);

                var montante = sumTotal('input.valueSumTotalAdesao', 0);
                var parcelas = [];
                var valParcela = [];
                var total = 0;
                var quantidadeParcela = [];
                var ultimaKey;

                $('.listaParcelaPlan').map(function (eV, iV) {
                    quantidadeParcela.push(eV);
                });

                $('.listaParcelaPlan').map(function (eR, iR) {

                    valParcela.push(round(montante / quantidadeParcela.length, 2));
                    total += valParcela[eR];

                    ultimaKey = eR;

                }).get();

                if (total > montante) {
                    valParcela[ultimaKey] = (valParcela[ultimaKey] - (total - montante));
                }
                else {
                    valParcela[ultimaKey] = (valParcela[ultimaKey] + (montante - total));
                }

                var arrayR;
                $('.listaParcelaPlan').map(function (eS, iS) {
                    $.each($('input[class*="listaParcelaPlan"]'), function (keyC, valC) {
                        var array = valC.className;
                        arrayR = array.split(' ');
                        var keyClass = parseInt(arrayR[2].replace(/\D/g, ""));

                        $('input.parcelaPlan' + keyClass + '').val(number_format(valParcela[keyC], 2, ',', '.'));

                    });
                });

                $('#totalLicenca').val(totalQt);
                $('#totalAdesao').val(formatoReal(totalAdesao));
                $('#totalMensalidade').val(formatoReal(totalPagar));
                $('#totalPagar').val(formatoReal(totalPagar));

                $('.' + campo + codApp + '').removeClass('imagem-load-ok imagem-load imagem-load-no');

            },
            beforeSend: function () {

            },
            complete: function (msg) {

            }
        });

    }

    return false;
};

function novoAtualizaItemCarrinhoAlt(tip, campo, codApp, url, urlRetorno = null) {
    var valorLicenca = parseInt($('#' + campo + ' input.qt' + codApp).val());
    var valorAdesao = $('#' + campo + ' input.adsao' + codApp).val();
    var valorMensalidade = $('#' + campo + ' input.mensalidade' + codApp).val();
    var objEnvio = $('#' + campo).serialize();

    $.ajax({
        url: url,
        type: tip,
        data: objEnvio,
        cache: false,
        success: function (result) {
            var res = result;

            var arrayRes = res.split('/');
            var msg = arrayRes[1];

            if (urlRetorno != null) {
                setTimeout(function () {
                    window.location.href = urlRetorno;
                }, 150);
            }

            /*
            var icone = '<span class="glyphicon glyphicon-ok"></span>';
            $('.alert').attr('style', 'display: block;');
            $('.alert').attr('class', 'alert alert-success fade in');

            if ($(".alert-descricao").length >= 1) {
                $('.alert-descricao').remove();
            }

            $('.alert').append('<div class="alert-descricao">' + icone + ' ' + 'Item alterado com sucesso.' + '</div>');
            */
        },
        beforeSend: function () {

        },
        complete: function (msg) {
        }
    });

    return false;
};

//** Atualiza item, quantidade e valores do carrinho Alt   

function AtualizaItemCarrinhoAlt(campo, ids, codApp) {

    var valorAM = $('.' + campo + codApp + '').val();

    var valorLicenca = parseInt($('.qt' + codApp + '').val());
    var valorAdesao = parseInt($('.adsao' + codApp + '').val().replace(',', '').replace('.', ''));
    var valorMensalidade = parseInt($('.mensalidade' + codApp + '').val().replace(',', '').replace('.', ''));
    var valorTotalInd = valorMensalidade * valorLicenca;

    if (valorAM == '' || valorAM == 0) {

        $('.' + campo + codApp + '').removeClass('imagem-load-ok imagem-load').addClass('imagem-load-no');
        $('.' + campo + codApp + '').focus();

    } else {

        $('.' + campo + codApp + '').removeClass('imagem-load-ok imagem-load imagem-load-no');

        $('.valueTotal' + codApp + '').val(formatoReal(valorTotalInd));

        var totalQt = sumTotalR('input.valueSumTotalQt', 0);
        var totalAdesao = sumTotalR('input.valueSumTotalAdesao', 0);
        var totalMensalidade = sumTotalR('input.valueSumTotalMensalidade', 0);
        var totalPagar = sumTotalR('input.valueSumTotalPagar', 0);

        var montante = sumTotal('input.valueSumTotalAdesao', 0);
        var parcelas = [];
        var valParcela = [];
        var total = 0;
        var quantidadeParcela = [];
        var ultimaKey;

        $('.listaParcelaPlan').map(function (eV, iV) {
            quantidadeParcela.push(eV);
        });

        $('.listaParcelaPlan').map(function (eR, iR) {

            valParcela.push(round(montante / quantidadeParcela.length, 2));
            total += valParcela[eR];

            ultimaKey = eR;

        }).get();

        if (total > montante) {
            valParcela[ultimaKey] = (valParcela[ultimaKey] - (total - montante));
        }
        else {
            valParcela[ultimaKey] = (valParcela[ultimaKey] + (montante - total));
        }

        var arrayR;
        $('.listaParcelaPlan').map(function (eS, iS) {
            $.each($('input[class*="listaParcelaPlan"]'), function (keyC, valC) {
                var array = valC.className;
                arrayR = array.split(' ');
                var keyClass = parseInt(arrayR[2].replace(/\D/g, ""));

                $('input.parcelaPlan' + keyClass + '').val(number_format(valParcela[keyC], 2, ',', '.'));

            });
        });


        $('#totalLicenca').val(totalQt);
        $('#totalAdesao').val(formatoReal(totalAdesao));
        $('#totalMensalidade').val(formatoReal(totalPagar));
        $('#totalPagar').val(formatoReal(totalPagar));

    }

    return false;
};

//** Remover inten do carrinho

function AtualizaParcelaAll(tip, url, value, codProposta) {

    $.ajax({
        url: url,
        type: tip,
        data: { valorParcelaAll: value, codigoProposta: codProposta },
        cache: false,
        success: function (result) {

            var res = result;

            var arrayRes = res.split('/');
            var msg = arrayRes[1];

            verSession(msg);

        },
        beforeSend: function () {
            $('.loand').show();
        },
        complete: function (msg) {
            $('.loand').hide();
        }
    });

    return false;
};

function sumTotal(at, toalsum) {

    $(at).map(function (e, i) {
        var valueMap = $(this).val().replace(',', '').replace('.', '');
        toalsum += parseFloat(valueMap);
    }).get();

    var totalsumR = formatoReal(toalsum.toString()).replace('.', '');
    var totalsumZ = totalsumR.replace(',', '.');

    return parseFloat(totalsumZ);

}

function sumTotalR(at, toalsum) {

    $(at).map(function (e, i) {
        var valueMap = $(this).val().replace(',', '').replace('.', '');
        toalsum += parseInt(valueMap);
    }).get();

    return toalsum;
}

function formatoReal(num) {

    var tmp = num + '';
    tmp = tmp.replace(/([0-9]{2})$/g, ",$1");
    if (tmp.length > 6) {
        tmp = tmp.replace(/([0-9]{3}),([0-9]{2}$)/g, ".$1,$2");
    }

    return tmp;
}

function isNumber(val) {
    var valor = false;
    if (typeof val === "number") {
        valor = true;
    }
    return valor;
}


function zero(v) {
    var valor = $('.zer' + v + '').val().replace(',', '').replace('.', '');
    if (valor == "0" || valor == "00" || valor == "000" || valor == "0000" || valor == "00000" || valor == "000000" || valor == "0000000" || valor == "00000000") {
        $('input.zer' + v + '').val("");
        $('.zer' + v + '').removeClass('imagem-load-ok imagem-load-no').addClass('imagem-load-no');
    }
    else {
        $('.zer' + v + '').removeClass('imagem-load-no');
    }
}

function verSession(s) {

    if (s == 'public') {
        var protocol = window.location.protocol;
        var hostname = window.location.hostname;
        var link = protocol + '//' + hostname + '/login/index/ac/2/msg/Sua sessão expirou!/submsg/A operação não foi concluída, tente novamente!';
        window.location.href = '' + link + '';
    }

}

function round(value, decimals) {
    return Number(Math.round(value + 'e' + decimals) + 'e-' + decimals);
}

function number_format(number, decimals, dec_point, thousands_sep) {

    number = (number + '')
        .replace(/[^0-9+\-Ee.]/g, '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
        dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
        s = '',
        toFixedFix = function (n, prec) {
            var k = Math.pow(10, prec);
            return '' + (Math.round(n * k) / k)
                .toFixed(prec);
        };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n))
        .split('.');
    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '')
        .length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1)
            .join('0');
    }
    return s.join(dec);
}
