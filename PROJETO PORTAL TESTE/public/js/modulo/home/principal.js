$.getJSON(url, function(dadosResultado){

    var percentualMetaPrevista;
    var percentualMetaAlcancada;
    if(dadosResultado.percentualAlcancado >= 100){
        percentualMetaAlcancada = 100;
        percentualMetaPrevista = 0;
    }else{
        percentualMetaAlcancada = dadosResultado.percentualAlcancado;
        percentualMetaPrevista = 100-dadosResultado.percentualAlcancado;
    }

    var ctx = document.getElementById('graficoTrimestral').getContext('2d');
    var myPieChart = new Chart(ctx,{
        type: 'doughnut',
        data: {
            labels: ["Meta", "Conquistado "+percentualMetaAlcancada+"%"],
            datasets: [{
                data: [percentualMetaPrevista, percentualMetaAlcancada],
                backgroundColor: ['#e9e9e9','#36a2eb']
            }],

        }
    });

    var ctx = document.getElementById('graficoMensal').getContext('2d');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'line',

        // The data for our dataset
        data: {
            labels: dadosResultado.graficoMensal.meses,
            datasets: [{
                label: "Vendas",
                backgroundColor: 'rgb(54,162,235,0.6)',
                borderColor: 'rgb(54,162,235)',
                data: dadosResultado.graficoMensal.vendas,
            },
                {
                    label: "Meta",
                    backgroundColor: '#e9e9e9',
                    borderColor: '#e9e9e9',
                    data: [dadosResultado.graficoMensal.meta,dadosResultado.graficoMensal.meta,dadosResultado.graficoMensal.meta],
                }]
        },

    });

});