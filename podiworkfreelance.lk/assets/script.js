// Podiwork Interactivity
document.addEventListener('DOMContentLoaded', () => {
    // Search animation
    const searchInput = document.querySelector('.search-container input');
    if(searchInput) {
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.style.boxShadow = '0 0 0 4px rgba(37, 103, 30, 0.2)';
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.style.boxShadow = 'var(--shadow)';
        });
    }

    // Role Switcher Tooltip or Animation could go here
    const switchBtn = document.querySelector('a[href="?switch=1"]');
    if(switchBtn) {
        switchBtn.addEventListener('click', (e) => {
            // Add a transition effect mask
            const loader = document.createElement('div');
            loader.style.position = 'fixed';
            loader.style.top = '0';
            loader.style.left = '0';
            loader.style.width = '100%';
            loader.style.height = '100%';
            loader.style.background = 'white';
            loader.style.zIndex = '9999';
            loader.style.opacity = '0';
            loader.style.transition = 'opacity 0.3s';
            document.body.appendChild(loader);
            setTimeout(() => loader.style.opacity = '1', 10);
        });
    }
});
