<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LoanService;
use App\Services\BookService;
use App\Services\UserService;
use App\Http\Requests\LoanRequest;

class LoanController extends Controller
{
    public function __construct(
        private LoanService $loanService,
        private BookService $bookService,
        private UserService $userService
        ){}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loans = $this->loanService->getAll();
        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $books = $this->bookService->getDisponibles();
        $users = $this->userService->getAll();
        return view('loans.create', compact('books', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoanRequest $request)
    {
        $this->loanService->create($request->validated());
        return redirect()->route('loans.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $loan = $this->loanService->findOrFail($id);
        $books = $this->bookService->getAll();
        $users = $this->userService->getAll();
        return view('loans.edit', compact('loan', 'books', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LoanRequest $request, string $id)
    {
        $this->loanService->update($id, $request->validated());
        return redirect()->route('loans.index')
                        ->with('success', 'Prestamo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->loanService->delete($id);
        return redirect()->route('loans.index');
    }

    /**
     * Mark book as returned.
     */
    public function returnBook(int $id)
    {
        $this->loanService->returnBook($id);
        return redirect()->route('loans.index');
    }
}
