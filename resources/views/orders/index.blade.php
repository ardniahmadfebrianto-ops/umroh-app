<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>AREA JAMAAH</span>
            <h1>Menunggu Persetujuan</h1>
            <p>Lihat perkembangan persetujuan pendaftaran paket Anda.</p>
        </div>
    </x-slot>
    <div class="registration-page">
        <section class="registration-panel">
            <div class="registration-heading">
                <div><span class="registration-eyebrow">STATUS PENDAFTARAN</span><h2>Pendaftaran saya</h2><p>Status akan diperbarui setelah admin meninjau pendaftaran Anda.</p></div>
                <span class="registration-total">{{ $orders->total() }} pendaftaran</span>
            </div>
            <div class="package-table-wrap">
                <table class="package-table registration-table">
                    <thead><tr><th>Paket &amp; keberangkatan</th><th>Jumlah jamaah</th><th>Total</th><th>Tanggal daftar</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $order->package->name }}<br><small>{{ $order->departure->departure_date->format('d M Y') }}</small></td>
                                <td>{{ $order->traveler_count }} jamaah</td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>
                                    @if ($order->status === 'approved')
                                        <span class="inline-flex items-center gap-2 font-semibold text-emerald-700" role="status">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="m8 12 2.5 2.5L16 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            Pendaftaran telah disetujui
                                        </span>
                                    @else
                                        <span class="font-semibold text-amber-700" role="status">Menunggu persetujuan admin</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="package-empty-state">Anda belum memiliki pendaftaran paket.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())<div class="registration-pagination">{{ $orders->links() }}</div>@endif
        </section>
    </div>
</x-app-layout>
