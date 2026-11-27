// Validación básica en cliente: campos obligatorios no vacíos
document.querySelectorAll('form[data-validar]').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        let valido = true;

        form.querySelectorAll('[required]').forEach(function (campo) {
            if (campo.value.trim() === '') {
                campo.classList.add('is-invalid');
                valido = false;
            } else {
                campo.classList.remove('is-invalid');
            }
        });

        // Si hay dos campos de contraseña, deben coincidir (registro)
        const p1 = form.querySelector('#password');
        const p2 = form.querySelector('#password2');
        if (p1 && p2 && p1.value !== p2.value) {
            p2.classList.add('is-invalid');
            valido = false;
        }

        if (!valido) {
            evento.preventDefault();
            alert('Revisa los campos marcados en rojo.');
        }
    });
});

// Confirmación antes de borrar
document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!confirm(form.dataset.confirmar)) {
            evento.preventDefault();
        }
    });
});
