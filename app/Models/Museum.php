<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Museum extends Model
{
    protected $fillable = ['name'];

    public function exhibitions()
    {
        return $this->hasMany(Exhibition::class);
    }
}
