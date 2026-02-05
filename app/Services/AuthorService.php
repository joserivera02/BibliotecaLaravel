<?php

namespace App\Services;

use App\Models\Author;

class AuthorService
{
    public function getAll() {
        return Author::all();
    }

    public function create(array $data) {
        return Author::create($data);
    }

    public function update(int $id, array $data) {
        $author = $this->findOrFail($id);
        $author->update($data);
        return $author;
    }

    public function delete(int $id) {
        $author = $this->findOrFail($id);
        return $author->delete();
    }

    public function findOrFail(int $id): Author
    {
        return Author::findOrFail($id);
    }
}
