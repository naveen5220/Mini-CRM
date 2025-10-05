@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ isset($employee) ? 'Edit Employee' : 'Add Employee' }}</h1>
    <form action="{{ isset($employee) ? route('employees.update', $employee->id) : route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($employee))
            @method('PUT')
        @endif
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" value="{{ isset($employee) ? $employee->first_name : '' }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ isset($employee) ? $employee->last_name : '' }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ isset($employee) ? $employee->email : '' }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ isset($employee) ? $employee->phone : '' }}">
            </div>
        </div>
        <div class="mb-3">
            <label for="company_id" class="form-label">Company</label>
            <select name="company_id" class="form-control" required>
                <option value="">Select Company</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" @if(isset($employee) && $employee->company_id == $company->id) selected @endif>{{ $company->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="document" class="form-label">Document (.pdf only)</label>
            <input type="file" name="document" class="form-control" accept=".pdf">
            @if(isset($employee) && $employee->document && old('document') === null)
                <a href="{{ Storage::url($employee->document) }}" target="_blank">View Document</a>
            @endif
        </div>
        <div class="mb-3">
            <label for="screenshot" class="form-label">Screenshot (.jpg, .png only)</label>
            <input type="file" name="screenshot" class="form-control" accept=".jpg,.png">
            @if(isset($employee) && $employee->screenshot && old('screenshot') === null)
                <img src="{{ Storage::url($employee->screenshot) }}" alt="Screenshot" width="50" height="50">
            @endif
        </div>
        <button type="submit" class="btn btn-success">{{ isset($employee) ? 'Update' : 'Create' }}</button>
    </form>
</div>
@endsection
