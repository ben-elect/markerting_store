<?php

namespace App\Http\Controllers;

use App\Models\Ketchens;
use Illuminate\Http\Request;

class KetchensController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $ketchens = Ketchens::latest()->get();
        
            return view('ketchens.index', compact('ketchens'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ketchens.create');

        //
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Ketchens $ketchens)
    {
        return view('ketchens.show', compact('ketchens'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ketchens $ketchens)
    {
        return view('ketchens.edit', compact('ketchens'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ketchens $ketchens)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|url',
        ]);
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ketchens $ketchens)
    {
            $ketchens->delete();
        //
    }
}
