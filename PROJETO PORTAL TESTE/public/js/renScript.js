$(".loand").hide();
//* Novo Grud *//
var retornoAjaxProcesso = null;

$(".crudd").submit(function (event)
{
    /* stop form from submitting normally */
    event.preventDefault();

    var dados = $(this).serialize();

    /* get some values from elements on the page: */
    var $form = $(this),
        url = $form.attr("action"),
        type = $form.attr("method"),
        myModal = $form[0].firstElementChild.id,
        referrer = document.referrer;

    if ($form.attr("data-modal-progresso") == "true")
    {
        getProgressProcesso();
    }

    var tipo,
        modal,
        titulo,
        descricao,
        desktop,
        tipoMsg,
        ocultarAuto,
        tempoDuracao,
        redirecionamento,
        btnClose,
        irPara,
        runFunc;

    $.ajaxSetup({ timeout: 0 });
    $.ajax({
        url: url,
        type: "POST",
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        beforeSend: function ()
        {
            $(".loand").show();
            $(".bt-submit").attr("disabled", "disabled");
            $(".bt-submit").attr("type", "");
        },
        success: function (result)
        {
            var res = result;

            var arrayRes = res.split("/");
            var msg = arrayRes[1];

            verSession(msg);

            var obj = [JSON.parse(result)];

            $.each(obj, function (keyMsg, valMsg)
            {
                tipo = valMsg.tipo;
                modal = valMsg.modal;
                titulo = valMsg.titulo;
                descricao = valMsg.descricao;
                desktop = valMsg.desktop;
                tipoMsg = valMsg.tipoMsg;
                ocultarAuto = valMsg.ocultarAuto;
                tempoDuracao = valMsg.tempoDuracao;
                redirecionamento = valMsg.redirecionamento;
                btnClose = valMsg.btnClose;
                irPara = valMsg.irPara;
                runFunc = valMsg.runFunc;
            });

            if (runFunc)
            {
                runFunctionGeral(runFunc.nF, runFunc.param);
            }

            if (irPara != null)
            {
                location.href = irPara;
            } else
            {
                notifica(
                    titulo,
                    descricao,
                    desktop,
                    tipoMsg,
                    ocultarAuto,
                    tempoDuracao,
                    redirecionamento,
                    btnClose
                );
            }

            if (tipo == 1)
            {
                $(".crudd")
                    .find(
                        "input[type=text]:not(.naoLimpar), input[type=select], input[type=checkbox], textarea"
                    )
                    .val("");
                // $('.crudd').each(function() {
                //     this.reset();
                // });
            }
            if (tipo == 2)
            {
                $(".bt-submit").attr("type", "submit");
                $(".bt-submit").removeAttr("disabled");
            }
            if (tipo == 3)
            {
                location.reload(referrer);
            } else
            {
                $(".bt-submit").attr("type", "submit");
                $(".bt-submit").removeAttr("disabled");
            }
        },
        complete: function (msg)
        {
            $(".loand").hide();

            if (modal == false)
            {
                $("#" + myModal + "").modal("hide");
            }
        },
    });

    event.stopPropagation();
});

//* Metodo consulta Geral *//
function consulta(url, where)
{
    var urlR, whereR, resultado;

    if (url == "" || url == undefined)
    {
        urlR = "/ajax/null";
    } else
    {
        urlR = url;
    }

    if (where == "" || where == undefined)
    {
        whereR = -1;
    } else
    {
        whereR = where;
    }

    $.getJSON("" + urlR + "/where/" + whereR + "", function (dataCon)
    {
        if (dataCon.length > 0)
        {
            resultado = dataCon;
        } else
        {
            resultado = null;
        }

        return resultado;
    });
}

//* Metodo para popular multiplos select *//
function popuSelect(url, id, proId, entid)
{
    var icone;

    $("#" + proId + "")
        .removeClass("imagem-load-all")
        .addClass("imagem-load-all");

    var urlR, codigo;
    var jEntid = JSON.parse(entid);

    if (url == "" || url == undefined)
    {
        urlR = "/ajax/null";
    } else
    {
        urlR = url;
    }

    var options = '<option value="-1">Selecione</option>';
    var options2 = '<option value="-1">Nenhum resultado</option>';

    if (jEntid.codigo)
    {
        codigo = jEntid.codigo;
    } else
    {
        codigo = 0;
    }

    $.getJSON(
        "" +
        urlR +
        "/codE/" +
        jEntid.codE +
        "/tipE/" +
        jEntid.tipE +
        "/codigo/" +
        codigo +
        "",
        function (dataS)
        {
            if (dataS != null)
            {
                if (dataS.length > 0)
                {
                    $.each(dataS, function (keyS, valS)
                    {
                        var jd = { codigo: valS.codigo, codE: valS.codE, tipE: valS.tipE };
                        //verifica se o existe o parametro do icone
                        if (valS.icone != null)
                        {
                            icone = valS.icone;
                        }
                        options +=
                            "<option value='" +
                            JSON.stringify(jd) +
                            "' " +
                            icone +
                            ">" +
                            valS.nome +
                            "</option>";
                        //data-icon='glyphicon-ok'
                    });

                    $("#" + proId + "")
                        .empty()
                        .html(options);
                } else
                {
                    $("#" + proId + "")
                        .empty()
                        .html(options2);
                }

                $("#" + proId + ".selectpicker").selectpicker("refresh");
            } else
            {
                notifica(
                    "Aleta",
                    "Nenhum registro encontrado",
                    false,
                    "error",
                    true,
                    2000,
                    null,
                    null
                );

                $("select#" + proId + "")
                    .empty()
                    .html(options2);
            }
        }
    );

    $("#" + proId + "").removeClass("imagem-load-all");
}

function consultaPopula(idComponente, url, where)
{
    var resultado;

    $.ajax({
        url: url,
        type: "POST",
        data: { filtro: where },
        cache: false,
        beforeSend: function ()
        {
            $(".loading").show();
        },
        complete: function (msg)
        {
            $(".loading").hide();

            var valor = msg.responseText;
            resultado = JSON.parse(valor);
            var conteudo = $("#modelo" + idComponente + "").html();
            var arrayDados = resultado;
            var htmlPronto = "";
            var htmlAserAlterado = conteudo;

            if (resultado === null)
            {
                $("#" + idComponente + "").empty();
            }

            $.each(arrayDados, function (chaveArray, valorArray)
            {
                $.each(valorArray, function (valorTag, novoValor)
                {
                    var original = "@@" + valorTag + "@@";
                    var strbusca = eval("/" + original + "/g");

                    if (idComponente == "subCategoria")
                    {
                        if (valorTag == "codigo")
                        {
                            novoValor = criptografa(novoValor);
                        }
                    }

                    htmlAserAlterado = htmlAserAlterado.replace(strbusca, novoValor);
                });

                htmlPronto += htmlAserAlterado;
                htmlAserAlterado = conteudo;
            });
            $("#" + idComponente + "")
                .html(htmlPronto)
                .hide()
                .fadeIn(400);
        },
    });
}

