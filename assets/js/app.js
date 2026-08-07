(() => {
    'use strict';

    const normalizar = (valor) => valor
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLocaleLowerCase('es')
        .trim();

    document.querySelectorAll('[data-live-filter]').forEach((filtro) => {
        const selector = filtro.dataset.filterTarget;
        const contenedor = selector ? document.querySelector(selector) : null;

        if (!contenedor) {
            return;
        }

        const elementos = Array.from(contenedor.querySelectorAll('[data-filter-item]'));
        const contador = document.querySelector('[data-result-count]');
        const etiquetaContador = document.querySelector('[data-result-label]');
        const estadoVacio = document.querySelector('[data-filter-empty]');

        const filtrar = () => {
            const busqueda = normalizar(filtro.value);
            let visibles = 0;

            elementos.forEach((elemento) => {
                const coincide = normalizar(elemento.textContent).includes(busqueda);
                elemento.hidden = !coincide;
                if (coincide) {
                    visibles += 1;
                }
            });

            if (contador) {
                contador.textContent = String(visibles);
            }
            if (etiquetaContador) {
                etiquetaContador.textContent = visibles === 1 ? 'resultado' : 'resultados';
            }
            if (estadoVacio) {
                estadoVacio.classList.toggle('d-none', visibles !== 0);
            }
        };

        filtro.addEventListener('input', filtrar);
    });

    const formulario = document.querySelector('[data-contact-form]');
    if (!formulario) {
        return;
    }

    const comentario = formulario.querySelector('[data-character-source]');
    const contadorCaracteres = formulario.querySelector('[data-character-count]');

    const actualizarContador = () => {
        if (comentario && contadorCaracteres) {
            contadorCaracteres.textContent = String(comentario.value.length);
        }
    };

    const validarCampo = (campo) => {
        campo.setCustomValidity('');
        const valor = campo.value.trim();
        let mensaje = '';

        if (campo.required && valor === '') {
            mensaje = 'Este campo es obligatorio.';
        } else if (campo.type === 'email' && campo.validity.typeMismatch) {
            mensaje = 'Escribe un correo electrónico válido.';
        } else if (campo.maxLength > 0 && campo.value.length > campo.maxLength) {
            mensaje = `No puede superar los ${campo.maxLength.toLocaleString('es')} caracteres.`;
        }

        campo.setCustomValidity(mensaje);
        const valido = campo.checkValidity();
        campo.classList.toggle('is-invalid', !valido);
        campo.setAttribute('aria-invalid', valido ? 'false' : 'true');

        const error = formulario.querySelector(`[data-error-for="${campo.id}"]`);
        if (error) {
            error.textContent = mensaje;
        }
    };

    formulario.querySelectorAll('input, textarea').forEach((campo) => {
        campo.addEventListener('input', () => {
            validarCampo(campo);
            if (campo === comentario) {
                actualizarContador();
            }
        });
        campo.addEventListener('blur', () => validarCampo(campo));
    });

    formulario.addEventListener('submit', (evento) => {
        formulario.querySelectorAll('input, textarea').forEach(validarCampo);
        if (!formulario.checkValidity()) {
            evento.preventDefault();
            formulario.querySelector(':invalid')?.focus();
        }
    });

    actualizarContador();
})();
