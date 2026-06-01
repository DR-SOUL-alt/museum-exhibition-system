<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date',
        'museum_id'
    ];

    public function museum()
    {
        return $this->belongsTo(Museum::class);
    }
}
