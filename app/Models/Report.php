<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'aspiration_id',
        'reporter_id',
        'reason',
        'status',
        'handled_by'
    ];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
