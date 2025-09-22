<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    public function Statuses()
    {
        return $this->belongsTo(status::class);
    }
    public function users()
    {
        return$this->hasMany(User::class);

    }
}
