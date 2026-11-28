@extends('layouts.dashboard')

@section('title', 'Ajouter Congé')

@section('content')

    <div class="max-w-lg mx-auto mt-10">
        <div class="bg-white rounded-3xl shadow-2xl p-8">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Ajouter Congé</h2>
                <i data-feather="calendar" class="w-6 h-6 text-blue-600"></i>
            </div>

            <form action="{{ route('conges.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Employee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Employé</label>
                    <select name="employee_id"
                        class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
                        <option value=""disabled selected>-- Choisir un employé --</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->nom }}</option>
                        @endforeach
                    </select>
                </div>


                <!-- Date début -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                    <input type="date" name="date_debut"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Date fin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                    <input type="date" name="date_fin"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <!-- Type Congé -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type de congé</label>
                    <select name="type_conge"
                        class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
                        <option value="" disabled selected>-- Choisir le type --</option>
                        <option value="annuel">Annuel</option>
                        <option value="maladie">Maladie</option>
                        <option value="exceptionnel">Exceptionnel</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end gap-4">

                    <a href="{{ route('conges.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-xl shadow transition">Annuler</a>


                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-xl shadow flex items-center gap-2 transition">
                        <i data-feather="plus" class="w-4 h-4"></i> Ajouter
                    </button>

                </div>

            </form>

        </div>
    </div>

    <script>
        feather.replace()
    </script>

@endsection
