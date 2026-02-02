<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AspirationResponse extends Model
{
    protected $fillable = ['aspiration_id', 'responder_id', 'response'];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responder_id');
    }
}
