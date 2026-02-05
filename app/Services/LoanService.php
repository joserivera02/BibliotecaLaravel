<?php

namespace App\Services;

use App\Models\Loan;

class LoanService
{
    public function __construct(
        private BookService $bookService
        ){}

    public function getAll() {
        return Loan::all();
    }

    public function create(array $data) {
        if ($this->bookService->estaPrestado($data['book_id'])) {
            return back()->withErrors('Este libro ya está prestado');
        }

        return Loan::create($data);
    }

    public function update(int $id, array $data) {
        $loan = $this->findOrFail($id);
        $loan->update($data);
        return $loan;
    }

    public function delete(int $id) {
        $loan = $this->findOrFail($id);
        return $loan->delete();
    }

    public function findOrFail(int $id): Loan
    {
        return Loan::findOrFail($id);
    }

    public function returnBook(int $id): Loan
    {
        $loan = $this->findOrFail($id);

        if ($loan->status === 'devuelto') {
            throw new \DomainException('El libro ya fue devuelto');
        }

        $loan->update([
            'status' => 'devuelto',
            'return_date' => now(),
        ]);
        return Loan::findOrFail($id);
    }

    
}
