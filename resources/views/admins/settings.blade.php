@extends('layouts.admin')

@section('title', 'Admin Settings')

@section('content')
<div class="admin-settings">
    <h1>Admin Settings</h1>
    <div class="settings-form">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="company_name">Company Name</label>
                <input type="text" id="company_name" name="company_name" value="{{ $settings->company_name }}" required>
            </div>

            <div class="form-group">
                <label for="company_email">Company Email</label>
                <input type="email" id="company_email" name="company_email" value="{{ $settings->company_email }}" required>
            </div>

            <div class="form-group">
                <label for="company_address">Company Address</label>
                <textarea id="company_address" name="company_address" rows="3" required>{{ $settings->company_address }}</textarea>
            </div>

            <div class="form-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" value="{{ $settings->contact_number }}" required>
            </div>

            <div class="form-group">
                <label for="logo">Company Logo</label>
                <input type="file" id="logo" name="logo">
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Company Logo">
            </div>

            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>
@endsection
