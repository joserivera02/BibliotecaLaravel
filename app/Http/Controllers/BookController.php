<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Services\BookService;
use App\Services\AuthorService;
use App\Http\Requests\BookRequest;

class BookController extends Controller
{
    public function __construct(
        private BookService $bookService,
        private AuthorService $authorService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = $this->bookService->getAll();
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = $this->authorService->getAll();
        return view('books.create', compact('authors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request)
    {
        $this->bookService->create($request->validated());
        return redirect()->route('books.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = $this->bookService->findOrFail($id);
        $authors = $this->authorService->getAll();
        return view('books.edit', compact('book', 'authors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BookRequest $request, int $id)
    {
        $this->bookService->update($id, $request->validated());
        return redirect()->route('books.index')
                        ->with('success', 'Libro actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->bookService->delete($id);
        return redirect()->route('books.index');
    }
}
