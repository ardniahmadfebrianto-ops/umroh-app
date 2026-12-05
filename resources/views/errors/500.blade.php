@include('errors.layout', [
    'code' => 500,
    'title' => 'Terjadi kesalahan pada server',
    'message' => 'Maaf, ada masalah di sistem kami. Tim pengelola sudah dapat melihat kejadian ini. Silakan coba lagi beberapa saat lagi.',
    'retry' => true,
])
