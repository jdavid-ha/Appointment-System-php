@extends('layouts.app')

@section('content')
<h1>Patient Details</h1>

<div class="card">
    <div class="card-body">
        <p><strong>Name:</strong> {{ $patient->name }}</p>
        <p><strong>Age:</strong> {{ $patient->age }}</p>
        <p><strong>Gender:</strong> {{ $patient->gender == 'M' ? 'Male' : 'Female' }}</p>
        <p><strong>Email:</strong> {{ $patient->email }}</p>
        <p><strong>Phone:</strong> {{ $patient->phone ?? 'N/A' }}</p>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning">Edit</a>
</div>
@endsection
