<x-app-layout>
    <x-slot name="header"><div class="page-heading"><span>REKAP KEHADIRAN · {{ $campaign->is_automatic ? 'PENGINGAT OTOMATIS' : ($campaign->departure ? $campaign->departure->package->name.' · '.$campaign->departure->departure_date->format('d/m/Y') : 'SEMUA JAMAAH') }}</span><h1>{{ $campaign->title }}</h1><p>{{ $campaign->created_at->format('d M Y, H:i') }} · {{ $campaign->body }}</p></div></x-slot>

    @php
        $attending = $campaign->responses->where('response', 'attending');
        $notAttending = $campaign->responses->where('response', 'not_attending');
        $unanswered = $campaign->responses->whereNull('response');
    @endphp

    <div class="notification-admin-page">
        <a class="package-cancel notification-back-link" href="{{ route('admin.notifications.index') }}">Kembali ke notifikasi</a>
        <div class="notification-response-stats">
            <section><span>BISA HADIR</span><strong>{{ $attending->count() }}</strong></section>
            <section><span>TIDAK BISA HADIR</span><strong>{{ $notAttending->count() }}</strong></section>
            <section><span>BELUM MENJAWAB</span><strong>{{ $unanswered->count() }}</strong></section>
        </div>
        <section class="admin-panel notification-responders-panel">
            <div class="admin-panel-heading"><div><h2>Daftar jawaban</h2><p>{{ $campaign->responses->count() }} jamaah menerima permintaan konfirmasi.</p></div></div>
            <div class="package-table-wrap"><table class="package-table"><thead><tr><th>Nama jamaah</th><th>Email</th><th>Jawaban</th><th>Waktu menjawab</th></tr></thead><tbody>
                @forelse($campaign->responses as $item)
                    <tr><td><strong>{{ $item->user->name }}</strong></td><td>{{ $item->user->email }}</td><td>@if($item->response === 'attending')<span class="notification-answer answer-yes">Bisa hadir</span>@elseif($item->response === 'not_attending')<span class="notification-answer answer-no">Tidak bisa hadir</span>@else<span class="notification-answer answer-pending">Belum menjawab</span>@endif</td><td>{{ $item->responded_at?->format('d M Y, H:i') ?? '—' }}</td></tr>
                @empty<tr><td colspan="4">Belum ada penerima.</td></tr>@endforelse
            </tbody></table></div>
        </section>
    </div>
</x-app-layout>
