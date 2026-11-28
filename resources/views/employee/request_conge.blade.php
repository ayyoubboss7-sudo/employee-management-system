@extends('layouts.dashboard')

@section('title','Request Leave')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

<h2 class="text-xl font-bold mb-6 flex items-center gap-2">
<i data-feather="plus-circle"></i>
Request Leave
</h2>

<form method="POST" action="{{ route('employee.conges.store') }}">
@csrf

<!-- START DATE -->
<div class="mb-4">
<label class="block text-sm text-gray-600 mb-1">Start Date</label>

<div class="flex items-center gap-2 border rounded p-2">
<i data-feather="calendar"></i>

<input type="date" name="date_debut"
class="w-full outline-none">
</div>
</div>

<!-- END DATE -->
<div class="mb-4">
<label class="block text-sm text-gray-600 mb-1">End Date</label>

<div class="flex items-center gap-2 border rounded p-2">
<i data-feather="calendar"></i>

<input type="date" name="date_fin"
class="w-full outline-none">
</div>
</div>

<!-- REASON -->
<div class="mb-6">
<label class="block text-sm text-gray-600 mb-1">Reason</label>

<textarea name="reason"
class="w-full border rounded p-2 outline-none"
rows="3"></textarea>

</div>
<div>
<label class="block mb-1">Type de congé</label>

<select name="type_conge" class="w-full border rounded p-2">

<option value="annuel">Congé annuel</option>
<option value="maladie">Congé maladie</option>
<option value="sans_solde">Sans solde</option>

</select>
</div>

<button
class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 flex items-center justify-center gap-2">

<i data-feather="send"></i>
Send Request

</button>

</form>

</div>

@endsection