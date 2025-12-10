import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Function to set up Echo listener
function setupNotificationListener() {
    if (!window.Echo) {
        console.log('⏳ Echo not ready yet, retrying...');
        setTimeout(setupNotificationListener, 100);
        return;
    }

    console.log('✓ Setting up notification listener...');

    // Listen on the public notifications channel
    window.Echo.channel('notifications')
        .listen('.new-user-registered', (event) => {
            console.log('🔔 New user registered:', event);

            // Check if we're on a page with notifications container
            const container = document.getElementById('notifications-container');
            if (container) {
                // Clear placeholder if exists
                const placeholder = container.querySelector('p');
                if (placeholder && placeholder.textContent.includes('Waiting')) {
                    placeholder.remove();
                }

                // Create notification element
                const notification = document.createElement('div');
                notification.className = 'bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-100 px-4 py-3 rounded relative animate-pulse';
                notification.innerHTML = `
                    <strong class="font-bold">New User!</strong>
                    <span class="block sm:inline">${event.message}</span>
                    <small class="block text-xs mt-1">Email: ${event.user.email}</small>
                `;

                // Add to notifications container
                container.insertBefore(notification, container.firstChild);

                // Remove pulse animation after 2 seconds
                setTimeout(() => {
                    notification.classList.remove('animate-pulse');
                }, 2000);
            }

            // Optional: Show browser notification if permitted
            if (Notification.permission === "granted") {
                new Notification("New User Registered", {
                    body: event.message,
                    icon: '/favicon.ico'
                });
            }
        })
        .subscribed(() => {
            console.log('✓ Successfully subscribed to notifications channel');
        })
        .error((error) => {
            console.error('✗ Error with notifications channel:', error);
        });
}

// Start setting up the listener
setupNotificationListener();
