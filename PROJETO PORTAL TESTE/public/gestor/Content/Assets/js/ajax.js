$('.btn-salvar').attr('disabled', false);

$(".frmAjax").submit(function (event) {

    event.preventDefault();

    var $form = $(this),
        url = $form.attr('action'),
        type = $form.attr('method'),
        myModal = $form[0].firstElementChild.id,
        referrer = document.referrer;
    $.ajax({
        url: url,
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        beforeSend: function () {

          //  $('.input-invalido').removeClass('input-invalido + div').empty();
            $('.input-invalido').removeClass('input-invalido');
            //$('.input-invalido').removeClass('input-invalido').empty();
            $('.input-invalido-select').removeClass('input-invalido-select');
            $('.btn-salvar').attr('disabled', true);  
        },

        success: function (result) {

            $('.btn-salvar').attr('disabled', false);

            let objetoResult = result;
            result = JSON.parse(result);

            $.each(result, function (chave, valor) {

                var func = valor['funcao'];
                var parametros = valor['parametros'];

                if (func === "redireciona") {

                    setCookie('tempRetornoProcesso', btoa(objetoResult));
                }

                window[func](parametros);
            });
           
        },

        error: function (msg) {
            alert('Não foi possível concluir a operação. Favor tente novamente');
            $('.btn-salvar').attr('disabled', false);
        }

    });

});

function validaCampo(parametros) {
 
    $.each(parametros, function (campo, retorno) {
        $.each(parametros, function (campo, retorno) {
            let componente = $('#' + retorno.Campo);
            $('#' + retorno.Campo).addClass('input-invalido');
            $('#' + retorno.Campo).parent().addClass('input-invalido-select');
                     
       
            //$('#' + retorno.Campo + ' + .msgAlertaCampo').empty();

            //$('#' + retorno.Campo).after('<div>' + retorno.Mensagem + ' </div>');
            //let mensagemRetorno = (retorno.ExibirMsgOriginal) ? retorno.Mensagem : 'Por favor preencha este campo';
            //$('#' + retorno.Campo).after('<div class="msgAlertaCampo">' + mensagemRetorno + ' </div>');

         
        });
    });
    ativarTabInvalida();
}

function ativarTabInvalida() {

    let itemsTab = $('.tab-pane');
    for (var i = 0; i < itemsTab.length; i++) {
        let itemTabAtual = $(itemsTab[i]);
        let item = itemTabAtual.attr('id');

        let inputInvalido = $('#' + item).find('.input-invalido').length;

        if (inputInvalido > 0) {
            let navLink = $('.nav-link');
            for (var y = 0; y < navLink.length; y++) {
                let nav = $(navLink[y]);
                let navAttr = nav.attr('href');
                let navItem = '#' + item;

                if (navItem === navAttr) {
                    nav.trigger('click');
                  
                    break;
                }
            }


            break;
        }



    }

}

function redireciona(propriedades) {

    if (propriedades['url'] === null) {
        document.location.reload();
    }

    else {
        window.location = propriedades['url'];
    }
}

function mensagemLabel(parametros) {

    if (parametros.limparMensagem === true) {
        $("#LabelMensagem").empty();
    }

    $("#LabelMensagem").append('<div class="alert alert-' + parametros.classe + '">' + parametros.msg + '</div>');
}

function mensagemPopUp(parametros) {

    let classe = "";
    if (parametros.classe === "danger") {
        classe = "error";
    }
    else {
        classe = parametros.classe;
    }

    $.toast({
        text: parametros.msg,
        position: 'top-right',
        icon: classe,
        hideAfter: 7000,
        stack: 2
    });

}

function confirmaDelete(url, msgPersonalizada = null, subMensagem = null) {
    event.preventDefault();

    $('#descricaoAcaoConfirma').text('Tem certeza que deseja excluir este registro?');
    if (msgPersonalizada !== null) {
        $('#descricaoAcaoConfirma').text(msgPersonalizada);
    }

    if (subMensagem !== null) {
        $('#descricaoAcaoConfirma').append('<p><small>' + msgPersonalizada + '</small></p>');
    }

    $('#modalConfirmaAcao').modal({
        backdrop: 'static'
    });

    $('#botaoDeConfirmaExclusao').click(function () {

        $.ajax({
            url: url,
            global: false,
            contentType: 'json',
            cache: false,
            success: function (result) {
                $('#modalConfirmaAcao').modal('hide');
                $('#botaoDeConfirmaExclusao').off();

                let objetoResult = result;
                result = JSON.parse(result);

                $.each(result, function (chave, valor) {

                    var func = valor['funcao'];
                    var parametros = valor['parametros'];

                    if (func === "redireciona") {

                        setCookie('tempRetornoProcesso', btoa(objetoResult));
                    }

                    window[func](parametros);
                });
            },

            error: function (msg) {
                alert('Não foi possível concluir a operação. Favor tente novamente');
            }

        });

    });
}

