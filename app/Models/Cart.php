<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Perfume;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','perfume_id','quantity'];

    public function perfume()
    {
        return $this->belongsTo(Perfume::class);
    }
}


