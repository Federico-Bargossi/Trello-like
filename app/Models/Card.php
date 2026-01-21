<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['list_id', 'title', 'description', 'position', 'due_date'];
    protected $casts = ['due_date' => 'date'];

    public function list() { return $this->belongsTo(BoardList::class, 'list_id'); }
}
