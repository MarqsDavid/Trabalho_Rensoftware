document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.sidebar-btn');

    buttons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove a classe active de todos os botões
            buttons.forEach(btn => {
                btn.removeAttribute('id');
            });

            // Adiciona a classe active ao botão clicado
            this.id = 'page';

            // Esconde todas as seções
            document.querySelectorAll('.content-section').forEach(section => {
                section.style.display = 'none';
            });

            // Mostra a seção correspondente ao botão clicado
            const sectionId = this.getAttribute('data-section');
            document.getElementById(sectionId).style.display = 'block';
        });
    });

    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();

        if (searchTerm === '') {
            searchResults.style.display = 'none';
            return;
        }

        const results = [];
        const accordionItems = document.querySelectorAll('.accordion-item');

        accordionItems.forEach(item => {
            const question = item.querySelector('.accordion-button').textContent;
            const answer = item.querySelector('.accordion-body').textContent;
            const section = item.closest('.content-section');
            const sectionTitle = document.querySelector(`.sidebar-btn[data-section="${section.id}"]`).textContent;

            if (question.toLowerCase().includes(searchTerm) ||
                answer.toLowerCase().includes(searchTerm)) {
                results.push({
                    question: question,
                    section: sectionTitle,
                    element: item,
                    sectionId: section.id
                });
            }
        });

        // Mostrar resultados
        if (results.length > 0) {
            const resultsHtml = results.map(result => `
            <div class="search-result-item" data-section="${result.sectionId}" data-question="${result.question}">
                <div class="result-title">${result.question}</div>
                <div class="result-section">${result.section}</div>
            </div>
        `).join('');

            searchResults.innerHTML = resultsHtml;
            searchResults.style.display = 'block';
        } else {
            searchResults.innerHTML = '<div class="search-result-item">Nenhum resultado encontrado</div>';
            searchResults.style.display = 'block';
        }
    });

    // Lidar com cliques nos resultados
    searchResults.addEventListener('click', function(e) {
        const resultItem = e.target.closest('.search-result-item');
        if (!resultItem) return;

        const sectionId = resultItem.dataset.section;
        const question = resultItem.dataset.question;

        // Mostrar a seção correta
        document.querySelectorAll('.content-section').forEach(section => {
            section.style.display = section.id === sectionId ? 'block' : 'none';
        });

        // Atualizar botão ativo na sidebar
        document.querySelectorAll('.sidebar-btn').forEach(btn => {
            btn.removeAttribute('id');
            if (btn.getAttribute('data-section') === sectionId) {
                btn.id = 'page';
            }
        });

        // Encontrar e abrir o accordion correto
        const accordionButton = Array.from(document.querySelectorAll('.accordion-button')).find(
            button => button.textContent.trim() === question.trim()
        );

        if (accordionButton && accordionButton.classList.contains('collapsed')) {
            accordionButton.click();
        }

        // Rolar até o elemento
        accordionButton.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        // Limpar a pesquisa
        searchResults.style.display = 'none';
        searchInput.value = '';
    });

    // Fechar resultados quando clicar fora
    document.addEventListener('click', function(e) {
        if (!searchResults.contains(e.target) && e.target !== searchInput) {
            searchResults.style.display = 'none';
        }
    });
});