<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    protected $fillable = [
        'user_id',
        'nama_balita',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pemeriksaans()
    {
        return $this->hasMany(Pemeriksaan::class);
    }

    public function getUsiaAttribute()
    {
        $lahir = \Carbon\Carbon::parse($this->tanggal_lahir);
        $diff = $lahir->diff(now());
        
        $tahun = $diff->y;
        $bulan = $diff->m;
        $hari = $diff->d;
        
        $totalBulan = ($tahun * 12) + $bulan;
        
        if ($totalBulan < 12) {
            if ($hari > 0) {
                return "{$totalBulan} bulan {$hari} hari";
            }
            return "{$totalBulan} bulan";
        }
        
        if ($bulan > 0) {
            return "{$tahun} tahun {$bulan} bulan";
        }
        return "{$tahun} tahun";
    }
}
