@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ isset($company) ? 'Edit Company' : 'Add Company' }}</h1>
    <form action="{{ isset($company) ? route('companies.update', $company->id) : route('companies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($company))
            @method('PUT')
        @endif
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $company->name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $company->email ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="logo" class="form-label">Logo (.jpg, .png only)</label>
            <input type="file" name="logo" id="logo" class="form-control" accept=".jpg,.png">

            @if (isset($company) && $company->logo && old('logo') === null)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $company->logo) }}" alt="Current Logo" style="max-width: 150px;">
                </div>
            @endif
        </div>
        <div class="mb-3">
            <label for="website" class="form-label">Website</label>
            <input type="url" name="website" class="form-control" value="{{ old('website', $company->website ?? '') }}">
        </div>
        <button type="submit" class="btn btn-success">{{ isset($company) ? 'Update' : 'Create' }}</button>
    </form>
</div>
@endsection
