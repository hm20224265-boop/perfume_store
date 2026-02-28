<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Perfume;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function perfumes()
    {
        return $this->hasMany(Perfume::class);
    }
}


