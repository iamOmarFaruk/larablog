<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<script>
    // Toast Notification System
    window.Toast = {
        container: null,

        init() {
            this.container = document.getElementById('toast-container');
        },

        show(type, title, message, duration = 5000) {
            if (!this.container) this.init();

            const icons = {
                success: `<svg class="toast-icon success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
                error: `<svg class="toast-icon error" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`,
                warning: `<svg class="toast-icon warning" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`,
                info: `<svg class="toast-icon info" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`
            };

            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                ${icons[type]}
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    ${message ? `<div class="toast-message">${message}</div>` : ''}
                </div>
                <button class="toast-close" onclick="Toast.close(this.parentElement)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            `;

            this.container.appendChild(toast);

            // Auto-dismiss
            setTimeout(() => this.close(toast), duration);

            return toast;
        },

        close(toast) {
            if (!toast || toast.classList.contains('hiding')) return;
            toast.classList.add('hiding');
            setTimeout(() => toast.remove(), 300);
        },

        success(title, message = '') {
            return this.show('success', title, message);
        },

        error(title, message = '') {
            return this.show('error', title, message);
        },

        warning(title, message = '') {
            return this.show('warning', title, message);
        },

        info(title, message = '') {
            return this.show('info', title, message);
        }
    };

    // Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function () {
        Toast.init();

        // Show Laravel session flash messages
        @if(session('success'))
            Toast.success('Success!', '{{ session('success') }}');
        @endif

        @if(session('error'))
            Toast.error('Error!', '{{ session('error') }}');
        @endif

        @if(session('warning'))
            Toast.warning('Warning!', '{{ session('warning') }}');
        @endif

        @if(session('info'))
            Toast.info('Info', '{{ session('info') }}');
        @endif
    });
</script>