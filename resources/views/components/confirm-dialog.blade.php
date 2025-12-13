<!-- Confirmation Modal -->
<div x-data="confirmDialog()" x-show="open" x-cloak @keydown.escape.window="close()"
    class="fixed inset-0 z-[10000] overflow-y-auto" style="display: none;">
    <!-- Backdrop -->
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="close()"></div>

    <!-- Modal -->
    <div class="flex min-h-screen items-center justify-center p-4">
        <div x-show="open" x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all">

            <!-- Icon -->
            <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full"
                :class="type === 'danger' ? 'bg-red-100' : 'bg-yellow-100'">
                <svg x-show="type === 'danger'" class="w-8 h-8 text-red-600" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
                <svg x-show="type === 'warning'" class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                    </path>
                </svg>
            </div>

            <!-- Content -->
            <div class="mt-4 text-center">
                <h3 class="text-lg font-semibold text-gray-900" x-text="title"></h3>
                <p class="mt-2 text-sm text-gray-600" x-text="message"></p>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex gap-3">
                <button @click="close()"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    Cancel
                </button>
                <button @click="confirm()" class="flex-1 px-4 py-2.5 rounded-lg font-medium transition-colors"
                    :class="type === 'danger' ? 'bg-red-600 text-white hover:bg-red-700' : 'bg-yellow-600 text-white hover:bg-yellow-700'">
                    <span x-text="confirmText"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Global Confirmation Dialog
    function confirmDialog() {
        return {
            open: false,
            title: '',
            message: '',
            confirmText: 'Confirm',
            type: 'danger', // danger, warning
            callback: null,

            show(options) {
                this.title = options.title || 'Are you sure?';
                this.message = options.message || 'This action cannot be undone.';
                this.confirmText = options.confirmText || 'Confirm';
                this.type = options.type || 'danger';
                this.callback = options.onConfirm;
                this.open = true;

                return new Promise((resolve) => {
                    this.callback = resolve;
                });
            },

            confirm() {
                if (this.callback) {
                    this.callback(true);
                }
                this.close();
            },

            close() {
                if (this.callback && this.open) {
                    this.callback(false);
                }
                this.open = false;
            }
        };
    }

    // Global confirm helper
    window.confirmAction = async function (options) {
        const dialog = document.querySelector('[x-data*="confirmDialog"]').__x.$data;
        return await dialog.show(options);
    };

    // Enhanced form deletion
    window.handleDelete = async function (event, options = {}) {
        event.preventDefault();

        const confirmed = await confirmAction({
            title: options.title || 'Delete Confirmation',
            message: options.message || 'Are you sure you want to delete this? This action cannot be undone.',
            confirmText: options.confirmText || 'Delete',
            type: 'danger'
        });

        if (confirmed) {
            event.target.submit();
        }
    };
</script>