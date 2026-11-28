@extends('layouts.dashboard')

@section('title','Mes Absences')

@section('content')

<div class="space-y-6">

<h2 class="text-2xl font-bold flex items-center gap-2">
<i data-feather="calendar"></i>
My Absences
</h2>


<div class="bg-white rounded-2xl shadow overflow-hidden">

<table class="w-full text-sm text-left">

<thead class="bg-gray-100 text-gray-600">

<tr>

<th class="p-4">Date</th>
<th class="p-4">Reason</th>
<th class="p-4">Status</th>

</tr>

</thead>

<tbody>

@forelse($absences as $absence)

<tr class="border-t hover:bg-gray-50">

<td class="p-4">
{{ $absence->date_absence }}
</td>

<td class="p-4">
{{ $absence->reason }}
</td>

<td class="p-4">

@if($absence->status == 'approved')

<span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">
Approved
</span>

@elseif($absence->status == 'pending')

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

<td colspan="3"
class="text-center p-6 text-gray-500">

No absences found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection