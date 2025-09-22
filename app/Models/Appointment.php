<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public function Statuses()
    {
        return $this->belongsTo(status::class);
    }
    public function services()
    {
        return$this->belongsTo(Service::class);

    }
    public function bussinesses()
    {
        return$this->hasMany(Bussiness::class);

    }
    public function users()
    {
        return$this->belongsTo(User::class);

    }
    
}
