$(".loand").hide();

$(".GestorCrudd").submit(function (event)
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

    var modal;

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
            $(".bt-submit").attr("type", "");
            $(".bt-submit-aguarde").attr("disabled", "disabled").text("Aguarde...");
            
            $(".bt-info").attr("disabled", "disabled");
            $(".bt-preloader").removeClass("d-none");
        },
        success: function (result)
        {
            var msg = JSON.parse(result);
            $(".bt-submit-aguarde").prop("disabled", false).text("Enviar");
            notifica(msg.tipo, msg.msg, msg.texto, msg.tempo, msg.redirect);
            retornaCamposErros(msg.camposErros);

            if (msg.executarFuncJs)
            {
                var functionExec = msg.executarFuncJs.execute,
                    functionExecParam = msg.executarFuncJs.executeParam;
                window[functionExec](functionExecParam);
            }
        },
        complete: function (msg)
        {
            $(".loand").hide();
            if (modal == false)
            {
                $("#" + myModal + "").modal("hide");
            }
            $(".bt-submit-aguarde").prop("disabled", false).text("Enviar");
            $(".bt-submit").attr("type", "");
            
            $(".bt-preloader").addClass("d-none");
            $(".bt-info").attr("disabled",false);
            
        },
    });
});

function mostrarCampoMotivo()
{
    $("#adicionarMotivoValorMeno").prop("hidden", false);
}
$("#formularioReceber").on("hide.bs.modal", function ()
{
    $("#adicionarMotivoValorMeno").prop("hidden", true);
    $("#motivoInformadoValorMenorZero").val("");
});

function notifica(icon = "success", msg = "Alerta", texto = "", tempo = 300, redirect = null)
{
    $.toast({
        heading: msg,
        text: texto,
        position: "top-right",
        hideAfter: tempo,
        stack: false,
        icon: icon,
    });

    if (redirect != null)
    {
        if (icon == "success")
        {
            $("button, submit, a").attr("disabled", true);
            setTimeout(() =>
            {
                location.href = redirect;
            }, tempo);
        }

        if (icon == "error" && tempo == 0)
        {
            location.href = redirect;
        }
    }
}

function retornaCamposErros(argumenros)
{
    $("input[name]").css("border", "1px solid #ddd");
    $("select[name]").css("border", "1px solid #ddd");

    $(argumenros).each(function (k, v)
    {
        $("input[name=" + v + "]").css("border", "1px solid #F00");
        $("select[name=" + v + "]").css("border", "1px solid #F00");
    });
}

