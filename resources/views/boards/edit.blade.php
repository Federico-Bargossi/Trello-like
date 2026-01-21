{{-- resources/views/boards/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight truncate">
                    {{ __('Modifica bacheca') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600 truncate">
                    {{ $board->name }}
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('boards.show', $board) }}"
                   class="text-sm text-gray-600 hover:text-gray-900">
                    ← Torna alla bacheca
                </a>

                <a href="{{ route('boards.index') }}"
                   class="text-sm text-gray-600 hover:text-gray-900">
                    Bacheche
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('boards.update', $board) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="name" value="Nome bacheca" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                          value="{{ old('name', $board->name) }}" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="description" value="Descrizione (opzionale)" />
                            <textarea id="description" name="description" rows="5"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="A cosa serve questa bacheca?">{{ old('description', $board->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <a href="{{ route('boards.show', $board) }}"
                               class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Annulla
                            </a>

                            <div class="flex items-center gap-3">
                                {{-- Elimina bacheca --}}
                                <form method="POST" action="{{ route('boards.destroy', $board) }}"
                                      onsubmit="return confirm('Eliminare la bacheca? Questa azione è irreversibile.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                                        Elimina bacheca
                                    </button>
                                </form>

                                <x-primary-button>
                                    Salva modifiche
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Info (opzionale) --}}
            <div class="mt-6 text-xs text-gray-500">
                Owner: <span class="font-medium text-gray-700">{{ $board->owner?->name ?? '—' }}</span> ·
                Creata: {{ $board->created_at?->format('d/m/Y H:i') }} ·
                Ultimo aggiornamento: {{ $board->updated_at?->format('d/m/Y H:i') }}
            </div>

        </div>
    </div>
</x-app-layout>
