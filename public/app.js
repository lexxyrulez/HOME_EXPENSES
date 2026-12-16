if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => {
            console.error('Service worker registration failed:', error);
        });
    });
}

let installPrompt;
const installButton = document.querySelector('.install-button');
const installPanel = document.querySelector('[data-install-panel]');
const iosInstallHelp = document.querySelector('[data-ios-install-help]');

// iPads can identify themselves as Macs, so touch support tells them apart.
const isIos = /iPad|iPhone|iPod/.test(navigator.userAgent)
    || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
const isInstalled = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

if (isIos && !isInstalled && installPanel && iosInstallHelp) {
    installPanel.hidden = false;
    iosInstallHelp.hidden = false;
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    installPrompt = event;
    if (installButton) installButton.hidden = false;
    if (installPanel) installPanel.hidden = false;
});

installButton?.addEventListener('click', async () => {
    if (!installPrompt) return;
    installPrompt.prompt();
    await installPrompt.userChoice;
    installPrompt = null;
    installButton.hidden = true;
    if (installPanel) installPanel.hidden = true;
});

document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            button.textContent = 'Copied';
            window.setTimeout(() => { button.textContent = 'Copy'; }, 1800);
        } catch (error) {
            console.error('Could not copy the household code:', error);
            button.textContent = 'Copy unavailable';
        }
    });
});

const joinCode = document.querySelector('[data-join-code]');
const householdName = document.querySelector('[data-household-name]');

joinCode?.addEventListener('input', () => {
    if (joinCode.value.trim()) householdName.value = '';
});

householdName?.addEventListener('input', () => {
    if (householdName.value.trim()) joinCode.value = '';
});
