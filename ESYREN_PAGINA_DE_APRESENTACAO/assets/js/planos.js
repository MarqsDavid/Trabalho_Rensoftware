document.addEventListener('DOMContentLoaded', function () {
    const accordionButtons = document.querySelectorAll('.accordion-button');

    accordionButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Remove a classe 'active' de todos os botões
            accordionButtons.forEach(btn => {
                btn.classList.remove('active');
                const collapse = btn.closest('.accordion-item').querySelector('.accordion-collapse');
                if (collapse.classList.contains('show')) {
                    collapse.classList.remove('show');
                }
                // Restaura o ícone para "+"
                const icon = btn.querySelector('.toggle-icon');
                icon.innerHTML = '&#43;';
            });
            // Adiciona a classe 'active' ao botão clicado se ele não estiver aberto
            if (!this.classList.contains('collapsed')) {
                this.classList.add('active');
                // Muda o ícone para "x"
                const icon = this.querySelector('.toggle-icon');
                icon.innerHTML = '&#10005;'; // Ícone de "x"
            }
        });
    });
});

let etapaAtual = 1;
const totalEtapas = 3;

document.getElementById('btnEnviarToken').addEventListener('click', function () {
    if (etapaAtual === 1) {
        var nome = document.getElementById('nome').value;
        var email = document.getElementById('email').value;

        if (nome && email) {
            navegarEtapa(etapaAtual + 1);
        } else {
            // alert('Por favor, preencha todos os campos.');
            exibirAlerta('Por favor, preencha todos os campos.');
        }
    } else if (etapaAtual === 2) {
        navegarEtapa(etapaAtual + 1);
    }
});

// Evento para o botão Voltar
document.getElementById('btnVoltar').addEventListener('click', function () {
    if (etapaAtual > 1) {
        navegarEtapa(etapaAtual - 1);
    }
});

function navegarEtapa(etapa) {
    if (etapa > totalEtapas || etapa < 1) return;

    document.getElementById('etapa1').style.display = 'none';
    document.getElementById('etapa2').style.display = 'none';
    document.getElementById('etapa3').style.display = 'none';

    document.getElementById(`etapa${etapa}`).style.display = 'inline-grid';

    etapaAtual = etapa;

    // Mostrar ou esconder os botões conforme a etapa atual
    if (etapaAtual === totalEtapas) {
        document.getElementById('btnEnviarToken').style.display = 'none';
        document.getElementById('btnEnviarFinal').style.display = 'inline';
    } else {
        document.getElementById('btnEnviarToken').style.display = 'inline';
        document.getElementById('btnEnviarFinal').style.display = 'none';
    }

    // Mostrar ou esconder o botão "Voltar"
    if (etapaAtual === 1) {
        document.getElementById('btnVoltar').style.display = 'none';
    } else {
        document.getElementById('btnVoltar').style.display = 'inline';
    }
}