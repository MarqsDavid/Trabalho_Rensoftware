
//* Carregamento automatico de contato *//    
$(function ()
{
    var y, tip, id;
    $.map($('ul.menu-genrenciador-contato li.active input'), function (n, key)
    {
        if (key == 0) { y = n.value; }
        if (key == 1) { tip = n.value; }
        if (key == 2) { id = n.value; }

    })
    //readContato(y, tip, id, null, null, null);
});

//* Busca de contato *//
$("#buscarContato").keypress(function (e)
{
    if ($(this).val().length > 1)
    {
        var buscar = $(this).val();
        var ys, tips, ids;
        $.map($('#buscarCE input'), function (ns, keys)
        {
            if (keys == 0) { ys = ns.value; }
            if (keys == 1) { tips = ns.value; }
            if (keys == 2) { ids = ns.value; }
        });

        readContato(ys, tips, ids, buscar, 'buscar', null);
    }
});

//* Busca de contato por tipo de filtro *//
function filtro(fY, fTip, fId, fWh, fTipB, fTipFi)
{
    readContato(fY, fTip, fId, fWh, fTipB, fTipFi);
}

//* Busca de contato por tipo de filtro *//
function filtroUfCidade(fY, fTip, fId, fWh, fTipB, fTipFi)
{
    readContato(fY, fTip, fId, fWh, fTipB, fTipFi);
}

//* Lista de status *//
function statusFiltro()
{
    var ysF, tipsF, idsF;
    $.map($('#filtroCE input'), function (nsF, keysF)
    {
        if (keysF == 0) { ysF = nsF.value; }
        if (keysF == 1) { tipsF = nsF.value; }
        if (keysF == 2) { idsF = nsF.value; }
    });

    var idsR = "'" + idsF + "'";
    var nul = "''";
    var filtroR = "'filtro'";

    $.getJSON('/ajax/statusRepresentacao/tS/2', function (dataTS)
    {
        $('ul#filtroG').empty();

        $('ul#filtroG').append('<li><a id="filtroTodos" data-filter="null" style="cursor: pointer;" onclick="readContato(' + ysF + ', ' + tipsF + ', ' + idsR + ', ' + nul + ', ' + nul + ', ' + nul + ' )"><span class="label label-default" style="background-Color:#FFF; border: solid 1px #999999;">&nbsp;</span>&nbsp;Todos</a></li>');

        $.each(dataTS, function (keyTS, valTS)
        {
            $('ul#filtroG').append('<li><a style="cursor: pointer;" onclick="filtro(' + ysF + ', ' + tipsF + ', ' + idsR + ', ' + nul + ', ' + filtroR + ', ' + valTS.codigo + ' )"><span class="label label-default" style="background-Color:' + valTS.cor + ';">&nbsp;</span>&nbsp;' + valTS.descricao + '</a></li>');
        });
    });

};

$(".setFiltro").click(function ()
{
    $("#filtroTodos").attr('data-filter', '-1');
});


