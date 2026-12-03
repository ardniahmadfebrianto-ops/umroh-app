import './bootstrap';

const appShell = document.querySelector('[data-app-shell]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarCollapse = document.querySelector('[data-sidebar-collapse]');

document.querySelectorAll('[data-package-modal]').forEach((modal) => {
    if (modal.hasAttribute('data-open-on-load')) {
        modal.showModal();
    }

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.close();
        }
    });
});

document.querySelectorAll('[data-open-package-modal]').forEach((button) => button.addEventListener('click', () => {
    document.querySelector('[data-package-modal]')?.showModal();
}));

document.querySelectorAll('[data-close-package-modal]').forEach((button) => button.addEventListener('click', () => {
    button.closest('[data-package-modal]')?.close();
}));

document.querySelectorAll('[data-close-package-details]').forEach((button) => button.addEventListener('click', () => {
    const packageDetails = button.closest('.package-card-details');
    if (packageDetails) packageDetails.open = false;
}));

const pushToggle = document.querySelector('[data-push-toggle]');
if (pushToggle) {
    const setPushMessage = (message) => {
        const label = pushToggle.querySelector('[data-push-label]');
        if (label) label.textContent = message;
        else pushToggle.textContent = message;
        pushToggle.title = message;
    };
    const urlBase64ToUint8Array = (base64String) => {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        return Uint8Array.from(atob(base64), (character) => character.charCodeAt(0));
    };
    const sendSubscription = async (method, url, payload) => {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify(payload),
        });
        if (!response.ok) {
            const result = await response.json().catch(() => ({}));
            const validationMessage = Object.values(result.errors || {}).flat()[0];
            const message = validationMessage || result.message;
            throw new Error(message ? `${message} (HTTP ${response.status})` : `Permintaan notifikasi gagal diproses (HTTP ${response.status}).`);
        }
    };
    const getSubscription = async () => {
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) return null;
        const registration = await navigator.serviceWorker.register('/sw.js');
        return { registration, subscription: await registration.pushManager.getSubscription() };
    };

    getSubscription().then((state) => {
        if (state?.subscription) setPushMessage('Matikan notifikasi');
        else if (Notification.permission === 'denied') setPushMessage('Izin diblokir di browser');
    }).catch(() => {});

    pushToggle.addEventListener('click', async () => {
        pushToggle.disabled = true;
        try {
            const state = await getSubscription();
            if (!state) throw new Error('Browser ini belum mendukung notifikasi web.');
            const { registration, subscription } = state;
            if (subscription) {
                await sendSubscription('DELETE', pushToggle.dataset.deleteUrl, { endpoint: subscription.endpoint });
                await subscription.unsubscribe();
                setPushMessage('Aktifkan notifikasi');
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') throw new Error('Izin notifikasi belum diberikan di browser.');
            const newSubscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(pushToggle.dataset.publicKey),
            });
            await sendSubscription('POST', pushToggle.dataset.storeUrl, {
                ...newSubscription.toJSON(),
                contentEncoding: 'aes128gcm',
            });
            setPushMessage('Matikan notifikasi');
        } catch (error) {
            setPushMessage(error.message || 'Notifikasi tidak dapat diaktifkan.');
        } finally {
            pushToggle.disabled = false;
        }
    });
}

document.querySelectorAll('.notification-form').forEach((form) => {
    const title = form.querySelector('[name="title"]');
    const body = form.querySelector('[name="body"]');
    const previewTitle = form.querySelector('[data-preview-title]');
    const previewBody = form.querySelector('[data-preview-body]');
    title?.addEventListener('input', () => { previewTitle.textContent = title.value || 'Pratinjau judul'; });
    body?.addEventListener('input', () => { previewBody.textContent = body.value || 'Isi notifikasi akan tampil di sini.'; });

    const audience = form.querySelector('[data-notification-audience]');
    const departureField = form.querySelector('[data-departure-audience-field]');
    const departureSelect = form.querySelector('[data-departure-audience-select]');
    const updateAudienceFields = () => {
        const needsDeparture = audience?.value === 'departure';
        if (departureField) departureField.hidden = !needsDeparture;
        if (departureSelect) departureSelect.required = Boolean(needsDeparture);
    };
    audience?.addEventListener('change', updateAudienceFields);
    updateAudienceFields();
});

