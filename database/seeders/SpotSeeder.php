<?php

namespace Database\Seeders;

use App\Models\Spot;
use App\Models\SpotCheckin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SpotSeeder extends Seeder
{
    public function run(): void
    {
        $spotsData = [
            [
                'name' => 'Perpustakaan Baca Aksara',
                'category' => 'library',
                'district' => 'Dago',
                'address' => 'Jl. Ir. H. Juanda No. 114, Dago',
                'open_time' => '08:00:00',
                'close_time' => '21:00:00',
                'is_24_hours' => false,
                'power_outlets' => 'every_seat',
                'seating_capacity' => 64,
                'ac_temp' => 'cool',
                'coffee_price_min' => 0,
                'description' => 'Ruang baca publik berkonsep tenang dengan bilik individu dan aturan mode senyap di lantai dua.',
                'profile' => [
                    ['hour' => 9,  'db' => 38, 'noise' => 1, 'mbps' => 88, 'stab' => 5, 'outlet' => 3, 'crowd' => 1, 'vibe' => 'deep_work',     'name' => 'Raka Pratama',   'note' => 'Lantai 2 hampir kosong, suara ketikan keyboard aja kedengeran pelan.'],
                    ['hour' => 11, 'db' => 41, 'noise' => 1, 'mbps' => 82, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',     'name' => 'Nadia Kusuma',   'note' => 'WiFi stabil buat push repo besar, colokan di tiap meja bilik aman.'],
                    ['hour' => 14, 'db' => 43, 'noise' => 1, 'mbps' => 76, 'stab' => 5, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'casual_laptop', 'name' => 'Fajar Nugroho',  'note' => 'Mulai agak terisi mahasiswa ngerjain skripsi, tapi tetap hening.'],
                    ['hour' => 16, 'db' => 44, 'noise' => 2, 'mbps' => 74, 'stab' => 4, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'deep_work',     'name' => 'Salsa Permata',  'note' => 'AC pas sejuknya, meja dekat jendela masih ada 3 kursi kosong.'],
                    ['hour' => 19, 'db' => 40, 'noise' => 1, 'mbps' => 85, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',     'name' => 'Dimas Aditya',   'note' => 'Jam malam enak banget buat baca jurnal tanpa distraksi.'],
                ],
            ],
            [
                'name' => 'Kopi Sela & Ruang Kerja',
                'category' => 'cafe',
                'district' => 'Dipatiukur',
                'address' => 'Jl. Dipatiukur No. 48, Lebakgede',
                'open_time' => '07:00:00',
                'close_time' => '23:00:00',
                'is_24_hours' => false,
                'power_outlets' => 'ample',
                'seating_capacity' => 45,
                'ac_temp' => 'cold',
                'coffee_price_min' => 22000,
                'description' => 'Kafe dua lantai dengan meja panjang khusus laptop di lantai atas dan musik akustik pelan.',
                'profile' => [
                    ['hour' => 8,  'db' => 47, 'noise' => 2, 'mbps' => 64, 'stab' => 5, 'outlet' => 3, 'crowd' => 1, 'vibe' => 'deep_work',      'name' => 'Tari Wulandari', 'note' => 'Pagi hari paling kondusif, barista putar playlist lo-fi pelan.'],
                    ['hour' => 10, 'db' => 51, 'noise' => 2, 'mbps' => 58, 'stab' => 4, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'meeting_online', 'name' => 'Bima Santoso',   'note' => 'Aman buat Zoom call pakai headset, upload stabil 40+ Mbps.'],
                    ['hour' => 13, 'db' => 56, 'noise' => 3, 'mbps' => 50, 'stab' => 4, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'casual_laptop',  'name' => 'Vina Rahmawati', 'note' => 'Meja panjang lantai 2 mulai penuh, bawa jaket karena AC dingin.'],
                    ['hour' => 16, 'db' => 61, 'noise' => 3, 'mbps' => 42, 'stab' => 4, 'outlet' => 2, 'crowd' => 4, 'vibe' => 'diskusi_santai', 'name' => 'Gilang Mahendra','note' => 'Jam pulang kuliah agak ramai obrolan di lantai 1.'],
                    ['hour' => 20, 'db' => 58, 'noise' => 3, 'mbps' => 48, 'stab' => 4, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'casual_laptop',  'name' => 'Putri Andini',   'note' => 'Malam masih nyaman buat ngejar deadline tugas akhir.'],
                ],
            ],
            [
                'name' => 'Ruang Temu Coworking Riau',
                'category' => 'coworking',
                'district' => 'Riau',
                'address' => 'Jl. L. L. R.E. Martadinata No. 89, Riau',
                'open_time' => '00:00:00',
                'close_time' => '23:59:00',
                'is_24_hours' => true,
                'power_outlets' => 'every_seat',
                'seating_capacity' => 80,
                'ac_temp' => 'cool',
                'coffee_price_min' => 35000,
                'description' => 'Coworking space 24 jam dengan koneksi fiber ganda, kursi ergonomis, dan bilik telepon kedap suara.',
                'profile' => [
                    ['hour' => 9,  'db' => 45, 'noise' => 2, 'mbps' => 142, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',      'name' => 'Ilham Saputra',  'note' => 'Speedtest tembus 140 Mbps, kursi ergonomis bikin betah seharian.'],
                    ['hour' => 13, 'db' => 49, 'noise' => 2, 'mbps' => 128, 'stab' => 5, 'outlet' => 3, 'crowd' => 3, 'vibe' => 'meeting_online', 'name' => 'Clara Wijaya',   'note' => 'Call booth tersedia 2 unit kosong, nggak ganggu meja fokus.'],
                    ['hour' => 16, 'db' => 50, 'noise' => 2, 'mbps' => 120, 'stab' => 5, 'outlet' => 3, 'crowd' => 3, 'vibe' => 'deep_work',      'name' => 'Reza Fauzan',    'note' => 'Stabil banget walaupun hujan deras di luar.'],
                    ['hour' => 21, 'db' => 43, 'noise' => 1, 'mbps' => 150, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',      'name' => 'Hana Lestari',   'note' => 'Shift malam hening, banyak engineer remote yang lembur santai.'],
                    ['hour' => 23, 'db' => 39, 'noise' => 1, 'mbps' => 155, 'stab' => 5, 'outlet' => 3, 'crowd' => 1, 'vibe' => 'deep_work',      'name' => 'Bagas Prakoso',  'note' => 'Jam 11 malam sepi total, kopi gratis isi ulang masih hangat.'],
                ],
            ],
            [
                'name' => 'Selasar Labtek & Pojok Baca',
                'category' => 'campus_corner',
                'district' => 'Dago',
                'address' => 'Jl. Ganesa No. 10, Area Selasar Timur',
                'open_time' => '06:30:00',
                'close_time' => '21:30:00',
                'is_24_hours' => false,
                'power_outlets' => 'limited',
                'seating_capacity' => 52,
                'ac_temp' => 'breezy',
                'coffee_price_min' => 0,
                'description' => 'Area meja batu & kayu semi-terbuka di lingkungan kampus dengan angin sejuk dan stopkontak dinding.',
                'profile' => [
                    ['hour' => 7,  'db' => 46, 'noise' => 2, 'mbps' => 55, 'stab' => 4, 'outlet' => 2, 'crowd' => 1, 'vibe' => 'casual_laptop',  'name' => 'Yoga Permana',   'note' => 'Pagi udara segar banget, colokan hanya di tiang baris kiri.'],
                    ['hour' => 11, 'db' => 59, 'noise' => 3, 'mbps' => 36, 'stab' => 3, 'outlet' => 1, 'crowd' => 4, 'vibe' => 'diskusi_santai', 'name' => 'Nisa Aulia',     'note' => 'Jam pergantian kelas agak ramai dan colokan sudah penuh.'],
                    ['hour' => 15, 'db' => 57, 'noise' => 3, 'mbps' => 40, 'stab' => 3, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'diskusi_santai', 'name' => 'Arif Rahman',    'note' => 'Cocok buat kerja kelompok, WiFi kampus sesekali perlu login ulang.'],
                    ['hour' => 18, 'db' => 50, 'noise' => 2, 'mbps' => 48, 'stab' => 4, 'outlet' => 2, 'crowd' => 2, 'vibe' => 'casual_laptop',  'name' => 'Kiki Amalia',    'note' => 'Menjelang magrib mulai sepi lagi dan angin sore enak.'],
                ],
            ],
            [
                'name' => 'Kedai Rimbun Braga',
                'category' => 'cafe',
                'district' => 'Braga',
                'address' => 'Jl. Braga No. 62, Sumur Bandung',
                'open_time' => '09:00:00',
                'close_time' => '00:00:00',
                'is_24_hours' => false,
                'power_outlets' => 'limited',
                'seating_capacity' => 58,
                'ac_temp' => 'cool',
                'coffee_price_min' => 28000,
                'description' => 'Kedai kopi bergaya retro di pusat kota; tenang di pagi hari namun sering menjadi titik kumpul malam.',
                'profile' => [
                    ['hour' => 10, 'db' => 52, 'noise' => 2, 'mbps' => 46, 'stab' => 4, 'outlet' => 2, 'crowd' => 2, 'vibe' => 'casual_laptop', 'name' => 'Dina Marlina',  'note' => 'Pagi masih lengang, cahaya alami dari jendela depan enak buat baca.'],
                    ['hour' => 14, 'db' => 63, 'noise' => 4, 'mbps' => 38, 'stab' => 3, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'diskusi_santai','name' => 'Eko Prasetyo',  'note' => 'Suara mesin espresso cukup sering terdengar, bagus pakai ANC.'],
                    ['hour' => 17, 'db' => 70, 'noise' => 4, 'mbps' => 29, 'stab' => 3, 'outlet' => 1, 'crowd' => 4, 'vibe' => 'crowded_noisy', 'name' => 'Lia Kartika',   'note' => 'Sore menuju malam penuh pengunjung nongkrong, tidak ideal buat deep work.'],
                    ['hour' => 20, 'db' => 74, 'noise' => 5, 'mbps' => 22, 'stab' => 2, 'outlet' => 1, 'crowd' => 5, 'vibe' => 'crowded_noisy', 'name' => 'Hendra Wijaya', 'note' => 'Ada live acoustic jam 8 malam, suasana seru tapi bising untuk kerja.'],
                ],
            ],
            [
                'name' => 'Paviliun Tenang Ciumbuleuit',
                'category' => 'cafe',
                'district' => 'Ciumbuleuit',
                'address' => 'Jl. Ciumbuleuit No. 132, Hegarmanah',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'is_24_hours' => false,
                'power_outlets' => 'ample',
                'seating_capacity' => 36,
                'ac_temp' => 'breezy',
                'coffee_price_min' => 25000,
                'description' => 'Kafe taman teduh dengan area indoor berdinding kaca dan teras kayu menghadap pepohonan.',
                'profile' => [
                    ['hour' => 9,  'db' => 44, 'noise' => 1, 'mbps' => 72, 'stab' => 5, 'outlet' => 3, 'crowd' => 1, 'vibe' => 'deep_work',     'name' => 'Maya Sari',     'note' => 'Suasana sejuk pepohonan, hampir tidak ada suara kendaraan.'],
                    ['hour' => 12, 'db' => 49, 'noise' => 2, 'mbps' => 65, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',     'name' => 'Taufik Hidayat','note' => 'Indoor punya colokan di setiap sudut sofa dan meja kerja.'],
                    ['hour' => 15, 'db' => 53, 'noise' => 2, 'mbps' => 60, 'stab' => 4, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'casual_laptop', 'name' => 'Indah Permata', 'note' => 'Sore mulai ada beberapa grup kecil di teras luar, indoor tetap kalem.'],
                    ['hour' => 19, 'db' => 48, 'noise' => 2, 'mbps' => 68, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',     'name' => 'Galih Prakasa', 'note' => 'Lampu meja hangat, nyaman buat coding malam sampai jam tutup.'],
                ],
            ],
            [
                'name' => 'Studio Fokus Cihampelas',
                'category' => 'coworking',
                'district' => 'Cihampelas',
                'address' => 'Jl. Cihampelas No. 160, Cipaganti',
                'open_time' => '08:00:00',
                'close_time' => '22:30:00',
                'is_24_hours' => false,
                'power_outlets' => 'every_seat',
                'seating_capacity' => 40,
                'ac_temp' => 'cold',
                'coffee_price_min' => 30000,
                'description' => 'Ruang kerja ringkas dengan zona silent-reading terpisah dari zona kolaborasi.',
                'profile' => [
                    ['hour' => 9,  'db' => 42, 'noise' => 1, 'mbps' => 98, 'stab' => 5, 'outlet' => 3, 'crowd' => 2, 'vibe' => 'deep_work',      'name' => 'Andri Setiawan','note' => 'Zona silent beneran dijaga staff, ping ke server lokal cuma 8 ms.'],
                    ['hour' => 13, 'db' => 47, 'noise' => 2, 'mbps' => 92, 'stab' => 5, 'outlet' => 3, 'crowd' => 3, 'vibe' => 'meeting_online', 'name' => 'Sinta Dewi',    'note' => 'Ruang meeting kaca bisa dipesan per jam, meja utama tetap tenang.'],
                    ['hour' => 17, 'db' => 48, 'noise' => 2, 'mbps' => 90, 'stab' => 4, 'outlet' => 2, 'crowd' => 3, 'vibe' => 'deep_work',      'name' => 'Kevin Hartono', 'note' => 'AC agak dingin kalau duduk tepat di bawah kisi-kisi tengah.'],
                ],
            ],
            [
                'name' => 'Gazebo Timur Taman Lansia',
                'category' => 'public_park',
                'district' => 'Riau',
                'address' => 'Jl. Cisangkuy No. 2, Citarum',
                'open_time' => '06:00:00',
                'close_time' => '18:30:00',
                'is_24_hours' => false,
                'power_outlets' => 'none',
                'seating_capacity' => 24,
                'ac_temp' => 'outdoor',
                'coffee_price_min' => 0,
                'description' => 'Gazebo teduh di sudut taman kota untuk membaca buku atau kerja offline tanpa colokan listrik.',
                'profile' => [
                    ['hour' => 8,  'db' => 54, 'noise' => 3, 'mbps' => 18, 'stab' => 3, 'outlet' => 1, 'crowd' => 2, 'vibe' => 'casual_laptop', 'name' => 'Rendra Putra', 'note' => 'Mengandalkan tethering pribadi, cocok buat nulis draft atau baca PDF.'],
                    ['hour' => 15, 'db' => 60, 'noise' => 3, 'mbps' => 15, 'stab' => 2, 'outlet' => 1, 'crowd' => 3, 'vibe' => 'diskusi_santai','name' => 'Mila Safitri', 'note' => 'Sore banyak warga jogging dan suara lalu lintas dari arah jalan utama.'],
                ],
            ],
        ];

        $baseDate = now()->startOfDay();

        foreach ($spotsData as $index => $data) {
            $profile = $data['profile'];
            unset($data['profile']);

            $data['slug'] = Str::slug($data['name']);
            $spot = Spot::updateOrCreate(['slug' => $data['slug']], $data);

            // Clear old checkins if re-seeded so counts stay deterministic
            $spot->checkins()->delete();

            foreach ($profile as $offset => $entry) {
                $daysAgo = ($index + $offset) % 4;
                $checkedAt = $baseDate->copy()->subDays($daysAgo)->setTime($entry['hour'], 15 + ($offset * 7) % 40);

                SpotCheckin::create([
                    'spot_id' => $spot->id,
                    'reporter_name' => $entry['name'],
                    'vibe_tag' => $entry['vibe'],
                    'noise_level' => $entry['noise'],
                    'estimated_db' => $entry['db'],
                    'wifi_mbps' => $entry['mbps'],
                    'wifi_stability' => $entry['stab'],
                    'outlet_availability' => $entry['outlet'],
                    'crowd_level' => $entry['crowd'],
                    'checkin_hour' => $entry['hour'],
                    'note' => $entry['note'],
                    'checked_in_at' => $checkedAt,
                ]);
            }

            $spot->recalculateAggregates();
        }
    }
}
