@extends('layouts.dashboard')

@section('title','Employee Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

<!-- Mes Congés -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
<div>
<p class="text-gray-500 text-sm">Mes Congés</p>
<h2 class="text-3xl font-bold">{{ $conges }}</h2>
</div>

<div class="bg-green-100 p-3 rounded-lg">
<i data-feather="calendar" class="text-green-600"></i>
</div>
</div>


<!-- Mes Absences -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
<div>
<p class="text-gray-500 text-sm">Mes Absences</p>
<h2 class="text-3xl font-bold">{{ $absences }}</h2>
</div>

<div class="bg-red-100 p-3 rounded-lg">
<i data-feather="x-circle" class="text-red-600"></i>
</div>
</div>


<!-- Mon Salaire -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
<div>
<p class="text-gray-500 text-sm">Mon Salaire</p>
<h2 class="text-2xl font-bold">
{{ $salaire ? $salaire->montant.' DH' : '---' }}
</h2>
</div>

<div class="bg-yellow-100 p-3 rounded-lg">
<i data-feather="dollar-sign" class="text-yellow-600"></i>
</div>
</div>


<!-- Congés en attente -->

<div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
<div>
<p class="text-gray-500 text-sm">Congés en attente</p>
<h2 class="text-3xl font-bold">{{ $congesEnAttente }}</h2>
</div>

<div class="bg-blue-100 p-3 rounded-lg">
<i data-feather="clock" class="text-blue-600"></i>
</div>
</div>

</div>
<div class="bg-white mt-8 p-6 rounded-xl shadow">

<h2 class="text-lg font-semibold mb-4 text-gray-700">
Mes demandes de congés
</h2>

<table class="w-full text-sm text-left">

<thead class="bg-gray-100 text-gray-600">
<tr>
<th class="p-3">Date début</th>
<th class="p-3">Date fin</th>
<th class="p-3">Statut</th>
</tr>
</thead>

<tbody>

@foreach($mesConges as $conge)

<tr class="border-b">

<td class="p-3">{{ $conge->date_debut }}</td>

<td class="p-3">{{ $conge->date_fin }}</td>

<td class="p-3">

@if($conge->statut == 'en_attente')
<span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">
En attente
</span>

@elseif($conge->statut == 'accepte')
<span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
Accepté
</span>

@else
<span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">
Refusé
</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
<div class="bg-white mt-8 p-6 rounded-xl shadow">

<h2 class="text-lg font-semibold mb-4 text-gray-700">
Mes Absences par mois
</h2>

<div class="h-64">
<canvas id="absenceChart"></canvas>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('absenceChart');

new Chart(ctx,{
type:'bar',
data:{
labels: @json($months),
datasets:[{
label:'Absences',
data: @json($absenceData),
backgroundColor:'#3B82F6',
borderRadius:6
}]
},
options:{
responsive:true,
maintainAspectRatio:false,
scales:{
y:{
beginAtZero:true,
ticks:{
stepSize:1
}
}
}
}
});

</script>

@endsection
