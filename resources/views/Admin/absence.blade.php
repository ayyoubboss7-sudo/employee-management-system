@extends('layouts.dashboard')

@section('content')

<div class="p-6">



@if(session('success'))
<script>
Swal.fire({
icon:'success',
title:'Success',
text:'{{ session('success') }}',
confirmButtonColor:'#3085d6'
})
</script>
@endif

<div class="flex justify-between mb-6">

<h1 class="text-2xl font-bold text-gray-800">
Gestion des Absences
</h1>

<a href="{{ route('absences.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center gap-2">

<i data-feather="plus"></i>

Add Absence

</a>

</div>
<div class="bg-white shadow-lg rounded-xl overflow-hidden">

<table class="w-full text-sm text-left">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">

<tr>

<th class="px-6 py-4">Employee</th>
<th class="px-6 py-4">Date</th>
<th class="px-6 py-4">Reason</th>
<th class="px-6 py-4 text-center">Action</th>

</tr>

</thead>


<tbody class="divide-y">

@foreach($absences as $absence)

<tr class="hover:bg-gray-50">

<td class="px-6 py-4 font-medium text-gray-800">
{{ $absence->employee->user->name ?? 'N/A' }}
</td>

<td class="px-6 py-4">
{{ $absence->date }}
</td>

<td class="px-6 py-4">
{{ $absence->reason }}
</td>

<td class="px-6 py-4 text-center">

<form id="delete-form-{{ $absence->id }}"
action="{{ route('absences.delete',$absence->id) }}"
method="POST">

@csrf
@method('DELETE')

<button type="button"
onclick="confirmDelete({{ $absence->id }})"
class="text-red-600 hover:text-red-800">

<i data-feather="trash-2"></i>

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function confirmDelete(id){

Swal.fire({

title: 'Are you sure?',
text: "This absence will be deleted!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#d33',
cancelButtonColor: '#3085d6',
confirmButtonText: 'Yes delete it'

}).then((result) => {

if(result.isConfirmed){

document.getElementById('delete-form-'+id).submit()

}

})

}

</script>

@endsection