//* Metodo batrão da consulta de contato *//
function readContato(y, tip, id, wh, tipB, tipFi)
{
    if (tip == 2)
    {
        $(".filterR").show();
        $(".listaUf").show();
        $(".listaCidade").show();
    }
    else
    {
        $(".filterR").hide();
        $(".listaUf").hide();
        $(".listaCidade").hide();
    }

    $('#checkBoxTodas').attr("checked", false);
    $('#atualizacao').empty();
    $('#atualizacao').append('<div class="refresh">&nbsp;</div>');

    var listaC = '';
    var nome = '';
    var email = '';
    var cidade = '';
    var estado = '';
    var statusAnexo = '';
    var anexo = '';
    var whr = '';
    var wtb = '';
    var wtf = '';
    var limit = null;
    var sunContato = [];
    var statusSAR = '';

    if (wh == "" || wh == undefined)
    {
        whr = -1;
    }
    else
    {
        whr = wh;
    }
    if (tipB == "" || tipB == undefined)
    {
        wtb = -1;
    }
    else
    {
        wtb = tipB;
    }
    if (tipFi == "" || tipFi == undefined)
    {
        wtf = -1;
    }
    else
    {
        wtf = tipFi;
    }

    if ($('#filtroTodos').attr('data-filter'))
    {
        limit = $('#filtroTodos').attr('data-filter');
    }
    else
    {
        limit = 30;
    }

    $.getJSON('/ajax/gerenciadorContatoPrincipal/tipo/' + tip + '/wh/' + whr + '/tipoBusca/' + wtb + '/tipFi/' + wtf + '/limit/' + limit + '',
        function (dataC)
        {
            if (dataC === null)
            {
                listaC = '<div class="col-sm-9 col-md-12" style="padding-right: 0px;"><h4 class="text-center">Não foram encontrados resultados</h4></div> ';
                $('.countContato' + id + '').text();
            }
            else
            {
                $.each(dataC, function (keyC, valC)
                {
                    if (valC.status == 1)
                    {
                        var status = 'strong';
                    }
                    if (valC.status == 2)
                    {
                        var status = '';
                    }

                    if (valC.sumEmail > 1)
                    {
                        var contEmail = '(' + valC.sumEmail + ')';
                    }
                    else
                    {
                        var contEmail = '';
                    }

                    if (parseInt(valC.status) == 1)
                    {
                        sunContato.push(valC.codigo);
                    }

                    if (valC.corSAR != null)
                    {
                        statusSAR = '<span class="label label-default pull-right" style="background-Color:' + valC.corSAR + '">' + valC.descricaoSAR + '</span>';
                    }
                    else
                    {
                        statusSAR = '';
                    }

                    $.each($.parseJSON(valC.dadosPost), function (keyPost, valPost)
                    {
                        nome = this.nome;
                        email = this.email;
                        telefone = this.telefone;
                        cidade = this.cidade;
                        estado = this.estado;

                        if (this.anexo)
                        {
                            if (this.anexo != undefined)
                            {
                                statusAnexo = 'glyphicon glyphicon-paperclip';
                                anexo = this.anexo;
                            }
                            else
                            {
                                statusAnexo = '';
                                anexo = '';
                            }
                        }
                    });

                    if (tip == 2)
                    {
                        listaC += '<div class="col-sm-9 col-md-12" style="padding-left: 0px; padding-right: 0px;"><div class="chch"><label><input type="checkbox" class="check" name="che[]" value="' + valC.token + '" onclick="marque(0)" style="cursor: pointer;" /></label></div><a href="/gerenciarContatoGeral/atividadeContato/' + valC.anoAtual + '/33/tip/' + tip + '/key/' + valC.emailCript + '/token/' + valC.token + '" class="list-group-item codContato' + valC.token + '"><span class="label label-default" style="background-Color:' + valC.corStatus + ';">&nbsp;</span> <span class="' + status + '">' + nome + ' ' + contEmail + '</span> <span><small>(' + email + ')</small> <small><span class="glyphicon glyphicon-map-marker"></span>' + cidade + ' - ' + estado + '</small> <small><span class="glyphicon glyphicon-earphone"></span> ' + telefone + '</small></span> <span class="visible-lg pull-right"> &nbsp;<span class="glyphicon glyphicon-time"></span>' + valC.dataCadastro + '  </span> <span class="pull-right">&nbsp;<span class="' + statusAnexo + '"></span></span>' + statusSAR + '</a></div>';
                    }
                    else
                    {
                        listaC += '<div class="col-sm-9 col-md-12" style="padding-left: 0px; padding-right: 0px;"><div class="chch"><label><input type="checkbox" class="check" name="che[]" value="' + valC.token + '" onclick="marque(0)" style="cursor: pointer;" /></label></div><a href="/gerenciarContatoGeral/atividadeContato/' + valC.anoAtual + '/33/tip/' + tip + '/key/' + valC.emailCript + '/token/' + valC.token + '" class="list-group-item codContato' + valC.token + '"><span class="label label-default" style="background-Color:' + valC.corStatus + ';">&nbsp;</span> <span class="' + status + '">' + nome + ' ' + contEmail + '</span>  <span class="visible-lg pull-right"> &nbsp;<span class="glyphicon glyphicon-time"></span>' + valC.dataCadastro + '  </span> <span class="pull-right">&nbsp;<span class="' + statusAnexo + '"></span></span>' + statusSAR + '</a></div>';
                    }
                });

                if (sunContato.length)
                {
                    $('.countContato' + id + '').empty().append(' <span class="label label-info">' + sunContato.length + '</span>');
                }
            }

            $('.tab-pane').attr('id', id);
            $('.list-group').removeAttr('class').addClass('list-group ' + id + '');
            $('.alt').attr("onclick", "readContato(" + y + ", " + tip + ", '" + id + "', '-1', '-1' )");
            $('.enc').attr("onclick", "encaminhar()");
            $('.vlix').attr("onclick", "vlixo(" + y + ", " + tip + ", '" + id + "')");
            $('.' + id + '').empty().append(listaC);

            $('#paramContato').remove();

            $('#filtroCE').empty().append('<input type="hidden" class="ano' + tip + '" value="' + y + '"><input type="hidden" class="modulo' + tip + '" value="' + tip + '"><input type="hidden" class="tipoModulo' + tip + '" value="' + id + '">');
            $('#buscarCE').empty().append('<input type="hidden" class="ano' + tip + '" value="' + y + '"><input type="hidden" class="modulo' + tip + '" value="' + tip + '"><input type="hidden" class="tipoModulo' + tip + '" value="' + id + '">');

            $('ul#filtroG').empty();

            statusFiltro();

            $('.refresh').remove();

        }
    );
};

