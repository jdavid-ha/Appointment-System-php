@extends('layouts.app')

@section('content')
<h1>Edit Appointment</h1>

<form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
            value="{{ old('date', $appointment->date) }}">
        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Time</label>
        <input type="time" name="time" class="form-control @error('time') is-invalid @enderror"
            value="{{ old('time', $appointment->time) }}">
        @error('time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Doctor</label>
        <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
            <option value="">Select doctor</option>
            @foreach($doctors as $doctor)
                <option value="{{ $doctor->id }}"
                    {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                    {{ $doctor->name }} — {{ $doctor->specialty }}
                </option>
            @endforeach
        </select>
        @error('doctor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Patient</label>
        <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror">
            <option value="">Select patient</option>
            @foreach($patients as $patient)
                <option value="{{ $patient->id }}"
                    {{ old('patient_id', $appointment->patient_id) == $patient->id ? 'selected' : '' }}>
                    {{ $patient->name }}
                </option>
            @endforeach
        </select>
        @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="">Select status</option>
            <option value="scheduled" {{ old('status', $appointment->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
            <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
            rows="3">{{ old('notes', $appointment->notes) }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
