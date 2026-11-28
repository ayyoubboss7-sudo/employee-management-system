@extends('layouts.dashboard')

@section('title', 'Détails Congé')

@section('content')

    <div class="max-w-md mx-auto mt-8">

        <div class="bg-white rounded-3xl shadow-2xl p-8">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Détails du Congé</h2>
                <i data-feather="eye" class="w-6 h-6 text-blue-600"></i>
            </div>

            <!-- Content -->
            <div class="space-y-4 text-gray-700">

                <p>
                    <strong>Employé:</strong>
                    <span class="text-gray-900 font-medium">
                        {{ $conge->employee->nom ?? 'N/A' }}
                    </span>
                </p>

                <p>
                    <strong>Date début:</strong>
                    <span class="text-gray-900">{{ $conge->date_debut }}</span>
                </p>

                <p>
                    <strong>Date fin:</strong>
                    <span class="text-gray-900">{{ $conge->date_fin }}</span>
                </p>

                <p>
                    <strong>Type:</strong>
                    <span class="text-gray-900">{{ $conge->type_conge ?? 'N/A' }}</span>
                </p>

                <!-- Statut -->
                <p>
                    <strong>Statut:</strong>
                    @if ($conge->statut == 'en_attente')
                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-semibold">
                            ⏳ En attente
                        </span>
                    @elseif ($conge->statut == 'accepte')
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold">
                            ✅ Accepté
                        </span>
                    @elseif ($conge->statut == 'refuse')
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-semibold">
                            ❌ Refusé
                        </span>
                    @endif
                </p>

            </div>

            <!-- Retour Button -->
            <a href="{{ route('conges.index') }}"
                class="mt-6 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-xl shadow transition">
                ⬅ Retour
            </a>

        </div>

    </div>

@endsection
