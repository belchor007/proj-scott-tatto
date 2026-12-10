document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#main-nav');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            menuButton.querySelector('.sr-only').textContent = isOpen ? 'Abrir menu' : 'Fechar menu';
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.querySelector('.sr-only').textContent = 'Abrir menu';
                navigation.classList.remove('is-open');
            });
        });
    }

    const form = document.querySelector('#booking-form');
    if (form) {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!form.reportValidity()) return;

            const data = new FormData(form);
            const message = [
                'Olá, Scott! Gostaria de conversar sobre uma tatuagem.',
                '',
                `Nome: ${data.get('nome').trim()}`,
                `Telefone: ${data.get('telefone').trim()}`,
                `Local do corpo: ${data.get('local')}`,
                `Tamanho aproximado: ${data.get('tamanho')}`,
                `Minha ideia: ${data.get('ideia').trim()}`,
            ].join('\n');

            const whatsappUrl = `https://wa.me/5561982466131?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            const status = document.querySelector('#form-status');
            if (status) status.textContent = 'O WhatsApp foi aberto em uma nova aba para você enviar sua mensagem.';
        });
    }
});
