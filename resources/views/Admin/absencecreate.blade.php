@extends('layouts.dashboard')

@section('content')

<div class="flex justify-center items-center min-h-screen p-6">

<div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-lg">

<h2 class="text-2xl font-bold text-gray-700 mb-6 flex items-center gap-2 justify-center">
<i data-feather="user-x"></i>
Add Absence
</h2>

<form action="{{ route('absences.store') }}" method="POST">
@csrf

{{-- Employee --}}
<div class="mb-4">
<label class="block text-gray-600 mb-2">Employee</label>

<select name="employee_id"
class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400">

<option value="">Select Employee</option>

@foreach($employees as $employee)

@if($employee->user)

<option value="{{ $employee->id }}">
{{ $employee->user->name }}
</option>

@endif

@endforeach

</select>

@error('employee_id')
<p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror
</div>


{{-- Date --}}
<div class="mb-4">
<label class="block text-gray-600 mb-2">Date</label>

<input type="date"
name="date"
class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400">

@error('date')
<p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror
</div>


{{-- Reason --}}
<div class="mb-6">
<label class="block text-gray-600 mb-2">Reason</label>

<textarea name="reason"
rows="4"
class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400"
placeholder="Reason of absence..."></textarea>

@error('reason')
<p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror
</div>


{{-- Buttons --}}
<div class="flex justify-between">

<a href="{{ route('absences.index') }}"
class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 flex items-center gap-2">
<i data-feather="arrow-left"></i>
Retour
</a>

<button
class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
<i data-feather="save"></i>
Add Absence
</button>

</div>

</form>

</div>

</div>

{{-- SweetAlert Success --}}
@if(session('success'))

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({
icon:'success',
title:'Success',
text:'{{ session('success') }}',
confirmButtonColor:'#2563eb'
})

</script>

@endif

@endsection