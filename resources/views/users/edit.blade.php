@extends('layouts.dashboard')

@section('title','Edit User')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

<!-- HEADER -->
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold flex items-center gap-2">
        <i data-feather="edit"></i>
        Edit User
    </h2>

    <!-- RETOUR -->
    <a href="{{ route('users.index') }}" 
       class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
        <i data-feather="arrow-left"></i>
        Retour
    </a>
</div>

<form id="update-form" method="POST" action="{{ route('users.update',$user->id) }}">
@csrf
@method('PUT')

<!-- NAME -->
<div class="mb-4">
    <label class="block text-sm text-gray-600 mb-1">Name</label>
    <div class="flex items-center gap-2 border rounded p-2 bg-gray-100">
        <i data-feather="user"></i>
        <input type="text" value="{{ $user->name }}" disabled class="bg-transparent w-full outline-none">
    </div>
</div>

<!-- EMAIL -->
<div class="mb-4">
    <label class="block text-sm text-gray-600 mb-1">Email</label>
    <div class="flex items-center gap-2 border rounded p-2 bg-gray-100">
        <i data-feather="mail"></i>
        <input type="text" value="{{ $user->email }}" disabled class="bg-transparent w-full outline-none">
    </div>
</div>

<!-- ROLE (editable) -->
<div class="mb-6">
    <label class="block text-sm text-gray-600 mb-1">Role</label>
    <div class="flex items-center gap-2 border rounded p-2">
        <i data-feather="shield"></i>

        <select name="role_id" class="w-full outline-none">

            @foreach($roles as $role)
            <option value="{{ $role->id }}" 
            {{ $user->role_id == $role->id ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
            @endforeach

        </select>
    </div>
</div>

<!-- BUTTON -->
<button type="button"
    onclick="confirmUpdate()"
    class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 flex items-center justify-center gap-2">
    
    <i data-feather="save"></i>
    Update Role
</button>

</form>

</div>
<script>
function confirmUpdate(){

Swal.fire({
    title: 'Are you sure?',
    text: "Do you want to update this user role?",
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#2563eb',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, update it!'
}).then((result) => {

    if (result.isConfirmed) {
        document.getElementById('update-form').submit();
    }

});

}
</script>
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Updated!',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif
@endsection