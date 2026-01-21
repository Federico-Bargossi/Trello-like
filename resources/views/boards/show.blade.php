{{-- resources/views/boards/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight truncate">
                    {{ $board->name }}
                </h2>
                @if ($board->description)
                    <p class="mt-1 text-sm text-gray-600">{{ $board->description }}</p>
                @endif
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('boards.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    ← Bacheche
                </a>

                @if (auth()->id() === $board->owner_id)
                    <a href="{{ route('boards.edit', $board) }}"
                        class="inline-flex items-center rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Modifica bacheca
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Aggiungi lista --}}
            <div class="mb-4 bg-white shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form method="POST" action="{{ route('lists.store', $board) }}"
                        class="flex flex-col sm:flex-row gap-3">
                        @csrf
                        <div class="flex-1">
                            <x-text-input name="title" type="text" class="w-full"
                                placeholder="Titolo nuova lista (es. To Do)" />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>
                        <x-primary-button class="justify-center">
                            + Aggiungi lista
                        </x-primary-button>
                    </form>
                </div>
            </div>

            {{-- Liste (scroll orizzontale) --}}
            <div class="overflow-x-auto pb-4">
                <div id="lists-container" class="flex gap-4 min-w-full" data-board-id="{{ $board->id }}">
                    @forelse($board->lists as $list)
                        <div class="w-80 shrink-0 rounded-lg bg-gray-50 border border-gray-200 shadow-sm overflow-visible max-h-[70vh] flex flex-col"
                            data-list-id="{{ $list->id }}">
                            {{-- Header lista --}}
                            <div class="p-3 border-b border-gray-200 bg-gray-50 sticky top-0 z-10">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-semibold text-gray-900 truncate">
                                            {{ $list->title }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $list->cards->count() }} card
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        {{-- Rinominare lista (toggle semplice) --}}
                                        <details class="relative">
                                            <summary
                                                class="cursor-pointer text-sm text-gray-600 hover:text-gray-900 select-none">
                                                Rinomina
                                            </summary>
                                            <div class="fixed left-1/2 top-24 -translate-x-1/2 w-[22rem] max-w-[90vw] rounded-md border bg-white p-3 shadow-lg z-50">
                                                <form method="POST" action="{{ route('lists.update', $list) }}"
                                                    class="space-y-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <x-input-label value="Titolo" />
                                                    <x-text-input name="title" type="text" class="w-full"
                                                        value="{{ $list->title }}" />
                                                    <div class="flex justify-end gap-2">
                                                        <button type="button"
                                                            onclick="this.closest('details').removeAttribute('open')"
                                                            class="text-sm text-gray-600 hover:text-gray-900">
                                                            Chiudi
                                                        </button>
                                                        <x-primary-button>Salva</x-primary-button>
                                                    </div>
                                                </form>
                                            </div>
                                        </details>

                                        {{-- Elimina lista --}}
                                        <form method="POST" action="{{ route('lists.destroy', $list) }}"
                                            onsubmit="return confirm('Eliminare la lista e tutte le sue card?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                                Elimina
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Cards --}}
                            <div class="p-3 overflow-y-auto">
                                <div class="space-y-2" data-cards-container data-list-id="{{ $list->id }}">
                                    @foreach ($list->cards as $card)
                                        <div class="rounded-md bg-white border border-gray-200 p-3 shadow-sm"
                                            data-card-id="{{ $card->id }}">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="min-w-0">
                                                    <div class="text-sm font-semibold text-gray-900 break-words">
                                                        {{ $card->title }}
                                                    </div>

                                                    @if ($card->due_date)
                                                        <div class="mt-1 text-xs text-gray-500">
                                                            Scadenza: {{ $card->due_date->format('d/m/Y') }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-2 shrink-0">
                                                    {{-- Modifica card (details) --}}
                                                    <details class="relative">
                                                        <summary
                                                            class="cursor-pointer text-sm text-gray-600 hover:text-gray-900 select-none">
                                                            Modifica
                                                        </summary>
                                                        <div class="fixed left-1/2 top-24 -translate-x-1/2 w-[26rem] max-w-[90vw] rounded-md border bg-white p-3 shadow-lg z-50">
                                                            <form method="POST"
                                                                action="{{ route('cards.update', $card) }}"
                                                                class="space-y-3">
                                                                @csrf
                                                                @method('PATCH')

                                                                <div>
                                                                    <x-input-label value="Titolo" />
                                                                    <x-text-input name="title" type="text"
                                                                        class="w-full" value="{{ $card->title }}" />
                                                                </div>

                                                                <div>
                                                                    <x-input-label value="Descrizione" />
                                                                    <textarea name="description" rows="3"
                                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                                        placeholder="Dettagli...">{{ $card->description }}</textarea>
                                                                </div>

                                                                <div>
                                                                    <x-input-label value="Scadenza (opzionale)" />
                                                                    <x-text-input name="due_date" type="date"
                                                                        class="w-full"
                                                                        value="{{ $card->due_date?->format('Y-m-d') }}" />
                                                                </div>

                                                                <div class="flex justify-end gap-2">
                                                                    <button type="button"
                                                                        onclick="this.closest('details').removeAttribute('open')"
                                                                        class="text-sm text-gray-600 hover:text-gray-900">
                                                                        Chiudi
                                                                    </button>
                                                                    <x-primary-button>Salva</x-primary-button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </details>

                                                    {{-- Elimina card --}}
                                                    <form method="POST" action="{{ route('cards.destroy', $card) }}"
                                                        onsubmit="return confirm('Eliminare questa card?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-sm text-red-600 hover:text-red-800">
                                                            ✕
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Aggiungi card --}}
                                <div class="mt-3">
                                    <form method="POST" action="{{ route('cards.store', $list) }}" class="flex gap-2">
                                        @csrf
                                        <input type="text" name="title"
                                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            placeholder="+ Nuova card" />
                                        <button type="submit"
                                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                                            Aggiungi
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    @empty
                        <div class="text-gray-600">
                            Non ci sono liste ancora. Usa il form sopra per crearne una.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
