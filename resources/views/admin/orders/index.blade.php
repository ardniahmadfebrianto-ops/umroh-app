<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>AREA PENGELOLA</span>
            <h1>Pendaftaran Jamaah</h1>
            <p>Tinjau data dan dokumen pendaftar, lalu setujui pendaftaran yang sudah lengkap.</p>
        </div>
    </x-slot>

    @php
        $statusLabel = fn (string $status) => $status === 'approved' ? 'Disetujui' : ($status === 'pending' ? 'Menunggu' : ucfirst($status));
    @endphp

    <div class="registration-page">

        <section class="registration-panel">
            <div class="registration-heading">
                <div><span class="registration-eyebrow">TINJAUAN ADMIN</span><h2>Daftar pendaftaran</h2><p>Klik Detail untuk melihat data lengkap, dokumen, dan menyetujui pendaftaran.</p></div>
                <span class="registration-total">{{ $orders->total() }} pendaftaran</span>
            </div>
            <div class="package-table-wrap">
                <table class="package-table registration-table">
                    <thead><tr><th>Jamaah</th><th>Paket &amp; keberangkatan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><strong>{{ $order->user->name }}</strong><br><small>{{ $order->user->email }}</small></td>
                                <td>{{ $order->package->name }}<br><small>{{ $order->departure->departure_date->format('d M Y') }} · {{ $order->traveler_count }} jamaah</small></td>
                                <td><span class="registration-status registration-status-{{ $order->status }}">{{ $statusLabel($order->status) }}</span></td>
                                <td><button type="button" class="registration-detail-button" data-dialog-open="order-dialog-{{ $order->id }}">Detail</button></td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="package-empty-state">Belum ada pendaftaran jamaah.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @foreach ($orders as $order)
                <dialog class="notification-dialog registration-dialog" id="order-dialog-{{ $order->id }}" aria-labelledby="order-title-{{ $order->id }}">
                    <section class="admin-panel">
                        <div class="admin-panel-heading">
                            <div><h2 id="order-title-{{ $order->id }}">Detail pendaftaran</h2><p>{{ $order->user->name }} · {{ $order->package->name }}</p></div>
                            <button class="notification-dialog-close" type="button" data-dialog-close aria-label="Tutup">&times;</button>
                        </div>
                        <div class="admin-panel-body registration-detail">
                            <dl class="registration-detail-grid">
                                <div><dt>Nama</dt><dd>{{ $order->user->name }}</dd></div>
                                <div><dt>Email</dt><dd>{{ $order->user->email }}</dd></div>
                                <div><dt>WhatsApp</dt><dd>{{ $order->user->phone ?: '—' }}</dd></div>
                                <div><dt>Status</dt><dd><span class="registration-status registration-status-{{ $order->status }}">{{ $statusLabel($order->status) }}</span></dd></div>
                                <div><dt>Paket</dt><dd>{{ $order->package->name }}</dd></div>
                                <div><dt>Keberangkatan</dt><dd>{{ $order->departure->departure_date->format('d M Y') }}</dd></div>
                                <div><dt>Jumlah jamaah</dt><dd>{{ $order->traveler_count }} jamaah</dd></div>
                                <div><dt>Total</dt><dd>Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd></div>
                            </dl>

                            <h3 class="registration-detail-title">Persyaratan</h3>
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

                            <div class="registration-detail-actions">
                                <button type="button" class="package-cancel" data-dialog-close>Tutup</button>
                                @if ($order->status === 'pending')
                                    <form method="POST" action="{{ route('admin.orders.approve', $order) }}" data-confirm="Pendaftaran {{ $order->user->name }} akan disetujui dan jamaah diberi tahu." data-confirm-title="Setujui pendaftaran?" data-confirm-type="approve" data-confirm-button="Ya, setujui">
                                        @csrf
                                        @method('PATCH')
                                        <button class="package-submit" type="submit">Setujui pendaftaran</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </section>
                </dialog>
            @endforeach

            @if ($orders->hasPages())<div class="registration-pagination">{{ $orders->links() }}</div>@endif
        </section>
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-dialog-open]').forEach((button) => {
                button.addEventListener('click', () => document.getElementById(button.dataset.dialogOpen)?.showModal());
            });
            document.querySelectorAll('[data-dialog-close]').forEach((button) => {
                button.addEventListener('click', () => button.closest('dialog')?.close());
            });
            document.querySelectorAll('.registration-dialog').forEach((dialog) => dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            }));
        })();
    </script>
</x-app-layout>
