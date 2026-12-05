<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackageOrder;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data contoh paket Umroh & Haji beserta jamaah dan pendaftaran, untuk pengembangan lokal.
 * Aman dijalankan berulang: php artisan db:seed --class=DemoPackageSeeder
 * Jamaah memakai email @example.test tanpa nomor WhatsApp, sehingga tidak ada pesan yang terkirim.
 */
class DemoPackageSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today('Asia/Jakarta');

        $catalog = [
            [
                'name' => 'Umroh Reguler 9 Hari',
                'price' => 31500000,
                'days' => 9,
                'description' => "Hotel bintang 4 (Makkah 4 malam, Madinah 3 malam), jarak hotel ±300 m ke Masjidil Haram.\nTiket pesawat PP Jakarta–Jeddah, visa umroh, dan asuransi perjalanan.\nMakan 3x sehari menu Indonesia, bus AC selama perjalanan, air zamzam 5 liter.\nMuthawif berpengalaman dan manasik sebelum keberangkatan.",
                'departures' => [[-45, 40, 38], [28, 40, 21], [75, 40, 6]],
            ],
            [
                'name' => 'Umroh Plus Turki 12 Hari',
                'price' => 42900000,
                'days' => 12,
                'description' => "Umroh 9 hari ditambah wisata Istanbul 3 hari: Hagia Sophia, Blue Mosque, dan Selat Bosphorus.\nHotel bintang 4–5, tiket Garuda/Turkish Airlines, visa umroh dan Turki.\nMakan 3x sehari, tour leader dan muthawif, perlengkapan umroh lengkap.",
                'departures' => [[-20, 30, 29], [49, 30, 18], [110, 30, 4]],
            ],
            [
                'name' => 'Umroh Ramadhan 15 Hari',
                'price' => 52500000,
                'days' => 15,
                'description' => "Ibadah di 15 hari terakhir Ramadhan, hotel bintang 5 Makkah dan Madinah (±100 m dari masjid).\nBuka puasa dan sahur disediakan, itikaf dan tarawih di Masjidil Haram.\nTiket pesawat PP, visa, asuransi, bimbingan ibadah intensif.",
                'departures' => [[240, 30, 3], [244, 30, 1]],
            ],
            [
                'name' => 'Umroh Syawal Hemat 9 Hari',
                'price' => 27900000,
                'days' => 9,
                'description' => "Paket ekonomis awal Syawal: hotel bintang 3, makan 3x sehari, tiket PP dan visa.\nCocok untuk keberangkatan keluarga dengan bimbingan muthawif.",
                'departures' => [[-70, 45, 45], [12, 45, 30]],
            ],
            [
                'name' => 'Haji Reguler',
                'price' => 28500000,
                'days' => 40,
                'description' => "Haji reguler melalui kuota pemerintah: setoran awal dan pelunasan sesuai ketentuan Kemenag.\nBimbingan manasik haji berkala, perlengkapan haji, dan pendampingan kloter.\nBiaya di atas adalah estimasi biaya layanan pendamping dan perlengkapan.",
                'departures' => [[190, 20, 12]],
            ],
            [
                'name' => 'Haji Khusus (ONH Plus)',
                'price' => 215000000,
                'days' => 26,
                'description' => "Haji khusus tanpa antre panjang: hotel bintang 5 dekat Masjidil Haram, tenda Mina dan Arafah ber-AC VIP.\nTiket pesawat PP, visa haji, katering premium, muthawif dan pembimbing tetap.\nKoper, seragam, dan perlengkapan haji lengkap.",
                'departures' => [[195, 25, 9]],
            ],
            [
                'name' => 'Haji Furoda',
                'price' => 295000000,
                'days' => 24,
                'description' => "Haji dengan visa mujamalah/furoda, berangkat tahun berjalan tanpa daftar tunggu.\nAkomodasi bintang 5 Makkah dan Madinah, fasilitas Mina VIP, layanan eksklusif sepanjang ibadah.",
                'departures' => [[196, 25, 4]],
            ],
        ];

        $packages = [];

        foreach ($catalog as $item) {
            $package = Package::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'price' => $item['price'],
                    'duration_days' => $item['days'],
                    'description' => $item['description'],
                ],
            );

            foreach ($item['departures'] as [$offset, $manasikLead, $quota]) {
                $departure = $today->copy()->addDays($offset);

                $package->departures()->updateOrCreate(
                    ['departure_date' => $departure->toDateString()],
                    [
                        'manasik_date' => $departure->copy()->subDays($manasikLead)->toDateString(),
                        'quota' => $quota,
                    ],
                );
            }

            $packages[$item['name']] = $package->load('departures');
        }

        $names = [
            'Ahmad Fauzi', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Lestari', 'Muhammad Rizky', 'Aisyah Rahmawati',
            'Hasan Basri', 'Fatimah Zahra', 'Abdul Rahman', 'Khadijah Putri', 'Yusuf Hidayat', 'Nur Aini',
            'Irfan Maulana', 'Rina Kartika', 'Zainal Arifin', 'Maryam Salsabila', 'Ibrahim Wijaya', 'Halimah Sari',
            'Umar Faruq', 'Lailatul Qodriyah', 'Bambang Prasetyo', 'Sri Wahyuni', 'Ridwan Kamil', 'Nurul Hidayah',
            'Slamet Riyadi', 'Endang Susilowati', 'Taufik Hidayat', 'Ratna Sari', 'Hendra Gunawan', 'Wulan Dari',
        ];

        $users = collect($names)->map(function (string $name, int $i) {
            $user = User::query()->firstOrNew(['email' => 'jamaah'.($i + 1).'@example.test']);

            if (! $user->exists) {
                $user->forceFill([
                    'name' => $name,
                    'password' => Hash::make(Str::random(40)),
                    'role' => 'jamaah',
                    'email_verified_at' => now(),
                ])->save();
            }

            return $user;
        })->values();

        // Pendaftaran: jumlah mengisi sebagian kuota tiap keberangkatan; yang sudah berangkat disetujui semua.
        mt_srand(20261205);
        $cursor = 0;

        foreach ($packages as $package) {
            foreach ($package->departures as $departure) {
                if ($departure->orders()->exists()) {
                    continue;
                }

                $isPast = $departure->departure_date->lt($today);
                $remainingQuota = $departure->quota; // kapasitas awal
                $target = $isPast ? max(3, intdiv($remainingQuota, 3)) : mt_rand(2, 5);
                $filled = 0;

                for ($n = 0; $n < $target && $filled < $remainingQuota; $n++) {
                    $count = min(mt_rand(1, 3), $remainingQuota - $filled);
                    $user = $users[$cursor++ % $users->count()];
                    $status = $isPast || mt_rand(1, 100) <= 65 ? 'approved' : 'pending';
                    $registeredAt = $departure->departure_date->copy()->subDays(mt_rand(30, 120))->min($today)->setTime(mt_rand(8, 20), mt_rand(0, 59));

                    $order = PackageOrder::query()->create([
                        'user_id' => $user->id,
                        'package_id' => $package->id,
                        'package_departure_id' => $departure->id,
                        'traveler_count' => $count,
                        'total_price' => $package->price * $count,
                        'status' => $status,
                    ]);
                    $order->forceFill(['created_at' => $registeredAt, 'updated_at' => $registeredAt])->save();

                    $filled += $count;
                }

                // Kuota di aplikasi adalah sisa kuota: berkurang sesuai jumlah jamaah terdaftar.
                $departure->update(['quota' => $remainingQuota - $filled]);
            }
        }
    }
}