function mensagemConfirmacao(msgPersonalizada = null, subMensagem = null, executa) {
    event.preventDefault();
    var retorno;

    $('#descricaoAcaoConfirmaSimples').text('Tem certeza que deseja confirmar esta ação?');
    if (msgPersonalizada !== null) {
        $('#descricaoAcaoConfirma').text(msgPersonalizada);
    }

    if (subMensagem !== null) {
        $('#descricaoAcaoConfirmaSimples').append('<p><small>' + msgPersonalizada + '</small></p>');
    }

    //let resultadoAcao = mostraModelConfirmaAcaoSimples();

    //if (resultadoAcao) {

    //    return true;
    //}

    $('#modalConfirmaAcaoSimples').modal();
    retornoConfirmaAcaoSimples = false;
    //retornoConfirmaAcaoSimples = true;
    //return retornoConfirmaAcaoSimples;

    $('#botaoDeConfirmaAcaoSimples').click(function () { 
        //retornoConfirmaAcaoSimples = true;
        return 'sim';
    });

    //while (retornoConfirmaAcaoSimples != true) {

    //}



    

    //$('#modalConfirmaAcaoSimples').modal();

    //if ($('#botaoDeConfirmaAcaoSimples').click(function () {

    //    //retornoConfirmaAcaoSimples = true;

       
    //    $('#modalConfirmaAcaoSimples').modal('hide');

    //    return 'oia ai';
     
    //})) {
        
    //}

    //$('#botaoDeConfirmaAcaoSimples').click(function () {

    //    retornoConfirmaAcaoSimples = true;
    //    // retorno = "bo";

    //    $('#modalConfirmaAcaoSimples').modal('hide');
    //    executa.call();
    //});

    //return retorno;
}

function resultadoConfirmacao() {
}

function mostraModelConfirmaAcaoSimples() {

    $('#modalConfirmaAcaoSimples').modal();

    $('#botaoDeConfirmaAcaoSimples').click(function () {

        return true;


        //retornoConfirmaAcaoSimples = true;
        //// retorno = "bo";

        //$('#modalConfirmaAcaoSimples').modal('hide');
        //executa.call();
    });
}

/*chama funcoes de retorno depois do carregamento da pagina*/
function flashMsg(propriedades, naoRedireciona = true) {

    result = JSON.parse(propriedades);
    $.each(result, function (chave, valor) {

        var func = valor['funcao'];
        var parametros = valor['parametros'];

        if (valor['funcao'] === 'redireciona') {

            if (naoRedireciona === false) {

                window[func](parametros);
            }
        }
        else {
            window[func](parametros);
        }



    });
}

//função universal para criar cookie
function setCookie(nome, mensagem) {
    var expires;
    var date;

    var value;
    date = new Date(); //  criando o COOKIE com a data atual
    date.setTime(date.getTime() + 1 * 24 * 60 * 60 * 1000);
    expires = date.toUTCString();
    value = mensagem;
    document.cookie = nome + "=" + value + "; expires=" + expires + "; path=/";
}

function getCookie(nome) {
    var cookies = document.cookie;
    var prefix = nome + "=";
    var begin = cookies.indexOf("; " + prefix);

    if (begin === -1) {

        begin = cookies.indexOf(prefix);

        if (begin !== 0) {
            return null;
        }

    } else {
        begin += 2;
    }

    var end = cookies.indexOf(";", begin);

    if (end === -1) {
        end = cookies.length;
    }

    return unescape(cookies.substring(begin + prefix.length, end));
}

function deleteCookie(nome) {
    if (getCookie(nome)) {
        document.cookie = nome + "=" + "; expires=Thu, 01-Jan-70 00:00:01 GMT; path=/";
    }
}

if ($('input[name=Id]').val() === '' || $('input[name=id]').val() === '' || $('input[name=ID]').val() === '') {

    $('.tituloFormulario').text('Criar ');
} else {
    $('.tituloFormulario').text('Alterar ');
}

//$(document).ready(function () {
let primeiroCampo = $(".frmAjax input:text");
primeiroCampo.attr('autofocus', 'autofocus');
///});

