//const registrations = await navigator.serviceWorker.getRegistrations();await Promise.all(registrations.map(registration => registration.unregister()));
const registrations = await navigator.serviceWorker.getRegistrations();
await Promise.all(registrations.map(registration => registration.unregister()));
// await navigator.serviceWorker.register('/gallery/statics/serviceWorker.js.php', {
//     scope: '/', type: 'module',
// }).then(
//     registration => console.log("Service worker registration succeeded:", registration),
//     error => console.error(`Service worker registration failed: ${error}`),
// );
