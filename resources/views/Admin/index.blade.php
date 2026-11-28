@extends('layouts.dashboard')

@section('content')

<div class="flex justify-between items-center mb-6">

<h1 class="text-2xl font-bold">
Employees
</h1>

<a href="{{ route('employees.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">

Add Employee

</a>

</div>

<div class="bg-white shadow rounded-xl overflow-hidden">
<form method="GET" action="{{ route('employees.index') }}" class="flex gap-3 mb-6">

<input type="text"
name="search"
value="{{ request('search') }}"
placeholder="Search employee..."
class="border rounded-lg px-4 py-2 outline-none focus:ring-2 focus:ring-blue-500">

<select name="poste"
class="border rounded-lg px-4 py-2">

<option value="">All Postes</option>

<option value="Developpeur" {{ request('poste')=='Developpeur'?'selected':'' }}>
Developpeur
</option>

<option value="RH" {{ request('poste')=='RH'?'selected':'' }}>
RH
</option>

<option value="Manager" {{ request('poste')=='Manager'?'selected':'' }}>
Manager
</option>

<option value="Designer" {{ request('poste')=='Designer'?'selected':'' }}>
Designer
</option>

</select>

<button class="bg-blue-600 text-white px-4 rounded-lg flex items-center gap-2">

<i data-feather="search"></i>
Search

</button>

</form>

<table class="w-full text-sm text-left">

<thead class="bg-gray-50 border-b text-gray-600">

<tr>

<th class="p-4">Matricule</th>
<th class="p-4">Nom</th>
<th class="p-4">Prenom</th>
<th class="p-4">Poste</th>
<th class="p-4">Salaire</th>
<th class="p-4">Actions</th>

</tr>

</thead>

<tbody class="text-gray-700">

@foreach($employees as $employee)

<tr class="border-b hover:bg-gray-50 transition">

<td class="p-4">
{{ $employee->matricule }}
</td>

<td class="p-4 font-medium">
{{ $employee->nom }}
</td>

<td class="p-4">
{{ $employee->prenom }}
</td>

<td class="p-4">

<span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">
{{ $employee->poste }}
</span>

</td>

<td class="p-4">
{{ $employee->salaire_base }} DH
</td>

<td class="p-4 flex gap-3">

<a href="{{ route('employees.edit',$employee->id) }}"
class="text-blue-600 hover:underline">
Edit
</a>

<form method="POST"
action="{{ route('employees.destroy',$employee->id) }}"
class="delete-form">

@csrf
@method('DELETE')

<button class="text-red-600 hover:underline">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="mt-4">
{{ $employees->links() }}
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(function(form){

form.addEventListener('submit', function(e){

e.preventDefault();

Swal.fire({
title: "Are you sure?",
text: "This employee will be deleted!",
icon: "warning",
showCancelButton: true,
confirmButtonColor: "#d33",
cancelButtonColor: "#3085d6",
confirmButtonText: "Yes, delete it!"
}).then((result) => {

if (result.isConfirmed) {
form.submit();
}

});

});

});

</script>

@endsection
