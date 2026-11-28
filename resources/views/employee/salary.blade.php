@extends('layouts.dashboard')

@section('title','Mon Salaire')

@section('content')

<div class="space-y-6">

<h2 class="text-2xl font-bold flex items-center gap-2">
<i data-feather="dollar-sign"></i>
My Salaries
</h2>


<div class="bg-white rounded-2xl shadow overflow-hidden">

<table class="w-full text-sm text-left">

<thead class="bg-gray-100 text-gray-600">

<tr>

<th class="p-4">Month</th>
<th class="p-4">Year</th>
<th class="p-4">Salary</th>

</tr>

</thead>

<tbody>

@forelse($salaires as $salaire)

<tr class="border-t hover:bg-gray-50">

<td class="p-4">

<span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">

{{ $salaire->mois }}

</span>

</td>

<td class="p-4">

{{ $salaire->annee }}

</td>

<td class="p-4 font-bold text-green-600">

{{ $salaire->montant }} DH

</td>

</tr>

@empty

<tr>

<td colspan="3" class="text-center p-6 text-gray-500">

No salaries yet

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection