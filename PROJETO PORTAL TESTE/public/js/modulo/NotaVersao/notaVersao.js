var year = new Date().getFullYear();


populaNotaDeVersao(anoSelecionado, mesSelecionado, notaVersao);

$('#selecioarAno, #selecioarMes').on('change', function () {

    mesSelecionado = $('#selecioarMes').val();
    anoSelecionado = $('#selecioarAno').val();

    populaNotaDeVersao(anoSelecionado, mesSelecionado);
});

$('#notaVersao').on('change', function () {
    notaVersao = $('#notaVersao').val();
    mesSelecionado = $('#selecioarMes').val();
    anoSelecionado = $('#selecioarAno').val();
    // var titulo = $("#titulo").val();

    populaNotaDeVersao(anoSelecionado, mesSelecionado, notaVersao,titulo);
});

// $('#titulo').on('change', function () {
    
//     titulo = $('#titulo').val();
//     populaNotaDeVersao(anoSelecionado, mesSelecionado, notaVersao,titulo);
// });

$('#titulo').on('keyup', function () {
    var titulo = $(this).val(); // Obtém o valor do título do input de pesquisa

    // Obtém os valores selecionados para ano e mês
    var mesSelecionado = $('#selecioarMes').val();
    var anoSelecionado = $('#selecioarAno').val();
    var notaVersao = $('#notaVersao').val();

    // Chama a função para popular a nota de versão passando o título
    populaNotaDeVersao(anoSelecionado, mesSelecionado, notaVersao, titulo);
});

function populaNotaDeVersao(ano, mes, idNota = null) {

    // 
    let arrayListaParametro = { ano: ano, mes: mes, notaVersao: idNota };
    addListaParametroUrl(arrayListaParametro);
  
    var recebeConsultaDetalhe = consultaPopulaSelect('notaVersao', '/notaDeVersao/retornaNotaVersao/' + year + '/105?ano=' + ano + '&mes=' + mes, notaVersao, true);
    if (idNota != null && idNota != '') {

      retornaDetalhesBuscaNotaVersao(idNota,titulo);
    } else {
        recebeConsultaDetalhe.complete(function (msg) {
            var resultado = JSON.parse(msg.responseText);
            if (resultado.length < 1) {
                $('#listaNotas').hide();
            } else {
                retornaDetalhesBuscaNotaVersao(resultado[0].codigo);
            }
        });
    }
}

// function retornaDetalhesBuscaNotaVersao(nota) {
//     var urlDetalhe = "/notaDeVersao/retornaItensNotaVersao/" + year + "/105?nota=" + nota;
//     console.log(urlDetalhe);
//     consultaPopula('listaNotas', urlDetalhe);
// }

// function retornaDetalhesBuscaNotaVersao(nota, titulo) {

//     // var urlDetalhe = "/notaDeVersao/retornaItensNotaVersao/" + year + "/105?nota=" + nota + "&titulo=" + titulo;
    
//     var urlDetalhe = "/notaDeVersao/retornaItensNotaVersao/" + year + "/105?nota=" + nota + "&titulo=" + titulo;
//     console.log(urlDetalhe);
//     consultaPopula('listaNotas', urlDetalhe);
// }

function retornaDetalhesBuscaNotaVersao(nota,titulo,ano) {
   
    var urlDetalhe;
    ano = "todos";
 
  // var titulo = document.getElementById("titulo").value;

    if ($.trim(titulo) !== "") { // Verifica se o título não está vazio ou apenas contém espaços em branco
        urlDetalhe = "/notaDeVersao/retornaItensNotaVersao/" + year + "/105?nota=" + nota + "&titulo=" + titulo;
    } else {
        urlDetalhe = "/notaDeVersao/retornaItensNotaVersao/" + year + "/105?nota=" + nota;
    }
    
    console.log(urlDetalhe);

    consultaPopula('listaNotas', urlDetalhe);
}




