<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NationalityService;
use App\Http\Requests\NationalityRequest;

class NationalityController extends Controller
{
    public function __construct(private NationalityService $nationalityService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nationalities = $this->nationalityService->getAll();
        return view('nationalities.index', compact('nationalities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('nationalities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NationalityRequest  $request)
    {
        $this->nationalityService->create($request->validated());
        return redirect()->route('nationalities.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $nationality = $this->nationalityService->findOrFail($id);
        return view('nationalities.edit', compact('nationality'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NationalityRequest  $request, int $id)
    {
        $this->nationalityService->update($id, $request->validated());
        return redirect()->route('nationalities.index')
                        ->with('success', 'Nacionalidad actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->nationalityService->delete($id);
        return redirect()->route('nationalities.index');
    }
}
