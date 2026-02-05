<?php
namespace App\Services;

use App\Models\Book;

class BookService
{
    public function getAll()
    {
        return Book::all();
    }

    public function getDisponibles()
    {
        return Book::disponibles()->get();
    }

    public function getById($id)
    {
        return Book::findOrFail($id);
    }

    public function create(array $data)
    {
        return Book::create($data);
    }

    public function update(int $id, array $data)
    {
        $book = $this->findOrFail($id);
        $book->update($data);
        return $book;
    }

    public function delete(int $id)
    {
        $book = $this->findOrFail($id);
        return $book->delete();
    }

    public function findOrFail(int $id): Book
    {
        return Book::findOrFail($id);
    }

    public function estaPrestado(int $bookId): bool
    {
        return Book::findOrFail($bookId)->estaPrestado();
    }
    
}
