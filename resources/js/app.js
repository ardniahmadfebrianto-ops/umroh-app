import './bootstrap';

const appShell = document.querySelector('[data-app-shell]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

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
    // Saklar tanpa teks: status dibaca dari aria-checked, tooltip menjelaskan keadaannya.
    const pushHints = {
        on: 'Notifikasi browser aktif. Klik untuk mematikan.',
        off: 'Notifikasi browser mati. Klik untuk mengaktifkan.',
        denied: 'Izin notifikasi diblokir di browser. Ubah izin situs lalu muat ulang.',
    };
    const setPushState = (state) => {
        pushToggle.setAttribute('aria-checked', state === 'on' ? 'true' : 'false');
        pushToggle.dataset.state = state;
        pushToggle.title = pushHints[state];
        pushToggle.setAttribute('aria-label', pushHints[state]);
        try { localStorage.setItem('safar.push-state', state); } catch (e) {}
    };
    // Saat halaman dimuat, pakai status terakhir tanpa animasi supaya saklar tidak bergeser.
    pushToggle.classList.add('is-instant');
    let cachedPush = 'off';
    try { cachedPush = localStorage.getItem('safar.push-state') || 'off'; } catch (e) {}
    setPushState(pushHints[cachedPush] ? cachedPush : 'off');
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
        if (state?.subscription && Notification.permission === 'granted') {
            // Sinkronkan langganan browser ke server (mis. data langganan terhapus di server).
            sendSubscription('POST', pushToggle.dataset.storeUrl, { ...state.subscription.toJSON(), contentEncoding: 'aes128gcm' }).catch(() => {});
        }
        if (state?.subscription) setPushState('on');
        else if (Notification.permission === 'denied') setPushState('denied');
    }).catch(() => {});

    pushToggle.addEventListener('click', async () => {
        pushToggle.classList.remove('is-instant');
        pushToggle.disabled = true;
        try {
            const state = await getSubscription();
            if (!state) throw new Error('Browser ini belum mendukung notifikasi web.');
            const { registration, subscription } = state;
            if (subscription) {
                await sendSubscription('DELETE', pushToggle.dataset.deleteUrl, { endpoint: subscription.endpoint });
                await subscription.unsubscribe();
                setPushState('off');
                window.safarToast?.('success', 'Notifikasi dimatikan', 'Perangkat ini tidak akan menerima notifikasi browser.');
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
            setPushState('on');
            window.safarToast?.('success', 'Notifikasi diaktifkan', 'Perangkat ini akan menerima notifikasi browser.');
        } catch (error) {
            if (Notification.permission === 'denied') setPushState('denied');
            window.safarToast?.('error', 'Notifikasi gagal diubah', error.message || 'Notifikasi tidak dapat diaktifkan.');
        } finally {
            pushToggle.disabled = false;
        }
    });
}

sidebarToggle?.addEventListener('click', () => {
    if (window.matchMedia('(max-width: 800px)').matches) {
        const isOpen = appShell?.classList.toggle('is-sidebar-open') ?? false;
        sidebarToggle.setAttribute('aria-expanded', String(isOpen));

        return;
    }

    const isCollapsed = appShell?.classList.toggle('is-sidebar-collapsed') ?? false;
    sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));

    try {
        localStorage.setItem('safar.sidebar', isCollapsed ? 'collapsed' : 'open');
    } catch (e) {}
});

if (sidebarToggle && appShell && !window.matchMedia('(max-width: 800px)').matches) {
    sidebarToggle.setAttribute('aria-expanded', String(!appShell.classList.contains('is-sidebar-collapsed')));
}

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

    showPageLoading(form.getAttribute('action'));
});

function skeletonVariant(path) {
    if (path === '/dashboard' || path === '/') return 'dashboard';
    if (/^\/admin\/(orders|laporan|notifications\/responses)/.test(path)) return 'table';
    if (/^\/(profile|admin\/notifications$)/.test(path)) return 'form';
    if (/^\/(admin\/(packages|requirements|manasik)|jamaah|kotak-masuk)/.test(path)) return 'list';
    return 'default';
}

