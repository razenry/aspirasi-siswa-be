<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AspirationStatusLog extends Model
{
    protected $fillable = [
        'aspiration_id',
        'old_status',
        'new_status',
        'changed_by'
    ];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
