<?php

namespace App\Repositories;

use App\Models\Pemeriksaan;

class PemeriksaanRepository implements PemeriksaanRepositoryInterface
{
    public function create(array $data)
    {
        return Pemeriksaan::create($data);
    }

    public function findById($id)
    {
        return Pemeriksaan::findOrFail($id);
    }

    public function delete($id)
    {
        $pemeriksaan = $this->findById($id);

        return $pemeriksaan->delete();
    }
}