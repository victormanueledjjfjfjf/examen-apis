<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    public function users()
    {
        return $this->belongsTo(User::class);
    }
    public function appointments()
    {
        return$this->belongsTo(Appointment::class);

    }
}
