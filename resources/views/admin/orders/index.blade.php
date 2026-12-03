<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>AREA PENGELOLA</span>
            <h1>Pendaftaran Jamaah</h1>
            <p>Tinjau data dan dokumen pendaftar, lalu setujui pendaftaran yang sudah lengkap.</p>
        </div>
    </x-slot>

    <div class="registration-page">
        @if (session('status'))
            <div class="package-status" role="status">{{ session('status') }}</div>
        @endif

        <section class="registration-panel">
            <div class="registration-heading">
                <div><span class="registration-eyebrow">TINJAUAN ADMIN</span><h2>Daftar pendaftaran</h2><p>Tinjau data jamaah dan dokumen sebelum memberikan persetujuan.</p></div>
                <span class="registration-total">{{ $orders->total() }} pendaftaran</span>
            </div>
            <div class="package-table-wrap">
                <table class="package-table registration-table">
                    <thead><tr><th>Jamaah</th><th>Paket &amp; keberangkatan</th><th>Jumlah</th><th>Total</th><th>Persyaratan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><strong>{{ $order->user->name }}</strong><br><small>{{ $order->user->email }}</small></td>
                                <td>{{ $order->package->name }}<br><small>{{ $order->departure->departure_date->format('d M Y') }}</small></td>
                                <td>{{ $order->traveler_count }} jamaah</td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <div class="registration-requirements-wrap"><table class="registration-requirements-table">
                                        <thead><tr><th>Persyaratan</th><th>Data / dokumen</th></tr></thead><tbody>
                                        @forelse (($order->requirement_answers ?? []) as $requirementId => $answer)
                                            @php($requirement = $requirements->get($requirementId))
                                            <tr>
                                                <th scope="row">{{ $requirement?->label ?? 'Persyaratan dihapus' }}</th><td>
                                                @if ($requirement?->type === 'file' && is_string($answer))
                                                    <a class="registration-preview-link" href="{{ route('admin.orders.requirements.preview', [$order, $requirementId]) }}" target="_blank" rel="noopener">Lihat berkas</a>
                                                @else
                                                    {{ $answer ?: '—' }}
                                                @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="2" class="registration-no-requirements">Tidak ada persyaratan yang dikirim.</td></tr>
                                        @endforelse
                                        </tbody></table></div>
                                </td>
                                <td>{{ $order->status === 'approved' ? 'Disetujui' : ucfirst($order->status) }}</td>
                                <td>
                                    @if ($order->status === 'pending')
                                        <form method="POST" action="{{ route('admin.orders.approve', $order) }}" onsubmit="return confirm('Setujui pendaftaran {{ $order->user->name }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="registration-approve-button" type="submit">Setujui pendaftaran</button>
                                        </form>
                                    @else
                                        <span>Sudah diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="package-empty-state">Belum ada pendaftaran jamaah.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())<div class="registration-pagination">{{ $orders->links() }}</div>@endif
        </section>
    </div>
</x-app-layout>