function showPageLoading(url) {
    const overlay = document.querySelector('[data-page-loading]');

    if (!overlay) {
        return;
    }

    let path = window.location.pathname;

    try {
        path = new URL(url || window.location.href, window.location.href).pathname.replace(/\/+$/, '') || '/';
    } catch (e) {}

    overlay.dataset.variant = skeletonVariant(path);
    overlay.classList.add('is-visible');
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

    showPageLoading(link.href);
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

const bell = document.querySelector('[data-bell]');
if (bell) {
    const badge = bell.querySelector('[data-bell-badge]');
    const list = bell.querySelector('[data-bell-list]');
    const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const lastKey = `safar.inbox.last.${bell.dataset.userId || 'me'}`;

    const announceNew = (items) => {
        const maxId = items.reduce((max, item) => Math.max(max, item.id), 0);
        const stored = localStorage.getItem(lastKey);

        if (stored !== null) {
            items
                .filter((item) => !item.read && item.id > Number(stored))
                .sort((a, b) => a.id - b.id)
                .slice(-3)
                .forEach((item) => window.safarToast?.('notice', item.title, item.body, item.open));
        }

        if (stored === null || maxId > Number(stored)) localStorage.setItem(lastKey, String(maxId));
    };

    const refreshBell = async () => {
        try {
            const response = await fetch(bell.dataset.feedUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!response.ok) return;
            const data = await response.json();
            badge.textContent = data.unread > 99 ? '99+' : data.unread;
            badge.hidden = data.unread === 0;
            document.querySelectorAll('[data-sidebar-unread]').forEach((el) => {
                el.textContent = data.unread > 99 ? '99+' : data.unread;
                el.hidden = data.unread === 0;
            });
            announceNew(data.items);
            list.innerHTML = data.items.length
                ? data.items.map((item) => `<li><a class="bell-item ${item.read ? '' : 'is-unread'}" href="${escapeHtml(item.open)}"><span class="bell-item-title">${escapeHtml(item.title)}</span><span class="bell-item-body">${escapeHtml(item.body)}</span><time>${escapeHtml(item.time)}</time></a></li>`).join('')
                : '<li class="bell-empty">Belum ada notifikasi.</li>';
        } catch {
            // Jaringan terputus: coba lagi pada putaran berikutnya.
        }
    };

    refreshBell();
    setInterval(() => { if (!document.hidden) refreshBell(); }, 12000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshBell(); });
    bell.addEventListener('toggle', () => { if (bell.open) refreshBell(); });
    document.addEventListener('click', (event) => { if (bell.open && !bell.contains(event.target)) bell.open = false; });
}

// Modal CRUD umum: tombol [data-modal-open="id"] membuka <dialog data-modal id="id">.
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-modal-open]');
    if (opener) {
        const dialog = document.getElementById(opener.dataset.modalOpen);
        if (dialog && !dialog.open) dialog.showModal();
        return;
    }

    const closer = event.target.closest('[data-modal-close]');
    if (closer) {
        closer.closest('dialog')?.close();
        return;
    }

    // Klik pada area gelap (backdrop) menutup modal.
    if (event.target instanceof HTMLDialogElement && event.target.hasAttribute('data-modal')) {
        event.target.close();
    }
});

document.querySelectorAll('dialog[data-modal][data-open-on-load]').forEach((dialog) => dialog.showModal());

