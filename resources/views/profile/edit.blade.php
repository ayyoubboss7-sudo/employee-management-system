@extends('layouts.dashboard')

@section('title', 'Profile')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Update Profile Information -->
    <div class="p-6 bg-white shadow rounded-lg">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Update Profile Information</h2>
        @include('profile.partials.update-profile-information-form')
    </div>

    <!-- Update Password -->
    <div class="p-6 bg-white shadow rounded-lg">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Update Password</h2>
        @include('profile.partials.update-password-form')
    </div>

   

</div>
@endsection