sidebarToggle?.addEventListener('click', () => {
    const isOpen = appShell?.classList.toggle('is-sidebar-open') ?? false;
    sidebarToggle.setAttribute('aria-expanded', String(isOpen));
});

sidebarCollapse?.addEventListener('click', () => {
    const isCollapsed = appShell?.classList.toggle('is-sidebar-collapsed') ?? false;
    sidebarCollapse.setAttribute('aria-expanded', String(!isCollapsed));
    sidebarCollapse.setAttribute('aria-label', isCollapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar');
});

document.querySelectorAll('[data-sidebar-close]').forEach((button) => button.addEventListener('click', () => {
    appShell?.classList.remove('is-sidebar-open');
    sidebarToggle?.setAttribute('aria-expanded', 'false');
}));

document.addEventListener('click', (event) => {
    document.querySelectorAll('.profile-menu[open]').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.removeAttribute('open');
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    appShell?.classList.remove('is-sidebar-open');
    sidebarToggle?.setAttribute('aria-expanded', 'false');
    document.querySelectorAll('.profile-menu[open]').forEach((menu) => menu.removeAttribute('open'));
});

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-toggle-password]');

    if (!toggle) {
        return;
    }

    const wrapper = toggle.closest('.auth-input-wrap');
    const input = wrapper?.querySelector('[data-password-input]');
    const showIcon = toggle.querySelector('[data-eye-open]');
    const hideIcon = toggle.querySelector('[data-eye-closed]');

    if (!input) {
        return;
    }

    input.type = input.type === 'password' ? 'text' : 'password';
    toggle.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    showIcon.hidden = input.type !== 'password';
    hideIcon.hidden = input.type === 'password';
});

document.addEventListener('submit', (event) => {
    const form = event.target.closest('form');

    if (!form || form.hasAttribute('data-no-loading')) {
        return;
    }

    if (form.hasAttribute('data-loading-form')) {
        form.classList.add('is-loading');
        form.querySelector('button[type="submit"]')?.setAttribute('disabled', 'disabled');
    }

    showPageLoading();
});

function showPageLoading() {
    document.querySelector('[data-page-loading]')?.classList.add('is-visible');
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    if (!link || event.defaultPrevented || event.button !== 0) {
        return;
    }

    const url = new URL(link.href, window.location.href);
    const isSamePageAnchor = url.origin === window.location.origin
        && url.pathname === window.location.pathname
        && url.search === window.location.search
        && url.hash;

    if (
        url.origin !== window.location.origin
        || link.target === '_blank'
        || link.hasAttribute('download')
        || link.hasAttribute('data-no-loading')
        || isSamePageAnchor
    ) {
        return;
    }

    showPageLoading();
});

window.addEventListener('pageshow', () => {
    document.querySelector('[data-page-loading]')?.classList.remove('is-visible');
});

const arabicPrayerQuotes = document.querySelectorAll('.prayer-quote[lang="ar"]');

