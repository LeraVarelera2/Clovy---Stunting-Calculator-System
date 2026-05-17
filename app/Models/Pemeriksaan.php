<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    protected $fillable = [
        'balita_id',
        'tanggal_pemeriksaan',
        'umur_bulan',
        'tinggi_badan',
        'berat_badan',
        'status_pertumbuhan',
        'sd_result',
        'rekomendasi',
    ];

    public function balita()
    {
        return $this->belongsTo(Balita::class);
    }

    public function getUmurFormattedAttribute()
    {
        $totalBulan = $this->umur_bulan;
        $tahun = floor($totalBulan / 12);
        $bulan = $totalBulan % 12;

        if ($tahun >= 1) {
            if ($bulan > 0) {
                return "{$tahun} tahun {$bulan} bulan";
            }
            return "{$tahun} tahun";
        }

        return "{$bulan} bulan";
    }
}
