<?php

namespace App\Http\Controllers;

use App\Models\Crud;
use Illuminate\Http\Request;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Crud::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $quote = Crud::create([
            'name' => $request->name,
            'quote' => $request->quote
        ]);

        return response()->json($quote, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return Crud::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $crud = Crud::findOrFail($id);
        $crud->update([
            'name' => $request->name,
            'quote' => $request->quote
        ]);

        return response()->json($crud);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        Crud::destroy($id);
        return response()->json(['message' => 'Quote has been deleted']);
    }
}
