document.addEventListener('DOMContentLoaded', function() {
    const accordionButtons = document.querySelectorAll('.accordion-button');

    accordionButtons.forEach(button => {
        button.addEventListener('click', function() {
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