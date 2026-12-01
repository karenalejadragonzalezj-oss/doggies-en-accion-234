/*validaciones-formularios.js*/
(() => {
    const formularios = document.querySelectorAll('form[data-validacion]');

    formularios.forEach((formulario) => {
        const campos = Array.from(
            formulario.querySelectorAll('input, select, textarea')
        ).filter((campo) => !campo.matches('[type="hidden"], [name="sitio_web"]'));

        const mensajeError = (campo) => {
            if (campo.validity.valueMissing) {
                return campo.tagName === 'SELECT'
                    ? 'Selecciona una opción.'
                    : 'Completa este campo.';
            }
            if (campo.validity.customError) {
                return campo.validationMessage;
            }
            if (campo.validity.typeMismatch && campo.type === 'email') {
                return 'Ingresa un correo electrónico válido.';
            }
            if (campo.validity.tooShort) {
                return `Escribe al menos ${campo.minLength} caracteres.`;
            }
            if (campo.validity.tooLong) {
                return `No excedas ${campo.maxLength} caracteres.`;
            }
            if (campo.validity.patternMismatch) {
                return campo.title || 'Revisa el formato indicado.';
            }
            return 'Revisa este campo.';
        };

        const actualizarMensaje = (campo, mostrar) => {
            if (!campo.id) {
                return;
            }

            const idMensaje = `${campo.id}-error-validacion`;
            let mensaje = document.getElementById(idMensaje);
            let errorPersonalizado = '';

            if (campo.hasAttribute('data-telefono-mx')) {
                let digitos = campo.value.replace(/\D/g, '');
                if (digitos.length === 12 && digitos.slice(0, 2) === '52') {
                    digitos = digitos.slice(2);
                }
                const formatoTelefonoValido = /^\+?[\d\s().-]+$/.test(campo.value);
                const telefonoValido = formatoTelefonoValido
                    && /^\d{10}$/.test(digitos)
                    && !/^(\d)\1{9}$/.test(digitos);
                if (campo.value !== '' && !telefonoValido) {
                    errorPersonalizado = 'Ingresa un teléfono celular mexicano válido de 10 dígitos.';
                }
            } else if (campo.hasAttribute('data-validar-nombre')) {
                const nombre = campo.value.trim();
                if (nombre !== '' && !/^\p{L}[\p{L}\p{M}]*(?:[ '-][\p{L}\p{M}]+)*$/u.test(nombre)) {
                    errorPersonalizado = 'Escribe un nombre válido usando letras.';
                }
            } else if (campo.hasAttribute('data-validar-texto-personal')) {
                const texto = campo.value.trim();
                const contieneSpam = /(?:https?:\/\/|www\.|<[^>]*>|\b[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}\b)/iu.test(texto)
                    || /(.)\1{7,}/u.test(texto);
                if (texto !== '' && !/[\p{L}\p{N}]/u.test(texto)) {
                    errorPersonalizado = 'Incluye al menos una letra o un número.';
                } else if (texto !== '' && contieneSpam) {
                    errorPersonalizado = 'Quita enlaces, direcciones de correo o contenido repetitivo.';
                }
            } else if (campo.hasAttribute('data-texto-sin-spam')) {
                const texto = campo.value.trim();
                const contieneSpam = /(?:https?:\/\/|www\.|<[^>]*>|\b[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}\b)/iu.test(texto)
                    || /(.)\1{7,}/u.test(texto);
                if (texto !== '' && contieneSpam) {
                    errorPersonalizado = 'Quita enlaces, direcciones de correo o contenido repetitivo.';
                }
            } else if (campo.dataset.match) {
                const campoCoincidente = formulario.querySelector(campo.dataset.match);
                if (campo.value !== '' && campoCoincidente && campo.value !== campoCoincidente.value) {
                    errorPersonalizado = 'Las contraseñas no coinciden.';
                }
            }
            campo.setCustomValidity(errorPersonalizado);

            if (!mostrar) {
                return;
            }

            if (!mensaje) {
                mensaje = document.createElement('small');
                mensaje.id = idMensaje;
                mensaje.className = 'mensaje-validacion';
                campo.insertAdjacentElement('afterend', mensaje);
            }

            if (mostrar && !campo.validity.valid) {
                mensaje.textContent = mensajeError(campo);
                mensaje.hidden = false;
                campo.setAttribute('aria-invalid', 'true');
                const descripciones = (campo.getAttribute('aria-describedby') || '')
                    .split(/\s+/)
                    .filter(Boolean);
                if (!descripciones.includes(idMensaje)) {
                    descripciones.push(idMensaje);
                }
                campo.setAttribute('aria-describedby', descripciones.join(' '));
                return;
            }

            mensaje.hidden = true;
            campo.removeAttribute('aria-invalid');
            const descripciones = (campo.getAttribute('aria-describedby') || '')
                .split(/\s+/)
                .filter((id) => id && id !== idMensaje);
            if (descripciones.length) {
                campo.setAttribute('aria-describedby', descripciones.join(' '));
            } else {
                campo.removeAttribute('aria-describedby');
            }
        };

        campos.forEach((campo) => {
            campo.addEventListener('blur', () => actualizarMensaje(campo, true));
            campo.addEventListener('input', () => {
                const eraInvalido = campo.hasAttribute('aria-invalid');
                if (campo.hasAttribute('aria-invalid')) {
                    const ids = (campo.getAttribute('aria-describedby') || '')
                        .split(/\s+/)
                        .filter(Boolean)
                        .filter((id) => {
                            const errorServidor = document.getElementById(id);
                            if (errorServidor && errorServidor.classList.contains('error-campo')) {
                                errorServidor.remove();
                                return false;
                            }
                            return true;
                        });
                    campo.removeAttribute('aria-invalid');
                    if (ids.length) {
                        campo.setAttribute('aria-describedby', ids.join(' '));
                    } else {
                        campo.removeAttribute('aria-describedby');
                    }
                }
                actualizarMensaje(campo, eraInvalido);
                campos
                    .filter((otroCampo) => otroCampo.dataset.match === `#${campo.id}`)
                    .forEach((otroCampo) => actualizarMensaje(
                        otroCampo,
                        otroCampo.hasAttribute('aria-invalid')
                    ));
            });
            campo.addEventListener('change', () => actualizarMensaje(campo, true));
            actualizarMensaje(campo, false);
        });

        formulario.addEventListener(
            'invalid',
            (evento) => actualizarMensaje(evento.target, true),
            true
        );
    });
})();
