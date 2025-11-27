<?php

namespace App\Services;

use App\Models\Medecin;
use App\Models\Hopital;
use Illuminate\Validation\ValidationException;

class MedecinService
{
    public function all()
    {
        return Medecin::with('hopital')->orderBy('nom')->get();
    }
/*
    public function store(array $data)
    {
        return Medecin::create($data); 
    }
*/
    public function store(array $data)
    {
        // Vérifier que l'hôpital existe (Jenssegers accepte l'id hex string)
        $hopital = Hopital::find($data['hopital_id']);
        if (! $hopital) {
            throw ValidationException::withMessages([
                'hopital_id' => ['l\'hôpital n\existe pas ou n\'est plus en service.'],
            ]);
        }

        return Medecin::create($data);
    }

    public function update(Medecin $medecin, array $data)
    {
        $medecin->update($data);
        return $medecin;
    }

    public function delete(Medecin $medecin)
    {
        return $medecin->delete();
    }
}
