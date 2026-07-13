import Alpine from 'alpinejs';
import htmx from 'htmx.org';

window.Alpine = Alpine;
window.htmx = htmx;

document.body.addEventListener('htmx:configRequest', (event) => {
    const token = document.querySelector('meta[name="csrf-token"]');

    if (token) {
        event.detail.headers['X-CSRF-TOKEN'] = token.content;
    }
});

const components = import.meta.glob('./alpine/*.js', { eager: true });

Object.entries(components).forEach(([path, module]) => {
    const name = path.split('/').pop().replace('.js', '');
    Alpine.data(name, module.default);
});

Alpine.start();
