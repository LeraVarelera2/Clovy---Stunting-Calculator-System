<?php

namespace App\Repositories;

use App\Models\Balita;

class BalitaRepository implements BalitaRepositoryInterface
{
    public function getAllByUser($userId)
    {
        return Balita::where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function findById($id)
    {
        return Balita::findOrFail($id);
    }

    public function create(array $data)
    {
        return Balita::create($data);
    }

    public function update($id, array $data)
    {
        $balita = $this->findById($id);

        $balita->update($data);

        return $balita;
    }

    public function delete($id)
    {
        $balita = $this->findById($id);

        return $balita->delete();
    }
}