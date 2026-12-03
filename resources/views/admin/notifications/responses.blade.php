<x-app-layout>
    @php
        $heading = match($status) {
            'attending' => 'Jamaah Bisa Hadir',
            'not_attending' => 'Jamaah Tidak Bisa Hadir',
            default => 'Belum Menjawab',
        };
    @endphp
    <x-slot name="header"><div class="page-heading"><span>REKAP SEMUA PENGUMUMAN</span><h1>{{ $heading }}</h1><p>{{ number_format($count, 0, ',', '.') }} jawaban dari seluruh notifikasi.</p></div></x-slot>

    <div class="notification-admin-page">
        <a class="package-cancel notification-back-link" href="{{ route('admin.notifications.index') }}">Kembali ke notifikasi</a>
        <section class="admin-panel notification-responders-panel">
            <div class="admin-panel-heading"><div><h2>{{ $heading }}</h2><p>Daftar dihitung per pengumuman; jamaah bisa muncul lebih dari sekali.</p></div></div>
            <div class="package-table-wrap"><table class="package-table"><thead><tr><th>Nama jamaah</th><th>Email</th><th>Pengumuman</th><th>Waktu menjawab</th></tr></thead><tbody>
                @forelse($responses as $item)
                    <tr><td><strong>{{ $item->user->name }}</strong></td><td>{{ $item->user->email }}</td><td><a class="notification-campaign-link" href="{{ route('admin.notifications.show', $item->campaign) }}">{{ $item->campaign->title }}</a></td><td>{{ $item->responded_at?->format('d M Y, H:i') ?? 'Belum menjawab' }}</td></tr>
                @empty<tr><td colspan="4">Belum ada jamaah dalam kategori ini.</td></tr>@endforelse
            </tbody></table></div>
            @if($responses->hasPages())<div class="registration-pagination">{{ $responses->links() }}</div>@endif
        </section>
    </div>
</x-app-layout>
