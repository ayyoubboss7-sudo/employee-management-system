@extends('layouts.dashboard')

@section('title','Salaires')

@section('content')

<div class="space-y-6">

<!-- HEADER -->
<div class="flex justify-between items-center">

<h2 class="text-2xl font-bold flex items-center gap-2">
<i data-feather="dollar-sign"></i>
Salary Management
</h2>

<form id="generateForm" method="POST" action="{{ route('salaires.generate') }}">
@csrf

<button type="button"
onclick="confirmGenerate()"
class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2">

<i data-feather="zap"></i>
Generate Salaries

</button>

</form>


</button>

</div>


<!-- STATS CARDS -->
<div class="grid grid-cols-3 gap-4">

<div class="bg-white p-5 rounded-xl shadow flex items-center gap-4">

<div class="bg-blue-100 p-3 rounded-lg">
<i data-feather="users" class="text-blue-600"></i>
</div>

<div>
<p class="text-gray-500 text-sm">Employees</p>
<p class="text-xl font-bold">{{ $salaires->count() }}</p>
</div>

</div>


<div class="bg-white p-5 rounded-xl shadow flex items-center gap-4">

<div class="bg-green-100 p-3 rounded-lg">
<i data-feather="dollar-sign" class="text-green-600"></i>
</div>

<div>
<p class="text-gray-500 text-sm">Total Salaries</p>
<p class="text-xl font-bold">
{{ $salaires->sum('montant') }} DH
</p>
</div>

</div>


<div class="bg-white p-5 rounded-xl shadow flex items-center gap-4">

<div class="bg-purple-100 p-3 rounded-lg">
<i data-feather="calendar" class="text-purple-600"></i>
</div>

<div>
<p class="text-gray-500 text-sm">Current Year</p>
<p class="text-xl font-bold">{{ date('Y') }}</p>
</div>

</div>

</div>


<!-- TABLE -->
<div class="bg-white rounded-2xl shadow overflow-hidden">

<table class="w-full text-sm text-left">

<thead class="bg-gray-100 text-gray-600">
<tr>

<th class="p-4">Employee</th>

<th class="p-4">Month</th>

<th class="p-4">Year</th>

<th class="p-4">Salary</th>

</tr>
</thead>

<tbody>

@forelse($salaires as $salaire)

<tr class="border-t hover:bg-gray-50">

<!-- EMPLOYEE -->
<td class="p-4">

<div class="flex items-center gap-3">

<div class="w-9 h-9 bg-blue-500 text-white flex items-center justify-center rounded-full text-sm font-bold">

{{ strtoupper(substr($salaire->employee->nom,0,1)) }}

</div>

<div>

<p class="font-semibold">
{{ $salaire->employee->nom }} {{ $salaire->employee->prenom }}
</p>

<p class="text-xs text-gray-500">
{{ $salaire->employee->poste }}
</p>

</div>

</div>

</td>

<!-- MONTH -->
<td class="p-4">

<span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">

{{ $salaire->mois }}

</span>

</td>

<!-- YEAR -->
<td class="p-4">

{{ $salaire->annee }}

</td>

<!-- SALARY -->
<td class="p-4 font-bold text-green-600">

{{ $salaire->montant }} DH

</td>

</tr>

@empty

<tr>

<td colspan="4"
class="text-center p-6 text-gray-500">

No salaries found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>


<!-- SWEET ALERT GENERATE -->
<script>

function generateSalary(){

Swal.fire({

title: 'Generate Salaries?',
text: "This will calculate salaries for employees.",
icon: 'question',
showCancelButton: true,
confirmButtonColor: '#16a34a',
cancelButtonColor: '#d33',
confirmButtonText: 'Yes Generate'

}).then((result)=>{

if(result.isConfirmed){

Swal.fire(
'Generated!',
'Salaries generated successfully.',
'success'
)

}

})

}

</script>
<script>

function confirmGenerate(){

Swal.fire({

title:'Generate Salaries?',
text:'This will calculate salaries for all employees',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#16a34a',
cancelButtonColor:'#d33',
confirmButtonText:'Yes Generate'

}).then((result)=>{

if(result.isConfirmed){

document.getElementById('generateForm').submit();

}

})

}

</script>
@if(session('success'))

<script>

Swal.fire({
icon:'success',
title:'Success',
text:"{{ session('success') }}",
timer:2000,
showConfirmButton:false
})

</script>

@endif

@endsection