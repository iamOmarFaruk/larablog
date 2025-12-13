<!-- Toast-style Confirmation -->
<div id="confirm-container" class="fixed top-20 right-5 z-[10000] max-w-md w-full pointer-events-none"
    style="display: none;">
    <div id="confirm-toast" class="transform translate-x-full transition-transform duration-300 ease-out">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden pointer-events-auto"
            style="border-left: 4px solid #ef4444;">

            <div class="p-5">
                <!-- Header -->
                <div class="flex items-start gap-4">
                    <!-- Icon -->
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <h3 id="confirm-title" class="text-base font-semibold text-gray-900">Delete Confirmation</h3>
                        <p id="confirm-message" class="text-sm text-gray-500 mt-1">Are you sure you want to delete this
                            item?</p>
                    </div>

                    <!-- Close -->
                    <button id="confirm-close"
                        class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 mt-4 ml-14">
                    <button id="confirm-cancel"
                        class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button id="confirm-yes"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors flex items-center gap-2 disabled:opacity-50">
                        <!-- Pro Loading Dots -->
                        <div id="confirm-spinner" class="hidden flex items-center gap-1">
                            <span
                                class="w-1.5 h-1.5 bg-white rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                            <span
                                class="w-1.5 h-1.5 bg-white rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                            <span class="w-1.5 h-1.5 bg-white rounded-full animate-bounce"></span>
                        </div>
                        <svg id="confirm-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        <span id="confirm-btn-text">Yes, Delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toast-style Confirmation System with AJAX Delete
    window.ConfirmDialog = {
        container: null,
        toast: null,
        pendingForm: null,
        pendingRow: null,

        init() {
            this.container = document.getElementById('confirm-container');
            this.toast = document.getElementById('confirm-toast');

            const closeBtn = document.getElementById('confirm-close');
            const cancelBtn = document.getElementById('confirm-cancel');
            const confirmBtn = document.getElementById('confirm-yes');

            closeBtn.addEventListener('click', () => this.close());
            cancelBtn.addEventListener('click', () => this.close());
            confirmBtn.addEventListener('click', () => this.confirm());

            // ESC key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.container.style.display !== 'none') {
                    this.close();
                }
            });
        },

        show(options) {
            document.getElementById('confirm-title').textContent = options.title || 'Delete Confirmation';
            document.getElementById('confirm-message').textContent = options.message || 'Are you sure? This action cannot be undone.';
            document.getElementById('confirm-btn-text').textContent = 'Yes, Delete';
            document.getElementById('confirm-yes').disabled = false;

            this.pendingForm = options.form || null;
            this.pendingRow = options.row || null;

            // Show container
            this.container.style.display = 'block';

            // Slide in
            requestAnimationFrame(() => {
                this.toast.classList.remove('translate-x-full');
                this.toast.classList.add('translate-x-0');
            });
        },

        close() {
            // Slide out
            this.toast.classList.remove('translate-x-0');
            this.toast.classList.add('translate-x-full');

            setTimeout(() => {
                this.container.style.display = 'none';
                this.pendingForm = null;
                this.pendingRow = null;
            }, 300);
        },

        async confirm() {
            if (!this.pendingForm) return;

            const form = this.pendingForm;
            const row = this.pendingRow;
            const confirmBtn = document.getElementById('confirm-yes');
            const btnText = document.getElementById('confirm-btn-text');
            const spinner = document.getElementById('confirm-spinner');
            const icon = document.getElementById('confirm-icon');

            // Show loading state
            confirmBtn.disabled = true;
            icon.classList.add('hidden');
            spinner.classList.remove('hidden');
            btnText.classList.add('hidden'); // Hide text to just show dots
            // btnText.textContent = 'Deleting...'; // No need for text with dots


            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok || response.redirected) {
                    // Close dialog
                    this.close();

                    // Remove row with animation
                    if (row) {
                        row.style.transition = 'all 0.3s ease';
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(20px)';

                        setTimeout(() => {
                            row.remove();

                            // Check if table/list is empty
                            const tbody = document.querySelector('tbody');
                            const mobileCards = document.querySelector('.md\\:hidden .space-y-4');

                            if (tbody && tbody.children.length === 0) {
                                tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">No items found.</td></tr>`;
                            }
                        }, 300);
                    }

                    // Show success toast
                    if (window.Toast) {
                        Toast.success('Deleted!', 'Item has been deleted successfully.');
                    }
                } else {
                    throw new Error('Delete failed');
                }
            } catch (error) {
                console.error('Delete error:', error);
                this.close();
                if (window.Toast) {
                    Toast.error('Error!', 'Failed to delete. Please try again.');
                }
            } finally {
                // Reset button state
                confirmBtn.disabled = false;
                spinner.classList.add('hidden');
                icon.classList.remove('hidden');
                btnText.classList.remove('hidden');
                btnText.textContent = 'Yes, Delete';
            }
        }
    };

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function () {
        ConfirmDialog.init();
    });

    // Global function
    window.confirmDelete = function (event, options = {}) {
        event.preventDefault();
        event.stopPropagation();

        const form = event.target.closest('form');
        // Find the table row or card containing this form
        const row = form.closest('tr') || form.closest('.bg-white.rounded-xl');

        ConfirmDialog.show({
            title: options.title || 'Delete Confirmation',
            message: options.message || 'Are you sure you want to delete this? This action cannot be undone.',
            form: form,
            row: row
        });

        return false;
    };
</script>