<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rappel extends Model
{
    protected $fillable = [
        'entreprise_id',
        'titre',
        'description',
        'date_rappel',
        'completee',
    ];

    protected $casts = [
        'date_rappel' => 'date',
        'completee'   => 'boolean',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }
}
