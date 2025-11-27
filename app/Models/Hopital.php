<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Model;

class Hopital extends Model
{
    protected $collection = 'hopitaux';
    protected $fillable = ['nom', 'ville', 'telephone'];
}
