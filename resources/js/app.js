import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const isOnline = () => navigator.onLine;

function paintConnectionState() {
    document.body.classList.toggle('is-offline', !isOnline());
    document.querySelectorAll('[data-connection-label]').forEach((el) => {
        el.textContent = isOnline() ? 'Online' : 'Offline';
    });
}

window.addEventListener('online', () => {
    paintConnectionState();
    window.dispatchEvent(new CustomEvent('dlhw:online'));
});
window.addEventListener('offline', paintConnectionState);
paintConnectionState();

document.querySelectorAll('[data-autosave]').forEach((field) => {
    const key = `dlhw:draft:${field.dataset.autosave}`;
    const status = document.querySelector(`[data-autosave-status="${field.dataset.autosave}"]`);
    let timer;

    const saved = window.localStorage.getItem(key);
    if (saved && field.value.trim().length === 0) {
        field.value = saved;
        if (status) status.textContent = 'Draft lokal dipulihkan.';
    }

    field.addEventListener('input', () => {
        if (status) status.textContent = 'Menyimpan draft lokal…';
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            window.localStorage.setItem(key, field.value);
            if (status) status.textContent = 'Draft tersimpan lokal · ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }, 700);

        updateWordCount(field);
    });

    field.closest('form')?.addEventListener('submit', () => {
        window.localStorage.removeItem(key);
    });

    updateWordCount(field);
});

function updateWordCount(field) {
    const targetSelector = field.dataset.wordCount;
    if (!targetSelector) return;
    const target = document.querySelector(targetSelector);
    if (!target) return;
    const words = field.value.trim().split(/\s+/).filter(Boolean).length;
    target.textContent = `${words} kata`;
}

let deferredInstallPrompt = null;

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredInstallPrompt = event;
    document.querySelectorAll('.js-install-pwa').forEach((button) => button.classList.remove('d-none'));
});

document.querySelectorAll('.js-install-pwa').forEach((button) => {
    button.addEventListener('click', async () => {
        const card = document.querySelector('.pwa-install');
        if (deferredInstallPrompt) {
            deferredInstallPrompt.prompt();
            await deferredInstallPrompt.userChoice;
            deferredInstallPrompt = null;
            button.classList.add('d-none');
        } else if (card) {
            card.classList.add('show');
        }
    });
});

document.querySelectorAll('[data-dismiss-pwa]').forEach((button) => {
    button.addEventListener('click', () => document.querySelector('.pwa-install')?.classList.remove('show'));
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(() => navigator.serviceWorker.ready)
            .then(() => {
                const status = document.querySelector('#sw-status');
                if (status) status.textContent = 'Aktif';
            })
            .catch((error) => {
                const status = document.querySelector('#sw-status');
                if (status) status.textContent = 'Tidak tersedia';
                console.info('Service worker tidak dapat didaftarkan:', error.message);
            });
    });
}

document.querySelectorAll('.js-register-device').forEach((button) => {
    button.addEventListener('click', async () => {
        const status = document.querySelector('[data-device-status]');
        const deviceKey = 'dlhw:device-id';
        let deviceId = window.localStorage.getItem(deviceKey);
        if (!deviceId) {
            deviceId = (crypto.randomUUID ? crypto.randomUUID() : `dev-${Date.now()}`);
            window.localStorage.setItem(deviceKey, deviceId);
        }

        let permission = 'default';
        if ('Notification' in window) {
            permission = await Notification.requestPermission();
        }

        const response = await fetch('/pwa/devices', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                device_id: deviceId,
                name: navigator.platform || 'Perangkat',
                browser: navigator.userAgentData?.brands?.map((b) => b.brand).join(', ') || navigator.userAgent.slice(0, 100),
                platform: navigator.platform,
            }),
        });

        if (status) {
            status.textContent = response.ok
                ? `Perangkat terdaftar. Izin notifikasi: ${permission}.`
                : 'Perangkat gagal didaftarkan.';
        }
    });
});

document.querySelectorAll('[data-word-count]').forEach((field) => {
    field.addEventListener('input', () => updateWordCount(field));
    updateWordCount(field);
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('form[action$="/logout"]').forEach((form) => {
    form.addEventListener('submit', () => {
        Object.keys(window.localStorage)
            .filter((key) => key.startsWith('dlhw:draft:'))
            .forEach((key) => window.localStorage.removeItem(key));

        navigator.serviceWorker?.controller?.postMessage('CLEAR_USER_CACHES');
        if ('caches' in window) {
            caches.keys().then((keys) => Promise.all(
                keys.filter((key) => key.includes('-user-')).map((key) => caches.delete(key))
            ));
        }
    });
});

document.querySelectorAll('audio[data-history-url]').forEach((audio) => {
    let recorded = false;
    audio.addEventListener('play', () => {
        if (recorded) return;
        recorded = true;
        fetch(audio.dataset.historyUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ played_seconds: Math.floor(audio.currentTime) }),
            keepalive: true,
        }).catch(() => {});
    });
});

document.querySelectorAll('[data-quiz-timer]').forEach((timer) => {
    let remaining = Number.parseInt(timer.dataset.remainingSeconds ?? '0', 10);
    const form = document.querySelector('[data-quiz-form]');
    let autoSubmitted = false;

    const paint = () => {
        const minutes = Math.floor(Math.max(remaining, 0) / 60);
        const seconds = Math.max(remaining, 0) % 60;
        timer.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    };

    paint();

    const interval = window.setInterval(() => {
        remaining -= 1;
        paint();

        if (remaining <= 0) {
            window.clearInterval(interval);
            if (form && !autoSubmitted) {
                autoSubmitted = true;
                const submit = form.querySelector('button[type="submit"]');
                if (submit) {
                    submit.disabled = true;
                    submit.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengirim jawaban…';
                }
                form.submit();
            }
        }
    }, 1000);
});

if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true) {
    document.body.classList.add('pwa-standalone');
    document.cookie = 'pwa_mode=standalone; path=/; max-age=31536000; SameSite=Lax';
}

const updateRubricPreview = (form) => {
    const target = form?.querySelector('[data-rubric-total]');
    if (!target) return;

    const maxScore = Number(form.querySelector('[data-rubric-max]')?.dataset.rubricMax || 100);
    let weighted = 0;

    form.querySelectorAll('.rubric-score').forEach((input) => {
        weighted += (Number(input.value) || 0) * (Number(input.dataset.weight) || 0) / 100;
    });

    target.textContent = (weighted * maxScore / 100).toFixed(2);
};

document.addEventListener('input', (event) => {
    if (event.target.matches('.rubric-score')) {
        updateRubricPreview(event.target.closest('form'));
    }
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form').forEach((form) => {
        if (form.querySelector('.rubric-score')) updateRubricPreview(form);
    });
});
