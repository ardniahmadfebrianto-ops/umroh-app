@include('errors.layout', [
    'code' => 429,
    'title' => 'Terlalu banyak permintaan',
    'message' => 'Anda mengirim permintaan terlalu cepat. Tunggu sebentar lalu coba lagi.',
    'retry' => true,
])
