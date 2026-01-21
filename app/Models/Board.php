<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    protected $fillable = ['name', 'description', 'owner_id'];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }

    public function members()
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    public function lists() { return $this->hasMany(BoardList::class, 'board_id'); }
}
