<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedecinResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => (string) $this->_id,
            'nom'        => $this->nom,
            'specialite' => $this->specialite,
            'telephone'  => $this->telephone,
            'hopital'    => [
                'id'   => (string) optional($this->hopital)->_id,
                'nom'  => optional($this->hopital)->nom,
                'ville' => optional($this->hopital)->ville,
            ],
            'created_at' => $this->created_at,
        ];
    }
}
