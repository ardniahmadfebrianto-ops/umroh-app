<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>PUSAT INFORMASI</span>
            <h1>Kotak Masuk</h1>
            <p>Riwayat notifikasi untuk akun Anda.</p>
        </div>
    </x-slot>

    <div class="registration-page">
        <section class="registration-panel">
            <div class="registration-heading">
                <div><span class="registration-eyebrow">NOTIFIKASI</span><h2>Semua notifikasi</h2><p>{{ $unread }} belum dibaca</p></div>
                @if ($unread > 0)
                    <form method="POST" action="{{ route('inbox.read-all') }}">@csrf<button type="submit" class="package-cancel">Tandai semua dibaca</button></form>
                @endif
            </div>
            <ul class="inbox-list">
                @forelse ($items as $item)
                    <li>
                        <a href="{{ route('inbox.open', $item) }}" class="inbox-item {{ $item->read_at ? '' : 'is-unread' }}">
                            <span class="inbox-dot" aria-hidden="true"></span>
                            <span class="inbox-copy"><strong>{{ $item->title }}</strong><span>{{ $item->body }}</span></span>
                            <time datetime="{{ $item->created_at->toIso8601String() }}">{{ $item->created_at->locale('id')->diffForHumans() }}</time>
                        </a>
                    </li>
                @empty
                    <li><div class="package-empty-state">Belum ada notifikasi.</div></li>
                @endforelse
            </ul>
            @if ($items->hasPages())<div class="registration-pagination">{{ $items->links() }}</div>@endif
        </section>
    </div>
</x-app-layout>
