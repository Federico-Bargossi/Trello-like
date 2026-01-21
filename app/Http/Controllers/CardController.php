<?php

namespace App\Http\Controllers;

use App\Models\BoardList;
use App\Models\Card;
use Illuminate\Http\Request;


class CardController extends Controller
{
    public function store(Request $request, BoardList $list)
    {
        $this->authorize('view', $list->board);

        $data = $request->validate([
            'title' => ['required','string','max:160'],
        ]);

        $nextPos = (int) $list->cards()->max('position') + 1;

        $list->cards()->create([
            'title' => $data['title'],
            'position' => $nextPos,
        ]);

        return back();
    }

    public function update(Request $request, Card $card)
    {
        $this->authorize('view', $card->list->board);

        $data = $request->validate([
            'title' => ['required','string','max:160'],
            'description' => ['nullable','string','max:5000'],
            'due_date' => ['nullable','date'],
        ]);

        $card->update($data);
        return back();
    }

    public function destroy(Card $card)
    {
        $this->authorize('view', $card->list->board);

        $card->delete();
        return back();
    }
}