// Ceklis kekuatan kata sandi: tanda centang muncul saat tiap syarat terpenuhi.
document.querySelectorAll('[data-pw-checklist]').forEach((box) => {
    const input = document.getElementById(box.dataset.target);
    const confirm = box.dataset.confirm ? document.getElementById(box.dataset.confirm) : null;
    if (!input) return;

    const submit = box.hasAttribute('data-gate') ? input.form?.querySelector('[type="submit"]') : null;
    const label = box.querySelector('[data-pw-label]');
    const meter = [...box.querySelectorAll('.pw-meter i')];
    const levels = ['Sangat lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];

    const update = () => {
        const value = input.value;
        const checks = {
            length: value.length >= 8,
            upper: /[A-Z]/.test(value),
            lower: /[a-z]/.test(value),
            number: /\d/.test(value),
            symbol: /[^A-Za-z0-9\s]/.test(value),
        };
        if (confirm) checks.match = value.length > 0 && value === confirm.value;

        let passed = 0;
        box.querySelectorAll('[data-rule]').forEach((item) => {
            const ok = Boolean(checks[item.dataset.rule]);
            item.classList.toggle('is-ok', ok);
            if (item.dataset.rule !== 'match' && ok) passed += 1;
        });

        meter.forEach((bar, index) => {
            bar.className = index < passed ? `is-on level-${Math.max(passed, 1)}` : '';
        });
        if (label) label.textContent = value === '' ? 'Belum diisi' : levels[Math.max(passed - 1, 0)];
        box.classList.toggle('is-complete', passed === 5 && (!confirm || checks.match));

        if (submit) submit.disabled = !box.classList.contains('is-complete');
    };

    input.addEventListener('input', update);
    confirm?.addEventListener('input', update);
    update();
});

// Validasi langsung pada form auth (pesan bahasa Indonesia, tanda centang saat benar).
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const fieldRules = {
    email: (value) => {
        if (value === '') return 'Alamat email wajib diisi.';
        if (!emailPattern.test(value)) return 'Format email belum benar. Contoh: nama@email.com';
        return '';
    },
    name: (value) => {
        if (value.trim().length < 2) return 'Nama lengkap minimal 2 karakter.';
        return '';
    },
    required: (value) => (value === '' ? 'Kolom ini wajib diisi.' : ''),
};

document.querySelectorAll('form.auth-form').forEach((form) => {
    form.setAttribute('novalidate', '');
    const inputs = [...form.querySelectorAll('input[data-validate]')];

    const check = (input, show) => {
        const wrap = input.closest('[data-field]');
        const error = wrap?.parentElement.querySelector('[data-error]');
        const value = input.type === 'email' ? input.value.trim() : input.value;
        const message = fieldRules[input.dataset.validate]?.(value) ?? '';

        wrap?.classList.toggle('is-valid', message === '' && value !== '');
        wrap?.classList.toggle('is-invalid', show && message !== '');
        if (error) {
            error.textContent = show ? message : '';
            error.hidden = !(show && message);
        }
        input.setAttribute('aria-invalid', show && message ? 'true' : 'false');

        return message === '';
    };

    inputs.forEach((input) => {
        let touched = input.value !== '' && input.closest('.auth-field')?.querySelector('.auth-error:not([data-error])') !== null;
        input.addEventListener('blur', () => { touched = true; check(input, true); });
        input.addEventListener('input', () => {
            if (input.type === 'email') input.value = input.value.replace(/\s+/g, '');
            check(input, touched);
        });
        check(input, false);
    });

    form.addEventListener('submit', (event) => {
        const firstBad = inputs.find((input) => !check(input, true));
        if (firstBad) {
            event.preventDefault();
            event.stopPropagation();
            firstBad.focus();
            return;
        }
        inputs.filter((input) => input.type === 'email').forEach((input) => { input.value = input.value.trim().toLowerCase(); });
    });
});

// Toast: notifikasi berhasil / gagal / edit / hapus
const toastIcons = {
    success: '<path d="m7 12.5 3.2 3.2L17 9" />',
    edit: '<path d="M4 20h4L19 9l-4-4L4 16v4Zm9-13 4 4" />',
    delete: '<path d="M5 7h14M10 7V5h4v2m-6 0 .7 12h6.6L16 7M10 11v5m4-5v5" />',
    warning: '<path d="M12 4 3 19h18L12 4Zm0 6v4m0 3v.1" />',
    error: '<path d="m8 8 8 8M16 8l-8 8" />',
    bell: '<path d="M6 9a6 6 0 1 1 12 0c0 5 2 6.5 2 6.5H4S6 14 6 9Zm4 9.5a2 2 0 0 0 4 0" />',
    logout: '<path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />',
};

function mountToast(toast) {
    const icon = toast.querySelector('.toast-icon');
    const type = [...toast.classList].find((c) => c.startsWith('is-'))?.slice(3) || 'success';

    if (icon && !icon.firstChild) {
        icon.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${toastIcons[type] || toastIcons.success}</svg>`;
    }

    const dismiss = () => {
        toast.classList.add('is-leaving');
        setTimeout(() => toast.remove(), 260);
    };

    toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);

    let timer = setTimeout(dismiss, type === 'error' ? 8000 : 5000);
    toast.addEventListener('mouseenter', () => clearTimeout(timer));
    toast.addEventListener('mouseleave', () => { timer = setTimeout(dismiss, 2500); });
}

window.safarToast = (type, title, message, href = null) => {
    const stack = document.querySelector('[data-toast-stack]');

    if (!stack) {
        return;
    }

    const toast = document.createElement('div');
    toast.className = `toast is-${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    toast.innerHTML = '<span class="toast-icon" aria-hidden="true"></span><span class="toast-copy"><strong></strong><span></span></span><button type="button" class="toast-close" data-toast-close aria-label="Tutup">&times;</button>';
    toast.querySelector('strong').textContent = title;
    toast.querySelector('.toast-copy > span').textContent = message;
    if (href) {
        toast.classList.add('is-link');
        toast.addEventListener('click', (event) => {
            if (!event.target.closest('[data-toast-close]')) window.location.assign(href);
        });
    }
    stack.append(toast);
    mountToast(toast);
};

document.querySelectorAll('[data-toast]').forEach(mountToast);

// Konfirmasi aksi berisiko (hapus, setujui) dengan dialog sendiri.
let confirmDialog;

function getConfirmDialog() {
    if (confirmDialog) {
        return confirmDialog;
    }

    confirmDialog = document.createElement('dialog');
    confirmDialog.className = 'confirm-dialog';
    confirmDialog.innerHTML = '<div class="confirm-icon" aria-hidden="true"></div><h2 class="confirm-title"></h2><p class="confirm-message"></p><div class="confirm-actions"><button type="button" class="package-cancel" data-confirm-no>Batal</button><button type="button" class="package-submit" data-confirm-yes></button></div>';
    document.body.append(confirmDialog);

    return confirmDialog;
}

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm') || form.dataset.confirmed === '1') {
        return;
    }

    event.preventDefault();
    event.stopPropagation();

    const type = form.dataset.confirmType;
    const danger = !['approve', 'logout'].includes(type);
    const dialog = getConfirmDialog();
    dialog.classList.toggle('is-danger', danger);
    dialog.querySelector('.confirm-icon').innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">${type === 'logout' ? toastIcons.logout : (danger ? toastIcons.delete : toastIcons.success)}</svg>`;
    dialog.querySelector('.confirm-title').textContent = form.dataset.confirmTitle || (danger ? 'Hapus data ini?' : 'Lanjutkan?');
    dialog.querySelector('.confirm-message').textContent = form.dataset.confirm;
    const yes = dialog.querySelector('[data-confirm-yes]');
    yes.textContent = form.dataset.confirmButton || (danger ? 'Ya, hapus' : 'Ya, lanjutkan');
    yes.classList.toggle('package-danger', danger);

    const close = () => dialog.close();
    dialog.querySelector('[data-confirm-no]').onclick = close;
    yes.onclick = () => {
        dialog.close();
        form.dataset.confirmed = '1';
        form.requestSubmit();
    };

    dialog.showModal();
}, true);

