<?php

namespace App\Http\Controllers;

use App\Models\Electronics;
use Illuminate\Http\Request;


class ElectronicsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $electronics = Electronics::latest()->get();
        return view('electronics.index', compact('electronics'));
        //
    }
        


        public function admin_index()
        {
                $electronics = Electronics::latest()->get();    
            return view('electronics.admin.index', compact('electronics'));
        }
            //              

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('electronics.create');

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

        Electronics::create($request->only('name', 'description', 'price', 'image'));
        return redirect()->route('electronics.index')->with('success', 'Electronics created successfully.');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Electronics $electronics)
    {
        return view('electronics.show', compact('electronics'));
        
    }

        //
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Electronics $electronics)
    {
        return view('electronics.edit', );

        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Electronics $electronics)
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
    public function destroy(Electronics $electronics)
    {
            $electronics->delete(); 
        //
    }
}
