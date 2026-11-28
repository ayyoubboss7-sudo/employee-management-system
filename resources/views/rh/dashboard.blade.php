@extends('layouts.dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

<!-- Employees -->
<div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
<div>
<p class="text-gray-500 text-sm">Employees</p>
<h2 class="text-3xl font-bold text-gray-800">{{ $employees }}</h2>
</div>

<div class="bg-blue-100 p-3 rounded-lg">
<i data-feather="users" class="text-blue-600"></i>
</div>
</div>

<!-- Congés -->
<div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
<div>
<p class="text-gray-500 text-sm">Congés en attente</p>
<h2 class="text-3xl font-bold text-gray-800">{{ $conges }}</h2>
</div>

<div class="bg-green-100 p-3 rounded-lg">
<i data-feather="calendar" class="text-green-600"></i>
</div>
</div>

<!-- Absences -->
<div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
<div>
<p class="text-gray-500 text-sm">Absences ce mois</p>
<h2 class="text-3xl font-bold text-gray-800">{{ $absences }}</h2>
</div>

<div class="bg-red-100 p-3 rounded-lg">
<i data-feather="x-circle" class="text-red-600"></i>
</div>
</div>

<!-- Salaires -->
<div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
<div>
<p class="text-gray-500 text-sm">Salaires</p>
<h2 class="text-3xl font-bold text-gray-800">{{ $salaires }}</h2>
</div>

<div class="bg-yellow-100 p-3 rounded-lg">
<i data-feather="dollar-sign" class="text-yellow-600"></i>
</div>
</div>

</div>


<!-- CHART -->

<div class="bg-white mt-8 p-6 rounded-xl shadow">

<h2 class="text-lg font-semibold mb-4 text-gray-700">
Absences par mois
</h2>

<div class="h-64">
<canvas id="absenceChart"></canvas>
</div>

</div>


<script>

document.addEventListener("DOMContentLoaded", function(){

const canvas = document.getElementById('absenceChart');

if(canvas){

const ctx = document.getElementById('absenceChart');

new Chart(ctx, {
type: 'bar',
data: {
labels: @json($months),
datasets: [{
label: 'Absences',
data: @json($absenceData),
backgroundColor: '#3B82F6',
borderRadius: 6
}]
},
options: {
responsive: true,
maintainAspectRatio: false,
plugins: {
legend: {
display: false
}
}
}
});

}

});

</script>

@endsection