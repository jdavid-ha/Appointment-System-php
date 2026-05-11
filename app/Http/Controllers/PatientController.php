<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', ['patients'=> $patients]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'nullable|string',
            'age' => 'integer',
            'gender' => 'required|in:M,F',
            'name' => 'required|string',
            'email' => 'nullable|email|unique:patients',
        ]);
        Patient::create($request->all());
        return redirect()->route('patients.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $patient = Patient::find($id);
        return view('patients.show', ['patient'=> $patient]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $patient = Patient::find($id);
        return view('patients.edit', ['patient'=> $patient]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'phone' => 'nullable|string',
            'age' => 'integer',
            'gender' => 'required|in:M,F',
            'name' => 'required|string',
            'email' => 'nullable|email|unique:patients,'.$id,
        ]);
        $patient = Patient::find($id);
        $patient->update($request->all());
        return redirect()->route('patients.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        PatientController::destroy($id);
        return redirect()->route('patients.index');
    }
}
