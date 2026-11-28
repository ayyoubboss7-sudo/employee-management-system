@extends('layouts.dashboard')

@section('title','Users')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow">

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">

    <h2 class="text-xl font-bold flex items-center gap-2">
        <i data-feather="users"></i>
        Users Management
    </h2>

    <!-- SEARCH -->
    <form method="GET" class="flex gap-2">
        <div class="flex items-center border rounded px-2">
            <i data-feather="search" class="w-4 text-gray-400"></i>
            <input type="text" name="search" placeholder="Search users..."
                class="px-2 py-1 outline-none">
        </div>

        <button class="bg-blue-600 text-white px-4 rounded hover:bg-blue-700">
            Search
        </button>
    </form>

</div>

<!-- TABLE -->
<div class="overflow-x-auto">

<table class="w-full table-fixed text-sm">

<thead class="bg-gray-100 text-gray-600">
<tr>
    <th class="p-3 w-16">#</th>
    <th class="p-3">User</th>
    <th class="p-3 w-40">Role</th>
    <th class="p-3 w-32 text-center">Actions</th>
</tr>
</thead>

<tbody>

@forelse($users as $user)

<tr class="border-b hover:bg-gray-50 transition duration-200">

<td class="p-3">{{ $user->id }}</td>

<!-- USER INFO -->
<td class="p-3">
    <div class="flex items-center gap-3">
        
        <!-- AVATAR -->
        <div class="w-9 h-9 flex items-center justify-center 
        bg-gradient-to-r from-blue-500 to-indigo-600 
        text-white rounded-full text-sm font-bold">
            {{ strtoupper(substr($user->name,0,1)) }}
        </div>

        <div>
            <p class="font-semibold">{{ $user->name }}</p>
            <p class="text-gray-500 text-xs">{{ $user->email }}</p>
        </div>

    </div>
</td>

<!-- ROLE -->
<td class="p-3">

@php
    $roleName = strtolower($user->role->name);
@endphp

@if($roleName == 'admin')
    <span class="flex items-center gap-1 bg-red-100 text-red-600 px-2 py-1 rounded text-xs w-fit">
        <i data-feather="shield" class="w-3 h-3"></i> Admin
    </span>
@elseif($roleName == 'rh')
    <span class="flex items-center gap-1 bg-green-100 text-green-600 px-2 py-1 rounded text-xs w-fit">
        <i data-feather="briefcase" class="w-3 h-3"></i> RH
    </span>
@else
    <span class="flex items-center gap-1 bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs w-fit">
        <i data-feather="user" class="w-3 h-3"></i> Employee
    </span>
@endif

</td>

<!-- ACTIONS -->
<td class="p-3">
    <div class="flex justify-center gap-3">

        <!-- EDIT -->
        <a href="{{ route('users.edit',$user->id) }}"
           class="w-9 h-9 flex items-center justify-center 
           bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition">
            <i data-feather="edit" class="w-4 h-4"></i>
        </a>

        <!-- DELETE -->
        <form id="delete-form-{{ $user->id }}" 
              action="{{ route('users.destroy',$user->id) }}" 
              method="POST">
            @csrf
            @method('DELETE')

            <button type="button"
                onclick="confirmDelete({{ $user->id }})"
                class="w-9 h-9 flex items-center justify-center 
                bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                <i data-feather="trash-2" class="w-4 h-4"></i>
            </button>
        </form>

    </div>
</td>

</tr>

@empty

<tr>
<td colspan="4" class="text-center p-6 text-gray-500">
    No users found
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

<!-- PAGINATION -->
<div class="mt-6">
    {{ $users->links() }}
</div>

</div>

<!-- DELETE CONFIRMATION -->
<script>
function confirmDelete(id){

Swal.fire({
    title: 'Are you sure?',
    text: "This user will be deleted!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#2563eb',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
}).then((result) => {

    if (result.isConfirmed) {
        document.getElementById('delete-form-' + id).submit();
    }

});

}
</script>

<!-- SUCCESS MESSAGE -->
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@endsection