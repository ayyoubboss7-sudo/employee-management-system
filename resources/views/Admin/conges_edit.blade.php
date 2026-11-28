@extends('layouts.dashboard')

@section('title', 'Modifier Congé')

@section('content')

    <div class="max-w-lg mx-auto mt-8">

        <div class="bg-white rounded-3xl shadow-2xl p-8">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Modifier Congé</h2>
                <i data-feather="edit" class="w-6 h-6 text-green-600"></i>
            </div>

            @if (auth()->check() && auth()->user()->role->name == 'admin')

                <form action="{{ route('conges.update', $conge->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Employee -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Employé</label>
                        <select name="employee_id"
                            class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">

                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $conge->employee_id == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Date Début -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Date Début</label>
                        <input type="date" name="date_debut" value="{{ $conge->date_debut }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
                    </div>

                    <!-- Date Fin -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Date Fin</label>
                        <input type="date" name="date_fin" value="{{ $conge->date_fin }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            Type de congé
                        </label>

                        <div class="relative">
                            <select name="type_conge"
                                class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">

                                <option value="annuel"
                                    {{ old('type_conge', $conge->type_conge) == 'annuel' ? 'selected' : '' }}>
                                    Annuel
                                </option>

                                <option value="maladie"
                                    {{ old('type_conge', $conge->type_conge) == 'maladie' ? 'selected' : '' }}>
                                    Maladie
                                </option>

                                <option value="exceptionnel"
                                    {{ old('type_conge', $conge->type_conge) == 'exceptionnel' ? 'selected' : '' }}>
                                    Exceptionnel
                                </option>

                            </select>

                            <!-- Icon -->
                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-gray-500">
                                <i data-feather="chevron-down" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-end gap-4">

                        <a href="{{ route('conges.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-xl shadow transition">
                            Annuler
                        </a>

                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-xl shadow flex items-center gap-2 transition">
                            <i data-feather="check" class="w-4 h-4"></i>
                            Sauvegarder
                        </button>

                    </div>

                </form>
            @else
                <p class="text-red-500 font-medium mt-4 text-center">Vous n'avez pas la permission de modifier cette
                    absence.</p>
            @endif

        </div>

    </div>

@endsection
