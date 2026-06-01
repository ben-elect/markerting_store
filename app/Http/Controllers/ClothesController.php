<?php

namespace App\Http\Controllers;

use App\Models\Clothes;
use Illuminate\Http\Request;

class ClothesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $clothes = Clothes::latest()->get();
       
         return view('clothes.index', compact('clothes'));

    }

     public function admin_index()
    {
       $clothes = Clothes::latest()->get();
       
         return view('clothes.admin.index', compact('clothes'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
          return view('clothes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url',
        ]);

        Clothes::create($request->only('name', 'description', 'price', 'image'));

        return redirect()->route('clothes.index')->with('success', 'Clothes created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Clothes $clothe)
    {
        return view('clothes.show', compact('clothe'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Clothes $clothe)
    {
        return view('clothes.edit', compact('clothe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Clothes $clothe)
    {
        //
         $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url',
        ]);

        $clothe->update($request->only('name', 'description', 'price', 'image'));
        return redirect()->route('clothes.admin.index')->with('success', 'Clothes updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clothes $clothe)
    {
        //
        $clothe->delete();
        return redirect()->route('clothes.admin.index')->with('success', 'Clothes deleted successfully.');
    }
}
