<?php

namespace App\Http\Controllers\Api;

use App\Models\Hopital;
use App\Services\HopitalService;
use App\Http\Requests\HopitalRequest;
use App\Http\Resources\HopitalResource;
use App\Http\Controllers\Controller;

class HopitalController extends Controller
{
    protected $service;

    public function __construct(HopitalService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return HopitalResource::collection($this->service->all());
    }

    public function store(HopitalRequest $request)
    {
        $hopital = $this->service->store($request->validated());
        return new HopitalResource($hopital);
    }

    public function show(Hopital $hopital)
    {
        return new HopitalResource($hopital);
    }

    public function update(HopitalRequest $request, Hopital $hopital)
    {
        $hopital = $this->service->update($hopital, $request->validated());
        return new HopitalResource($hopital);
    }

    public function destroy(Hopital $hopital)
    {
        $this->service->delete($hopital);
        return response()->json(['message' => 'Supprimé avec succès']);
    }
}
