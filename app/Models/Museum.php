<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Museum extends Model
{
    protected $fillable = [
        'name',
        'city',
        'description',
        'user_id',
    ];

    public function exhibitions()
    {
        return $this->hasMany(Exhibition::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