$(document).ready(function () {

    //evento depois que o modal abril
    $('.modal').on('shown.bs.modal', function () {

        //verifica se o campo ID esta preenchido 
        if ($('input[name=Id]').val() === '' || $('input[name=id]').val() === '' || $('input[name=ID]').val() === '') {

            $('.tituloFormulario').text('Criar ');
        } else {
            $('.tituloFormulario').text('Alterar ');
        }

        let inputTextoComFoco = $(this).find('[autofocus]:not(.semfoco)');

        if (inputTextoComFoco.length > 0) {
            inputTextoComFoco[0].focus();
        }

    });

    //evento depois que o modal fechou
    //$('.modal').on('hidden.bs.modal', function () {  
    $('#modalConfirmaAcao').on('hidden.bs.modal', function () {


        $('.btn').off();
    });

    //ativa o botão salvar só depois de carregar o dom
    $('.btn-salvar').attr('disabled', false);
});

function exibirPaginacao() {

    dadosPaginacao = atob(dadosPaginacao);
    dadosPaginacao = jQuery.parseJSON(dadosPaginacao)[0];

    var totalRegistro = dadosPaginacao.qtdTotalRegistros;
    var qtdPorPagina = dadosPaginacao.registroPorPagina;
    var paginaAtual = dadosPaginacao.paginaAtual > 0 ? dadosPaginacao.paginaAtual : 1;
    var totalPaginas = totalRegistro / qtdPorPagina;
    var url = getUrlAtual();
    url = url.urlCompleta.href;

    if (totalRegistro > qtdPorPagina) {
        var urlPrimeiraPagina = addParametroQueryString(url, 'pag', 1);
        var urlUltimaPagina = addParametroQueryString(url, 'pag', Math.ceil(totalPaginas));
        var paginacao = '<ul class="pagination" style="margin-top: 0 !important;"><li class="page-item"><a href="' + urlPrimeiraPagina + '" class="page-link"><span aria-hidden="true">&laquo;</span></a></li>';

        var pagAtual = parseInt(paginaAtual);
        var iniPaginate = '';
        var fimPaginate = '';
        var classeAtiva = '';
        if (pagAtual <= 4) {
            iniPaginate = 1;
            fimPaginate = 8;
        }
        //se for maior que 4 é exibido 4 paginas a mais e 4 a menos apartir da pagina atual
        if (pagAtual > 4) {
            iniPaginate = pagAtual - 4;
            fimPaginate = pagAtual + 4;
        }

        for (var i = iniPaginate; i <= totalPaginas && i <= fimPaginate; i++) {
            var urlPaginaNumero = addParametroQueryString(url, 'pag', i);
            if (i === pagAtual) { classeAtiva = 'active text-white'; }
            paginacao += '<li class=' + classeAtiva + ' page-item' + '><a href="' + urlPaginaNumero + '" class="page-link">' + i + '</a></li>';
            classeAtiva = '';
        }

        paginacao += '<li class="page-item"><a href="' + urlUltimaPagina + '" class="page-link"><span aria-hidden="true">&raquo;</span></a></li><li></ul>';

        $('#paginacao').html('<nav aria-label="Page navigation">' + paginacao + '<small class="legenda-paginacao">Exibindo ' + qtdPorPagina + ' de ' + totalRegistro + ' Registros</small></nav>');
    }
}

$(document).ready(function () {
    if (typeof dadosPaginacao !== "undefined" && dadosPaginacao !== null) {
        exibirPaginacao();
    }
});

function addParametroQueryString(href, parametro, valor) {

    var url = new URL(href),
        searchParams = url.searchParams,
        test = searchParams.get(parametro);
    searchParams.set(parametro, valor);

    return url.pathname + url.search;
}

function getParametrosQueryString(href = null) {

    if (href === null) {

        link = window.location + window.location.search;
    }
    else {
        link = href; 
    }

    qs = new Array();
    let variaveis = "";

    let urlQuebrada = link.split("?");
    if (urlQuebrada[1] !== "" && link.indexOf('?') !== -1) {
        variaveis = urlQuebrada[1].replace(/\x3F/, "").replace(/\x2B/g, " ").split("&");
    }

    if (variaveis !== "") {
        for (i = 0; i < variaveis.length; i++) {
            nvar = variaveis[i].split("=");
            qs[nvar[0]] = unescape(nvar[1]);
        }
    }

    return qs;
}

function getUrlAtual() {

    let urlCompleta = window.location;
    let urlController = window.location.pathname + window.location.search;

    let retorno = { urlCompleta: urlCompleta, urlController: urlController };
    return retorno;
}

function getValorColunaArray(matriz, coluna) {
    var column = [];
    for (var i = 0; i < matriz.length; i++) {
        column.push(matriz[i][coluna]);
    }
    return column;
}

function removerItensDuplicadosArray(arrayDados) {

    var itensUnicos = arrayDados.filter(function (elem, i, array) {
        return array.indexOf(elem) === i;
    });

    return itensUnicos;
}