function consultaPopulaPaginate(idComponente, url, where, callback)
{
    var resultado;
    var retornoFuncao = $.ajax({
        url: url,
        type: "POST",
        data: { filtro: where },
        cache: false,
        beforeSend: function ()
        {
            $("#loading" + idComponente + "").show();
            $("#semRegistro" + idComponente + "").hide();
        },
        complete: function (msg)
        {
            $("#loading" + idComponente + "").hide();

            var valor = msg.responseText;
            resultado = JSON.parse(valor);
            var conteudo = $("#modelo" + idComponente + "").html();
            var arrayDados = resultado.dados;
            var htmlPronto = "";
            var htmlAserAlterado = conteudo;

            if (resultado === null)
            {
                $("#" + idComponente + "").empty();
            }

            $.each(arrayDados, function (chaveArray, valorArray)
            {
                $.each(valorArray, function (valorTag, novoValor)
                {
                    var original = "@@" + valorTag + "@@";
                    var strbusca = eval("/" + original + "/g");

                    if (idComponente == "subCategoria")
                    {
                        if (valorTag == "codigo")
                        {
                            novoValor = criptografa(novoValor);
                        }
                    }

                    htmlAserAlterado = htmlAserAlterado.replace(strbusca, novoValor);
                });
                htmlPronto += htmlAserAlterado;
                htmlAserAlterado = conteudo;
            });

            if (resultado.totalRegistro > 0)
            {
                $("#" + idComponente + "")
                    .html(htmlPronto)
                    .hide()
                    .fadeIn(100);
            } else
            {
                $("#" + idComponente + "").html("");
                $("#semRegistro" + idComponente + "").show();
                $("#paginacao" + idComponente + "").hide();
            }

            if (resultado.totalRegistro > resultado.qtdPorPagina)
            {
                var urlPrimeiraPagina = addParametroQueryString(url, "pag", 1);
                var urlUltimaPagina = addParametroQueryString(
                    url,
                    "pag",
                    resultado.totalPaginas
                );
                var paginacao =
                    '<nav><ul class="pagination" style="margin-top: 0 !important;"><li><a onclick="consultaPopulaPaginate(&quot;' +
                    escape(idComponente) +
                    "&quot;, &quot;" +
                    unescape(urlPrimeiraPagina) +
                    '&quot;)" aria-label="Primeiro"><span aria-hidden="true">&laquo;</span></a></li>';

                var pagAtual = parseInt(resultado.paginaAtual);
                var iniPaginate = "";
                var fimPaginate = "";
                var classeAtiva = "";
                if (pagAtual <= 4)
                {
                    iniPaginate = 1;
                    fimPaginate = 8;
                }
                //se for maior que 4 é exibido 4 paginas a mais e 4 a menos apartir da pagina atual
                if (pagAtual > 4)
                {
                    iniPaginate = pagAtual - 4;
                    fimPaginate = pagAtual + 4;
                }

                for (
                    var i = iniPaginate;
                    i <= resultado.totalPaginas && i <= fimPaginate;
                    i++
                )
                {
                    var urlPaginaNumero = addParametroQueryString(url, "pag", i);
                    if (i == pagAtual)
                    {
                        classeAtiva = "active";
                    }
                    paginacao +=
                        "<li class=" +
                        classeAtiva +
                        '><a onclick="consultaPopulaPaginate(&quot;' +
                        escape(idComponente) +
                        "&quot;, &quot;" +
                        unescape(urlPaginaNumero) +
                        '&quot;)" aria-label="Último">' +
                        i +
                        "</a></li>";
                    classeAtiva = "";
                }

                paginacao +=
                    '<li><a onclick="consultaPopulaPaginate(&quot;' +
                    escape(idComponente) +
                    "&quot;, &quot;" +
                    unescape(urlUltimaPagina) +
                    '&quot;)" aria-label="Último"><span aria-hidden="true">&raquo;</span></a></li><li></ul><small class="pull-right">Mostrando ' +
                    resultado.qtdPorPagina +
                    " de " +
                    resultado.totalRegistro +
                    " registros</small></nav>";

                $("#paginacao" + idComponente + "").html(paginacao);
            }
        },
    });

    return retornoFuncao;
}

function criptografa(str)
{
    var Base64 = {
        _keyStr:
            "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",
        encode: function (e)
        {
            var t = "";
            var n, r, i, s, o, u, a;
            var f = 0;
            e = Base64._utf8_encode(e);
            while (f < e.length)
            {
                n = e.charCodeAt(f++);
                r = e.charCodeAt(f++);
                i = e.charCodeAt(f++);
                s = n >> 2;
                o = ((n & 3) << 4) | (r >> 4);
                u = ((r & 15) << 2) | (i >> 6);
                a = i & 63;
                if (isNaN(r))
                {
                    u = a = 64;
                } else if (isNaN(i))
                {
                    a = 64;
                }
                t =
                    t +
                    this._keyStr.charAt(s) +
                    this._keyStr.charAt(o) +
                    this._keyStr.charAt(u) +
                    this._keyStr.charAt(a);
            }
            return t;
        },
        decode: function (e)
        {
            var t = "";
            var n, r, i;
            var s, o, u, a;
            var f = 0;
            e = e.replace(/[^A-Za-z0-9\+\/\=]/g, "");
            while (f < e.length)
            {
                s = this._keyStr.indexOf(e.charAt(f++));
                o = this._keyStr.indexOf(e.charAt(f++));
                u = this._keyStr.indexOf(e.charAt(f++));
                a = this._keyStr.indexOf(e.charAt(f++));
                n = (s << 2) | (o >> 4);
                r = ((o & 15) << 4) | (u >> 2);
                i = ((u & 3) << 6) | a;
                t = t + String.fromCharCode(n);
                if (u != 64)
                {
                    t = t + String.fromCharCode(r);
                }
                if (a != 64)
                {
                    t = t + String.fromCharCode(i);
                }
            }
            t = Base64._utf8_decode(t);
            return t;
        },
        _utf8_encode: function (e)
        {
            e = e.replace(/\r\n/g, "\n");
            var t = "";
            for (var n = 0; n < e.length; n++)
            {
                var r = e.charCodeAt(n);
                if (r < 128)
                {
                    t += String.fromCharCode(r);
                } else if (r > 127 && r < 2048)
                {
                    t += String.fromCharCode((r >> 6) | 192);
                    t += String.fromCharCode((r & 63) | 128);
                } else
                {
                    t += String.fromCharCode((r >> 12) | 224);
                    t += String.fromCharCode(((r >> 6) & 63) | 128);
                    t += String.fromCharCode((r & 63) | 128);
                }
            }
            return t;
        },
        _utf8_decode: function (e)
        {
            var t = "";
            var n = 0;
            var r = (c1 = c2 = 0);
            while (n < e.length)
            {
                r = e.charCodeAt(n);
                if (r < 128)
                {
                    t += String.fromCharCode(r);
                    n++;
                } else if (r > 191 && r < 224)
                {
                    c2 = e.charCodeAt(n + 1);
                    t += String.fromCharCode(((r & 31) << 6) | (c2 & 63));
                    n += 2;
                } else
                {
                    c2 = e.charCodeAt(n + 1);
                    c3 = e.charCodeAt(n + 2);
                    t += String.fromCharCode(
                        ((r & 15) << 12) | ((c2 & 63) << 6) | (c3 & 63)
                    );
                    n += 3;
                }
            }
            return t;
        },
    };
    var encodedString = Base64.encode(str);
    return encodedString;
}

