import './bootstrap';

document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy]');

    if (!button) {
        return;
    }

    try {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.dataset.copied = 'true';
        setTimeout(() => delete button.dataset.copied, 1200);
    } catch (error) {
        console.warn('Copy failed', error);
    }
});
