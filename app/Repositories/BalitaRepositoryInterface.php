<?php

namespace App\Repositories;

interface BalitaRepositoryInterface
{
    public function getAllByUser($userId);

    public function findById($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);
}