if (arabicPrayerQuotes.length) {
    const audioNote = document.createElement('p');
    audioNote.className = 'prayer-audio-note';
    audioNote.textContent = 'Ayat Quran dan talbiyah memakai rekaman qari Mishary Alafasy. Doa lain menggunakan suara Arab perangkat jika rekaman qari cocok belum tersedia.';
    document.querySelector('.prayer-intro')?.after(audioNote);

    let activePrayerButton = null;
    let activePrayerAudio = null;

    const qariAudioFor = (text) => {
        const base = 'https://everyayah.com/data/Alafasy_128kbps/';
        if (text.includes('لَبَّيْكَ اللَّهُمَّ لَبَّيْكَ')) return 'https://makkahlive.net/audio/labbayka-allahumma-labbayk.mp3';
        if (text.includes('رَبَّنَا آتِنَا')) return `${base}002201.mp3`;
        if (text.includes('وَاتَّخِذُوا مِنْ مَقَامِ إِبْرَاهِيمَ')) return `${base}002125.mp3`;
        if (text.includes('إِنَّ الصَّفَا وَالْمَرْوَةَ')) return `${base}002158.mp3`;
        return null;
    };

    const resetPrayerButton = (button) => {
        if (!button) return;
        button.textContent = String.fromCodePoint(0x25B6);
        button.setAttribute('aria-label', 'Dengarkan bacaan Arab');
        button.removeAttribute('aria-pressed');
    };

    const stopActiveAudio = () => {
        window.speechSynthesis?.cancel();
        if (activePrayerAudio) {
            activePrayerAudio.pause();
            activePrayerAudio.currentTime = 0;
            activePrayerAudio = null;
        }
        resetPrayerButton(activePrayerButton);
        activePrayerButton = null;
    };

    const speakArabic = (text, button) => {
        if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
            audioNote.textContent = 'Ayat Quran dan talbiyah memakai rekaman qari Mishary Alafasy. Doa lain menggunakan suara Arab perangkat jika rekaman qari cocok belum tersedia.';
            resetPrayerButton(button);
            activePrayerButton = null;
            return;
        }

        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'ar-SA';
        utterance.rate = 0.72;
        utterance.pitch = 1.12;
        utterance.volume = 1;
        const arabicVoice = window.speechSynthesis.getVoices().find((voice) => voice.lang.toLowerCase().startsWith('ar'));
        if (arabicVoice) utterance.voice = arabicVoice;
        utterance.onend = () => {
            resetPrayerButton(button);
            if (activePrayerButton === button) activePrayerButton = null;
        };
        utterance.onerror = () => {
            resetPrayerButton(button);
            if (activePrayerButton === button) activePrayerButton = null;
            audioNote.textContent = 'Ayat Quran dan talbiyah memakai rekaman qari Mishary Alafasy. Doa lain menggunakan suara Arab perangkat jika rekaman qari cocok belum tersedia.';
        };
        window.speechSynthesis.speak(utterance);
    };

    arabicPrayerQuotes.forEach((quote) => {
        const arabicText = quote.textContent.trim();
        const text = document.createElement('span');
        text.className = 'prayer-quote-text';
        text.textContent = arabicText;

        const button = document.createElement('button');
        button.className = 'prayer-play-button';
        button.type = 'button';
        button.textContent = String.fromCodePoint(0x25B6);
        button.setAttribute('aria-label', 'Dengarkan bacaan Arab');
        quote.replaceChildren(text, button);

        button.addEventListener('click', () => {
            if (activePrayerButton === button) {
                stopActiveAudio();
                return;
            }

            stopActiveAudio();
            activePrayerButton = button;
            button.textContent = String.fromCodePoint(0x25A0);
            button.setAttribute('aria-label', 'Hentikan bacaan Arab');
            button.setAttribute('aria-pressed', 'true');

            const qariUrl = qariAudioFor(arabicText);
            if (!qariUrl) {
                speakArabic(arabicText, button);
                return;
            }

            activePrayerAudio = new Audio(qariUrl);
            activePrayerAudio.onended = () => {
                resetPrayerButton(button);
                if (activePrayerButton === button) activePrayerButton = null;
                activePrayerAudio = null;
            };
            activePrayerAudio.onerror = () => {
                activePrayerAudio = null;
                audioNote.textContent = 'Ayat Quran dan talbiyah memakai rekaman qari Mishary Alafasy. Doa lain menggunakan suara Arab perangkat jika rekaman qari cocok belum tersedia.';
                speakArabic(arabicText, button);
            };
            activePrayerAudio.play().catch(() => {
                activePrayerAudio = null;
                audioNote.textContent = 'Ayat Quran dan talbiyah memakai rekaman qari Mishary Alafasy. Doa lain menggunakan suara Arab perangkat jika rekaman qari cocok belum tersedia.';
                speakArabic(arabicText, button);
            });
        });
    });

    window.addEventListener('pagehide', stopActiveAudio);
}