function descriptografa(str)
{
    var Base64 = {
        _keyStr:
            "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",
        encode: function (e)
        {
            var t = "";
            var n, r, i, s, o, u, a;
            var f = 0;
            e = Base64._utf8_encode(e);
            while (f < e.length)
            {
                n = e.charCodeAt(f++);
                r = e.charCodeAt(f++);
                i = e.charCodeAt(f++);
                s = n >> 2;
                o = ((n & 3) << 4) | (r >> 4);
                u = ((r & 15) << 2) | (i >> 6);
                a = i & 63;
                if (isNaN(r))
                {
                    u = a = 64;
                } else if (isNaN(i))
                {
                    a = 64;
                }
                t =
                    t +
                    this._keyStr.charAt(s) +
                    this._keyStr.charAt(o) +
                    this._keyStr.charAt(u) +
                    this._keyStr.charAt(a);
            }
            return t;
        },
        decode: function (e)
        {
            var t = "";
            var n, r, i;
            var s, o, u, a;
            var f = 0;
            e = e.replace(/[^A-Za-z0-9\+\/\=]/g, "");
            while (f < e.length)
            {
                s = this._keyStr.indexOf(e.charAt(f++));
                o = this._keyStr.indexOf(e.charAt(f++));
                u = this._keyStr.indexOf(e.charAt(f++));
                a = this._keyStr.indexOf(e.charAt(f++));
                n = (s << 2) | (o >> 4);
                r = ((o & 15) << 4) | (u >> 2);
                i = ((u & 3) << 6) | a;
                t = t + String.fromCharCode(n);
                if (u != 64)
                {
                    t = t + String.fromCharCode(r);
                }
                if (a != 64)
                {
                    t = t + String.fromCharCode(i);
                }
            }
            t = Base64._utf8_decode(t);
            return t;
        },
        _utf8_encode: function (e)
        {
            e = e.replace(/\r\n/g, "\n");
            var t = "";
            for (var n = 0; n < e.length; n++)
            {
                var r = e.charCodeAt(n);
                if (r < 128)
                {
                    t += String.fromCharCode(r);
                } else if (r > 127 && r < 2048)
                {
                    t += String.fromCharCode((r >> 6) | 192);
                    t += String.fromCharCode((r & 63) | 128);
                } else
                {
                    t += String.fromCharCode((r >> 12) | 224);
                    t += String.fromCharCode(((r >> 6) & 63) | 128);
                    t += String.fromCharCode((r & 63) | 128);
                }
            }
            return t;
        },
        _utf8_decode: function (e)
        {
            var t = "";
            var n = 0;
            var r = (c1 = c2 = 0);
            while (n < e.length)
            {
                r = e.charCodeAt(n);
                if (r < 128)
                {
                    t += String.fromCharCode(r);
                    n++;
                } else if (r > 191 && r < 224)
                {
                    c2 = e.charCodeAt(n + 1);
                    t += String.fromCharCode(((r & 31) << 6) | (c2 & 63));
                    n += 2;
                } else
                {
                    c2 = e.charCodeAt(n + 1);
                    c3 = e.charCodeAt(n + 2);
                    t += String.fromCharCode(
                        ((r & 15) << 12) | ((c2 & 63) << 6) | (c3 & 63)
                    );
                    n += 3;
                }
            }
            return t;
        },
    };
    var decodedString = Base64.decode(str);
    return decodedString;
}

//* Metodo para popular multiplos select Atendimento *//
function popuSelectAtendimento(url, id, proId, entid)
{
    var icone,
        iconeAP,
        arrayONOff = [],
        listaFunc = "";

    $("#" + proId + "")
        .removeClass("imagem-load-all")
        .addClass("imagem-load-all");

    var urlR, codigo;
    var jEntid = JSON.parse(entid);

    if (url == "" || url == undefined)
    {
        urlR = "/ajax/null";
    } else
    {
        urlR = url;
    }

    var options = '<option value="-1">Selecione</option>';
    var options2 = '<option value="-1">Selecione</option>';
    var optionsAP = '<option value="-1">Selecione</option>';

    if (jEntid.codigo)
    {
        codigo = jEntid.codigo;
    } else
    {
        codigo = 0;
    }

    $.getJSON(
        "" +
        urlR +
        "/codE/" +
        jEntid.codE +
        "/tipE/" +
        jEntid.tipE +
        "/codigo/" +
        codigo +
        "",
        function (dataS)
        {
            if (dataS != null)
            {
                if (dataS.length > 0)
                {
                    $.each(dataS, function (keyS, valS)
                    {
                        var jd = { codigo: valS.codigo, codE: valS.codE, tipE: valS.tipE };
                        //verifica se o existe o parametro do icone

                        if (valS.icone != null)
                        {
                            icone = valS.icone;
                        }

                        if (valS.statusF != null)
                        {
                            if (valS.statusF == 1)
                            {
                                arrayONOff.push(valS.statusF);
                            }
                        }

                        listaFunc +=
                            "<input type='hidden' name='funcionario[]' value='" +
                            valS.codigo +
                            "' />";
                        options +=
                            "<option value='" +
                            JSON.stringify(jd) +
                            "' " +
                            icone +
                            ">" +
                            valS.nome +
                            " (" +
                            valS.sumAtendimento +
                            ") " +
                            "</option>";

                        iconeAP = icone.replace('disabled="disabled"', "");

                        optionsAP +=
                            "<option value='" +
                            JSON.stringify(jd) +
                            "' " +
                            iconeAP +
                            ">" +
                            valS.nome +
                            " (" +
                            valS.sumAtendimento +
                            ") " +
                            "</option>";
                    });

                    if (arrayONOff.length <= 0)
                    {
                        $("#myAtendimentoPerdido").modal({
                            keyboard: true,
                        });

                        $("#pessoaSolicitanteModal").val($("#pessoaSolicitante").val());
                        $("#telefoneSolicitanteModal").val($("#telefoneSolicitante").val());
                        $("#listaF").html(listaFunc);
                        $("#funcionarioAP").empty().html(optionsAP);
                        $("#listaF").append(
                            "<input type='hidden' name='tipoAtendimento' value='" +
                            getOptionSelect("tipoAtendimento") +
                            "' />"
                        );
                        $("#listaF").append(
                            "<input type='hidden' name='departamento' value='" +
                            getOptionSelect("departamento") +
                            "' />"
                        );

                        $("#funcionarioAP.selectpicker").selectpicker("refresh");
                    }

                    $("#" + proId + "")
                        .empty()
                        .html(options);
                } else
                {
                    $("#" + proId + "")
                        .empty()
                        .html(options2);
                }

                $("#" + proId + ".selectpicker").selectpicker("refresh");
            } else
            {
                notifica(
                    "Aleta",
                    "Nenhum registro encontrado",
                    false,
                    "error",
                    true,
                    2000,
                    null,
                    null
                );

                $("select#" + proId + "")
                    .empty()
                    .html(options2);
            }
        }
    );

    $("#" + proId + "").removeClass("imagem-load-all");
}

