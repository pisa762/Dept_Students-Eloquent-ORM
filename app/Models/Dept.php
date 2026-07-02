<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dept extends Model
{
    protected $table = '_dept';
    protected $fillable = [
        'name',
    ];

    public function Student()
    {
        return $this->hasMany(Student::class);
    }

    // hasMany -> one category has many products
}

