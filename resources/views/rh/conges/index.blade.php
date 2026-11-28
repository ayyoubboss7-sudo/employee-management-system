@extends('layouts.dashboard')

@section('title','Gestion Congés')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow-lg">

<div class="flex justify-between items-center mb-6">

<h2 class="text-2xl font-bold flex items-center gap-2">
<i data-feather="calendar"></i>
Gestion des Congés
</h2>

</div>

<div class="overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">

<tr>
<th class="p-3 text-left">Employé</th>
<th class="p-3 text-left">Type</th>
<th class="p-3 text-left">Date début</th>
<th class="p-3 text-left">Date fin</th>
<th class="p-3 text-left">Reason</th>
<th class="p-3 text-left">Status</th>
<th class="p-3 text-center">Action</th>
</tr>

</thead>

<tbody class="divide-y">

@foreach($conges as $conge)

<tr class="hover:bg-gray-50 transition">

<td class="p-3 font-semibold text-gray-800">
{{ $conge->employee->user->name ?? '---' }}
</td>

<td class="p-3">
<span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
{{ $conge->type_conge }}
</span>
</td>

<td class="p-3">{{ $conge->date_debut }}</td>

<td class="p-3">{{ $conge->date_fin }}</td>

<td class="p-3 text-gray-600">{{ $conge->reason }}</td>

<td class="p-3">

@if($conge->status == 'pending')
<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
Pending
</span>
@endif

@if($conge->status == 'approved')
<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
Approved
</span>
@endif

@if($conge->status == 'refused')
<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
Refused
</span>
@endif

</td>

<td class="p-3 text-center">

@if($conge->status == 'pending')

<form id="approve-form-{{ $conge->id }}" action="{{ route('conges.approve',$conge->id) }}" method="POST" class="inline">
@csrf
</form>

<form id="refuse-form-{{ $conge->id }}" action="{{ route('conges.refuse',$conge->id) }}" method="POST" class="inline">
@csrf
</form>

<button onclick="approveLeave({{ $conge->id }})"
class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs">

Approve

</button>

<button onclick="refuseLeave({{ $conge->id }})"
class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">

Refuse

</button>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>


<script>

function approveLeave(id){

Swal.fire({
title: 'Approve leave?',
text: "This leave request will be approved",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#16a34a',
cancelButtonColor: '#6b7280',
confirmButtonText: 'Yes, approve'
}).then((result) => {

if(result.isConfirmed){
document.getElementById('approve-form-'+id).submit()
}

})

}


function refuseLeave(id){

Swal.fire({
title: 'Refuse leave?',
text: "This leave request will be refused",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc2626',
cancelButtonColor: '#6b7280',
confirmButtonText: 'Yes, refuse'
}).then((result) => {

if(result.isConfirmed){
document.getElementById('refuse-form-'+id).submit()
}

})

}

</script>

@endsection