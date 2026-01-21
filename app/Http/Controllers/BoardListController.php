<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\BoardList;
use Illuminate\Http\Request;

class BoardListController extends Controller
{
    public function store(Request $request, Board $board)
    {
        $this->authorize('view', $board);

        $data = $request->validate([
            'title' => ['required','string','max:120'],
        ]);

        $nextPos = (int) $board->lists()->max('position') + 1;

        $board->lists()->create([
            'title' => $data['title'],
            'position' => $nextPos,
        ]);

        return back();
    }

    public function update(Request $request, BoardList $list)
    {
        $this->authorize('view', $list->board);

        $data = $request->validate([
            'title' => ['required','string','max:120'],
        ]);

        $list->update($data);
        return back();
    }

    public function destroy(BoardList $list)
    {
        $this->authorize('view', $list->board);

        $list->delete();
        return back();
    }
}