//* Metodo de validar exclusão de contato *//
function vlixo(y, tip, id)
{
    $('.lix').attr("onclick", "lixo(" + y + ", " + tip + ", '" + id + "')");
}

//* Metodo de exclusão de contato *//
function lixo(y, tip, id)
{
    var ar = [];

    $.map($('.check'), function (e)
    {
        if (e.checked)
        {
            ar.push(e.value);
        }
    });

    if (ar.length > 0)
    {
        $.ajax({
            url: '/gerenciarContatoGeral/excluirContato/' + y + '/33',
            type: 'POST',
            data: { 'keyContato': ar, 'tipoContato': tip },
            cache: false,
            success: function (result)
            {
                if (result == 1)
                {
                    $('.infor-contato').empty().append('<div class="infor-contato"><div class="alert alert-success fade in" role="alert" style="margin-bottom: -10px; margin-top: 5px;"><span class="glyphicon glyphicon-warning-sign"></span> Exclusão efetuada com sucesso</div></div>');
                    $(".infor-contato").fadeIn("slow").delay(3000).fadeOut(400);
                }
            },
            beforeSend: function ()
            {

            },
            complete: function (msg)
            {
                readContato(y, tip, id);
            }
        });
    }
    else
    {
        $('.infor-contato').empty().append('<div class="infor-contato"><div class="alert alert-danger fade in" role="alert" style="margin-bottom: -10px; margin-top: 5px;"><span class="glyphicon glyphicon-warning-sign"></span> Selecione no mínimo um contato.</div></div>');
        $(".infor-contato").fadeIn("slow").delay(3000).fadeOut(400);
    }

};

//* Metodo de marcar e estilizar o link do contato *//
function marque(t)
{
    var styles = { backgroundColor: "#FFFFFF" };
    var stylesChecked = { backgroundColor: "#EAE8BA" };
    $.map($('.check'), function (e)
    {
        if (e.checked)
        {
            $('a.codContato' + e.value + '').css(stylesChecked);
        }
        else
        {
            $('a.codContato' + e.value + '').css(styles);
        }
    });
};

//* Metodo de marcar todos os contato selecionado *//
function marqueAll(t)
{
    var styles = { backgroundColor: "#FFFFFF" };
    var stylesChecked = { backgroundColor: "#EAE8BA" };
    $.map($('.check'), function (e)
    {
        if (t == 0)
        {
            $('a.codContato' + e.value + '').css(stylesChecked);
            $('#checkBoxTodas').attr('onclick', 'marqueAll(1)');
        } else
        {
            $('a.codContato' + e.value + '').css(styles);
            $('#checkBoxTodas').attr('onclick', 'marqueAll(0)');
        }

    });
};

function setFilter(val)
{
    if ($('#filtroTodos').attr('data-filter'))
    {
        $('#filtroTodos').attr('data-filter', val);
    }
}