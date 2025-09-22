<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class status extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'grupo',
    ];
    

    // LISTAS BLANCAS
    protected $allowIncluded = ['plans', 'categories','appointments','services', 'users'];
    protected $allowFilter = ['id', 'nombre', 'descripcion', 'grupo'];
    protected $allowSort = ['id', 'name', 'descripcion', 'created_at', 'updated_at'];


    public function plans()
    {
        return $this->hasMany(Plan::class);
    }

    public function categories()
    {
        return$this->hasMany(Category::class);

    }

    public function appointments()
    {
        return$this->hasMany(Appointment::class);

    }
    public function services()
    {
        return$this->hasMany(Service::class);

    }
    public function users()
    {
        return$this->hasMany(User::class);

    }
    public function roles()
    {
        return$this->hasMany(Rol::class);

    }
    public function Bussinesses()
    {
        return$this->hasMany(Bussiness::class);

    }






     // SCOPES
    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) {
            return;
        }

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

        foreach ($sortFields as $sortField) {
            $direction = 'asc';
            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }

            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));
            if ($perPage) {
                return $query->paginate($perPage);
            }
        }
        return $query->get();
    }
}
