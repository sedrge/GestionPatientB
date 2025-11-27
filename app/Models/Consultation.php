<?php

namespace App\Models;

//use Jenssegers\Mongodb\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model; 

class Consultation extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'consultations';

    protected $fillable = [
        'patient_id',
        'patient_nom',
        'patient_prenom',
        'patient_telephone',

        'medecin_id',
        'medecin_nom',
        'medecin_specialite',

        'hopital_id',
        'hopital_nom',
        'hopital_ville',

        'date_consultation',
        'diagnostic',
        'traitement',
        'notes',
    ];
}
