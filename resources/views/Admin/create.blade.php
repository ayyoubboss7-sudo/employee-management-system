@extends('layouts.dashboard')

@section('title','Add Employee')

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

<h2 class="text-2xl font-bold text-gray-700 mb-6 flex items-center gap-2">
<i data-feather="user-plus"></i>
Add Employee
</h2>
@if ($errors->any())
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">

<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>

</div>
@endif

<form action="{{ route('employees.store') }}" 
method="POST" 
class="confirm-form grid grid-cols-2 gap-5">

@csrf

@csrf

<!-- Nom -->

<div>
<label class="text-sm text-gray-600">Nom</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="user" class="w-4 text-gray-400 mr-2"></i>
<input type="text" name="nom" class="w-full outline-none" placeholder="Nom">
</div>
</div>

<!-- Prenom -->

<div>
<label class="text-sm text-gray-600">Prenom</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="user" class="w-4 text-gray-400 mr-2"></i>
<input type="text" name="prenom" class="w-full outline-none" placeholder="Prenom">
</div>
</div>

<!-- Email -->

<div>
<label class="text-sm text-gray-600">Email</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="mail" class="w-4 text-gray-400 mr-2"></i>
<input type="email" name="email" class="w-full outline-none" placeholder="Email">
</div>
</div>

<!-- Telephone -->

<div>
<label class="text-sm text-gray-600">Telephone</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="phone" class="w-4 text-gray-400 mr-2"></i>
<input type="text" name="telephone" class="w-full outline-none" placeholder="Telephone">
</div>
</div>

<!-- Poste -->

<!-- Poste -->

<div>
<label class="text-sm text-gray-600">Poste</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="briefcase" class="w-4 text-gray-400 mr-2"></i>

<select name="poste" class="w-full outline-none bg-transparent">

<option value="">Choisir un poste</option>
<option value="Developpeur">Developpeur</option>
<option value="RH">RH</option>
<option value="Manager">Manager</option>
<option value="Designer">Designer</option>
<option value="Comptable">Comptable</option>

</select>

</div>
</div>

<!-- Date -->

<div>
<label class="text-sm text-gray-600">Date Embauche</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="calendar" class="w-4 text-gray-400 mr-2"></i>
<input type="date" name="date_embauche" class="w-full outline-none">
</div>
</div>

<!-- Salaire -->

<div class="col-span-2">
<label class="text-sm text-gray-600">Salaire</label>
<div class="flex items-center border rounded-lg p-2">
<i data-feather="dollar-sign" class="w-4 text-gray-400 mr-2"></i>
<input type="number" name="salaire_base" class="w-full outline-none" placeholder="Salaire">
</div>
</div>

<!-- Buttons -->

<div class="col-span-2 flex justify-between mt-6">

<a href="{{ route('employees.index') }}"
class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600 flex items-center gap-2">

<i data-feather="arrow-left"></i>
Retour

</a>

<button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">

<i data-feather="save"></i>
Save Employee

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