function getOptionSelect(id)
{
    var valOption = $("#" + id + "").val();

    return valOption;
}

function notifica(
    titulo,
    msg,
    desktopAtiva,
    tipoMsg,
    ocultarAuto,
    tempoDuracao,
    redirecionamento,
    botaoFechar
)
{
    //PNotify.desktop.permission();

    if (tempoDuracao == null)
    {
        var duracao = 6000;
    } else
    {
        var duracao = tempoDuracao;
    }

    new PNotify({
        title: titulo,
        text: msg,
        type: tipoMsg,
        hide: ocultarAuto,
        delay: duracao,
        buttons: {
            closer: botaoFechar,
            sticker: false,
        },
        history: {
            history: true,
            maxonscreen: Infinity,
        },
        desktop: {
            desktop: desktopAtiva,
            icon: "/public/img/icones/sucesso.png",
        },
    })
        .get()
        .click(function (e)
        {
            if (redirecionamento != null)
            {
                if (desktopAtiva == true)
                {
                    if (
                        $(
                            ".ui-pnotify-closer, .ui-pnotify-sticker, .ui-pnotify-closer *, .ui-pnotify-sticker *"
                        ).is(e.target)
                    )
                        return;

                    if (redirecionamento != null)
                    {
                        var r = confirm(
                            "Deseja acessar a página para saber mais informações?"
                        );
                        if (r == true)
                        {
                            location.href = redirecionamento;
                        } else
                        {
                        }
                    }
                } else
                {
                    //location.href = redirecionamento;
                }
            }
        });
}

function limparTodosPopUpNotificacao(usuario)
{
    PNotify.removeAll();
    marcaNotificacaoVisualizado(0, usuario, 1);
}

function salvando()
{
    var percent = 0;
    var notice = new PNotify({
        title: "Por favor aguarde",
        type: "info",
        icon: "fa fa-spinner fa-spin",
        hide: false,
        buttons: {
            sticker: false,
        },
        opacity: 0.75,
        shadow: true,
        width: "170px",
    });

    setTimeout(function ()
    {
        notice.update({
            title: false,
        });
        var interval = setInterval(function ()
        {
            percent += 8;
            var options = {
                text: percent + "% complete.",
            };
            if (percent == 80) options.title = "Almost There";
            if (percent >= 100)
            {
                window.clearInterval(interval);
                options.title = "Done!";
                options.type = "success";
                options.hide = true;
                options.buttons = {
                    closer: true,
                    sticker: true,
                };
                options.icon = "picon picon-task-complete";
                options.opacity = 1;
                options.shadow = true;
                options.width = PNotify.prototype.options.width;
            }
            notice.update(options);
        }, 120);
    }, 2000);
}

var websocket;

function webSocketInit(tokenUser)
{
    var conf = getConfWebsocket();

    if (conf.socketStart == true)
    {
        var wsUri =
            "ws://" +
            conf.socketHostCliente +
            ":" +
            conf.portaNotificacao +
            "/" +
            conf.socketDir +
            "/token/" +
            tokenUser +
            "";
        websocket = new WebSocket(wsUri);
    } else
    {
        return false;
    }
}

function sockOnopen()
{
    if (websocket)
    {
        websocket.onopen = function (ev)
        {
            $("#statuscanecaoSocket").val(1);
        };
    } else
    {
        return false;
    }
}

function sockOnmessage()
{
    if (websocket)
    {
        websocket.onmessage = function (ev)
        {
            var msg = JSON.parse(ev.data);

            if (msg.type != "system")
            {
                if (msg.message != null)
                {
                    notifica(
                        "Novidade pra você",
                        msg.message,
                        msg.desktop,
                        "success",
                        null,
                        null,
                        msg.url,
                        null
                    );
                    // carregaNotificaTopo();
                }
                if (msg.funcao != null && msg.funcao == "setProgresso")
                {
                    setProgresso(msg.parametros);
                }
                if (msg.funcao != null && msg.funcao != "setProgresso")
                {
                    runFunction(msg.funcao, msg.parametros);
                    var fdeco = msg.funcao;
                    var f = JSON.parse(fdeco).fNome;

                    if (f == "dataSet")
                    {
                        var queryTotais = consultaRead(
                            "/atendimento/dataQueryTotaisAtendimento/" + msg.ano + "/53"
                        ).responseJSON;
                        runFunctionGeral("runTotais", queryTotais);
                    }
                }
            }
        };
    } else
    {
        return false;
    }
}

function sockOnerror()
{
    if (websocket)
    {
        websocket.onerror = function (ev)
        {
            //** .... **//
        };
    } else
    {
        return false;
    }
}

function sockOnclose()
{
    if (websocket)
    {
        websocket.onclose = function (ev)
        {
            $("#statuscanecaoSocket").val(0);
        };
    } else
    {
        return false;
    }
}

function startWebSocket()
{
    return true;
    // var conf = getConfWebsocket();

    // if (conf.socketStart == true)
    // {
    //   $.ajax({
    //     url: "/" + conf.socketDir + "",
    //     type: "POST",
    //     cache: false,
    //     success: function (result) { },
    //     beforeSend: function () { },
    //     complete: function (msg) { },
    //   });
    // } else
    // {
    //   return false;
    // }
}

function getConfWebsocket()
{
    var uri = consultaRead(
        "/ajax/getConfWebsocket/" + setRandom() + "/" + setRandom() + "",
        null
    );
    return uri.responseJSON;
}

function getSession()
{
    var session = consultaRead(
        "/ajax/getSession/" + setRandom() + "/" + setRandom() + "",
        null
    );
    return session.responseJSON;
}

function utf8_to_b64(str)
{
    if (str != null)
    {
        return window.btoa(unescape(encodeURIComponent(str)));
    }
}

function b64_to_utf8(str)
{
    if (str != null)
    {
        return decodeURIComponent(escape(window.atob(str)));
    }
}

function setRandom()
{
    var rand = Math.random();
    return rand;
}

function runFunctionGeral(f, p)
{
    window[f](p);
}

function runFunction(f, p)
{
    var getFuncao, getParametros;

    getFuncao = JSON.parse(f).fNome;
    getParametros = JSON.parse(p).join(",");

    window[getFuncao](getParametros);
}

function fileUp(id, url)
{
    $("#" + id + "").on("change", processoFile);

    function processoFile(event)
    {
        event.stopPropagation();
        event.preventDefault();

        var filesR, extR;
        var rFilter = /^(txt|zip|rar|doc|xlsx|sql|pdf|jpg|png|gif|)$/i;

        filesR = event.target.files;
        var data = new FormData();
        $.each(filesR, function (key, value)
        {
            extR = /[.]/.exec(value.name) ? /[^.]+$/.exec(value.name) : undefined;

            if (!rFilter.test(extR[0]))
            {
                notifica(
                    "Aleta",
                    " " + value.name + " é um tipo de arquivo não suportado",
                    false,
                    "error",
                    true,
                    2000,
                    null,
                    null
                );
            } else if (value.size >= 1024 * 2048)
            {
                notifica(
                    "Aleta",
                    "Tamanho do arquivo " + value.name + ", não suportado",
                    false,
                    "error",
                    true,
                    2000,
                    null,
                    null
                );
            } else
            {
                data.append(key, value);
            }
        });

        $.ajax({
            url: url,
            type: "POST",
            data: data,
            cache: false,
            dataType: "json",
            processData: false,
            contentType: false,
            beforeSend: function ()
            {
                $(".bt-submit").attr("disabled", "disabled");
                $(".bt-submit").attr("type", "");
                $(".file-caption")
                    .removeClass("refresh-reght")
                    .addClass("refresh-reght");
            },
            success: function (result) { },
            complete: function (msg)
            {
                $(".file-caption").removeClass("refresh-reght");
                $(".bt-submit").attr("type", "submit");
                $(".bt-submit").removeAttr("disabled");
            },
        });
    }
}

