document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM completamente carregado e analisado");

    // Scroll para uma seção específica
    const scrollLink = document.querySelector('.scroll-to-section');
    if (scrollLink) {
        scrollLink.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = scrollLink.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
        console.log("scrollLink adicionado");
    }

    // Scroll para a próxima seção
    const scrollDownLink = document.querySelector('.scroll-down a');
    if (scrollDownLink) {
        scrollDownLink.addEventListener('click', function (e) {
            e.preventDefault();
            const nextSection = document.querySelector('#next-section');
            if (nextSection) {
                nextSection.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
        console.log("scrollDownLink adicionado");
    }
});


