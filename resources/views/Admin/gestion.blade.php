@extends('layouts.dashboard')

@section('title', 'Gestion des Congés')

@section('content')

    <div class="p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Congés</h2>

            @if (auth()->user()->role->name === 'admin')
                <a href="{{ route('conges.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-xl shadow flex items-center gap-2 transition">
                    ➕ Ajouter Congé
                </a>
            @endif
        </div>

        <div class="overflow-x-auto bg-white rounded-2xl shadow p-4">

            @if ($conges->count() > 0)

                <table class="w-full text-left divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3">Employé</th>
                            <th class="p-3">Date début</th>
                            <th class="p-3">Date fin</th>
                            <th class="p-3">Type</th>
                            <th class="p-3">Statut</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($conges as $conge)
                            {{-- ✅ Employee: يشوف غير ديالو --}}
                            @if (auth()->user()->role->name === 'employee' && $conge->employee_id != auth()->user()->employee->id)
                                @continue
                            @endif

                            <tr class="hover:bg-gray-50 transition">

                                <!-- Employee -->
                                <td class="p-3 font-medium text-gray-800">
                                    {{ $conge->employee->nom ?? 'N/A' }}
                                </td>

                                <td class="p-3 text-gray-700">{{ $conge->date_debut }}</td>
                                <td class="p-3 text-gray-700">{{ $conge->date_fin }}</td>

                                <td class="p-3 text-gray-700">
                                    {{ $conge->type_conge ?? 'N/A' }}
                                </td>

                                <!-- Statut -->
                                <td class="p-3">
                                    @if ($conge->statut == 'en_attente')
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                            ⏳ En attente
                                        </span>
                                    @elseif ($conge->statut == 'accepte')
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                            ✅ Accepté
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                            ❌ Refusé
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="p-3">
                                    <div class="flex items-center gap-2">

                                        <!-- Voir -->
                                        <a href="{{ route('conges.show', $conge->id) }}"
                                            class="px-3 py-1 text-xs text-white bg-blue-500 hover:bg-blue-600 rounded-lg shadow">
                                            👁 Voir
                                        </a>

                                        {{-- ✅ Edit: غير admin --}}
                                        @if (auth()->user()->role->name === 'admin')
                                            <a href="{{ route('conges.edit', $conge->id) }}"
                                                class="px-3 py-1 text-xs text-white bg-indigo-500 hover:bg-indigo-600 rounded-lg shadow">
                                                ✏️ Edit
                                            </a>
                                        @endif

                                        {{-- ✅ RH --}}
                                        @if (in_array(auth()->user()->role->name, ['admin', 'rh']))
                                            <form action="{{ route('conges.accept', $conge->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" @if ($conge->statut != 'en_attente') disabled @endif
                                                    class="px-3 py-1 text-xs text-white bg-green-500 rounded-lg disabled:bg-gray-300">
                                                    ✔
                                                </button>
                                            </form>

                                            <form action="{{ route('conges.refuse', $conge->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" @if ($conge->statut != 'en_attente') disabled @endif
                                                    class="px-3 py-1 text-xs text-white bg-red-500 rounded-lg disabled:bg-gray-300">
                                                    ✖
                                                </button>
                                            </form>
                                        @endif

                                        {{-- ✅ Delete: غير admin --}}
                                        @if (auth()->user()->role && in_array(auth()->user()->role->name, ['admin', 'rh']))
                                            <form action="{{ route('conges.destroy', $conge->id) }}" method="POST"
                                                onsubmit="return confirm('Supprimer ce congé ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-3 py-1 text-xs text-white bg-red-600 hover:bg-red-700 rounded-lg">
                                                    🗑
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>
            @else
                <div class="text-center py-10 text-gray-500">
                    <p class="text-lg font-medium">Aucun congé trouvé</p>
                </div>
            @endif

        </div>

    </div>

@endsection
