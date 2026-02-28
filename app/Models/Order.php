<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // 1. السماح بحفظ هذه البيانات
    protected $fillable = [
        'user_id',
        'items',
        'total',
        'status',
    ];

    // 2. تحويل الـ JSON لمصفوفة والعكس تلقائياً (مهم جداً)
    protected $casts = [
        'items' => 'array',
    ];

    // علاقة الطلب بالمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


