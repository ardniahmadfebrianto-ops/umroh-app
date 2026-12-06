<button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Tutup menu"></button>

<aside class="app-sidebar" id="app-sidebar" aria-label="Navigasi utama">
    <div class="sidebar-brand-row">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="sidebar-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M14.5 3.5a8.5 8.5 0 1 0 6 14.5 9.5 9.5 0 1 1-6-14.5Z" stroke="currentColor" stroke-width="1.8"/><path d="m17.5 4 .8 2.1 2.2.2-1.7 1.4.5 2.2-1.8-1.2-1.8 1.2.5-2.2-1.7-1.4 2.2-.2.8-2.1Z" fill="currentColor"/></svg>
            </span>
            <span class="sidebar-brand-copy"><strong>Safar</strong><small>UMROH &amp; HAJI</small></span>
        </a>
        <button class="sidebar-mobile-close" type="button" data-sidebar-close aria-label="Tutup menu navigasi">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        </button>
    </div>

    <div class="sidebar-section-label">MENU UTAMA</div>
    <nav class="sidebar-menu" aria-label="Menu utama">
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="3" width="7" height="5" rx="2" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="11" width="7" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/><rect x="3" y="14" width="8" height="7" rx="2" stroke="currentColor" stroke-width="1.7"/></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('inbox.index') }}" class="sidebar-link {{ request()->routeIs('inbox.*') ? 'is-active' : '' }}" @if(request()->routeIs('inbox.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 13V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6m-16 0v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4m-16 0h4.5l1 2h5l1-2H20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Kotak Masuk</span>
            <b class="sidebar-badge" data-sidebar-unread hidden>0</b>
        </a>
        <a href="{{ route('umrah-prayers') }}" class="sidebar-link {{ request()->routeIs('umrah-prayers') ? 'is-active' : '' }}" @if(request()->routeIs('umrah-prayers')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 19 6v5c0 4.7-3 8-7 10-4-2-7-5.3-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.7"/><path d="M8.5 12h7M12 8.5v7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span>Doa Umroh</span>
        </a>
        @unless(auth()->user()->can('manage-packages'))
            <a href="{{ route('packages.browse') }}" class="sidebar-link {{ request()->routeIs('packages.browse') ? 'is-active' : '' }}" @if(request()->routeIs('packages.browse')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m3.8 7.7 8.2 4.5 8.2-4.5M12 12.2V21" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                <span>Pilih Paket</span>
            </a>
            <a href="{{ route('packages.recommendations') }}" class="sidebar-link {{ request()->routeIs('packages.recommendations') ? 'is-active' : '' }}" @if(request()->routeIs('packages.recommendations')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 2.2 5.8L20 11l-5.8 2.2L12 19l-2.2-5.8L4 11l5.8-2.2L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
                <span>Rekomendasi Paket</span>
            </a>
            <a href="{{ route('orders.index') }}" class="sidebar-link {{ request()->routeIs('orders.index') ? 'is-active' : '' }}" @if(request()->routeIs('orders.index')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7M9 16h7" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round"/></svg>
                <span>Menunggu Persetujuan</span>
            </a>
        @endunless
        @can('manage-packages')
            <a href="{{ route('admin.notifications.index') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.notifications.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Notifikasi Jamaah</span>
            </a>
            <a href="{{ route('admin.manasik.index') }}" class="sidebar-link {{ request()->routeIs('admin.manasik.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.manasik.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="3" stroke="currentColor" stroke-width="1.6"/><path d="M7.5 3v4M16.5 3v4M4 9h16M8 13h2m4 0h2m-8 4h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <span>Jadwal Manasik</span>
            </a>
            <a href="{{ route('admin.packages') }}" class="sidebar-link {{ request()->routeIs('admin.packages*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.packages*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m3.8 7.7 8.2 4.5 8.2-4.5M12 12.2V21m-4.2-16.8 8.4 4.5v4.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                <span>Kelola Paket</span>
            </a>
            <a href="{{ route('admin.requirements.index') }}" class="sidebar-link {{ request()->routeIs('admin.requirements.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.requirements.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Persyaratan Order</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7M9 16h7" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round"/></svg>
                <span>Pendaftaran Jamaah</span>
            </a>
        @endcan
        <a href="{{ route('profile') }}" class="sidebar-link {{ request()->routeIs('profile*') ? 'is-active' : '' }}" @if(request()->routeIs('profile*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.7"/><path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span>Profil</span>
        </a>
    </nav>
    <script>
        // Penanda menu aktif meluncur dari menu sebelumnya. Dijalankan langsung setelah menu dibuat
        // (bukan menunggu bundel JS) supaya tidak ada kedipan sebelum penanda terpasang.
        (() => {
            const nav = document.querySelector('.sidebar-menu');
            const active = nav && nav.querySelector('.sidebar-link.is-active');
            const key = 'safar.nav-indicator';
            const read = () => { try { return JSON.parse(sessionStorage.getItem(key) || 'null'); } catch (e) { return null; } };
            const write = (value) => { try { value ? sessionStorage.setItem(key, JSON.stringify(value)) : sessionStorage.removeItem(key); } catch (e) {} };

            if (!nav || !active) { write(null); return; }

            const geometry = (el) => ({ top: el.offsetTop, height: el.offsetHeight });
            const pill = document.createElement('span');
            pill.className = 'sidebar-indicator';
            pill.setAttribute('aria-hidden', 'true');
            nav.prepend(pill);

            const place = (g) => { pill.style.height = g.height + 'px'; pill.style.transform = 'translateY(' + g.top + 'px)'; };
            const target = geometry(active);
            const previous = read();
            const moved = previous && (previous.top !== target.top || previous.height !== target.height);

            place(moved ? previous : target);
            write(target);

            // Pastikan menu aktif terlihat bila daftar menu bisa di-scroll.
            if (active.offsetTop < nav.scrollTop || active.offsetTop + active.offsetHeight > nav.scrollTop + nav.clientHeight) {
                nav.scrollTop = Math.max(0, active.offsetTop - nav.clientHeight / 2);
            }

            requestAnimationFrame(() => requestAnimationFrame(() => {
                pill.classList.add('is-ready');
                place(target);
            }));

            // Saat diklik: geser seketika dan simpan, agar halaman berikutnya mulai dari posisi ini (tanpa melompat balik).
            nav.addEventListener('click', (event) => {
                const link = event.target.closest('.sidebar-link');
                if (!link || link === active || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || link.target === '_blank') return;
                const g = geometry(link);
                pill.classList.add('is-ready');
                place(g);
                write(g);
            });
        })();
    </script>

    <div class="sidebar-footer">
        <span class="sidebar-footer-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 19 6v5c0 4.7-3 8-7 10-4-2-7-5.3-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.6"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="sidebar-footer-copy"><strong>Akun terlindungi</strong><small>Safar Umroh</small></span>
    </div>
</aside>
