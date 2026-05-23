<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'description', 'image', 'discount_label',
        'starts_at', 'ends_at', 'is_active', 'meta_title', 'meta_description'
    ];
}
