// theme-switcher.js - Theme toggle functionality
function toggleTheme() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme');
    
    if (currentTheme === 'dark') {
        body.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
        document.getElementById('theme-icon').className = 'fas fa-moon';
    } else {
        body.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
        document.getElementById('theme-icon').className = 'fas fa-sun';
    }
}

// Load saved theme on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
        const themeIcon = document.getElementById('theme-icon');
        if(themeIcon) themeIcon.className = 'fas fa-sun';
    }
    
    // Add theme toggle button to sidebar if not exists
    const sidebarNav = document.querySelector('.sidebar-nav');
    if(sidebarNav && !document.getElementById('theme-toggle-btn')) {
        const themeBtn = document.createElement('a');
        themeBtn.id = 'theme-toggle-btn';
        themeBtn.href = 'javascript:void(0)';
        themeBtn.onclick = toggleTheme;
        themeBtn.className = 'nav-link';
        themeBtn.innerHTML = '<i id="theme-icon" class="fas fa-moon"></i> Dark/Light Mode';
        sidebarNav.appendChild(themeBtn);
    }
});