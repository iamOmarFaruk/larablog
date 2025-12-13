<!-- Slide-in Confirmation Panel -->
<div id="confirm-panel" class="fixed inset-0 z-[10000] overflow-hidden pointer-events-none">
    <!-- Backdrop -->
    <div id="confirm-backdrop" class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300 pointer-events-none"></div>

    <!-- Slide Panel -->
    <div class="absolute inset-y-0 right-0 flex max-w-full">
        <div id="confirm-slider"
            class="relative w-screen max-w-md transform translate-x-full transition-transform duration-300 ease-out pointer-events-auto">
            
            <div class="h-full flex flex-col bg-white shadow-2xl">
                <!-- Header -->
                <div class="px-6 py-5 bg-gradient-to-r from-red-500 to-red-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                            </div>
                            <h2 id="confirm-title" class="text-lg font-semibold text-white">Confirm Delete</h2>
                        </div>
                        <button id="confirm-close" class="text-white/80 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 px-6 py-8">
                    <div class="flex items-center justify-center mb-6">
                        <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center animate-pulse">
                            <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 text-center mb-3">Are you sure?</h3>
                    <p id="confirm-message" class="text-gray-600 text-center leading-relaxed">
                        This action cannot be undone. This will permanently delete the item.
                    </p>
                    
                    <div class="mt-8 p-4 bg-red-50 rounded-xl border border-red-100">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-red-800">Warning</p>
                                <p class="text-sm text-red-600 mt-1">This action is irreversible. All related data will be lost.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex gap-3">
                        <button id="confirm-cancel"
                            class="flex-1 px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-all shadow-sm">
                            Cancel
                        </button>
                        <button id="confirm-yes"
                            class="flex-1 px-6 py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-all shadow-sm flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Slide Panel Confirmation System
    window.ConfirmDialog = {
        panel: null,
        backdrop: null,
        slider: null,
        pendingForm: null,

        init() {
            this.panel = document.getElementById('confirm-panel');
            this.backdrop = document.getElementById('confirm-backdrop');
            this.slider = document.getElementById('confirm-slider');
            
            const closeBtn = document.getElementById('confirm-close');
            const cancelBtn = document.getElementById('confirm-cancel');
            const confirmBtn = document.getElementById('confirm-yes');

            // Close handlers
            this.backdrop.addEventListener('click', () => this.close());
            closeBtn.addEventListener('click', () => this.close());
            cancelBtn.addEventListener('click', () => this.close());
            confirmBtn.addEventListener('click', () => this.confirm());

            // ESC key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.panel.classList.contains('active')) {
                    this.close();
                }
            });
        },

        show(options) {
            document.getElementById('confirm-title').textContent = options.title || 'Confirm Delete';
            document.getElementById('confirm-message').textContent = options.message || 'This action cannot be undone.';

            this.pendingForm = options.form || null;
            
            // Show panel
            this.panel.classList.add('active');
            this.panel.classList.remove('pointer-events-none');
            this.backdrop.classList.remove('pointer-events-none');
            
            // Animate in
            requestAnimationFrame(() => {
                this.backdrop.classList.remove('opacity-0');
                this.backdrop.classList.add('opacity-100');
                this.slider.classList.remove('translate-x-full');
                this.slider.classList.add('translate-x-0');
            });
        },

        close() {
            // Animate out
            this.backdrop.classList.remove('opacity-100');
            this.backdrop.classList.add('opacity-0');
            this.slider.classList.remove('translate-x-0');
            this.slider.classList.add('translate-x-full');
            
            setTimeout(() => {
                this.panel.classList.remove('active');
                this.panel.classList.add('pointer-events-none');
                this.backdrop.classList.add('pointer-events-none');
                this.pendingForm = null;
            }, 300);
        },

        confirm() {
            if (this.pendingForm) {
                // Slide out then submit
                this.close();
                setTimeout(() => {
                    this.pendingForm.submit();
                }, 350);
            }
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
            title: options.title || 'Confirm Delete',
            message: options.message || 'Are you sure you want to delete this? This action cannot be undone.',
            form: event.target.closest('form')
        });

        return false;
    };
</script>