document.querySelector('[data-test-push]')?.addEventListener('click', async (event) => {
    const button = event.currentTarget;
    button.disabled = true;

    try {
        const response = await fetch(button.dataset.url, {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            credentials: 'same-origin',
        });
        const result = await response.json();
        window.safarToast?.(result.ok ? 'success' : 'error', result.ok ? 'Tes terkirim' : 'Tes gagal', result.message);
    } catch {
        window.safarToast?.('error', 'Tes gagal', 'Tidak dapat menghubungi server.');
    } finally {
        button.disabled = false;
    }
});

// Penanda menu aktif yang meluncur halus dari menu sebelumnya ke menu yang baru.
(() => {
    const nav = document.querySelector('.sidebar-menu');
    const active = nav?.querySelector('.sidebar-link.is-active');
    const key = 'safar.nav-indicator';
    let previous = null;

    try {
        previous = JSON.parse(sessionStorage.getItem(key) || 'null');
    } catch (e) {}

    if (!nav || !active) {
        try { sessionStorage.removeItem(key); } catch (e) {}

        return;
    }

    const pill = document.createElement('span');
    pill.className = 'sidebar-indicator';
    pill.setAttribute('aria-hidden', 'true');
    nav.prepend(pill);

    const place = (top, height) => {
        pill.style.height = `${height}px`;
        pill.style.transform = `translateY(${top}px)`;
    };
    const geometry = (el) => ({ top: el.offsetTop, height: el.offsetHeight });

    const start = previous ?? geometry(active);
    place(start.top, start.height);
    pill.getBoundingClientRect();
    requestAnimationFrame(() => {
        pill.classList.add('is-ready');
        const now = geometry(active);
        place(now.top, now.height);
        try { sessionStorage.setItem(key, JSON.stringify(now)); } catch (e) {}
    });

    nav.addEventListener('click', (event) => {
        const link = event.target.closest('.sidebar-link');

        if (link && !link.classList.contains('is-active')) {
            const to = geometry(link);
            place(to.top, to.height);
        }
    });
})();
