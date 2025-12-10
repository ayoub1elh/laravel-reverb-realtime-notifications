<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Real-time Notification Test Page</h1>

        <!-- Connection Status -->
        <div id="status" class="mb-6 p-4 rounded bg-yellow-100 border border-yellow-400">
            <h2 class="font-bold">Connection Status</h2>
            <p id="status-text">Checking...</p>
        </div>

        <!-- Trigger Button -->
        <div class="mb-6">
            <button onclick="triggerNotification()"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Trigger Test Notification
            </button>
        </div>

        <!-- Notifications Display -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">Notifications</h2>
            <div id="notifications-container" class="space-y-3">
                <p class="text-gray-500">Waiting for notifications...</p>
            </div>
        </div>

        <!-- Debug Log -->
        <div class="mt-6 bg-gray-900 text-green-400 p-4 rounded">
            <h2 class="text-xl font-bold mb-4">Debug Log</h2>
            <div id="debug-log" class="font-mono text-sm space-y-1"></div>
        </div>
    </div>

    <script>
        function log(message) {
            const logDiv = document.getElementById('debug-log');
            const time = new Date().toLocaleTimeString();
            const entry = document.createElement('div');
            entry.textContent = `[${time}] ${message}`;
            logDiv.appendChild(entry);
            console.log(message);
        }

        // Check Echo initialization
        if (window.Echo) {
            log('✓ Echo is initialized');
            document.getElementById('status-text').innerHTML =
                '<span class="text-green-600">✓ Connected to Reverb</span>';
            document.getElementById('status').className =
                'mb-6 p-4 rounded bg-green-100 border border-green-400';
        } else {
            log('✗ Echo is NOT initialized');
            document.getElementById('status-text').innerHTML =
                '<span class="text-red-600">✗ Echo not found</span>';
            document.getElementById('status').className =
                'mb-6 p-4 rounded bg-red-100 border border-red-400';
        }

        // Listen for notifications
        if (window.Echo) {
            log('Setting up listener for "notifications" channel...');

            window.Echo.channel('notifications')
                .listen('.new-user-registered', (event) => {
                    log('✓ Received notification event!');
                    log('Event data: ' + JSON.stringify(event));

                    const container = document.getElementById('notifications-container');

                    // Clear placeholder
                    const placeholder = container.querySelector('p.text-gray-500');
                    if (placeholder) placeholder.remove();

                    // Create notification element
                    const notification = document.createElement('div');
                    notification.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded animate-pulse';
                    notification.innerHTML = `
                        <strong class="font-bold">New User!</strong>
                        <span class="block sm:inline">${event.message}</span>
                        <small class="block text-xs mt-1">Email: ${event.user.email}</small>
                    `;

                    container.insertBefore(notification, container.firstChild);

                    setTimeout(() => {
                        notification.classList.remove('animate-pulse');
                    }, 2000);
                })
                .subscribed(() => {
                    log('✓ Successfully subscribed to notifications channel');
                })
                .error((error) => {
                    log('✗ Error subscribing: ' + JSON.stringify(error));
                });
        }

        // Trigger test notification
        async function triggerNotification() {
            log('Triggering test notification...');
            try {
                const response = await fetch('/test-notification');
                const data = await response.json();
                log('✓ Test notification triggered: ' + JSON.stringify(data));
            } catch (error) {
                log('✗ Error triggering notification: ' + error.message);
            }
        }

        log('Test page loaded and ready');
    </script>
</body>
</html>
