<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Kereta;
use App\Models\Kursi;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Penumpang;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin & Demo User
        $admin = User::updateOrCreate(
            ['email' => 'admin@tiketkereta.test'],
            [
                'name' => 'Administrator Ibra',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@tiketkereta.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Penumpang milik user demo
        $penumpang1 = Penumpang::updateOrCreate(
            ['nik' => '3201011205950001'],
            [
                'user_id' => $user->id,
                'nama_penumpang' => 'Budi Santoso',
                'no_hp' => '081234567890',
            ]
        );

        $penumpang2 = Penumpang::updateOrCreate(
            ['nik' => '3201014508980002'],
            [
                'user_id' => $user->id,
                'nama_penumpang' => 'Siti Aminah',
                'no_hp' => '082198765432',
            ]
        );

        // Daftar Kereta
        $keretaData = [
            [
                'kode_kereta' => 'KA-ABA01',
                'nama_kereta' => 'Argo Bromo Anggrek',
                'kelas' => 'Eksekutif',
                'kapasitas_kursi' => 40,
                'fasilitas' => 'AC, Kursi Reclining, Stop Kontak, Makan, Wi-Fi, Hiburan',
            ],
            [
                'kode_kereta' => 'KA-APH02',
                'nama_kereta' => 'Argo Parahyangan',
                'kelas' => 'Eksekutif',
                'kapasitas_kursi' => 40,
                'fasilitas' => 'AC, Kursi Reclining, Stop Kontak, Wi-Fi, Bantal',
            ],
            [
                'kode_kereta' => 'KA-TKS03',
                'nama_kereta' => 'Taksaka',
                'kelas' => 'Eksekutif',
                'kapasitas_kursi' => 40,
                'fasilitas' => 'AC, Kursi Ergonomis, Stop Kontak, Restorasi, Selimut',
            ],
            [
                'kode_kereta' => 'KA-LDY04',
                'nama_kereta' => 'Lodaya',
                'kelas' => 'Bisnis',
                'kapasitas_kursi' => 40,
                'fasilitas' => 'AC, Kursi Nyaman, Stop Kontak, Bantal, Bagasi Luas',
            ],
            [
                'kode_kereta' => 'KA-GJN05',
                'nama_kereta' => 'Gajayana Bisnis',
                'kelas' => 'Bisnis',
                'kapasitas_kursi' => 40,
                'fasilitas' => 'AC, Kursi Nyaman, Stop Kontak, Restorasi',
            ],
            [
                'kode_kereta' => 'KA-MTM06',
                'nama_kereta' => 'Matarmaja',
                'kelas' => 'Ekonomi',
                'kapasitas_kursi' => 48,
                'fasilitas' => 'AC, Stop Kontak, Bagasi Kabin, Restorasi',
            ],
            [
                'kode_kereta' => 'KA-BJG07',
                'nama_kereta' => 'Bogowonto',
                'kelas' => 'Ekonomi',
                'kapasitas_kursi' => 48,
                'fasilitas' => 'AC, Stop Kontak, Bagasi Kabin',
            ],
        ];

        $keretas = [];
        foreach ($keretaData as $item) {
            $keretas[$item['kode_kereta']] = Kereta::updateOrCreate(
                ['kode_kereta' => $item['kode_kereta']],
                $item
            );
        }

        // Jadwal realistis untuk 7 hari ke depan (tidak duplikat jika di-seed ulang)
        if (Jadwal::count() === 0) {
            $today = Carbon::today();
            $ruteTemplates = [
                ['kode' => 'KA-ABA01', 'asal' => 'Gambir (GMR)', 'tujuan' => 'Surabaya Pasarturi (SBI)', 'berangkat' => '08:20', 'tiba' => '16:25', 'estimasi' => '8j 5m', 'harga' => 485000],
                ['kode' => 'KA-ABA01', 'asal' => 'Surabaya Pasarturi (SBI)', 'tujuan' => 'Gambir (GMR)', 'berangkat' => '09:10', 'tiba' => '17:15', 'estimasi' => '8j 5m', 'harga' => 485000],
                ['kode' => 'KA-APH02', 'asal' => 'Gambir (GMR)', 'tujuan' => 'Bandung (BD)', 'berangkat' => '07:05', 'tiba' => '09:50', 'estimasi' => '2j 45m', 'harga' => 200000],
                ['kode' => 'KA-APH02', 'asal' => 'Bandung (BD)', 'tujuan' => 'Gambir (GMR)', 'berangkat' => '11:00', 'tiba' => '13:45', 'estimasi' => '2j 45m', 'harga' => 200000],
                ['kode' => 'KA-TKS03', 'asal' => 'Gambir (GMR)', 'tujuan' => 'Yogyakarta (YK)', 'berangkat' => '09:20', 'tiba' => '15:35', 'estimasi' => '6j 15m', 'harga' => 410000],
                ['kode' => 'KA-TKS03', 'asal' => 'Yogyakarta (YK)', 'tujuan' => 'Gambir (GMR)', 'berangkat' => '21:10', 'tiba' => '03:25', 'estimasi' => '6j 15m', 'harga' => 410000],
                ['kode' => 'KA-LDY04', 'asal' => 'Bandung (BD)', 'tujuan' => 'Solo Balapan (SLO)', 'berangkat' => '06:55', 'tiba' => '14:40', 'estimasi' => '7j 45m', 'harga' => 295000],
                ['kode' => 'KA-GJN05', 'asal' => 'Gambir (GMR)', 'tujuan' => 'Malang (ML)', 'berangkat' => '18:50', 'tiba' => '06:40', 'estimasi' => '11j 50m', 'harga' => 380000],
                ['kode' => 'KA-MTM06', 'asal' => 'Pasar Senen (PSE)', 'tujuan' => 'Malang (ML)', 'berangkat' => '10:30', 'tiba' => '01:55', 'estimasi' => '15j 25m', 'harga' => 175000],
                ['kode' => 'KA-BJG07', 'asal' => 'Pasar Senen (PSE)', 'tujuan' => 'Yogyakarta (YK)', 'berangkat' => '21:45', 'tiba' => '05:10', 'estimasi' => '7j 25m', 'harga' => 165000],
            ];

            $jadwals = [];
            for ($day = 0; $day <= 3; $day++) {
                $tanggal = $today->copy()->addDays($day)->toDateString();
                foreach ($ruteTemplates as $rute) {
                    $kereta = $keretas[$rute['kode']];
                    $jadwal = Jadwal::create([
                        'kereta_id' => $kereta->id,
                        'stasiun_asal' => $rute['asal'],
                        'stasiun_tujuan' => $rute['tujuan'],
                        'tanggal_berangkat' => $tanggal,
                        'jam_berangkat' => $rute['berangkat'],
                        'jam_tiba' => $rute['tiba'],
                        'estimasi' => $rute['estimasi'],
                        'harga' => $rute['harga'],
                        'status' => 'Aktif',
                    ]);
                    $jadwal->generateKursi($kereta->kapasitas_kursi);
                    $jadwals[] = $jadwal;
                }
            }

            // Contoh pemesanan Lunas
            if (isset($jadwals[2])) {
                $jadwalSample = $jadwals[2]; // Gambir -> Bandung
                $kursiSample = Kursi::where('jadwal_id', $jadwalSample->id)
                    ->whereIn('nomor_kursi', ['1A', '1B'])
                    ->get();

                $pemesanan1 = Pemesanan::create([
                    'user_id' => $user->id,
                    'penumpang_id' => $penumpang1->id,
                    'jadwal_id' => $jadwalSample->id,
                    'jumlah_tiket' => 2,
                    'total_harga' => $jadwalSample->harga * 2,
                    'status' => 'Lunas',
                ]);

                foreach ($kursiSample as $k) {
                    $k->update(['is_booked' => true, 'pemesanan_id' => $pemesanan1->id]);
                }

                Pembayaran::create([
                    'pemesanan_id' => $pemesanan1->id,
                    'total_bayar' => $pemesanan1->total_harga,
                    'metode' => 'QRIS',
                    'status' => 'Lunas',
                    'dibayar_pada' => now()->subHours(2),
                ]);
            }

            // Contoh pemesanan Pending
            if (isset($jadwals[4])) {
                $jadwalSample2 = $jadwals[4]; // Gambir -> Yogyakarta
                $kursiSample2 = Kursi::where('jadwal_id', $jadwalSample2->id)
                    ->where('nomor_kursi', '2C')
                    ->first();

                $pemesanan2 = Pemesanan::create([
                    'user_id' => $user->id,
                    'penumpang_id' => $penumpang2->id,
                    'jadwal_id' => $jadwalSample2->id,
                    'jumlah_tiket' => 1,
                    'total_harga' => $jadwalSample2->harga,
                    'status' => 'Pending',
                ]);

                if ($kursiSample2) {
                    $kursiSample2->update(['is_booked' => true, 'pemesanan_id' => $pemesanan2->id]);
                }
            }
        }
    }
}
