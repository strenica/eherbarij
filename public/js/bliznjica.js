document.addEventListener('keydown', (event) => {
    if (event.key !== '/' || event.metaKey || event.ctrlKey) return;

    const field = document.getElementById('q');
    const tag = document.activeElement?.tagName ?? '';

    if (!field || /^(INPUT|TEXTAREA|SELECT)$/.test(tag)) return;

    event.preventDefault();
    field.focus();
});
