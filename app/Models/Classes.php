<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $fillable = ['name'];

    public function rombels()
    {
        return $this->hasMany(ClassGroup::class, 'class_id');
    }
}
