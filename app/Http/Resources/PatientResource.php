<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Hopital;

class PatientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $hopital = Hopital::find($this->hopital_id);

        return [
            'id'             => (string) $this->_id,
            'nom'            => $this->nom,
            'prenom'         => $this->prenom,
            'telephone'      => $this->telephone,
            'adresse'        => $this->adresse,
            'date_naissance' => $this->date_naissance,
            
            'hopital' => $hopital ? [
                'id'    => (string) $hopital->_id,
                'nom'   => $hopital->nom,
                'ville' => $hopital->ville
            ] : null,

            'created_at' => $this->created_at,
        ];
    }
}
