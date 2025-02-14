function listaMetas(idRevenda) {

    var url = '/unidade/getListaMeta/'+anoAtual+'/55/revenda/'+idRevenda;
    consultaPopulaPaginate('listaMeta', url);
}