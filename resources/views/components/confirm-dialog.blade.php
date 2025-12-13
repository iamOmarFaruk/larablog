<!-- Confirmation Modal -->
<div id="confirm-modal" class="fixed inset-0 z-[10000] overflow-y-auto hidden">
    <!-- Backdrop -->
    <div id="confirm-backdrop" class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>

    <!-- Modal -->
    <div class="flex min-h-screen items-center justify-center p-4">
        <div id="confirm-box"
            class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all">

            <!-- Icon -->
            <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
            </div>

            <!-- Content -->
            <div class="mt-4 text-center">
                <h3 id="confirm-title" class="text-lg font-semibold text-gray-900">Delete Confirmation</h3>
                <p id="confirm-message" class="mt-2 text-sm text-gray-600">Are you sure you want to delete this item?
                    This action cannot be undone.</p>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex gap-3">
                <button id="confirm-cancel"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors cursor-pointer">
                    Cancel
                </button>
                <button id="confirm-yes"
                    class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors cursor-pointer">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Confirmation Dialog System
    window.ConfirmDialog = {
        modal: null,
        pendingForm: null,

        init() {
            this.modal = document.getElementById('confirm-modal');
            const backdrop = document.getElementById('confirm-backdrop');
            const cancelBtn = document.getElementById('confirm-cancel');
            const confirmBtn = document.getElementById('confirm-yes');

            // Close on backdrop click
            backdrop.addEventListener('click', () => this.close());

            // Cancel button
            cancelBtn.addEventListener('click', () => this.close());

            // Confirm button
            confirmBtn.addEventListener('click', () => this.confirm());

            // ESC key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !this.modal.classList.contains('hidden')) {
                    this.close();
                }
            });
        },

        show(options) {
            document.getElementById('confirm-title').textContent = options.title || 'Delete Confirmation';
            document.getElementById('confirm-message').textContent = options.message ||
                'Are you sure? This action cannot be undone.';
            document.getElementById('confirm-yes').textContent = options.confirmText || 'Delete';

            this.pendingForm = options.form || null;
            this.modal.classList.remove('hidden');

            // Add animation
            this.modal.style.opacity = '0';
            setTimeout(() => {
                this.modal.style.opacity = '1';
            }, 10);
        },

        close() {
            this.modal.style.opacity = '0';
            setTimeout(() => {
                this.modal.classList.add('hidden');
                this.pendingForm = null;
            }, 200);
        },

        confirm() {
            if (this.pendingForm) {
                this.pendingForm.submit();
            }
            this.close();
        }
    };

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        ConfirmDialog.init();
    });

    // Global function to handle delete
    window.confirmDelete = function(event, options = {}) {
        event.preventDefault();
        event.stopPropagation();

        ConfirmDialog.show({
            title: options.title || 'Delete Confirmation',
            message: options.message || 'Are you sure you want to delete this? This action cannot be undone.',
            confirmText: options.confirmText || 'Delete',
            form: event.target.closest('form')
        });

        return false;
    };
</script>

<style>
    #confirm-modal {
        transition: opacity 0.2s ease;
    }

    #confirm-box {
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(-10px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
</style>