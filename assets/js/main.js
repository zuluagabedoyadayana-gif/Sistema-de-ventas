document.addEventListener('DOMContentLoaded', function() {
    initializeComponents();
    handleLogoutMessage();
    animateElements();
    enhanceForms();
    setupLazyLoading();
});

function initializeComponents() {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => {
        new bootstrap.Tooltip(tooltip);
    });
    
    const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
    popovers.forEach(popover => {
        new bootstrap.Popover(popover);
    });
    
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

function handleLogoutMessage() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('logout') === '1') {
        showToast('Sesión cerrada correctamente', 'success');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

function animateElements() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    const elements = document.querySelectorAll('.card, .accordion, .carousel');
    elements.forEach(el => observer.observe(el));
}

function enhanceForms() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', validateField);
            input.addEventListener('input', clearValidation);
        });
        
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                setTimeout(() => {
                    if (submitBtn) submitBtn.disabled = false;
                }, 3000);
            }
        });
    });
}

function validateField(event) {
    const field = event.target;
    const value = field.value.trim();
    
    field.classList.remove('is-valid', 'is-invalid');
    
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailRegex.test(value)) {
            field.classList.add('is-valid');
        } else {
            field.classList.add('is-invalid');
            showFieldError(field, 'Por favor ingresa un email válido');
        }
    }
    
    if (field.type === 'password' && value) {
        if (value.length >= 6) {
            field.classList.add('is-valid');
        } else {
            field.classList.add('is-invalid');
            showFieldError(field, 'La contraseña debe tener al menos 6 caracteres');
        }
    }
    
    if (field.required && !value) {
        field.classList.add('is-invalid');
        showFieldError(field, 'Este campo es obligatorio');
    } else if (field.required && value) {
        field.classList.add('is-valid');
    }
}

function clearValidation(event) {
    const field = event.target;
    field.classList.remove('is-invalid');
    hideFieldError(field);
}

function showFieldError(field, message) {
    hideFieldError(field); 
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback d-block';
    errorDiv.textContent = message;
    errorDiv.setAttribute('data-field-error', field.id || field.name);
    field.parentNode.appendChild(errorDiv);
}

function hideFieldError(field) {
    const errorDiv = field.parentNode.querySelector(`[data-field-error="${field.id || field.name}"]`);
    if (errorDiv) {
        errorDiv.remove();
    }
}

function setupLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });

        const lazyImages = document.querySelectorAll('img.lazy');
        lazyImages.forEach(img => imageObserver.observe(img));
    }
}

function showToast(message, type = 'info', duration = 4000) {
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'error' ? 'danger' : type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: duration });
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}

function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copiado al portapapeles', 'success');
        });
    } else {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Copiado al portapapeles', 'success');
    }
}

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

function formatCurrency(amount) {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0
    }).format(amount);
}

function isMobile() {
    return window.innerWidth <= 768;
}

let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        adjustLayoutForScreenSize();
    }, 250);
});

function adjustLayoutForScreenSize() {
    const sidebar = document.querySelector('.sidebar');
    const main = document.querySelector('main');
    
    if (isMobile()) {
        if (sidebar) sidebar.style.display = 'none';
        if (main) {
            main.style.marginLeft = '0';
            main.style.width = '100%';
        }
    } else {
        if (sidebar) sidebar.style.display = 'block';
        if (main && !main.classList.contains('no-sidebar')) {
            main.style.marginLeft = '16%';
            main.style.width = '81%';
        }
    }
}

const Storage = {
    set: (key, value) => {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch (e) {
            console.warn('No se pudo guardar en localStorage:', e);
        }
    },
    
    get: (key, defaultValue = null) => {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (e) {
            console.warn('No se pudo leer de localStorage:', e);
            return defaultValue;
        }
    },
    
    remove: (key) => {
        try {
            localStorage.removeItem(key);
        } catch (e) {
            console.warn('No se pudo eliminar de localStorage:', e);
        }
    }
};

function setButtonLoading(button, isLoading, originalText = 'Enviar') {
    if (isLoading) {
        button.disabled = true;
        button.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Procesando...
        `;
    } else {
        button.disabled = false;
        button.innerHTML = originalText;
    }
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        validateField({ target: input });
        if (input.classList.contains('is-invalid')) {
            isValid = false;
        }
    });
    
    return isValid;
}

window.COMPUALFA = {
    showToast,
    copyToClipboard,
    formatCurrency,
    isMobile,
    Storage,
    setButtonLoading,
    validateForm
};

console.log('%c🚀 COMPUALFA System Loaded', 'color: #0d6efd; font-size: 16px; font-weight: bold;');

window.addEventListener('load', function() {
    if ('performance' in window) {
        const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
        console.log(`⚡ Página cargada en ${loadTime}ms`);
    }
});