function consultaRead(url, where)
{
    $.ajaxSetup({ timeout: 0 });
    var resultado = $.ajax({
        url: url,
        type: "POST",
        cache: false,
        data: { filtro: where },
        dataType: "json",
        async: false,
        beforeSend: function () { },
        success: function (result) { },
        complete: function (msg) { },
    });

    return resultado;
}

function dataSet(p, data)
{
    var query;

    var arrayP = p.split(","),
        idDataTable = arrayP[0],
        url = arrayP[1],
        w = arrayP[2];

    $("#" + idDataTable + "")
        .dataTable()
        .fnClearTable();

    if (data)
    {
        query = data.responseJSON.data;
    } else
    {
        query = consultaRead(url, w).responseJSON.data;
    }

    if (query != undefined || query != null)
    {
        $.each(query, function (keyD, valD)
        {
            $("#" + idDataTable + "")
                .dataTable()
                .fnAddData([valD]);
        });
    }
}

$(function ()
{
    // carregaNotificaTopo();
});

function carregaNotificaTopo()
{
    var funcao;

    $.ajax({
        url: "/ajax/listaNotificacaoTopo",
        type: "POST",
        cache: false,
        dataType: "json",
        beforeSend: function ()
        {
            $("#totalNovaNotificacao")
                .empty()
                .append('<img src="/public/img/loading.gif" width="18" height="18">');
        },
        success: function (result)
        {
            if (result != "" && result != undefined && result != null)
            {
                $("#listaNotificacaoTopo > li").remove();

                $("#totalNovaNotificacao")
                    .empty()
                    .append(
                        '<span class="glyphicon glyphicon-bell" aria-hidden="true"></span><b class="caret"></b>'
                    );

                $.each(result, function (key, value)
                {
                    if (value.visto == 1)
                    {
                        funcao = null;
                    } else
                    {
                        funcao =
                            'onclick="marcaNotificacaoVisualizado(' +
                            value.codigo +
                            "," +
                            value.codigoUsuario +
                            ',0)"';
                    }
                    $("#listaNotificacaoTopo").append(
                        '<li class="divider"></li><li><a href="' +
                        value.url +
                        '" class="itemN" title="clique para confirmar a visualização" ' +
                        funcao +
                        '><span class="text-' +
                        value.classe +
                        '" style="white-space: normal;"><span class="glyphicon glyphicon-bell" aria-hidden="true"></span> ' +
                        value.msg +
                        '</span><br><small class="text-muted">' +
                        value.dataEvento +
                        " " +
                        value.tempo +
                        "</small></a></li>"
                    );
                    if (value.totalNaoVisto > 0)
                    {
                        $("#totalNovaNotificacao")
                            .empty()
                            .append(
                                '<span class="glyphicon glyphicon-bell" aria-hidden="true"></span><span class="label label-warning">' +
                                value.totalNaoVisto +
                                "</span>"
                            );
                    }
                });
            }
        },
        complete: function (msg)
        {
            if (msg.responseJSON == null)
            {
                $("#totalNovaNotificacao").empty();
            }
        },
    });
}

function marcaNotificacaoVisualizado(notificacaoN, usuarioN, todos)
{
    if (true)
    {
    }

    $.ajax({
        url: "/ajax/marcaNotificacaoVisualizado",
        type: "POST",
        data: {
            codNotifica: notificacaoN,
            codUsuario: usuarioN,
            marcaTodos: todos,
        },
        cache: false,
        dataType: "json",
        beforeSend: function () { },
        success: function (result) { },
        complete: function (msg)
        {
            // carregaNotificaTopo();
            $("#abreNotificaTopoLista").trigger("click");
        },
    });
}

$(".loginAuth").submit(function (event)
{
    event.preventDefault();

    var $form = $(this),
        url = $form.attr("action"),
        y = $form.attr("an");
    var dados = $(this).serialize();

    $.ajax({
        url: url,
        type: "POST",
        cache: false,
        data: dados,
        dataType: "json",
        beforeSend: function ()
        {
            $("#bt-login").attr("disabled", "disabled");
            $("#refresh-login").show();
        },
        success: function (result) { },
        complete: function (msg)
        {
            $("#bt-login").attr("disabled", false);

            var tipo,
                modal,
                titulo,
                descricao,
                desktop,
                tipoMsg,
                ocultarAuto,
                tempoDuracao,
                redirecionamento,
                btnClose,
                irPara;
            var obj = [msg.responseJSON];


            $.each(obj, function (keyMsg, valMsg)
            {
                tipo = valMsg.tipo;
                modal = valMsg.modal;
                titulo = valMsg.titulo;
                descricao = valMsg.descricao;
                desktop = valMsg.desktop;
                tipoMsg = valMsg.tipoMsg;
                ocultarAuto = valMsg.ocultarAuto;
                tempoDuracao = valMsg.tempoDuracao;
                redirecionamento = valMsg.redirecionamento;
                btnClose = valMsg.btnClose;
                irPara = valMsg.irPara;
            });

            if (msg.responseJSON.login == true)
            {
                if (msg.responseJSON.webSocketNotificacao == false)
                {
                    startWebSocket();
                }

                if (msg.responseJSON.urlPersonalizada != null)
                {
                    window.location.href = msg.responseJSON.urlPersonalizada;
                } else
                {
                    window.location.href = "/principal/index/" + y + "/1";
                }
            } else
            {
                if (irPara != null && irPara != "/login/logout")
                {
                    window.location.href = irPara;
                } else if (tipo == 2)
                {
                    notifica(
                        titulo,
                        descricao,
                        desktop,
                        tipoMsg,
                        ocultarAuto,
                        tempoDuracao,
                        redirecionamento,
                        btnClose
                    );

                    if (irPara == "/login/logout")
                    {
                        setTimeout(function ()
                        {
                            window.location.href = irPara;
                        }, tempoDuracao);
                    }
                } else if (tipo == 3)
                {
                    window.location.href =
                        "/redefinirSenha/novo/novaSenha/1/token/" + descricao + "";
                } else
                {
                    window.location.href = "/login";
                }
            }

            $("#refresh-login").hide();
        },
    });

    return false;
});

function verSession(s)
{
    if (s == "public")
    {
        var protocol = window.location.protocol;
        var hostname = window.location.hostname;
        var link =
            protocol +
            "//" +
            hostname +
            "/login/index/ac/2/msg/Sua sessão expirou!/submsg/A operação não foi concluída, tente novamente!";
        window.location.href = "" + link + "";
    }
}

