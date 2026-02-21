/**
 * PWA Registration and Lifecycle Management
 */

// Register Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        const swPath = window.SW_PATH || './sw.js';
        navigator.serviceWorker.register(swPath)
            .then((registration) => {
                console.log('SW registered with scope:', registration.scope);
                
                // Check for updates
                registration.onupdatefound = () => {
                    const installingWorker = registration.installing;
                    installingWorker.onstatechange = () => {
                        if (installingWorker.state === 'installed') {
                            if (navigator.serviceWorker.controller) {
                                console.log('New content is available; please refresh.');
                            } else {
                                console.log('Content is cached for offline use.');
                            }
                        }
                    };
                };
            })
            .catch((err) => {
                console.error('SW registration failed:', err);
            });
    });
}

// Handle Custom Install Prompt (Modal)
let deferredPrompt;
const installPrompt = document.getElementById('pwa-install-prompt');
const installBtn = document.getElementById('pwa-install-btn');
const closeBtn = document.getElementById('pwa-close-btn');

// Check if user has already dismissed or accepted the prompt in this session
const hasSeenPrompt = sessionStorage.getItem('pwa_prompt_seen');

window.addEventListener('beforeinstallprompt', (e) => {
    // Prevent default Chrome 67- behavior
    e.preventDefault();
    // Stash the event
    deferredPrompt = e;
    
    // Show only on first visit (per session) and if not already installed
    if (!hasSeenPrompt && !window.matchMedia('(display-mode: standalone)').matches) {
        setTimeout(() => {
            if (installPrompt) {
                installPrompt.style.display = 'block';
                // Add a backdrop if needed or just show the clean card
                document.body.classList.add('pwa-modal-open');
            }
        }, 2000);
    }
});

// Install Button Logic
if (installBtn) {
    installBtn.addEventListener('click', () => {
        if (!deferredPrompt) {
            // If prompt not available (e.g. iOS), show a small guide
            alert('To install: Tap the "Share" icon and then "Add to Home Screen".');
            return;
        }
        
        // Show the native prompt
        deferredPrompt.prompt();
        
        // Wait for the user to respond to the prompt
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('User accepted the PWA install');
                sessionStorage.setItem('pwa_prompt_seen', 'true');
            }
            deferredPrompt = null;
            closePwaModal();
        });
    });
}

// Close Button Logic
if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        closePwaModal();
        // Mark as seen so it doesn't pop up again in this session
        sessionStorage.setItem('pwa_prompt_seen', 'true');
    });
}

function closePwaModal() {
    if (installPrompt) {
        installPrompt.style.opacity = '0';
        setTimeout(() => {
            installPrompt.style.display = 'none';
            installPrompt.style.opacity = '1';
        }, 500);
    }
    document.body.classList.remove('pwa-modal-open');
}

// Detect App Installed
window.addEventListener('appinstalled', (evt) => {
    console.log('Ekta Coop was installed');
    closePwaModal();
    sessionStorage.setItem('pwa_prompt_seen', 'true');
});

// Connection Status Notification
window.addEventListener('online',  () => {
    showStatusNotification('Connections Restored', 'success');
});
window.addEventListener('offline', () => {
    showStatusNotification('Working Offline', 'warning');
});

function showStatusNotification(message, type) {
    const toast = document.createElement('div');
    toast.className = `pwa-toast pwa-toast-${type}`;
    toast.innerHTML = `<i class="bi bi-${type === 'success' ? 'wifi' : 'wifi-off'}"></i> ${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }, 100);
}
