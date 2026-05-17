<?php

namespace App\Repositories;

interface PemeriksaanRepositoryInterface
{
    public function create(array $data);

    public function findById($id);

    public function delete($id);
}