function populaComponenteDados(idComponente, dados)
{
    var conteudo = $("#modelo" + idComponente + "").html();
    var arrayDados = dados;
    var htmlPronto = "";
    var htmlAserAlterado = conteudo;

    if (dados === null)
    {
        $("#" + idComponente + "").empty();
    }

    $.each(arrayDados, function (chaveArray, valorArray)
    {
        $.each(valorArray, function (valorTag, novoValor)
        {
            var original = "@@" + valorTag + "@@";
            var strbusca = eval("/" + original + "/g");

            htmlAserAlterado = htmlAserAlterado.replace(strbusca, novoValor);
        });

        htmlPronto += htmlAserAlterado;
        htmlAserAlterado = conteudo;
    });

    $("#" + idComponente + "")
        .html(htmlPronto)
        .hide()
        .fadeIn(500);
}

function acaoConfirma(tipo, url, parametro, chamaFuncao)
{
    if (tipo === "deletar")
    {
        $("#modalConfirmaDelete").modal("show");
        $("#botaoDeConfirmaExclusao").click(function ()
        {
            var resultado = consultaRead(url, parametro);

            if (chamaFuncao != null)
            {
                notifica("Concluido", "excluído com sucesso", null, "success", true);
            }

            $("#modalConfirmaDelete").modal("hide");
            recarregaPagina(1);
        });
    }
    if (tipo === "mudaStatus")
    {
        $("#modalConfirmaMudaStatus").modal("show");
        $("#botaoDeConfirmaAlteraStatus").click(function ()
        {
            $(".loand").show();

            var resultado = consultaRead(url, parametro);
            resultado.complete(function ()
            {
                $(".loand").hide();
            });
            notifica(
                "Concluido",
                "ação realizada com sucesso",
                null,
                "success",
                true
            );
            //$('#modalConfirmaMudaStatus').modal('hide');
            if (chamaFuncao)
            {
                recarregaPagina(1);
            }
        });
    }

    if (tipo === "enviarEmailNotaDeVersao")
    {
        $("#modalConfirmaMudaStatusEnviaEmail").modal("show");
        $("#botaoDeConfirmaAlteraStatusEnviar").click(function ()
        {
            var textoMsgEmail = $("#textoParaInformacaoEmail").val()
                ? criptografa($("#textoParaInformacaoEmail").val())
                : "semTextoNoMomento";

            $.ajaxSetup({ timeout: 0 });
            $.ajax({
                url: url + "/texto/" + textoMsgEmail,
                type: "POST",
                beforeSend: function ()
                {
                    $("#botaoDeConfirmaAlteraStatusEnviar").attr("disabled", true);
                    $("#textoParaInformacaoEmail").attr("readOnly", true);
                    $("#botaoDeConfirmaAlteraStatusEnviar").html("Aguarde...");
                },
                success: function (result)
                {
                    $("#botaoDeConfirmaAlteraStatusEnviar").attr("disabled", false);
                    $("#textoParaInformacaoEmail").attr("readOnly", false);
                    $("#botaoDeConfirmaAlteraStatusEnviar").html("Ok");
                    notifica(
                        "Concluido",
                        "ação realizada com sucesso",
                        null,
                        "success",
                        true
                    );
                    $("#modalConfirmaMudaStatus").modal("hide");
                    if (chamaFuncao)
                    {
                        recarregaPagina(1);
                    }
                },
                error: function (a)
                {
                    alert(
                        "Não foi possível concluir esta ação, por favor tente novamente."
                    );
                },
            });
        });
    }

    if (tipo === "outros")
    {
        $("#modalConfirmaMudaStatus").modal("show");
        $("#botaoDeConfirmaAlteraStatus").click(function ()
        {
            $.ajaxSetup({ timeout: 0 });
            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function ()
                {
                    $("#botaoDeConfirmaAlteraStatus").attr("disabled", true);
                    $("#botaoDeConfirmaAlteraStatus").html("Aguarde...");
                },
                success: function (result)
                {
                    $("#botaoDeConfirmaAlteraStatus").attr("disabled", false);
                    $("#botaoDeConfirmaAlteraStatus").html("Ok");
                    notifica(
                        "Concluido",
                        "ação realizada com sucesso",
                        null,
                        "success",
                        true
                    );
                    $("#modalConfirmaMudaStatus").modal("hide");
                    if (chamaFuncao)
                    {
                        recarregaPagina(1);
                    }
                },
                error: function (a)
                {
                    alert(
                        "Não foi possível concluir esta ação, por favor tente novamente."
                    );
                },
            });
        });
    }

    if (tipo === "mudarStatusSincronizacaoForcaDeVendas")
    {
        $("#modalConfirmaMudaStatus").modal("show");
        $("#botaoDeConfirmaAlteraStatus").click(function ()
        {
            $.ajaxSetup({ timeout: 0 });
            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function ()
                {
                    $("#botaoDeConfirmaAlteraStatus").attr("disabled", true);
                    $("#botaoDeConfirmaAlteraStatus").html("Aguarde...");
                },
                success: function (result)
                {
                    if (chamaFuncao)
                    {
                        recarregaPagina(1);
                    }
                },

                error: function (a)
                {
                    alert(
                        "Não foi possível concluir esta ação, por favor tente novamente."
                    );
                },
            });
        });
    }

    if (tipo === "GestaoDeletar")
    {
        $("#GestaomodalConfirmaMudaStatus").modal("show");
        $("#GestaobotaoDeConfirmaAlteraStatus").click(function ()
        {
            $.ajaxSetup({ timeout: 0 });
            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function ()
                {
                    $("#GestaobotaoDeConfirmaAlteraStatus").attr("disabled", true);
                    $("#GestaobotaoDeConfirmaAlteraStatus").html("Aguarde...");
                },
                success: function (result)
                {
                    $("#GestaobotaoDeConfirmaAlteraStatus").attr("disabled", false);
                    $("#GestaobotaoDeConfirmaAlteraStatus").html("Ok");
                    notifica(
                        "Concluido",
                        "ação realizada com sucesso",
                        null,
                        "success",
                        true
                    );
                    $("#GestaomodalConfirmaMudaStatus").modal("hide");
                    if (chamaFuncao)
                    {
                        recarregaPagina(1);
                    }
                },
                error: function (a)
                {
                    alert(
                        "Não foi possível concluir esta ação, por favor tente novamente."
                    );
                },
            });
        });
    }
}

function resetSelectpicker()
{
    $(".bootstrap-select .filter-option").text("selecione");
    $("select[name=selValue]").val(-1);
}

function recarregaPagina(s)
{
    location.reload();
}

function alteraStatusFuncAtendimento(status)
{
    consultaRead("/ajax/alteraStatusFuncAtendimento", status);
    notifi;
}

function populaSelectAdd(obj)
{
    var options =
        '<option value="' + obj.codigo + '" selected>' + obj.nome + "</option>";

    $("#" + obj.id + "").append(options);
    $("#" + obj.id + ".selectpicker").selectpicker("refresh");
}

