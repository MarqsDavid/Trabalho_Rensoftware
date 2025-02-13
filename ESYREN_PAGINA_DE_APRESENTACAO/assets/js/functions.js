/**
 * Rensoftware
 */

var ehCaptchaValido = false;
var onloadCallback = () => {
    const CONFIG = {
        'sitekey': '6LfYltQhAAAAAJMmVUoIbhFQpyi6LKevfHwaQdNj',
        'callback': validarRecaptchaGoogle
    };
    grecaptcha.render('recaptcha-validate', CONFIG);
};

$('#meuModal').on('shown.bs.modal', function () {
    $('#meuInput').trigger('focus')
});


// funcao para retirar caracteres CPF/CNPJ
  function limparCPF(cpf) {
    return cpf.replace(/\D/g, '');
  }
  

  $(".renjax").submit(function (event) {
    event.preventDefault();

    let checkbox = $('#termos_de_contrato');

    if(checkbox.is(":checked")) {

       //true
    $(".mensagem-formulario.alert-success").addClass("d-none");
    $(".mensagem-formulario.alert-danger").addClass("d-none");

    let $form = $(this);
    let url = $form.attr("action");
    let method = $form.attr("method");
    let formData = new FormData(this);

    formData.append("document", document.referrer);

    // loading();
    $(".preloader").removeClass("d-none");

    $("button[type='submit']").attr("disabled", true);

    $.ajaxSetup({ timeout: 0 });

    httpClient(url, method, formData).then((response) => {
        
        $("button[type='submit']").attr("disabled", false);

        if (response && response.code === 201) {

            console.log(response);

            $(".mensagem-formulario.alert-success span").html(response.message ?? "<i class='bi bi-check-circle-fill'></i> <b>Mensagem</b> enviada com sucesso!");
            $(".mensagem-formulario.alert-success").removeClass("d-none");

            //remover preloader
            $(".preloader").addClass("d-none");

              setTimeout(() => {
                $('#formularioModal').modal('hide');
                $("#modalToken").modal('show');

                var cpfcnpj = $("#cnpjCpf").val();
                $("#cpf3").val(cpfcnpj);
              }, "4000");

        } else {
          
            $(".mensagem-formulario.alert-danger span").html(response.message ?? "<i class='bi bi-x-circle-fill'></i> Erro ao enviar!");           
            $(".mensagem-formulario.alert-danger").removeClass("d-none");

            setTimeout(() => {
                $(".alerta-confirmacao").addClass("d-none");
              }, "4000");
        
            $(".preloader").addClass("d-none");

        }
    })
        .finally(() => {
            ehCaptchaValido = false;
        });

    } else {
           
        $(".alerta-termos").removeClass("d-none");

        setTimeout(() => {
            $(".alerta-termos").addClass("d-none");
          }, "4000");

    }


});


// envio dos formularios , planos e rodape
$(".cadtoken").submit(function (event) {
    event.preventDefault();

    $(".mensagem-formulario.alert-success").addClass("d-none");
    $(".mensagem-formulario.alert-danger").addClass("d-none");

    let $form = $(this);
    let url = $form.attr("action");
    let method = $form.attr("method");

    let formData = new FormData(this);

    formData.append("document", document.referrer);

    // loading();
    $(".preloader").removeClass("d-none");

    $("button[type='submit']").attr("disabled", true);

    $.ajaxSetup({ timeout: 0 });

    httpClient(url, method, formData).then((response) => {
        
        $("button[type='submit']").attr("disabled", false);

        if (response && response.code === 201) {
            $(".mensagem-token.alert-success span").html(response.message ?? "<i class='bi bi-check-circle-fill'></i> <b>Mensagem</b> enviada com sucesso!");
            $(".mensagem-token.alert-success").removeClass("d-none");

            var cpfcnpj = $("#cpf3").val();
            var cpfLimpo = limparCPF(cpfcnpj);

            $(".preloader").addClass("d-none");

            //setTimeout(() => { window.location.replace("https://app.easyren.com.br/Autenticacao/IdentificaEmpresaViaParametro?cpf="+ cpfLimpo); }, 5000);
            setTimeout(() => { window.location.replace("https://easyren.com.br/obrigado.php?cpf="+ cpfLimpo); }, 2000);

        } else {
            $(".mensagem-token.alert-danger-token span").html(response.message ?? "<i class='bi bi-x-circle-fill'></i> Erro ao enviar!");           
            $(".mensagem-token.alert-danger-token").removeClass("d-none");

            $(".preloader").addClass("d-none");

            setTimeout(() => {
                $(".mensagem-token.alert-danger-token").addClass("d-none");
              }, "4000");

        }
    })
        .finally(() => {
            ehCaptchaValido = false;
        });
});



// envio token
$(".enviotoken").submit(function (event) {
    event.preventDefault();

    $(".mensagem-formulario.alert-success").addClass("d-none");
    $(".mensagem-formulario.alert-danger").addClass("d-none");

    let $form = $(this);
    let url = $form.attr("action");
    let method = $form.attr("method");
    let formData = new FormData(this);

    formData.append("document", document.referrer);

    // loading();
    $(".preloader").removeClass("d-none");

    $("button[type='submit']").attr("disabled", true);

    $.ajaxSetup({ timeout: 0 });

    httpClient(url, method, formData).then((response) => {
        
        $("button[type='submit']").attr("disabled", false);

        if (response && response.code === 201) {
            $(".mensagem-token.alert-success span").html(response.message ?? "<i class='bi bi-check-circle-fill'></i> <b>Mensagem</b> enviada com sucesso!");
            $(".mensagem-token.alert-success").removeClass("d-none");
            $(".preloader").addClass("d-none");

            setTimeout(() => { window.location.reload(); }, 5000);


        } else {
            $(".mensagem-token.alert-danger-token span").html(response.message ?? "<i class='bi bi-x-circle-fill'></i> Erro ao enviar!");           
            $(".mensagem-token.alert-danger-token").removeClass("d-none");

            $(".preloader").addClass("d-none");

            setTimeout(() => {
                $(".mensagem-token.alert-danger-token").addClass("d-none");
              }, "4000");


        }
    })
        .finally(() => {
            ehCaptchaValido = false;
        });
});


