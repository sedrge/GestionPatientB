<?php

namespace App\Http\Controllers\Api;

use App\Models\Medecin;
use App\Services\MedecinService;
use App\Http\Requests\MedecinRequest;
use App\Http\Resources\MedecinResource;
use App\Http\Controllers\Controller;

class MedecinController extends Controller
{
    protected $service;

    public function __construct(MedecinService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return MedecinResource::collection($this->service->all());
    }

    public function store(MedecinRequest $request)
    {
        $medecin = $this->service->store($request->validated());
        return new MedecinResource($medecin);
    }

    public function show(Medecin $medecin)
    {
        return new MedecinResource($medecin);
    }

    public function update(MedecinRequest $request, Medecin $medecin)
    {
        $medecin = $this->service->update($medecin, $request->validated());
        return new MedecinResource($medecin);
    }

    public function destroy(Medecin $medecin)
    {
        $this->service->delete($medecin);
        return response()->json(['message' => 'Supprimé avec succès']);
    }
}
