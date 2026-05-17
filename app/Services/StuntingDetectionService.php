<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class StuntingDetectionService
{
    public function hitungUmurBulan($tanggalLahir, $tanggalPemeriksaan)
    {
        $lahir = new \DateTime($tanggalLahir);
        $periksa = new \DateTime($tanggalPemeriksaan);

        $selisih = $lahir->diff($periksa);

        return ($selisih->y * 12) + $selisih->m;
    }

    public function tentukanFileWHO($jenisKelamin, $umurBulan)
    {
        if ($jenisKelamin == 'P') {

            if ($umurBulan <= 23) {
                return 'girls_0_2.csv';
            }

            return 'girls_2_5.csv';
        }

        if ($umurBulan <= 23) {
            return 'boys_0_2.csv';
        }

        return 'boys_2_5.csv';
    }

    public function bacaCSVWHO($fileName)
    {
        $path = storage_path('app/private/who/' . $fileName);

        $rows = array_map(function ($row) {
            return str_getcsv($row, ';');
        }, file($path));

        $header = array_shift($rows);

        // Hapus BOM UTF-8
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $data = [];

        foreach ($rows as $row) {

            // Skip row kosong
            if (count($header) !== count($row)) {
                continue;
            }

            $data[] = array_combine($header, $row);
        }

        return $data;
    }

    public function cariDataWHO($dataWHO, $umurBulan)
    {
        foreach ($dataWHO as $row) {

            if ((int)$row['Month'] === (int)$umurBulan) {
                return $row;
            }
        }

        return null;
    }

    public function tentukanStatus($tinggiBadan, $dataWHO)
    {
        $sd3neg = (float) str_replace(',', '.', $dataWHO['SD3neg']);
        $sd2neg = (float) str_replace(',', '.', $dataWHO['SD2neg']);
        $sd1neg = (float) str_replace(',', '.', $dataWHO['SD1neg']);

        if ($tinggiBadan < $sd3neg) {

            return [
                'status' => 'Sangat Stunting',
                'sd' => '< SD3',
                'rekomendasi' => 'Segera konsultasi ke dokter atau ahli gizi.'
            ];
        }

        if ($tinggiBadan < $sd2neg) {

            return [
                'status' => 'Stunting',
                'sd' => '< SD2',
                'rekomendasi' => 'Perbaiki asupan gizi dan lakukan pemeriksaan rutin.'
            ];
        }

        if ($tinggiBadan < $sd1neg) {

            return [
                'status' => 'Risiko Stunting',
                'sd' => '< SD1',
                'rekomendasi' => 'Pantau pertumbuhan dan jaga pola makan anak.'
            ];
        }

        return [
            'status' => 'Normal',
            'sd' => 'Normal',
            'rekomendasi' => 'Pertumbuhan anak sesuai standar WHO.'
        ];
    }
}