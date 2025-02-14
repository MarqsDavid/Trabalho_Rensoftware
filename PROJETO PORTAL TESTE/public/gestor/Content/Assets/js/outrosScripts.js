//verifica se existe alguma coisa pra ser realizada após o carregamento da pagina
let conteudoRetornoTemp = getCookie('tempRetornoProcesso');
if (conteudoRetornoTemp !== "") {
    let conteudo = conteudoRetornoTemp;    
    deleteCookie('tempRetornoProcesso');

    if (conteudo !== null) {
       flashMsg(atob(conteudo));
    }
}

// Adiciona a classe de formatação de tabelas para serem impressas.
$(function () {
    $('table').addClass('tabela');
});