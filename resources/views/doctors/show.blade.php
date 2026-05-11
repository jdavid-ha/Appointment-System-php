@extends('layouts.app')

@section('content')
<h1>Doctor Details</h1>

<div class="card">
    <div class="card-body">
        <p><strong>Name:</strong> {{ $doctor->name }}</p>
        <p><strong>Specialty:</strong> {{ $doctor->specialty }}</p>
        <p><strong>Email:</strong> {{ $doctor->email }}</p>
        <p><strong>Phone:</strong> {{ $doctor->phone ?? 'N/A' }}</p>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning">Edit</a>
</div>
@endsection