$("#estado").on("change", function () {
    let uf = $(this).val();
    getCidade(uf);
});

$("#cep").on("focusout", async function () {
    let cep = $(this).val();
    var res = await consultaCep(cep);

    if (await res.status == true) {
        $("#bairro").val(res.dados.bairro);
        $("#cidade").val(res.dados.localidade);
        $("#endereco").val(res.dados.logradouro);
        $("#uf").val(res.dados.uf);
    }
});

async function httpClient(url, method = 'GET', body = null, async = true) {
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

async function consultaCep(cep) {
    let localizacao = await httpClient(`/api/consultaCep/${cep}`, "GET", null, true);
    return localizacao;
}

function confirmarAcao(url, title = "Confirmar ação", msg = "Deseja realmente realizar operação?", htmlInclude = null) {
    if (htmlInclude) {
        $("#formConfirmarAcao .modal-body").append(htmlInclude);
    }

    $("#formConfirmarAcao").attr("action", url);
    $("#modalConfirmarAcao .modal-msg").text(msg);
    $("#modalConfirmarAcao .modal-title").text(title);
    $("#modalConfirmarAcao").modal("show");
}


function formataMoeda(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    number = (number + "").replace(",", "").replace(" ", "");
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = typeof thousands_sep === "undefined" ? "," : thousands_sep,
        dec = typeof dec_point === "undefined" ? "." : dec_point,
        s = "",
        toFixedFix = function (n, prec) {
            var k = Math.pow(10, prec);
            return "" + Math.round(n * k) / k;
        };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(n, prec) : "" + Math.round(n)).split(".");

    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }

    if ((s[1] || "").length < prec) {
        s[1] = s[1] || "";
        s[1] += new Array(prec - s[1].length + 1).join("0");
    }

    return s.join(dec);
}

function soNumero(valor) {
    let result = valor.replace(/\D/g, "");
    return result;
}

function mascaraFone(event) {
    var valor = document.getElementById("telefone").attributes[0].ownerElement['value'];
    var retorno = valor.replace(/\D/g, "");
    retorno = retorno.replace(/^0/, "");
    if (retorno.length > 10) {
        retorno = retorno.replace(/^(\d\d)(\d{5})(\d{4}).*/, "($1) $2-$3");
    }
    else if (retorno.length > 5) {
        if (retorno.length == 6 && event.code == "Backspace") {
            // necessário pois senão o "-" fica sempre voltando ao dar backspace
            return;
        }
        retorno = retorno.replace(/^(\d\d)(\d{4})(\d{0,4}).*/, "($1) $2-$3");
    }
    else if (retorno.length > 2) {
        retorno = retorno.replace(/^(\d\d)(\d{0,5})/, "($1) $2");
    }
    else {
        if (retorno.length != 0) {
            retorno = retorno.replace(/^(\d*)/, "($1");
        }
    }
    document.getElementById("telefone").attributes[0].ownerElement['value'] = retorno;
}

function getCidade(uf) {
    let form = new FormData();
    form.append("token", "2JFv0Q6hRg5rFs4v2tYp");
    form.append("action", "listaCidades");
    form.append("search", uf);

    $.ajax({
        url: URL_API,
        type: "POST",
        dataType: "json",
        data: form,
        contentType: false,
        processData: false,
        cache: false,
        beforeSend: function () {
            $("#cidade").html("<option>Carregando... </option>");
        },
        success: function (res) {
            if (res.code == 200) {
                let dados = res.data;

                if (dados.length > 0) {
                    let options = "<option>Selecione</option>";

                    $.each(dados, function (k, v) {
                        options += `<option value="${v.codigo},${v.nome}">${v.nome}</option>`;
                    });

                    $("#cidade").html(options);
                }
            }
        },
    });
}

function validarRecaptchaGoogle(token) {
    const BODY = {
        token: "2JFv0Q6hRg5rFs4v2tYp",
        action: "validacaoGoogle",
        search: token
    };

    $.ajax({
        url: URL_API,
        type: "POST",
        dataType: "json",
        data: BODY,
        success: (response) => {
            const RES = JSON.parse(response.data);

            if (RES.success) {
                ehCaptchaValido = true;
            }
        },
        error: (error) => {
            ehCaptchaValido = false;
        }
    });
}

function notificaDepartamento(data) {
    const ESTADO = $(`#estado option[value="${data.get("codigo_estado")}"]`).text();
    const CIDADE = $(`#cidade option[value="${data.get("codigo_cidade")}"]`).text();

    data.append("estado", ESTADO);
    data.append("cidade", CIDADE);
    data.set("action", "enviaEmailDepartamento");

    httpClient(URL_API, "POST", data);
}

// Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
    'use strict'
  
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')
  
    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }
  
          form.classList.add('was-validated')
        }, false)
      })
  })()



