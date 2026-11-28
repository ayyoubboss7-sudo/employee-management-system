@extends('layouts.dashboard')

@section('content')

<h1 class="text-2xl font-bold mb-6">
Admin Dashboard
</h1>

<div class="grid grid-cols-4 gap-6">

<!-- CARD 1 -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">

<div>

<p class="text-gray-500">
Employees
</p>

<h2 class="text-3xl font-bold">
{{ $employees }}
</h2>

</div>

<div class="bg-blue-500 text-white p-3 rounded-lg">

<i data-feather="users"></i>

</div>

</div>

<!-- CARD 2 -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">

<div>

<p class="text-gray-500">
Congés
</p>

<h2 class="text-3xl font-bold">
{{ $conges }}
</h2>

</div>

<div class="bg-green-500 text-white p-3 rounded-lg">

<i data-feather="calendar"></i>
</div>

</div>

<!-- CARD 3 -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">

<div>

<p class="text-gray-500">
  absences
</p>

<h2 class="text-3xl font-bold">
{{ $absences }}
</h2>

</div>

<div class="bg-red-500 text-white p-3 rounded-lg">

<i data-feather="x-circle"></i>

</div>

</div>

<!-- CARD 4 -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">

<div>

<p class="text-gray-500">
Salaires
</p>

<h2 class="text-3xl font-bold">
{{ $salaires }}
</h2>

</div>

<div class="bg-purple-500 text-white p-3 rounded-lg">

<i data-feather="dollar-sign"></i>

</div>

</div>

</div>
<div class="bg-white shadow rounded-xl p-6 mt-6">

<h2 class="text-lg font-semibold mb-4">
Latest Employees
</h2>

<div class="overflow-x-auto">

<table class="w-full text-sm text-left">

<thead class="text-gray-500 border-b">

<tr>
<th class="py-3">Nom</th>
<th class="py-3">Prenom</th>
<th class="py-3">Poste</th>
<th class="py-3">Date</th>
</tr>

</thead>

<tbody class="text-gray-700">

@foreach($latestEmployees as $employee)

<tr class="border-b hover:bg-gray-50 transition">

<td class="py-3 font-medium">
{{ $employee->nom }}
</td>

<td class="py-3">
{{ $employee->prenom }}
</td>

<td class="py-3">
<span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">
{{ $employee->poste }}
</span>
</td>

<td class="py-3 text-gray-500">
{{ $employee->date_embauche }}
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>
<div class="bg-white shadow rounded-xl p-6 mt-6">

<h2 class="text-lg font-semibold mb-4">
Congés en attente
</h2>

<div class="overflow-x-auto">

<table class="w-full table-auto text-sm text-left">

<thead class="border-b bg-gray-50 text-gray-600">

<tr>
<th class="py-3 px-4">Employé</th>
<th class="py-3 px-4">Date début</th>
<th class="py-3 px-4">Statut</th>
</tr>

</thead>

<tbody class="text-gray-700">

@foreach($pendingConges as $conge)

<tr class="border-b hover:bg-gray-50">

<td class="py-3 px-4">
{{ $conge->employee->nom ?? 'N/A' }}
</td>

<td class="py-3 px-4">
{{ $conge->date_debut }}
</td>

<td class="py-3 px-4">
<span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-medium">
En attente
</span>
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>
<div class="bg-white shadow rounded-xl p-6 mt-6">

<h2 class="text-lg font-semibold mb-4">
Congés statistics
</h2>

<div class="h-64">
<canvas id="congeChart"></canvas>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('congeChart');

new Chart(ctx, {
type: 'line',
data: {
labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
datasets: [{
label: 'Congés',
data: [2,5,3,4,6,2,1,3,5,2,4,3],
borderWidth: 3,
tension: 0.4
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

</script>
<div class="bg-white shadow rounded-xl p-6 mt-6">

<h2 class="text-lg font-semibold mb-4">
Absents Today
</h2>

@forelse($absentsToday as $absence)

<p class="text-gray-600">
{{ $absence->employee->nom }}
</p>

@empty

<p class="text-gray-400">
No absences today
</p>

@endforelse

</div>


@endsection