<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReorderController extends Controller
{
    public function lists(Request $request, Board $board)
    {
        $this->authorize('view', $board);

        $data = $request->validate([
            'list_ids' => ['required', 'array'],
            'list_ids.*' => ['integer', 'exists:lists,id'],
        ]);

        DB::transaction(function () use ($board, $data) {
            foreach ($data['list_ids'] as $pos => $id) {
                BoardList::where('id', $id)
                    ->where('board_id', $board->id)
                    ->update(['position' => $pos]);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function cards(Request $request, Board $board)
    {
        $this->authorize('view', $board);

        $data = $request->validate([
            'moves' => ['required', 'array'],
            'moves.*.card_id' => ['required', 'integer', 'exists:cards,id'],
            'moves.*.to_list_id' => ['required', 'integer', 'exists:lists,id'],
            'moves.*.position' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($board, $data) {
            $boardListIds = $board->lists()->pluck('id');

            foreach ($data['moves'] as $m) {
                $toList = BoardList::where('id', $m['to_list_id'])
                    ->where('board_id', $board->id)
                    ->firstOrFail();

                Card::where('id', $m['card_id'])
                    ->whereIn('list_id', $boardListIds)
                    ->update([
                        'list_id' => $toList->id,
                        'position' => $m['position'],
                    ]);
            }
        });

        return response()->json(['ok' => true]);
    }
}
