<?php

namespace App\Services;

use App\Models\Nationality;

class NationalityService
{
    public function getAll() {
        return Nationality::all();
    }

    public function create(array $data): Nationality
    {
        return Nationality::create($data);
    }

    public function update(int $id, array $data): Nationality
    {
        $nationality = $this->findOrFail($id); // lanza 404 si no existe
        $nationality->update($data);
        return $nationality;
    }

    public function delete(int $id): bool
    {
        $nationality = $this->findOrFail($id);
        return $nationality->delete();
    }

    public function findOrFail(int $id): Nationality
    {
        return Nationality::findOrFail($id);
    }
}
