<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Services\StuntingDetectionService;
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
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator Clovy',
            'email' => 'admin@clovy.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat Akun User (Ibu)
        $ibu = User::create([
            'name' => 'Ibu Sarah',
            'email' => 'ibu@clovy.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 3. Buat Balita untuk Ibu Sarah
        $tanggalLahir = Carbon::now()->subMonths(5)->format('Y-m-d');
        $balita = Balita::create([
            'user_id' => $ibu->id,
            'nama_balita' => 'Arkan Putra',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => $tanggalLahir,
        ]);

        // 4. Buat Riwayat Pemeriksaan menggunakan Logic Asli (StuntingDetectionService)
        $service = new StuntingDetectionService();
        
        // Skenario Tinggi Badan (Bulan 1 sampai 5)
        // Bulan 1: 54.0 (Normal)
        // Bulan 2: 57.5 (Normal)
        // Bulan 3: 59.0 (Mulai melambat - Risiko Stunting)
        // Bulan 4: 61.0 (Risiko Stunting)
        // Bulan 5: 64.0 (Kembali Normal)
        
        $tinggiSkenario = [54.0, 57.5, 59.0, 61.0, 64.0];
        $beratSkenario = [4.2, 5.1, 5.5, 6.0, 6.8];

        for ($i = 0; $i < 5; $i++) {
            $umurBulan = $i + 1;
            $tglPeriksa = Carbon::parse($tanggalLahir)->addMonths($umurBulan)->format('Y-m-d');
            $tinggi = $tinggiSkenario[$i];
            
            // Gunakan logic asli untuk dapat status
            $fileName = $service->tentukanFileWHO($balita->jenis_kelamin, $umurBulan);
            $dataWHO = $service->bacaCSVWHO($fileName);
            $barisWHO = $service->cariDataWHO($dataWHO, $umurBulan);
            
            $statusData = $service->tentukanStatus($tinggi, $barisWHO);

            Pemeriksaan::create([
                'balita_id' => $balita->id,
                'tanggal_pemeriksaan' => $tglPeriksa,
                'umur_bulan' => $umurBulan,
                'tinggi_badan' => $tinggi,
                'berat_badan' => $beratSkenario[$i],
                'status_pertumbuhan' => $statusData['status'],
                'rekomendasi' => $statusData['rekomendasi'],
            ]);
        }
    }
}
