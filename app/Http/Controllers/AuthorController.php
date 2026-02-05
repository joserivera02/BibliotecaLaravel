<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;
use App\Services\AuthorService;
use App\Services\NationalityService;
use App\Http\Requests\AuthorRequest;

class AuthorController extends Controller
{
    public function __construct(
        private AuthorService $authorService,
        private NationalityService $nationalityService
        ) {}
        
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = $this->authorService->getAll();
        return view('authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nationalities = $this->nationalityService->getAll();
        return view('authors.create', compact('nationalities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AuthorRequest $request)
    {
        $this->authorService->create($request->validated());
        return redirect()->route('authors.index');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $author = $this->authorService->findOrFail($id);
        $nationalities = $this->nationalityService->getAll();
        return view('authors.edit', compact('author', 'nationalities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AuthorRequest $request, int $id)
    {
        $this->authorService->update($id, $request->validated());
        return redirect()->route('authors.index')
                        ->with('success', 'Autor actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->authorService->delete($id);
        return redirect()->route('authors.index');
    }
}
