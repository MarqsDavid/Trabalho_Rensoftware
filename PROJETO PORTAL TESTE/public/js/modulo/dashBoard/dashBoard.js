
consultaPopulaSelect('regiao_dash', '/ajax/getRegiao',0, false);
consultaPopulaSelect('estado_dash', '/ajax/getEstados',0, false);

$('#estado_dash').on('change', function () {
    var cidade = $(this).val();
        consultaPopulaSelect('cidade_dash', '/ajax/getCidades/uf/'+cidade,0, true);

})

consultaPopulaSelect('franquia_dash', '/ajax/getUnidade',null, false);
consultaPopulaSelect('franquia_dash_faturamento', '/ajax/getUnidade',null, false);


/*ESSAS FUNÇOES SÃO RESPONSAVEL PELA ABA DE A ANALISE DE FATURAMENTO  */
    function mostrDetalhesResumoParticipacaoPorRegiao(paramId,filtro){
        var urlDetalhe = "/gerenciaDashboard/mostraDetelhesParticipacaoPorRegiao/"+dataAtual+"/103"+filtro;
        $('.recebeDadosVindoDoBancoDeDetalhes').hide();
        $('#tabela'+paramId+'').show('slow');
        consultaPopula(paramId, urlDetalhe);
    }
    $('.mostraMasterDetalhesDaConsulta').click(function(){
        $('.mostraMasterDetalhesDaConsulta td').css('background', '#f9f9f9');
        $(this).find("td").css('background', '#d9dddf');
    });
/* FIM - ESSAS FUNÇOES SÃO RESPONSAVEL PELA ABA DE A ANALISE DE FATURAMENTO  */