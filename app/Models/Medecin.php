<?php

namespace App\Models;

//use Jenssegers\Mongodb\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model;

class Medecin extends Model
{
    protected $collection = 'medecins';

    protected $fillable = [
        'nom',
        'specialite',
        'telephone',
        'hopital_id', // référence Mongo
    ];

    public function hopital()
    {
        return $this->belongsTo(Hopital::class, 'hopital_id');
    }
}
