<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Clients/Index', [
            'clients' => \App\Models\Client::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Clients/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'rc' => 'nullable|string',
            'nif' => 'nullable|string',
            'nis' => 'nullable|string',
            'code_art' => 'nullable|string',
        ]);

        $client = \App\Models\Client::create($validated);

        if ($request->wantsJson()) {
            return response()->json($client);
        }

        return redirect()->route('clients.index');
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
        return inertia('Clients/Edit', [
            'client' => \App\Models\Client::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'rc' => 'nullable|string',
            'nif' => 'nullable|string',
            'nis' => 'nullable|string',
            'code_art' => 'nullable|string',
        ]);

        $client = \App\Models\Client::findOrFail($id);
        $client->update($validated);

        return redirect()->route('clients.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\Client::findOrFail($id)->delete();
        return redirect()->route('clients.index');
    }
}
