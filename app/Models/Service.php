<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function Statuses()
    {
        return $this->belongsTo(status::class);
    }
    public function categories()
    {
        return $this->belongsTo(Category::class);
    }
    public function appointments()
    {
        return $this->hasMany(Appointmen::class);
    }
}
