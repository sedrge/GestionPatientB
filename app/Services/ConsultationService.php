<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Medecin;
use App\Models\Hopital;
use App\Models\Consultation;

class ConsultationService
{
    public function create(array $data)
    {
        $patient = Patient::findOrFail($data['patient_id']);
        $medecin = Medecin::findOrFail($data['medecin_id']);
        $hopital = Hopital::findOrFail($data['hopital_id']);

        return Consultation::create([
            'patient_id' => $patient->_id,
            'patient_nom' => $patient->nom,
            'patient_prenom' => $patient->prenom,
            'patient_telephone' => $patient->telephone,

            'medecin_id' => $medecin->_id,
            'medecin_nom' => $medecin->nom,
            'medecin_specialite' => $medecin->specialite,

            'hopital_id' => $hopital->_id,
            'hopital_nom' => $hopital->nom,
            'hopital_ville' => $hopital->ville,

            'date_consultation' => $data['date_consultation'],
            'diagnostic' => $data['diagnostic'],
            'traitement' => $data['traitement'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);
    }
}
