<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
    public function Bussinesses()
    {
        return$this->belongsTo(Bussiness::class);

    }
    
}
