<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'naziv_objekta' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        Lead::create([
            'naziv_objekta' => $request->naziv_objekta,
            'grad' => $request->grad,
            'ime' => $request->ime,
            'telefon' => $request->telefon,
            'email' => $request->email,
            'broj_stolova' => $request->broj_stolova,
            'poruka' => $request->poruka,
        ]);

        return back()->with('success', 'Upit je uspješno poslan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
