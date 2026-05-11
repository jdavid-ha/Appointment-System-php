<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::all();
        return view('appointments.index', ['appointments' => $appointments]);
    }

    public function create()
    {
        $doctors = Doctor::all();
        $patients = Patient::all();
        return view('appointments.create', ['doctors' => $doctors, 'patients' => $patients]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'       => 'required|date',
            'time'       => 'required',
            'status'     => 'required|in:scheduled,cancelled,completed',
            'notes'      => 'nullable|string',
            'doctor_id'  => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
        ]);

        // Business rule: a patient can only have one scheduled appointment at a time
        if ($request->status === 'scheduled') {
            $existing = Appointment::where('patient_id', $request->patient_id)
                ->where('status', 'scheduled')
                ->first();

            if ($existing) {
                return back()->withErrors([
                    'patient_id' => 'This patient already has a scheduled appointment.'
                ])->withInput();
            }
        }

        Appointment::create($request->all());
        return redirect()->route('appointments.index');
    }

    public function show(string $id)
    {
        $appointment = Appointment::find($id);
        return view('appointments.show', ['appointment' => $appointment]);
    }

    public function edit(string $id)
    {
        $appointment = Appointment::find($id);
        $doctors = Doctor::all();
        $patients = Patient::all();
        return view('appointments.edit', [
            'appointment' => $appointment,
            'doctors'     => $doctors,
            'patients'    => $patients,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'date'       => 'required|date',
            'time'       => 'required',
            'status'     => 'required|in:scheduled,cancelled,completed',
            'notes'      => 'nullable|string',
            'doctor_id'  => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
        ]);

        // Business rule: a patient can only have one scheduled appointment at a time
        if ($request->status === 'scheduled') {
            $existing = Appointment::where('patient_id', $request->patient_id)
                ->where('status', 'scheduled')
                ->where('id', '!=', $id)
                ->first();

            if ($existing) {
                return back()->withErrors([
                    'patient_id' => 'This patient already has a scheduled appointment.'
                ])->withInput();
            }
        }

        $appointment = Appointment::find($id);
        $appointment->update($request->all());
        return redirect()->route('appointments.index');
    }

    public function destroy(string $id)
    {
        $appointment = Appointment::find($id);
        $appointment->delete();
        return redirect()->route('appointments.index');
    }
}
