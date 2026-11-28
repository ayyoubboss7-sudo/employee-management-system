@extends('layouts.dashboard')

@section('title','Mes Congés')

@section('content')

<div class="space-y-6">

<h2 class="text-2xl font-bold flex items-center gap-2">
<i data-feather="coffee"></i>
My Leaves
</h2>


<div class="bg-white rounded-2xl shadow overflow-hidden">
<a href="{{ route('employee.conges.request') }}"
class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">

<i data-feather="plus"></i>
Request Leave

</a>

<table class="w-full text-sm text-left">

<thead class="bg-gray-100 text-gray-600">

<tr>

<th class="p-4">Start Date</th>
<th class="p-4">End Date</th>
<th class="p-4">Reason</th>
<th class="p-4">Status</th>

</tr>

</thead>

<tbody>

@forelse($conges as $conge)

<tr class="border-t hover:bg-gray-50">

<td class="p-4">
{{ $conge->date_debut }}
</td>

<td class="p-4">
{{ $conge->date_fin }}
</td>

<td class="p-4">
{{ $conge->reason }}
</td>

<td class="p-4">

@if($conge->status == 'approved')

<span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">
Approved
</span>

@elseif($conge->status == 'pending')

<span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-xs">
Pending
</span>

@else

<span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs">
Refused
</span>

@endif

</td>

</tr>

@empty

<tr>

<td colspan="4"
class="text-center p-6 text-gray-500">

No leaves found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection