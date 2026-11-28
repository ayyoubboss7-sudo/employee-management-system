@extends('layouts.dashboard')

@section('title', 'Détails Absence')

@section('content')
    <div class="max-w-md mx-auto mt-8">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Détails de l'Absence</h2>
                <i data-feather="eye" class="w-6 h-6 text-blue-600"></i>
            </div>

            <div class="space-y-4 text-gray-700">
                <p><strong>Employé:</strong> {{ $absence->employee->nom }}</p>
                <p><strong>Date Début:</strong> {{ $absence->date_absence }}</p>
                <p><strong>Date Fin:</strong> {{ $absence->date_fin ?? '-' }}</p>
                <p><strong>Justification:</strong> {{ $absence->justification ?? 'Aucune' }}</p>
                <p><strong>Statut:</strong>
                    @if ($absence->statut == 'en_attente')
                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-semibold">En
                            attente</span>
                    @elseif($absence->statut == 'accepte')
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-semibold">Accepté</span>
                    @elseif($absence->statut == 'refuse')
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-semibold">Refusé</span>
                    @endif
                </p>
            </div>

            <a href="{{ route('absences.index') }}"
                class="mt-6 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-xl shadow transition">
                ⬅ Retour
            </a>
        </div>
    </div>
@endsection
