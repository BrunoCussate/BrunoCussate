// Seleciona todos os títulos do menu
const menuTitles = document.querySelectorAll('.menu-title');

menuTitles.forEach((title) => {
    title.addEventListener('click', () => {
        const content = title.nextElementSibling;

        // Alterna o estado de visibilidade do conteúdo
        content.style.display = content.style.display === 'block' ? 'none' : 'block';

        // Fecha outros itens abertos
        document.querySelectorAll('.menu-content').forEach((item) => {
            if (item !== content) {
                item.style.display = 'none';
            }
        });
    });
});
