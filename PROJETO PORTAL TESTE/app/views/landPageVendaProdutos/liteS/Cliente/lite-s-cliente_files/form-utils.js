function ajustarFormOptin(blockID) {
    var botao = jQuery(blockID).find("a.fl-button");
    var form_area = jQuery(blockID).find("div.form-area");
    var form = form_area.find("form");

    if (form.length === 0) {
        form = jQuery(".form-area").not(form_area).first().find("form").clone().appendTo(form_area);
    }

    form_area.find("style").remove();
    var allInputs = form.find("label:visible, input:not([type=submit]):not([type=image])").each(function() {
        if (this.tagName === 'LABEL') {
            return true;
        }
        var currentInput = jQuery(this);
        if (currentInput.is(':hidden') || (currentInput.parent().css('left') === '-5000px')) {
            currentInput.css("display", "none");
        } else {
            currentInput.attr("style", "margin:auto auto 5px auto;").css("max-width", botao.width()).attr("class", "form-control").prop('required', true);
            if (this.value) {
                this.placeholder = this.value;
                this.value = "";
            }
            botao.css("text-align") === "left" ? currentInput.css("margin", "0 0 5px 0") : null;
        }
    });
    form.html('<button type="submit" style="display:none"></button>').append(allInputs).removeAttr("target");

    form_area.html(form);

    botao.click(function() {
        form.find("button[type=submit]").click();
    });
}

function limparFormulario(idDiv) {
    var form_area = jQuery(idDiv ? idDiv : "#form-area");
    form_area.find("style").remove(); // verificar se pode remover depois.
    //form_area.find("*").removeClass(); // verificar se pode remover depois.

    var form = form_area.find("form");
    form.addClass("wpl-track-me");

    form.find("input").filter(function(index) {
        return jQuery(this).is(':hidden') || (jQuery(this).parent().css('left') === '-5000px');
    }).css("display", "none");

    var allInputs = form.find("label:visible, input:not([type=submit]):not([type=image])").detach();

    form.empty().append(allInputs).removeAttr("target");//.attr("target", "_blank");

    form.find("input:visible").attr("style", "").attr("class", "form-control").attr("required", "required");

    return form;
}

function botaoResponsive(idBotao) {
    var botao = form.find(idBotao);
    var url = botao.css('background-image').replace('url(', '').replace(')', '').replace('"', '').replace('"', '');
    if (url.substring(0, 4) === "http") {
        botao.addClass("hidden-xs");
        form.append('<button class="visible-xs" style="border:0px; background-color:transparent;' + botao.attr("style") + '"><img src=' + url + ' class="img-responsive"><p style="margin-top:-43px;margin-bottom:10px;height:45px;">' + botao.val() + '</p></button>');
    }
}