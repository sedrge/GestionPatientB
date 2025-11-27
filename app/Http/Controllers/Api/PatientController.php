<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Http\Requests\PatientRequest;
use App\Services\PatientService;
use App\Http\Resources\PatientResource;

class PatientController extends Controller
{
    protected $service;

    public function __construct(PatientService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return PatientResource::collection(Patient::orderBy('created_at', 'desc')->get());
    }

    public function store(PatientRequest $request)
    {
        $patient = $this->service->store($request->validated());
        return new PatientResource($patient);
    }

    public function show(Patient $patient)
    {
        return new PatientResource($patient);
    }

    public function update(PatientRequest $request, Patient $patient)
    {
        $updated = $this->service->update($patient, $request->validated());
        return new PatientResource($updated);
    }

    public function destroy(Patient $patient)
    {
        $this->service->destroy($patient);
        return response()->json(['message' => 'Patient supprimé avec succès']);
    }
}
