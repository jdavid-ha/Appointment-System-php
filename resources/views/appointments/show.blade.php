@extends('layouts.app')

@section('content')
<h1>Appointment Details</h1>

<div class="card">
    <div class="card-body">
        <p><strong>Date:</strong> {{ $appointment->date }}</p>
        <p><strong>Time:</strong> {{ $appointment->time }}</p>
        <p><strong>Doctor:</strong> {{ $appointment->doctor->name }} — {{ $appointment->doctor->specialty }}</p>
        <p><strong>Patient:</strong> {{ $appointment->patient->name }}</p>
        <p><strong>Status:</strong> {{ $appointment->status }}</p>
        <p><strong>Notes:</strong> {{ $appointment->notes ?? 'None' }}</p>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn btn-warning">Edit</a>
</div>
@endsection