function GestaoAcaoConfirma(tipo, url, identificador = "")
{
    if (tipo === "deletar")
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
                    $(".loand").show();
                },
                success: function (result)
                {
                    var msg = JSON.parse(result);

                    notifica(msg.tipo, msg.msg, msg.texto, msg.tempo, msg.redirect);
                    $("#GestaobotaoDeConfirmaAlteraStatus").attr("disabled", false);
                    $("#GestaobotaoDeConfirmaAlteraStatus").html("Ok");
                    $("#GestaomodalConfirmaMudaStatus").modal("hide");
                    $(".loand").hide();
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

    if (tipo === "estornar")
    {
        $("#GestaomodalConfirmaEstorno").modal("show");
        $("#GestaobotaoDeConfirmaAlteraEstorno").click(function ()
        {
            $.ajaxSetup({ timeout: 0 });

            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function ()
                {
                    $("#GestaobotaoDeConfirmaAlteraEstorno").attr("disabled", true);
                    $("#GestaobotaoDeConfirmaAlteraEstorno").html("Aguarde...");
                    $(".loand").show();
                },
                success: function (result)
                {
                    var msg = JSON.parse(result);

                    notifica(msg.tipo, msg.msg, msg.texto, msg.tempo, msg.redirect);
                    $("#GestaobotaoDeConfirmaAlteraEstorno").attr("disabled", false);
                    $("#GestaobotaoDeConfirmaAlteraEstorno").html("Confirmar");
                    $("#GestaomodalConfirmaEstorno").modal("hide");
                    $(".loand").hide();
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

    if (tipo === "padrao")
    {
        $("#GestaomodalConfirmaMudaStatus").modal("show");
        $("#GestaobotaoDeConfirmaAlteraStatus").click(function (event)
        {
            event.stopImmediatePropagation();
            
            $.ajaxSetup({ timeout: 0, cache: false, async: false });

            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function ()
                {
                    $("#GestaobotaoDeConfirmaAlteraStatus").attr("disabled", true);
                    $("#GestaobotaoDeConfirmaAlteraStatus").html("Aguarde...");
                    $(".loand").show();
                },
                success: function (result)
                {
                    var msg = JSON.parse(result);

                    notifica(msg.tipo, msg.msg, msg.texto, msg.tempo, msg.redirect);
                    $("#GestaobotaoDeConfirmaAlteraStatus").attr("disabled", false);
                    $("#GestaobotaoDeConfirmaAlteraStatus").html("Ok");
                    $("#GestaomodalConfirmaMudaStatus").modal("hide");
                    $(".loand").hide();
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

    if (tipo === "formulario")
    {
        $("#GestaomodalConfirmaMudaStatus").modal("show");
        $("#GestaobotaoDeConfirmaAlteraStatus").click(function ()
        {
            $("#GestaomodalConfirmaMudaStatus").modal("hide");
            $("#" + identificador).submit();
        });
    }

    if (tipo === "gerarMensalidadesBoletosEasyRen")
    {
        $("#gerarMensalidadesBoletosEasyRen").modal("show");
        $(".tituloModalOperacao").text("Gerar mensalidades");
        $("#confirmarGeracaoDeBoletos").click(function ()
        {
            $.ajaxSetup({ timeout: 0 });

            var dataGeraMes = $("#datepickerGerarBoletosMes").val();
            var dataGeraAno = $("#datepickerGerarBoletosAno").val();

            $.ajax({
                url: url + "/mes/" + dataGeraMes + "/ano/" + dataGeraAno,
                type: "GET",
                beforeSend: function ()
                {
                    $("#confirmarGeracaoDeBoletos").attr("disabled", true);
                    $("#confirmarGeracaoDeBoletos").html("Aguarde...");
                    $(".loand").show();
                },
                success: function (result)
                {
                    var msg = JSON.parse(result);

                    notifica(msg.tipo, msg.msg, msg.texto, msg.tempo, msg.redirect);
                    $("#confirmarGeracaoDeBoletos").attr("disabled", false);
                    $("#confirmarGeracaoDeBoletos").html("Ok");
                    $("#gerarMensalidadesBoletosEasyRen").modal("hide");
                    $(".loand").hide();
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

    if (tipo === "enviarEmailMesalidade")
    {
        $("#gerarMensalidadesBoletosEasyRen").modal("show");
        $(".tituloModalOperacao").text("Enviar boletos de mensalidades geradas");
        $("#confirmarGeracaoDeBoletos").click(function ()
        {
            $.ajaxSetup({ timeout: 0 });

            $.ajax({
                url: url,
                type: "GET",
                beforeSend: function ()
                {
                    $("#confirmarGeracaoDeBoletos").attr("disabled", true);
                    $("#confirmarGeracaoDeBoletos").html("Aguarde...");
                    $(".loand").show();
                },
                success: function (result)
                {
                    var msg = JSON.parse(result);

                    notifica(msg.tipo, msg.msg, msg.texto, msg.tempo, msg.redirect);
                    $("#confirmarGeracaoDeBoletos").attr("disabled", false);
                    $("#confirmarGeracaoDeBoletos").html("Ok");
                    $("#gerarMensalidadesBoletosEasyRen").modal("hide");
                    $(".loand").hide();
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

function consultaPopulaSelect(id, url, selected, limparAntes, manterItensSelecionados)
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
        }

        $("#loading" + id + "").hide();
    });

    return retornoFuncao;
}

function consultaPopulaSelect2(id, url, selected, limparAntes, manterItensSelecionados, semValor = true)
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
            }
            else
            {
                $("#" + id + "").empty();
            }
        }

        if (selected == 0)
        {
            setSelected(id, 0);
        }

        if (dados.length > 0)
        {
            if (dados.length > 1)
            {
                $("#" + id + "").html('<option value="-1" selected="selected">Todos</option>');
            }

            $.each(dados, function (chaveArray, valorArray)
            {
                let tipoPessoa = "";

                if (valorArray.tipo)
                {
                    tipoPessoa = "tipo-pessoa=" + valorArray.tipo + "";
                }

                var options =
                    "<option " + tipoPessoa + ' value="' + valorArray.codigo + '"';
                if (selected != null && selected == valorArray.codigo)
                {
                    options += "selected";
                }

                options += ">";
                options += valorArray.nome + "</option>";

                $("#" + id + "").append(options);
            });
        }
        else
        {
            if (semValor == true)
            {
                $("#" + id + "").append('<option value="-1" selected="selected">Sem Resultado</option>');
            }
        }

        $("#loading" + id + "").hide();
    });

    return retornoFuncao;
}

function setSelected(idComponente, valor)
{
    $("#" + idComponente + " option").attr("selected", false);
    $("#" + idComponente + " option[value=" + valor + "]").prop("selected", true);
}

$(".mascara-data").on("keyup blur", function ()
{
    var date = $(this).val();
    var valorDigitado = new Array();
    var ExpReg = new RegExp(
        "(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[012])/[12][0-9]{3}"
    );
    valorDigitado = date.split("/");
    erro = false;
    if (date.search(ExpReg) === -1)
    {
        erro = true;
    }

    if (
        date.length === 1 &&
        valorDigitado[0] > 1 &&
        valorDigitado[0] < 10 &&
        valorDigitado[0] !== "2" &&
        valorDigitado[0] !== "3"
    )
    {
        $(this).val(0 + valorDigitado);
    }

    if (date.length === 2 && (valorDigitado[0] < 1 || valorDigitado[0] > 31))
    {
        $(this).val(date.substring(0, date.length - 1));
    }

    if (date.length === 4 && valorDigitado[1] > 1 && valorDigitado[1] < 10)
    {
        $(this).val(
            date.substring(0, date.length - 1) + 0 + date.charAt(date.length - 1)
        );
    }

    if (date.length === 5 && (valorDigitado[1] < 1 || valorDigitado[1] > 12))
    {
        $(this).val(date.substring(0, date.length - 1));
    }

    if (date.length === 7 && (valorDigitado[2] < 1 || valorDigitado[2] > 2))
    {
        $(this).val(date.substring(0, date.length - 1));
    }

    if (
        date.length === 10 &&
        (valorDigitado[2] < 1900 || valorDigitado[2] > 2099)
    )
    {
        $(this).val(date.substring(0, date.length - 3));
    }
});

$(".validaCpfValido").on("keyup", function ()
{
    validarCPF($(this).val());
});

function validarCPF(cpf)
{
    cpf = cpf.replace(/[^\d]+/g, "");
    if (cpf == "") return false;
    // Elimina CPFs invalidos conhecidos
    if (
        cpf.length != 11 ||
        cpf == "00000000000" ||
        cpf == "11111111111" ||
        cpf == "22222222222" ||
        cpf == "33333333333" ||
        cpf == "44444444444" ||
        cpf == "55555555555" ||
        cpf == "66666666666" ||
        cpf == "77777777777" ||
        cpf == "88888888888" ||
        cpf == "99999999999"
    )
        return false;
    // Valida 1o digito
    add = 0;
    for (i = 0; i < 9; i++) add += parseInt(cpf.charAt(i)) * (10 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11) rev = 0;
    if (rev != parseInt(cpf.charAt(9))) return false;
    // Valida 2o digito
    add = 0;
    for (i = 0; i < 10; i++) add += parseInt(cpf.charAt(i)) * (11 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11) rev = 0;
    if (rev != parseInt(cpf.charAt(10))) return false;
    return true;
}

//esta função será uma função genérica, na qual todas os metodos de
//edição de modal herdará dela.
function editarAjaxResponsabilidade(urlParametro = null, codigoParametro = null)
{
    var data = null;
    if (codigoParametro != null)
    {
        data = { codigoParametro };
    }

    var resultadoRetorno = $.ajax({
        url: urlParametro,
        type: "post",
        data: data,
        async: true
    });

    return resultadoRetorno;
}

function Refresh(sleepSegundos = 0)
{
    if (sleepSegundos > 0)
    {
        sleepSegundos *= 1000;
    }

    setTimeout(() =>
    {
        window.location.reload();
    }, sleepSegundos);
}

function calcularPreencimentoCaracteres(idBloco) {
    const textMax = $(`#${idBloco} .contador-caractere`).attr("maxLength");
    const textVal = $(`#${idBloco} .contador-caractere`).val();
    $(`#${idBloco} .label-contador-caractere`).html(`${textVal?.length}/${textMax}`);
}