<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AspirationImage extends Model
{
    protected $fillable = ['aspiration_id', 'image_path'];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }
}
