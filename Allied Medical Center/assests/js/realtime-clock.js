// realtime-clock.js - Real-time clock display
function updateClock() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };
    const clockElement = document.getElementById('realtime-clock');
    if(clockElement) {
        clockElement.innerHTML = now.toLocaleDateString('en-US', options);
    }
}
setInterval(updateClock, 1000);
updateClock();