document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const project = form.dataset.confirmDelete;

        if (!window.confirm(`Delete "${project}"? This cannot be undone.`)) {
            event.preventDefault();
        }
    });
});
