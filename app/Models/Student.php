<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
 protected $fillable = [
        'name',
        'email',
        'image',
        'dept_id',
    ];

    public function dept()
    {
        return $this->belongsTo(Dept::class);
    }

    // belongsTo -> product belongs to one category
}

