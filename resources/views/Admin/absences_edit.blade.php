@extends('layouts.dashboard')

@section('title', 'Modifier Absence')

@section('content')
    <div class="max-w-lg mx-auto mt-8">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Modifier Absence</h2>
                <i data-feather="edit" class="w-6 h-6 text-green-600"></i>
            </div>

            @if (auth()->check() && auth()->user()->role->name == 'admin')
                <form action="{{ route('absences.update', $absence->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Date Début</label>
                        <input type="date" name="date_absence" value="{{ $absence->date_absence }}"
                            class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Date Fin</label>
                        <input type="date" name="date_fin" value="{{ $absence->date_fin }}"
                            class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Justification</label>
                        <textarea name="justification" rows="4"
                            class="appearance-none w-full border border-gray-300 rounded-xl px-4 py-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
{{ $absence->justification }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('absences.index') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-2 rounded-xl shadow transition">Annuler</a>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-xl shadow flex items-center gap-2 transition">
                            <i data-feather="check" class="w-4 h-4"></i> Sauvegarder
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
