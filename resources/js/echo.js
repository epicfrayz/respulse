import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;


window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: window.location.hostname,
    wsPort: 443,
    wssPort: 443,
    forceTLS: true,
    enabledTransports: ['ws', 'wss'],
    wsPath: '',
});
// Debug информация
// Убедитесь, что переменные окружения загружены
// console.log('Environment variables:', {
//     key: import.meta.env.VITE_REVERB_APP_KEY,
//     host: import.meta.env.VITE_REVERB_HOST,
//     port: import.meta.env.VITE_REVERB_PORT,
//     scheme: import.meta.env.VITE_REVERB_SCHEME
// });

// if (window.Echo.connector && window.Echo.connector.socket) {
//     window.Echo.connector.socket.on('connect', () => {
//         console.log('✅ WebSocket connected successfully!');
//     });

//     window.Echo.connector.socket.on('error', (error) => {
//         console.error('WebSocket error:', error);
//     });
// } else {
//     console.warn('WebSocket connector not available', window.Echo.connector);
// }

// window.Echo.channel('public-test-channel')
// 			.listen('TestEvent', (e) => {
// 				console.log("message received 1", e);
// 			})
// window.Echo.channel('public-test-channel')
//     .listenToAll((event, data) => {
//         console.log("📢 All events - Event:", event, "Data:", data);
//     });

// // Или подпишитесь на все события канала
// window.Echo.channel('public-test-channel')
//     .subscribed(() => {
//         console.log("✅ Subscribed to public-test-channel");
//     })
//     .error((error) => {
//         console.error("❌ Channel error:", error);
//     });