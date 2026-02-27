<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'naziv_objekta',
        'grad',
        'ime',
        'telefon',
        'email',
        'broj_stolova',
        'poruka',
        'status',
        'biljeske',
        'ponuda',
        'kontaktiran_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
