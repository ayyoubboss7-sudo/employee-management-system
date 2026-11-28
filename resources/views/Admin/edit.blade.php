@extends('layouts.dashboard')

@section('title','Edit Employee')

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

<h2 class="text-2xl font-bold text-gray-700 mb-6 flex items-center gap-2">
<i data-feather="edit"></i>
Edit Employee
</h2>

<form action="{{ route('employees.update',$employee->id) }}" 
method="POST" 
class="confirm-form grid grid-cols-2 gap-5">

@csrf
@method('PUT')

@csrf
@method('PUT')

<div>
<label class="text-sm text-gray-600">Nom</label>
<input type="text" name="nom" value="{{ $employee->nom }}" class="w-full border rounded-lg p-2">
</div>

<div>
<label class="text-sm text-gray-600">Prenom</label>
<input type="text" name="prenom" value="{{ $employee->prenom }}" class="w-full border rounded-lg p-2">
</div>

<div>
<label class="text-sm text-gray-600">Email</label>
<input type="email" name="email" value="{{ $employee->email }}" class="w-full border rounded-lg p-2">
</div>

<div>
<label class="text-sm text-gray-600">Telephone</label>
<input type="text" name="telephone" value="{{ $employee->telephone }}" class="w-full border rounded-lg p-2">
</div>

<div>
<label class="text-sm text-gray-600">Poste</label>

<select name="poste" class="w-full border rounded-lg p-2">

<option value="Developpeur" {{ $employee->poste=='Developpeur'?'selected':'' }}>
Developpeur
</option>

<option value="RH" {{ $employee->poste=='RH'?'selected':'' }}>
RH
</option>

<option value="Manager" {{ $employee->poste=='Manager'?'selected':'' }}>
Manager
</option>

<option value="Designer" {{ $employee->poste=='Designer'?'selected':'' }}>
Designer
</option>

</select>

</div>

<div>
<label class="text-sm text-gray-600">Date Embauche</label>
<input type="date" name="date_embauche" value="{{ $employee->date_embauche }}" class="w-full border rounded-lg p-2">
</div>

<div class="col-span-2">
<label class="text-sm text-gray-600">Salaire</label>
<input type="number" name="salaire_base" value="{{ $employee->salaire_base }}" class="w-full border rounded-lg p-2">
</div>

<div class="col-span-2 flex justify-between mt-6">

<a href="{{ route('employees.index') }}"
class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600">

Retour

</a>

<button
class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">

<i data-feather="save"></i>
Update Employee

</button>

</div>

</form>

</div>

<script>
feather.replace()
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.confirm-form').forEach(function(form){

form.addEventListener('submit', function(e){

e.preventDefault();

Swal.fire({
title: "Confirm Action",
text: "Do you want to save this employee?",
icon: "question",
showCancelButton: true,
confirmButtonColor: "#3085d6",
cancelButtonColor: "#aaa",
confirmButtonText: "Yes, Save"
}).then((result) => {

if (result.isConfirmed) {
form.submit();
}

});

});

});

</script>
@endsection
