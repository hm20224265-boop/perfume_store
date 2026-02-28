<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Perfume extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image1',
        'image2',
        'image3',
        'category_id',
        'gender'
    ];

    // نخفي الصور الأصلية
    protected $hidden = [
        'image1',
        'image2',
        'image3'
    ];

    // نضيف images بس
    protected $appends = [
        'images'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor واحد يرجع Array صور
    public function getImagesAttribute()
    {
        $images = [];

        if ($this->image1) {
            $images[] = url('storage/' . $this->image1);
        }

        if ($this->image2) {
            $images[] = url('storage/' . $this->image2);
        }

        if ($this->image3) {
            $images[] = url('storage/' . $this->image3);
        }

        return $images;
    }
}