<?php

namespace App\Http\Controllers;

use App\Models\BoardList;
use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index(Request $request)
    {
        $boards = $request->user()
            ->boards()
            ->with('owner')
            ->latest()
            ->get();

        // includi anche le owner boards se vuoi:
        $owned = $request->user()->ownedBoards()->latest()->get();

        return view('boards.index', [
            'boards' => $boards->merge($owned)->unique('id')->values()
        ]);
    }

    public function create()
    {
        return view('boards.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'description' => ['nullable','string','max:2000'],
        ]);

        $board = Board::create([
            ...$data,
            'owner_id' => $request->user()->id,
        ]);

        // l'owner è anche "member" in pivot (comodo per query unificate)
        $board->members()->syncWithoutDetaching([
            $request->user()->id => ['role' => 'owner']
        ]);

        return redirect()->route('boards.show', $board);
    }

    public function show(Board $board)
    {
        $this->authorize('view', $board);

        $board->load(['lists' => fn($q) => $q->orderBy('position')->with(['cards' => fn($c) => $c->orderBy('position')])]);

        return view('boards.show', compact('board'));
    }

    public function edit(Board $board)
    {
        $this->authorize('update', $board);
        return view('boards.edit', compact('board'));
    }

    public function update(Request $request, Board $board)
    {
        $this->authorize('update', $board);

        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'description' => ['nullable','string','max:2000'],
        ]);

        $board->update($data);

        return redirect()->route('boards.show', $board);
    }

    public function destroy(Board $board)
    {
        $this->authorize('delete', $board);
        $board->delete();

        return redirect()->route('boards.index');
    }
}