function consultaPopulaSelect(id, url, selected, limparAntes, manterItensSelecionados, semValor)
{
    var retornoFuncao = $.getJSON(url, function (dados)
    {
        if (limparAntes != false)
        {
            if (manterItensSelecionados == true)
            {
                $("#" + id + "")
                    .find("option:not(:selected)")
                    .remove();
                $("#" + id + " option[value='']").remove();
            } else
            {
                $("#" + id + "").empty();

                if (semValor == true)
                {
                    if (dados.length < 1)
                    {
                        $("#" + id + "").html('<option value="-1">Sem Resultado</option>');
                    } else
                    {
                        $("#" + id + "").html('<option value="-1">Todos</option>');
                    }
                }
            }
        }

        if (selected == 0)
        {
            setSelected(id, 0);
        }

        if (dados.length > 0)
        {
            $.each(dados, function (chaveArray, valorArray)
            {
                var options = '<option value="' + valorArray.codigo + '"';
                if (selected != null && selected == valorArray.codigo)
                {
                    options += "selected";
                }

                options += ">";
                options += valorArray.nome + "</option>";

                $("#" + id + "").append(options);
            });

            $("#" + id + ".selectpicker").selectpicker("refresh");
        }

        $("#loading" + id + "").hide();
    });
    return retornoFuncao;
}

function setValoComponente(rota, id)
{
    var valor = $("#" + id + "").val();

    consultaRead(
        "/ajax/setValorObjt/rota/" + rota + "/componente/" + id + "/",
        valor
    );
}

function setProgresso(parametros)
{
    var a = jQuery.parseJSON(parametros);

    var msg = a.msg;
    var percetual = a.percentual;

    if ($("#modalProgressoProcesso").css("display") == "none")
    {
        $("#modalProgressoProcesso").modal("show");
    }

    $(".statusProgressoBarra").width(percetual + "%");
    $(".msg-progresso").text(msg + " " + percetual + "%");
}

function terminaProgresso()
{
    $("#modalProgressoProcesso").modal("hide");
}

function getProgressProcesso()
{
    $.getJSON("/ajax/getNomeArquivoProgresso", function (data)
    {
        var nomeArquivoProgresso = data;
        var linkUrl =
            "/system/helpers/respostaProcessoHelper.php?file=" + nomeArquivoProgresso;

        respostaProcesso(linkUrl);
    }).error(function (data)
    {
        console.log(data);
    });
}

function respostaProcesso(url)
{
    if (!!window.EventSource)
    {
        console.log(url);
        var source = new EventSource(url);
    } else
    {
        alert(
            "Your browser does not support Server-sent events! Please upgrade it!"
        );
    }
    source.addEventListener(
        "message",
        function (e)
        {
            if (e.data == "stop")
            {
                source.close();
                $("#modalProgressoProcesso").modal("hide");
            } else
            {
                setProgresso(e.data);
            }
        },
        false
    );

    source.addEventListener(
        "open",
        function (e)
        {
            console.log("Connection was opened.");
        },
        false
    );

    source.addEventListener(
        "error",
        function (e)
        {
            console.log("Error - connection was lost.");
        },
        false
    );
}

function geraRelatorio(url)
{
    if ($("#modalProgressoProcesso").css("display") == "none")
    {
        $("#modalProgressoProcesso").modal("show");
    }

    $.getJSON(url, function (data)
    {
        if (data.qtdPagina >= data.pagAtual)
        {
            var paginaAtual = parseInt(data.pagAtual) + 1;

            var percentual = (data.pagAtual / data.qtdPagina) * 100;

            $(".msg-progresso").text(
                "Aguarde. Gerando relatório completo... " + Math.round(percentual) + "%"
            );
            $(".statusProgressoBarra").width(percentual + "%");

            var novaUrl = UpdateQueryString("pagAtual", paginaAtual, url);
            geraRelatorio(novaUrl);
        } else
        {
            window.location.href = url + "&renderiza=true";
        }
    }).error(function (data)
    {
        console.log(data);
    });
}

function UpdateQueryString(key, value, url)
{
    if (!url) url = window.location.href;
    var re = new RegExp("([?&])" + key + "=.*?(&|#|$)(.*)", "gi");

    if (re.test(url))
    {
        if (typeof value !== "undefined" && value !== null)
            return url.replace(re, "$1" + key + "=" + value + "$2$3");
        else
        {
            var hash = url.split("#");
            url = hash[0].replace(re, "$1$3").replace(/(&|\?)$/, "");
            if (typeof hash[1] !== "undefined" && hash[1] !== null)
                url += "#" + hash[1];
            return url;
        }
    } else
    {
        if (typeof value !== "undefined" && value !== null)
        {
            var separator = url.indexOf("?") !== -1 ? "&" : "?",
                hash = url.split("#");
            url = hash[0] + separator + key + "=" + value;
            if (typeof hash[1] !== "undefined" && hash[1] !== null)
                url += "#" + hash[1];
            return url;
        } else return url;
    }
}

function progressoJobsIContabil(cnpj)
{
    $.getJSON("/ajax/consultaJobIntegrador?cnpj=" + cnpj, function (data)
    {
        if (data.total > 0)
        {
            notifica(
                "Sincronização em andamento",
                "Existem dados sendo sincronizados...",
                true,
                "info",
                true,
                19000
            );
            setTimeout(function ()
            {
                progressoJobsIContabil(data.cnpj);
            }, 20000);
        }
    }).error(function (data)
    {
        console.log("sem informação");
    });
}

function alteraUrl(novaUrl)
{
    history.pushState(null, null, novaUrl);
}

function copiarParaAreaTransferencia(idOrigem)
{
    document.getElementById(idOrigem).select();
    document.execCommand("copy");
}

function addParametroQueryString(href, parametro, valor)
{
    href = window.location.protocol + "//" + window.location.host + href;
    console.log(href);

    var url = new URL(href),
        searchParams = url.searchParams,
        test = searchParams.get(parametro);
    searchParams.set(parametro, valor);

    return url.pathname + url.search;
}

function redireciona(urlDestino)
{
    location.href = urlDestino;
}

function marcaCheckbox(idCheckbox)
{
    $("#" + idCheckbox + "").each(function ()
    {
        if ($(this).prop("checked"))
        {
            $(this).prop("checked", false);
        } else
        {
            $(this).prop("checked", true);
        }
    });
}

var text_max = $(".contaCaractere").attr("maxLength");
$(".labelTotalCaractere").html("0 / " + text_max);

$(".contaCaractere").keyup(function ()
{
    var text_length = $(".contaCaractere").val().length;
    var text_remaining = text_max - text_length;

    $(".labelTotalCaractere").html(text_length + " / " + text_max);
});

function setSelected(idComponente, valor)
{
    $("#" + idComponente + " option").attr("selected", false);
    $("#" + idComponente + " option[value=" + valor + "]").prop("selected", true);

    $("#" + idComponente + ".selectpicker").selectpicker("refresh");
}

function getUrlAtual()
{
    let urlCompleta = window.location;
    let urlController = window.location.pathname + window.location.search;

    let retorno = { urlCompleta: urlCompleta, urlController: urlController };
    return retorno;
}

