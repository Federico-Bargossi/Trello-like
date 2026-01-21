{{-- resources/views/boards/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Le tue bacheche') }}
            </h2>

            <a href="{{ route('boards.create') }}"
               class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                + Nuova bacheca
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($boards->isEmpty())
                        <div class="text-gray-600">
                            Nessuna bacheca ancora. Clicca su <span class="font-semibold">“Nuova bacheca”</span> per iniziare.
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($boards as $board)
                                <div class="rounded-lg border border-gray-200 p-4 hover:shadow-sm transition">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a href="{{ route('boards.show', $board) }}" class="block">
                                                <h3 class="font-semibold text-gray-900 truncate">
                                                    {{ $board->name }}
                                                </h3>
                                                @if($board->description)
                                                    <p class="mt-1 text-sm text-gray-600 line-clamp-2">
                                                        {{ $board->description }}
                                                    </p>
                                                @endif
                                            </a>

                                            <div class="mt-3 text-xs text-gray-500">
                                                Owner: <span class="font-medium">{{ $board->owner?->name ?? '—' }}</span><br>
                                                Aggiornata: {{ $board->updated_at?->format('d/m/Y H:i') }}
                                            </div>
                                        </div>

                                        @if(auth()->id() === $board->owner_id)
                                            <div class="flex items-center gap-2 shrink-0">
                                                <a href="{{ route('boards.edit', $board) }}"
                                                   class="text-sm text-gray-600 hover:text-gray-900">
                                                    Modifica
                                                </a>

                                                <form method="POST" action="{{ route('boards.destroy', $board) }}"
                                                      onsubmit="return confirm('Eliminare la bacheca? Questa azione è irreversibile.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                                        Elimina
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-4">
                                        <a href="{{ route('boards.show', $board) }}"
                                           class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                            Apri →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
