const formularios = document.querySelectorAll('form');
formularios.forEach(form => {
    form.addEventListener('submit', e => {
        const inputs = form.querySelectorAll('input');
        for (let input of inputs) {
            if (input.value.trim() === '') {
                alert('Todos los campos son obligatorios');
                e.preventDefault();
                return;
            }
        }
    });
});
