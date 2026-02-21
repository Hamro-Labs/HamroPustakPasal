class ToastManager {
    constructor() {
        this.container = document.createElement('div');
        this.container.className = 'toast-container';
        document.body.appendChild(this.container);
    }

    show(type, message, duration = 3000) {
        const icons = {
            success: 'bi-check-circle-fill',
            error: 'bi-exclamation-circle-fill',
            info: 'bi-info-circle-fill',
            warning: 'bi-exclamation-triangle-fill'
        };

        const toast = document.createElement('div');
        toast.className = `toast-message ${type}`;
        
        toast.innerHTML = `
            <i class="bi ${icons[type]} fs-5"></i>
            <span>${message}</span>
        `;

        this.container.appendChild(toast);

        // Auto remove
        setTimeout(() => {
            this.dismiss(toast);
        }, duration);

        // Click to remove
        toast.onclick = () => this.dismiss(toast);
    }

    dismiss(toast) {
        toast.classList.add('hiding');
        toast.addEventListener('animationend', () => {
            if(toast.parentElement) {
                toast.remove();
            }
        });
    }

    success(msg) { this.show('success', msg); }
    error(msg) { this.show('error', msg); }
    info(msg) { this.show('info', msg); }
    warning(msg) { this.show('warning', msg); }
}

const Toast = new ToastManager();
window.showToast = (msg, type='info') => {
    // Adapter for legacy calls if any
    if(type === 'danger') type = 'error';
    Toast.show(type, msg);
};
