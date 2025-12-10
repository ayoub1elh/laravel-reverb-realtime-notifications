<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        Real-time Notifications
                    </h3>
                    <div id="notifications-container" class="space-y-3">
                        <!-- Notifications will appear here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script type="module">
        // Wait for Echo to be initialized
        function waitForEcho() {
            if (window.Echo) {
                console.log('✓ Echo instance:', window.Echo);
                console.log('✓ Listening for notifications on channel: notifications');

                // Request notification permission
                if (Notification.permission === "default") {
                    Notification.requestPermission();
                }
            } else {
                console.log('⏳ Waiting for Echo...');
                setTimeout(waitForEcho, 100);
            }
        }

        waitForEcho();
    </script>
    @endpush
</x-app-layout>
