document.addEventListener('DOMContentLoaded', function () {
    const campos = document.querySelectorAll('[data-telefono-internacional]');

    campos.forEach(function (campo) {
        if (campo.dataset.telefonoInicializado === '1') return;

        campo.dataset.telefonoInicializado = '1';

        const iti = window.intlTelInput(campo, {
            initialCountry: 'pe',
            countrySearch: true,
            nationalMode: false,
            separateDialCode: false,
            formatAsYouType: true,
            numberDisplayFormat: 'INTERNATIONAL',
            autoPlaceholder: 'polite',
            loadUtils: () => import(
                'https://cdn.jsdelivr.net/npm/intl-tel-input@25.5.2/build/js/utils.js'
            )
        });

        campo._telefonoIti = iti;

        const formulario = campo.closest('form');

        if (!formulario) return;

        if (campo.value.trim() !== '') {
            iti.setNumber(campo.value.trim());
        } else {
            campo.value = '+' + iti.getSelectedCountryData().dialCode + ' ';
        }

        campo.addEventListener('countrychange', function () {
            campo.value = '+' + iti.getSelectedCountryData().dialCode + ' ';
            campo.classList.remove('is-invalid');
        });

        campo.addEventListener('input', function () {
            campo.classList.remove('is-invalid');

            const error = campo.closest('.mb-3, .col-md-3, .col-md-6')
                ?.querySelector('.telefono-error-dinamico');

            if (error) error.remove();
        });
    });

    document.querySelectorAll('form').forEach(function (formulario) {
        formulario.addEventListener('submit', async function (evento) {
            if (formulario.dataset.telefonoValidado === '1') {
                return;
            }

            const camposFormulario = Array.from(
                formulario.querySelectorAll('[data-telefono-internacional]')
            );

            if (camposFormulario.length === 0) return;

            evento.preventDefault();

            let valido = true;

            for (const campo of camposFormulario) {
                const iti = campo._telefonoIti;

                if (!iti) continue;

                await iti.promise;

                const valor = campo.value.trim();

                campo.classList.remove('is-invalid');

                const contenedor = campo.closest('.mb-3, .col-md-3, .col-md-6')
                    || campo.parentElement;

                const errorAnterior = contenedor.querySelector(
                    '.telefono-error-dinamico'
                );

                if (errorAnterior) errorAnterior.remove();

                const soloPrefijo = valor.replace(/\D/g, '') ===
                    iti.getSelectedCountryData().dialCode;

                if (valor === '' || soloPrefijo) {
                    campo.value = '';
                    continue;
                }

                if (!iti.isValidNumber()) {
                    valido = false;
                    campo.classList.add('is-invalid');

                    const mensaje = document.createElement('div');
                    mensaje.className = 'text-danger small mt-1 telefono-error-dinamico';
                    mensaje.textContent = 'Ingresa un número telefónico válido para el país seleccionado.';

                    contenedor.appendChild(mensaje);
                    campo.focus();

                    continue;
                }

                campo.value = iti.getNumber();
            }

            if (!valido) return;

            formulario.dataset.telefonoValidado = '1';
            formulario.submit();
        });
    });
});
