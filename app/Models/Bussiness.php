<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bussiness extends Model
{
    public function Plans()
    {
        return $this->belongsTo(plan::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }
    public function appointments()
    {
        return$this->belongsTo(Appointment::class);

    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function Statuses()
    {
        return $this->belongsTo(status::class);
    }
    public function customizations()
    {
        return$this->hasMany(Customization::class);

    }
}