function getParametrosQueryString(href = null)
{
    if (href == null)
    {
        link = window.location + window.location.search;
    } else
    {
        link = href;
    }

    qs = new Array();
    let urlQuebrada = link.split("?");
    variaveis = urlQuebrada[1]
        .replace(/\x3F/, "")
        .replace(/\x2B/g, " ")
        .split("&");

    if (variaveis != "")
    {
        for (i = 0; i < variaveis.length; i++)
        {
            nvar = variaveis[i].split("=");
            qs[nvar[0]] = unescape(nvar[1]);
        }
    }

    return qs;
}

function addListaParametroUrl(listaParametros, url = null)
{
    let urlAtual = "";
    var novaUrlListaParametro;

    $.each(listaParametros, function (chave, valor)
    {
        if (url == null)
        {
            urlAtual = getUrlAtual();
            urlAtual = urlAtual.urlController;
        } else
        {
            urlAtual = url;
        }

        novaUrlListaParametro = addParametroQueryString(urlAtual, chave, valor);

        alteraUrl(novaUrlListaParametro);
    });
}

function adicionaParametroUrlAmigavel(
    listaParametros,
    url = null,
    noRepeat = null
)
{
    let urlAtual = "";

    $.each(listaParametros, function (chave, valor)
    {
        if (url == null)
        {
            urlAtual = getUrlAtual();
            urlAtual = urlAtual.urlController;
        } else
        {
            urlAtual = url;
        }
        /**
         * Esse parâmetro do noRepeat, caso você adicione um parâmetro na url e se
         * for recarregar a mesma, ele manterá até que você o mude, nesse caso, se você
         * mudar, ele apagará o parametro anterior e adicionará este como subistituto.
         * caso esse seja nula (noRepeat), se você recarregar a página e por fim adicionar outro paramentro
         * na url, ele concatenará na frente e deixará a url gigante.
         * */
        if (noRepeat != null)
        {
            if (urlAtual.indexOf(chave) > -1)
            {
                var resultado = urlAtual.split("/" + chave + "/");
                alteraUrl(resultado[0] + "/" + chave + "/" + valor);
            } else
            {
                alteraUrl(urlAtual + "/" + chave + "/" + valor);
            }
        } else
        {
            alteraUrl(urlAtual + "/" + chave + "/" + valor);
        }
    });
}

function adicionaParametroUrlAmigavelAndQuery(
    listaParametros,
    url = null,
    noRepeat = null,
    string = ""
)
{
    let urlAtual = "";

    $.each(listaParametros, function (chave, valor)
    {
        if (url == null)
        {
            urlAtual = getUrlAtual();
            urlAtual = urlAtual.urlController;
        } else
        {
            urlAtual = url;
        }
        /**
         * Esse parâmetro do noRepeat, caso você adicione um parâmetro na url e se
         * for recarregar a mesma, ele manterá até que você o mude, nesse caso, se você
         * mudar, ele apagará o parametro anterior e adicionará este como subistituto.
         * caso esse seja nula (noRepeat), se você recarregar a página e por fim adicionar outro paramentro
         * na url, ele concatenará na frente e deixará a url gigante.
         * */
        var queryString = string;

        if (noRepeat != null)
        {
            if (urlAtual.indexOf(chave) > -1)
            {
                var resultado = urlAtual.split("/" + chave + "/");
                alteraUrl(resultado[0] + "/" + chave + "/" + valor + queryString);
            } else
            {
                alteraUrl(urlAtual + "/" + chave + "/" + valor + queryString);
            }
        } else
        {
            alteraUrl(urlAtual + "/" + chave + "/" + valor + queryString);
        }
    });
}

function importarClienteEasyRen(url)
{
    $("#confirmarExportacaoEasyRen").modal("show");
    $("#mensagemCorpoModal").text("Confirmar exportação para EasyRen");
    $("#btnConfirmarExportacaoEasyRen").click(function ()
    {
        $(this).attr("disabled", true);
        $("#cancelarImport").attr("disabled", true);
        ajaxGestor(url);
    });
}

function confirmarFaturamentoPedido(url)
{
    $("#confirmarExportacaoEasyRen").modal("show");
    $("#mensagemCorpoModal").text("Confirmar faturamento de pedido");
    $("#btnConfirmarExportacaoEasyRen").click(function ()
    {
        $(this).attr("disabled", true);
        $("#cancelarImport").attr("disabled", true);
        ajaxGestor(url);
    });
}

function ajaxGestor(url = null)
{
    $.ajaxSetup({ timeout: 0 });

    $.ajax({
        url: url,
        type: "GET",
        beforeSend: function ()
        {
            $(".loand").show();
        },

        success: function (data)
        {
            let result = JSON.parse(data);
            console.log(result);
            $("#confirmarExportacaoEasyRen").modal("hide");

            if (result.redirect != null)
            {
                $("button, submit, a").attr("disabled", true);
                setTimeout(() =>
                {
                    location.href = result.redirect;
                }, result.tempo);
            }
            $(".loand").hide();
        },

        error: function (a)
        {
            notifica(
                "Erro",
                "Tente novamente mais tarde",
                null,
                null,
                null,
                4000,
                null,
                null
            );
        },
    });
}

function editarAjaxResponsabilidadePortal(urlParametro = null, codigoParametro = null)
{
    var data = null;
    if (codigoParametro != null)
    {
        data = { codigoParametro };
    }

    var resultadoRetorno = $.post(urlParametro, data);

    return resultadoRetorno;
}

function number_format(number, decimals, dec_point, thousands_sep)
{
    // *     example: number_format(1234.56, 2, ',', ' ');
    number = (number + "").replace(",", "").replace(" ", "");
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = typeof thousands_sep === "undefined" ? "," : thousands_sep,
        dec = typeof dec_point === "undefined" ? "." : dec_point,
        s = "",
        toFixedFix = function (n, prec)
        {
            var k = Math.pow(10, prec);
            return "" + Math.round(n * k) / k;
        };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(n, prec) : "" + Math.round(n)).split(".");
    if (s[0].length > 3)
    {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || "").length < prec)
    {
        s[1] = s[1] || "";
        s[1] += new Array(prec - s[1].length + 1).join("0");
    }
    return s.join(dec);
}

function SetTopicoMqtt(topico)
{
    cnpj = topico;
}

function emailIsValid(email)
{
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function SoNumero(valor)
{
    valor = valor.replace(/\D/g, "");
    return valor;
}

async function ConsultaEClienteBack(cpf)
{
    cpf = SoNumero(cpf);

    if (cpf.length < 11)
    {
        return;
    }

    var result = await httpClient(`/ajax/buscarCpfCnpj/cpfCnpj/${cpf}`, "GET");
    return (result) ? JSON.parse(result) : null;
}

async function ConsultaCepBack(cep)
{
    cep = SoNumero(cep);

    if (cep.length != 8)
    {
        return;
    }

    let formData = new FormData();
    formData.append("cep", cep);

    var result = await httpClient(`/ajax/buscaCEP`, "POST", formData);
    return (result) ? JSON.parse(result) : null;
}

async function httpClient(url, method = 'GET', body = null, async = true)
{
    let result = await $.ajax({
        url: url,
        type: method,
        data: body,
        processData: false,
        contentType: false,
        async: async
    });

    return result;
}