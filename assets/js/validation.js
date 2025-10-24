// utils
class FormUtils {
    static showMessage(message, type = 'info', containerId = 'msg') {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.textContent = message;
        container.className = `message ${type} show`;
        
        setTimeout(() => {
            container.classList.remove('show');
        }, 5000);
    }

    static showLoading(button, show = true) {
        if (!button) return;

        const textElement = button.querySelector('.btn-text');
        const loadingElement = button.querySelector('.btn-loading');

        if (show) {
            button.disabled = true;
            button.classList.add('loading');
            if (textElement) textElement.style.display = 'none';
            if (loadingElement) loadingElement.style.display = 'inline';
        } else {
            button.disabled = false;
            button.classList.remove('loading');
            if (textElement) textElement.style.display = 'inline';
            if (loadingElement) loadingElement.style.display = 'none';
        }
    }

    static formatPhoneNumber(phone) {
        return phone;
    }

    static validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    static sanitizeInput(input) {
        return input.trim().replace(/[<>]/g, '');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // sanitization
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = FormUtils.sanitizeInput(this.value);
        });
    });
});
