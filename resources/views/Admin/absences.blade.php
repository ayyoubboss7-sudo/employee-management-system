@extends('layouts.dashboard')

@section('title', 'Liste des Absences')

@section('content')

    <div class="p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Absences</h2>

            @if (auth()->user()->role->name === 'admin')
                <a href="{{ route('absences.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-xl shadow flex items-center gap-2 transition">
                    ➕ Ajouter Absence
                </a>
            @endif
        </div>

        <div class="overflow-x-auto bg-white rounded-2xl shadow p-4">

            @if ($absences->count() > 0)

                <table class="w-full text-left divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3">Employé</th>
                            <th class="p-3">Date Début</th>
                            <th class="p-3">Date Fin</th>
                            <th class="p-3">Justification</th>
                            <th class="p-3">Statut</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($absences as $absence)
                            {{-- ✅ Employee: يشوف غير ديالو --}}
                            @if (auth()->user()->role->name === 'employee' && $absence->employee_id != auth()->user()->employee->id)
                                @continue
                            @endif

                            <tr class="hover:bg-gray-50 transition">

                                <!-- Employee -->
                                <td class="p-3 font-medium text-gray-800">
                                    {{ $absence->employee->nom ?? 'Employé supprimé' }}
                                </td>

                                <td class="p-3 text-gray-700">{{ $absence->date_absence }}</td>
                                <td class="p-3 text-gray-700">{{ $absence->date_fin ?? '-' }}</td>
                                <td class="p-3 text-gray-700">{{ $absence->justification ?? 'Aucune' }}</td>

                                <!-- Statut -->
                                <td class="p-3">
                                    @if ($absence->statut == \App\Models\Absence::STATUS_PENDING)
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                            ⏳ En attente
                                        </span>
                                    @elseif ($absence->statut == \App\Models\Absence::STATUS_ACCEPTED)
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
                                        <a href="{{ route('absences.show', $absence->id) }}"
                                            class="px-3 py-1 text-xs text-white bg-blue-500 hover:bg-blue-600 rounded-lg shadow">
                                            👁 Voir
                                        </a>

                                        {{-- ✅ Edit: غير admin --}}
                                        @if (auth()->user()->role->name === 'admin')
                                            <a href="{{ route('absences.edit', $absence->id) }}"
                                                class="px-3 py-1 text-xs text-white bg-indigo-500 hover:bg-indigo-600 rounded-lg shadow">
                                                ✏️ Edit
                                            </a>
                                        @endif

                                        {{-- ✅ RH --}}
                                        @if (in_array(auth()->user()->role->name, ['admin', 'rh']))
                                            <form action="{{ route('absences.accept', $absence->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" @if ($absence->statut != \App\Models\Absence::STATUS_PENDING) disabled @endif
                                                    class="px-3 py-1 text-xs text-white bg-green-500 rounded-lg disabled:bg-gray-300">
                                                    ✔
                                                </button>
                                            </form>

                                            <form action="{{ route('absences.refuse', $absence->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" @if ($absence->statut != \App\Models\Absence::STATUS_PENDING) disabled @endif
                                                    class="px-3 py-1 text-xs text-white bg-red-500 rounded-lg disabled:bg-gray-300">
                                                    ✖
                                                </button>
                                            </form>
                                        @endif

                                        {{-- ✅ Delete: غير admin --}}
                                        @if (in_array(auth()->user()->role->name, ['admin', 'rh']))
                                            <form action="{{ route('absences.destroy', $absence->id) }}" method="POST"
                                                onsubmit="return confirm('Supprimer cette absence ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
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
                    <i data-feather="inbox" class="w-10 h-10 mx-auto mb-3"></i>
                    <p class="text-lg font-medium">Aucune absence trouvée</p>
                </div>

            @endif

        </div>

    </div>

@endsection
