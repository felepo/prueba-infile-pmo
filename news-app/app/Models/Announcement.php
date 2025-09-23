<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description',
        'content',
        'author',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
