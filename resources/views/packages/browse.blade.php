<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <span>AREA JAMAAH</span>
            <h1>Pilih Paket Umroh</h1>
            <p>Pilih paket yang sesuai, lihat detailnya, lalu daftar langsung dari jendela yang terbuka.</p>
        </div>
    </x-slot>

    <div class="dashboard-page">
        @include('packages._catalog')
    </div>
</x-app-layout>
