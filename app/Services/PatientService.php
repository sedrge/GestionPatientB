<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Hopital;
use Illuminate\Validation\ValidationException;

class PatientService
{
    public function store(array $data)
    {
        // Vérifier que l'hôpital existe
        if (!Hopital::find($data['hopital_id'])) {
            throw ValidationException::withMessages([
                'hopital_id' => ['L\'Hôpital que vous selectionnez n\'existe pas ou n\'est plus en service.'],
            ]);
        }

        return Patient::create($data);
    }

    public function update(Patient $patient, array $data)
    {
        // Vérifier hôpital si modifié
        if (isset($data['hopital_id']) && !Hopital::find($data['hopital_id'])) {
            throw ValidationException::withMessages([
                'hopital_id' => ['L\'Hôpital que vous selectionnez n\'existe pas ou n\'est plus en service.'],
            ]);
        }

        $patient->update($data);
        return $patient;
    }

    public function destroy(Patient $patient)
    {
        return $patient->delete();
    }
}
