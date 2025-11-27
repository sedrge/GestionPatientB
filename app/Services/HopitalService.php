<?php

namespace App\Services;

use App\Models\Hopital;

class HopitalService
{
    public function all()
    {
        return Hopital::orderBy('nom')->get();
    }

    public function store(array $data)
    {
        return Hopital::create($data);
    }

    public function update(Hopital $hopital, array $data)
    {
        $hopital->update($data);
        return $hopital;
    }

    public function delete(Hopital $hopital)
    {
        return $hopital->delete();
    }
}
